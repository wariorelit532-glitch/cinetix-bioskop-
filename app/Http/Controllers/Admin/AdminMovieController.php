<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Movie;
use App\Models\Cinema;
use App\Models\Showtime;
use App\Models\Booking;

class AdminMovieController extends Controller
{
    /**
     * Dashboard Panel Admin & Daftar Film
     */
    public function index()
    {
        $totalMovies = Movie::count();
        $totalShowtimes = Showtime::count();
        $totalBookings = Booking::where('payment_status', 'PAID')->count();
        $totalRevenue = Booking::where('payment_status', 'PAID')->sum('total_price');

        $movies = Movie::withCount('showtimes')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.dashboard', compact('totalMovies', 'totalShowtimes', 'totalBookings', 'totalRevenue', 'movies'));
    }

    /**
     * Form Tambah Film Baru
     */
    public function create()
    {
        $cinemas = Cinema::orderBy('name', 'asc')->get();
        return view('admin.create-movie', compact('cinemas'));
    }

    /**
     * Simpan Film Baru & Jadwal Tayang Awal
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'genre'        => 'required|string|max:100',
            'duration'     => 'required|integer|min:30|max:360',
            'rating'       => 'nullable|numeric|min:1|max:10',
            'age_rating'   => 'required|string|max:10',
            'release_date' => 'required|date',
            'price'        => 'required|numeric|min:0',
            'synopsis'     => 'required|string',
            'poster_url'   => 'required|url|max:500',
            'banner_url'   => 'nullable|url|max:500',
            'trailer_url'  => 'required|string|max:500',
            'is_popular'   => 'nullable|boolean',
            'is_showing'   => 'nullable|boolean',
            // Jadwal awal otomatis
            'cinema_id'    => 'nullable|integer|exists:cinemas,id',
            'studio_name'  => 'nullable|string|max:50',
            'show_date'    => 'nullable|date',
            'show_time'    => 'nullable|string',
        ]);

        // Konversi link YouTube biasa ke format embed
        $trailerUrl = $validated['trailer_url'];
        if (strpos($trailerUrl, 'watch?v=') !== false) {
            $trailerUrl = str_replace('watch?v=', 'embed/', $trailerUrl);
        } elseif (strpos($trailerUrl, 'youtu.be/') !== false) {
            $trailerUrl = preg_replace('/youtu\.be\/([a-zA-Z0-9_-]+)/', 'www.youtube.com/embed/$1', $trailerUrl);
        }

        // Generate Slug
        $slug = Str::slug($validated['title']);
        $count = Movie::where('slug', 'like', $slug . '%')->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        $movie = Movie::create([
            'title'        => $validated['title'],
            'slug'         => $slug,
            'genre'        => $validated['genre'],
            'duration'     => $validated['duration'],
            'rating'       => $validated['rating'] ?? 8.0,
            'age_rating'   => $validated['age_rating'],
            'release_date' => $validated['release_date'],
            'price'        => $validated['price'],
            'synopsis'     => $validated['synopsis'],
            'poster_url'   => $validated['poster_url'],
            'banner_url'   => $validated['banner_url'] ?: $validated['poster_url'],
            'trailer_url'  => $trailerUrl,
            'is_popular'   => $request->has('is_popular'),
            'is_showing'   => $request->has('is_showing'),
        ]);

        // Buat jadwal tayang awal jika diisi
        if (!empty($validated['cinema_id']) && !empty($validated['show_time'])) {
            Showtime::create([
                'movie_id'    => $movie->id,
                'cinema_id'   => $validated['cinema_id'],
                'studio_name' => $validated['studio_name'] ?? 'Studio 1 Premiere',
                'show_date'   => $validated['show_date'] ?? date('Y-m-d'),
                'show_time'   => $validated['show_time'] . ':00',
                'price'       => $validated['price'],
            ]);
        }

        return redirect()->route('admin.dashboard')->with('success', 'Film baru berhasil ditambahkan dan langsung aktif!');
    }

    /**
     * Hapus Film
     */
    public function destroy($id)
    {
        $movie = Movie::findOrFail($id);
        $movie->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Film berhasil dihapus dari katalog.');
    }
}
