@extends('layouts.app')

@section('title', 'CineTix - Nonton & Pesan Tiket Bioskop Online')

@section('content')
<main class="flex-grow">
    <!-- Hero Banner Section -->
    @if ($heroMovie)
    <section id="beranda" class="relative min-h-[550px] lg:min-h-[620px] flex items-center overflow-hidden bg-slate-950">
        
        <!-- Background: Campuran Beberapa Poster Film Semi Transparan (Dibuat Lebih Terang) -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none select-none opacity-45 scale-105">
            <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-3 sm:gap-4 -rotate-1 -translate-y-4">
                @for ($i = 0; $i < 4; $i++)
                    @foreach ($allMovies as $m)
                    <div class="aspect-[2/3] rounded-xl overflow-hidden shadow-2xl bg-slate-900 border border-slate-800/60">
                        <img src="{{ $m->poster_url }}" alt="{{ $m->title }}" class="w-full h-full object-cover">
                    </div>
                    @endforeach
                @endfor
            </div>
        </div>

        <!-- Gradient Vignette (Disesuaikan agar poster lebih terang dan teks hero tetap kontras & terbaca) -->
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/95 via-slate-950/65 to-slate-950/35 pointer-events-none"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-transparent to-slate-950/50 pointer-events-none"></div>

        <!-- Foreground Content: Promosi Spesial CineTix -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 w-full">
            <div class="max-w-2xl space-y-6">

                <!-- Promo Badge -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-500/40 text-amber-400 text-xs font-bold uppercase tracking-wider backdrop-blur-md">
                    <span class="flex h-2 w-2 rounded-full bg-amber-400 animate-pulse"></span>
                    <span>🔥 Promo Spesial &bull; Jaminan Harga Termurah</span>
                </div>

                <!-- Main Promotional Headline -->
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight leading-tight">
                    Nonton Bioskop Seru, <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-amber-300 to-yellow-500">Harga Paling Hemat</span> di CineTix!
                </h1>

                <!-- Promo Description -->
                <p class="text-slate-200 text-base sm:text-lg leading-relaxed">
                    Pesan tiket film favoritmu tanpa antre panjang! Nikmati diskon hingga <strong>30%</strong>, bebas pilih kursi bioskop terbaik di XXI, CGV & Cinepolis, dan bayar cepat pakai QRIS atau E-Wallet.
                </p>

                <!-- Value Highlights -->
                <div class="grid grid-cols-3 gap-3 pt-1 border-t border-slate-800/80">
                    <div class="flex items-center gap-2 text-xs sm:text-sm text-slate-300 font-semibold">
                        <i class="fa-solid fa-tags text-amber-400 text-sm"></i>
                        <span>Diskon s/d 30%</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs sm:text-sm text-slate-300 font-semibold">
                        <i class="fa-solid fa-couch text-emerald-400 text-sm"></i>
                        <span>Bebas Pilih Kursi</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs sm:text-sm text-slate-300 font-semibold">
                        <i class="fa-solid fa-bolt text-blue-400 text-sm"></i>
                        <span>Tiket Instan</span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="{{ route('booking.create') }}" class="px-7 py-3.5 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 font-extrabold rounded-xl shadow-lg shadow-amber-500/25 flex items-center gap-3 transition-all hover:scale-105 active:scale-95">
                        <i class="fa-solid fa-ticket text-lg"></i>
                        <span>Pesan Tiket Sekarang</span>
                    </a>
                    
                    <a href="#populer" class="px-6 py-3.5 bg-slate-900/80 hover:bg-slate-800 border border-slate-700 text-white font-semibold rounded-xl backdrop-blur-sm flex items-center gap-2.5 transition-all hover:border-amber-500/50">
                        <i class="fa-solid fa-fire text-amber-400 text-base"></i>
                        <span>Lihat Film Populer</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Section Indeks Film Populer -->
    <section id="populer" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex items-center justify-between mb-8">
            <div>
                <div class="flex items-center gap-2 text-amber-500 text-xs font-bold uppercase tracking-wider mb-1">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Sedang Hangat Diperbincangkan</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Film Populer</h2>
            </div>
            <span class="text-xs text-slate-400 bg-slate-800/80 px-3 py-1.5 rounded-lg border border-slate-700 hidden sm:inline-block">
                Diperbarui Setiap Hari
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($popularMovies as $movie)
            <div class="group relative bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden hover:border-amber-500/50 hover:shadow-xl hover:shadow-amber-500/10 transition-all duration-300 flex flex-col">
                <div class="relative aspect-[16/10] overflow-hidden bg-slate-950">
                    <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-black/40"></div>
                    
                    <div class="absolute top-3 left-3 flex gap-2">
                        <span class="bg-amber-500/90 text-slate-950 font-bold text-xs px-2.5 py-1 rounded-md backdrop-blur-sm flex items-center gap-1">
                            <i class="fa-solid fa-star text-slate-950 text-[10px]"></i> {{ number_format($movie->rating, 1) }}
                        </span>
                        <span class="bg-slate-900/80 border border-slate-700 text-white font-semibold text-xs px-2 py-1 rounded-md backdrop-blur-sm">
                            {{ $movie->age_rating }}
                        </span>
                    </div>

                    <button onclick="openTrailer('{{ addslashes($movie->title) }}', '{{ $movie->trailer_url }}')" 
                            class="absolute bottom-3 right-3 px-3 py-1.5 bg-red-600/90 hover:bg-red-500 text-white rounded-lg text-xs font-bold flex items-center gap-1.5 shadow-lg shadow-red-600/30 backdrop-blur-sm transition-all hover:scale-105">
                        <i class="fa-solid fa-play text-[10px]"></i> Trailer
                    </button>
                </div>

                <div class="p-5 flex-grow flex flex-col justify-between space-y-4">
                    <div>
                        <span class="text-xs text-amber-400 font-semibold uppercase tracking-wider block mb-1">
                            {{ $movie->genre }} &bull; {{ $movie->duration }} Menit
                        </span>
                        <h3 class="text-lg font-bold text-white group-hover:text-amber-400 transition-colors line-clamp-1">
                            {{ $movie->title }}
                        </h3>
                        <p class="text-slate-400 text-xs mt-2 line-clamp-2 leading-relaxed">
                            {{ $movie->synopsis }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-800/80 flex items-center justify-between">
                        <div>
                            <span class="text-[11px] text-slate-400 block">Harga Mulai</span>
                            <span class="text-sm font-extrabold text-amber-400">Rp {{ number_format($movie->price, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('booking.create', $movie->id) }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs rounded-xl flex items-center gap-1.5 shadow-md shadow-amber-500/20 transition-transform active:scale-95">
                            <i class="fa-solid fa-couch text-xs"></i> Pesan Kursi
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <!-- Section Cek & Cari Film Interaktif -->
    <section id="katalog" class="bg-slate-900/60 border-y border-slate-800/80 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-500 block mb-1">
                        <i class="fa-solid fa-magnifying-glass"></i> Cari & Cek Film
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Semua Film Sedang Tayang</h2>
                    <p class="text-slate-400 text-xs sm:text-sm mt-1">Cari film favorit, tonton trailer HD, dan cek ketersediaan kursi di bioskop.</p>
                </div>

                <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
                    <div class="relative w-full sm:w-72">
                        <i class="fa-solid fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="text" id="movieSearchInput" placeholder="Ketik judul film / sinopsis..." 
                               class="w-full pl-9 pr-4 py-2.5 bg-slate-800/90 border border-slate-700 rounded-xl text-xs sm:text-sm text-white placeholder-slate-400 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-all">
                    </div>

                    <select id="genreFilterSelect" class="w-full sm:w-44 py-2.5 px-3 bg-slate-800/90 border border-slate-700 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-all">
                        <option value="">Semua Genre</option>
                        @foreach ($genres as $g)
                            <option value="{{ $g }}">{{ $g }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div id="moviesGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-5">
                @foreach ($allMovies as $movie)
                <div class="movie-card group bg-slate-800/50 border border-slate-700/60 rounded-xl overflow-hidden hover:border-amber-500/50 transition-all duration-300 flex flex-col"
                     data-title="{{ strtolower($movie->title) }}"
                     data-genre="{{ strtolower($movie->genre) }}"
                     data-synopsis="{{ strtolower($movie->synopsis) }}">
                    
                    <div class="relative aspect-[2/3] overflow-hidden bg-slate-900">
                        <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent opacity-80"></div>
                        
                        <span class="absolute top-2 left-2 bg-slate-900/80 border border-slate-700 text-amber-400 font-bold text-[10px] px-2 py-0.5 rounded backdrop-blur-sm flex items-center gap-1">
                            <i class="fa-solid fa-star text-[9px]"></i> {{ number_format($movie->rating, 1) }}
                        </span>

                        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 flex flex-col items-center justify-center gap-2 p-3 transition-opacity duration-200">
                            <button onclick="openTrailer('{{ addslashes($movie->title) }}', '{{ $movie->trailer_url }}')" 
                                    class="w-full py-2 bg-red-600 hover:bg-red-500 text-white rounded-lg text-xs font-bold flex items-center justify-center gap-1.5 shadow-md">
                                <i class="fa-solid fa-play text-[10px]"></i> Trailer
                            </button>
                            <a href="{{ route('booking.create', $movie->id) }}" class="w-full py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 rounded-lg text-xs font-bold flex items-center justify-center gap-1.5 shadow-md">
                                <i class="fa-solid fa-couch text-[10px]"></i> Pesan
                            </a>
                        </div>
                    </div>

                    <div class="p-3 flex-grow flex flex-col justify-between">
                        <div>
                            <span class="text-[10px] text-slate-400 block truncate">{{ $movie->genre }}</span>
                            <h4 class="text-xs sm:text-sm font-bold text-white group-hover:text-amber-400 transition-colors truncate mt-0.5">
                                {{ $movie->title }}
                            </h4>
                        </div>
                        <div class="mt-2 pt-2 border-t border-slate-700/50 flex items-center justify-between text-[11px]">
                            <span class="text-slate-400">{{ $movie->duration }} m</span>
                            <span class="text-amber-400 font-bold">Rp {{ number_format($movie->price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div id="noMoviesFound" class="hidden text-center py-16">
                <i class="fa-solid fa-film text-4xl text-slate-600 mb-3"></i>
                <h4 class="text-base font-bold text-white">Film Tidak Ditemukan</h4>
                <p class="text-slate-400 text-xs mt-1">Coba gunakan kata kunci lain atau pilih opsi semua genre.</p>
            </div>
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('movieSearchInput');
    const genreSelect = document.getElementById('genreFilterSelect');
    const cards = document.querySelectorAll('.movie-card');
    const noMovies = document.getElementById('noMoviesFound');

    function applyFilter() {
        const query = (searchInput.value || '').toLowerCase().trim();
        const genre = (genreSelect.value || '').toLowerCase().trim();
        let visibleCount = 0;

        cards.forEach(card => {
            const title = card.getAttribute('data-title') || '';
            const cGenre = card.getAttribute('data-genre') || '';
            const synopsis = card.getAttribute('data-synopsis') || '';

            const matchQuery = !query || title.includes(query) || synopsis.includes(query) || cGenre.includes(query);
            const matchGenre = !genre || cGenre.includes(genre);

            if (matchQuery && matchGenre) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (visibleCount === 0) {
            noMovies.classList.remove('hidden');
        } else {
            noMovies.classList.add('hidden');
        }
    }

    searchInput.addEventListener('input', applyFilter);
    genreSelect.addEventListener('change', applyFilter);
});
</script>
@endpush
