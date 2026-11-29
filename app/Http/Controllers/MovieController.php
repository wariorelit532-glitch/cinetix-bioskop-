<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;

class MovieController extends Controller
{
    /**
     * Halaman Utama (Hero Banner, Indeks Populer, Katalog, Live Filter & Search)
     */
    public function index(Request $request)
    {
        $popularMovies = Movie::where('is_popular', true)
            ->where('is_showing', true)
            ->orderBy('rating', 'desc')
            ->take(6)
            ->get();

        $allMovies = Movie::where('is_showing', true)
            ->orderBy('release_date', 'desc')
            ->get();

        // Ambil genre unik
        $genres = [];
        foreach ($allMovies as $m) {
            $parts = explode('/', $m->genre);
            foreach ($parts as $p) {
                $p = trim($p);
                if ($p && !in_array($p, $genres)) {
                    $genres[] = $p;
                }
            }
        }
        sort($genres);

        $heroMovie = $popularMovies->first() ?? $allMovies->first();

        return view('home', compact('heroMovie', 'popularMovies', 'allMovies', 'genres'));
    }

    /**
     * Detail Film
     */
    public function show($slug)
    {
        $movie = Movie::where('slug', $slug)
            ->with(['showtimes.cinema'])
            ->firstOrFail();

        return view('movies.show', compact('movie'));
    }
}
