@extends('layouts.app')

@section('title', $movie->title . ' - CineTix')

@section('content')
<main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full">
    <a href="{{ route('home') }}" class="text-xs text-amber-400 hover:underline flex items-center gap-1 mb-6">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
    </a>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
        <div class="md:col-span-4 lg:col-span-3">
            <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" class="w-full rounded-2xl shadow-2xl border border-slate-800 object-cover">
            
            <button onclick="openTrailer('{{ addslashes($movie->title) }}', '{{ $movie->trailer_url }}')" 
                    class="w-full mt-4 py-3 bg-red-600 hover:bg-red-500 text-white font-bold text-xs rounded-xl flex items-center justify-center gap-2 shadow-lg shadow-red-600/20 transition-all">
                <i class="fa-solid fa-play"></i> Tonton Trailer HD
            </button>
        </div>

        <div class="md:col-span-8 lg:col-span-9 space-y-6">
            <div class="space-y-2">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 bg-amber-500/10 border border-amber-500/20 text-amber-400 font-bold text-xs rounded-lg">
                        ★ {{ number_format($movie->rating, 1) }}
                    </span>
                    <span class="px-2.5 py-1 bg-slate-800 border border-slate-700 text-slate-300 font-semibold text-xs rounded-lg">
                        {{ $movie->age_rating }}
                    </span>
                    <span class="text-xs text-slate-400">{{ $movie->duration }} Menit &bull; Rilis: {{ date('d M Y', strtotime($movie->release_date)) }}</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-black text-white">{{ $movie->title }}</h1>
                <p class="text-sm font-semibold text-amber-400">{{ $movie->genre }}</p>
            </div>

            <div>
                <h3 class="text-sm font-bold text-slate-300 uppercase tracking-wider mb-2">Sinopsis</h3>
                <p class="text-slate-300 text-sm leading-relaxed">{{ $movie->synopsis }}</p>
            </div>

            <div class="pt-6 border-t border-slate-800">
                <h3 class="text-base font-bold text-white mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-calendar-days text-amber-500"></i>
                    <span>Jadwal Tayang di Bioskop</span>
                </h3>

                @if($movie->showtimes->isEmpty())
                <div class="p-6 bg-slate-900 border border-slate-800 rounded-2xl text-slate-400 text-xs text-center">
                    Belum ada jadwal tayang aktif untuk film ini.
                </div>
                @else
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($movie->showtimes as $st)
                    <div class="p-4 bg-slate-900 border border-slate-800 rounded-2xl flex items-center justify-between">
                        <div>
                            <h4 class="font-bold text-white text-sm">{{ $st->cinema->name }}</h4>
                            <p class="text-xs text-slate-400">{{ $st->studio_name }} &bull; {{ substr($st->show_time, 0, 5) }} WIB</p>
                            <span class="text-xs font-bold text-amber-400 mt-1 block">Rp {{ number_format($st->price, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('booking.create', $movie->id) }}?showtime_id={{ $st->id }}" 
                           class="px-4 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs rounded-xl shadow-md transition-all">
                            Pilih Kursi
                        </a>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</main>
@endsection
