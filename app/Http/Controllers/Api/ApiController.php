<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Movie;
use App\Models\Showtime;
use App\Models\Booking;
use App\Models\BookingSeat;

class ApiController extends Controller
{
    /**
     * GET /api/movies
     */
    public function movies(Request $request)
    {
        $id     = $request->query('id');
        $type   = $request->query('type');
        $search = $request->query('search');
        $genre  = $request->query('genre');

        if ($id) {
            $movie = Movie::with(['showtimes.cinema'])->find($id);
            if (!$movie) {
                return response()->json(['status' => 'error', 'message' => 'Film tidak ditemukan'], 404);
            }
            return response()->json(['status' => 'success', 'data' => $movie]);
        }

        $query = Movie::query();

        if ($type === 'popular') {
            $query->where('is_popular', true);
        } elseif ($type === 'showing') {
            $query->where('is_showing', true);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('synopsis', 'like', "%{$search}%")
                  ->orWhere('genre', 'like', "%{$search}%");
            });
        }

        if ($genre) {
            $query->where('genre', 'like', "%{$genre}%");
        }

        $movies = $query->orderBy('rating', 'desc')->get();

        return response()->json([
            'status' => 'success',
            'data'   => [
                'total'  => $movies->count(),
                'movies' => $movies,
            ]
        ]);
    }

    /**
     * GET /api/showtimes
     */
    public function showtimes(Request $request)
    {
        $movieId = $request->query('movie_id');
        $query = Showtime::with(['movie', 'cinema']);

        if ($movieId) {
            $query->where('movie_id', $movieId);
        }

        $showtimes = $query->orderBy('show_date', 'asc')->orderBy('show_time', 'asc')->get();

        return response()->json([
            'status' => 'success',
            'data'   => $showtimes
        ]);
    }

    /**
     * GET /api/seats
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

        $bookedSeats = BookingSeat::whereHas('booking', function ($q) use ($showtimeId) {
            $q->where('showtime_id', $showtimeId)->where('payment_status', '!=', 'CANCELLED');
        })->pluck('seat_number')->toArray();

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

        return response()->json([
            'status' => 'success',
            'data'   => [
                'showtime'        => $showtime,
                'total_seats'     => count($rows) * $cols,
                'booked_count'    => count($bookedSeats),
                'available_count' => (count($rows) * $cols) - count($bookedSeats),
                'booked_seats'    => $bookedSeats,
                'layout'          => $layout,
            ]
        ]);
    }

    /**
     * GET /api/bookings/{code}
     */
    public function getBooking($code)
    {
        $booking = Booking::where('booking_code', $code)
            ->with(['showtime.movie', 'showtime.cinema', 'seats'])
            ->first();

        if (!$booking) {
            return response()->json(['status' => 'error', 'message' => 'Tiket tidak ditemukan'], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $booking
        ]);
    }

    /**
     * POST /api/bookings
     */
    public function createBooking(Request $request)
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
                $showtime = Showtime::where('id', $showtimeId)->lockForUpdate()->firstOrFail();

                $conflictSeats = BookingSeat::whereHas('booking', function ($q) use ($showtimeId) {
                    $q->where('showtime_id', $showtimeId)->where('payment_status', '!=', 'CANCELLED');
                })->whereIn('seat_number', $seats)->lockForUpdate()->pluck('seat_number')->toArray();

                if (!empty($conflictSeats)) {
                    throw new \Exception('Kursi ' . implode(', ', $conflictSeats) . ' baru saja dipesan oleh orang lain.');
                }

                $totalSeats = count($seats);
                $totalPrice = $totalSeats * $showtime->price;
                $bookingCode = 'TIX-' . strtoupper(substr(uniqid(), -4)) . '-' . mt_rand(1000, 9999);

                $newBooking = Booking::create([
                    'booking_code'   => $bookingCode,
                    'user_id'        => null,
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
}
