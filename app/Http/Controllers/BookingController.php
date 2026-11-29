<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Movie;
use App\Models\Showtime;
use App\Models\Booking;
use App\Models\BookingSeat;

class BookingController extends Controller
{
    /**
     * Halaman Pemilihan Jadwal & Kursi Bioskop Interaktif
     */
    public function create(Request $request, $movieId = null)
    {
        $movie = null;
        if ($movieId) {
            $movie = Movie::find($movieId);
        }

        if (!$movie) {
            $movie = Movie::orderBy('id', 'asc')->first();
            $movieId = $movie ? $movie->id : 1;
        }

        $showtimes = Showtime::where('movie_id', $movieId)
            ->with('cinema')
            ->orderBy('show_date', 'asc')
            ->orderBy('show_time', 'asc')
            ->get();

        $selectedShowtimeId = $request->query('showtime_id', $showtimes->first()->id ?? 0);
        $user = Auth::user();

        return view('booking.create', compact('movie', 'showtimes', 'selectedShowtimeId', 'user'));
    }

    /**
     * API / Endpoint Ambil Status Denah Kursi Bioskop (A-F, 1-10)
     */
    public function seats(Request $request)
    {
        $showtimeId = $request->query('showtime_id');
        if (!$showtimeId) {
            return response()->json(['status' => 'error', 'message' => 'Parameter showtime_id diperlukan'], 400);
        }

        $showtime = Showtime::with(['movie', 'cinema'])->find($showtimeId);
        if (!$showtime) {
            return response()->json(['status' => 'error', 'message' => 'Jadwal tayang tidak ditemukan'], 404);
        }

        // Ambil kursi terpesan
        $bookedSeats = BookingSeat::whereHas('booking', function ($q) use ($showtimeId) {
            $q->where('showtime_id', $showtimeId)->where('payment_status', '!=', 'CANCELLED');
        })->pluck('seat_number')->toArray();

        // Susun denah kursi (Baris A-F, Kolom 1-10)
        $rows = ['A', 'B', 'C', 'D', 'E', 'F'];
        $cols = 10;
        $layout = [];

        foreach ($rows as $row) {
            $rowSeats = [];
            for ($col = 1; $col <= $cols; $col++) {
                $code = $row . $col;
                $isBooked = in_array($code, $bookedSeats);
                $rowSeats[] = [
                    'code'   => $code,
                    'row'    => $row,
                    'col'    => $col,
                    'status' => $isBooked ? 'booked' : 'available',
                ];
            }
            $layout[] = [
                'row_label' => $row,
                'seats'     => $rowSeats,
            ];
        }

        $totalSeats = count($rows) * $cols;
        $availableCount = $totalSeats - count($bookedSeats);

        return response()->json([
            'status' => 'success',
            'data'   => [
                'showtime'        => $showtime,
                'total_seats'     => $totalSeats,
                'booked_count'    => count($bookedSeats),
                'available_count' => $availableCount,
                'booked_seats'    => $bookedSeats,
                'layout'          => $layout,
            ]
        ]);
    }

    /**
     * Simpan Pemesanan Tiket dengan Proteksi Transaksi & Anti Double-Booking
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'showtime_id'    => 'required|integer|exists:showtimes,id',
            'customer_name'  => 'required|string|max:100',
            'customer_email' => 'required|email|max:150',
            'customer_phone' => 'required|string|max:30',
            'seats'          => 'required|array|min:1|max:6',
            'payment_method' => 'nullable|string|max:50',
        ]);

        $seats = $validated['seats'];
        $showtimeId = $validated['showtime_id'];

        try {
            $booking = DB::transaction(function () use ($validated, $seats, $showtimeId) {
                // Kunci baris jadwal
                $showtime = Showtime::where('id', $showtimeId)->lockForUpdate()->firstOrFail();

                // Cek kursi bentrok
                $conflictSeats = BookingSeat::whereHas('booking', function ($q) use ($showtimeId) {
                    $q->where('showtime_id', $showtimeId)->where('payment_status', '!=', 'CANCELLED');
                })->whereIn('seat_number', $seats)->lockForUpdate()->pluck('seat_number')->toArray();

                if (!empty($conflictSeats)) {
                    throw new \Exception('Kursi ' . implode(', ', $conflictSeats) . ' baru saja dipesan oleh penonton lain.');
                }

                $totalSeats = count($seats);
                $totalPrice = $totalSeats * $showtime->price;
                $bookingCode = 'TIX-' . strtoupper(substr(uniqid(), -4)) . '-' . mt_rand(1000, 9999);

                $newBooking = Booking::create([
                    'booking_code'   => $bookingCode,
                    'user_id'        => Auth::id(),
                    'showtime_id'    => $showtimeId,
                    'customer_name'  => $validated['customer_name'],
                    'customer_email' => $validated['customer_email'],
                    'customer_phone' => $validated['customer_phone'],
                    'total_seats'    => $totalSeats,
                    'total_price'    => $totalPrice,
                    'payment_method' => $validated['payment_method'] ?? 'QRIS',
                    'payment_status' => 'PAID',
                ]);

                foreach ($seats as $seat) {
                    BookingSeat::create([
                        'booking_id'  => $newBooking->id,
                        'seat_number' => trim($seat),
                    ]);
                }

                return $newBooking;
            });

            return response()->json([
                'status'  => 'success',
                'message' => 'Pemesanan tiket berhasil dikonfirmasi!',
                'data'    => [
                    'booking_code' => $booking->booking_code,
                    'total_price'  => $booking->total_price,
                    'seats'        => $seats,
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 409);
        }
    }

    /**
     * Halaman Cek Tiket & E-Ticket QR Code
     */
    public function check(Request $request)
    {
        $code = trim($request->query('code', ''));
        $booking = null;
        $error = '';
        $userBookings = collect();

        if (Auth::check() && empty($code)) {
            $userBookings = Booking::where('user_id', Auth::id())
                ->with(['showtime.movie', 'showtime.cinema'])
                ->orderBy('created_at', 'desc')
                ->get();
        }

        if ($code) {
            $booking = Booking::where('booking_code', $code)
                ->with(['showtime.movie', 'showtime.cinema', 'seats'])
                ->first();

            if (!$booking) {
                $error = 'Kode booking tidak ditemukan. Pastikan format kode benar (contoh: BK-CINEMA-9821 atau TIX-...).';
            }
        }

        return view('booking.ticket', compact('booking', 'code', 'error', 'userBookings'));
    }
}
