@extends('layouts.app')

@section('title', 'Daftar Akun Baru - CineTix')

@section('content')
<main class="relative flex-grow flex items-center justify-center px-4 py-12 overflow-hidden bg-slate-950 min-h-[calc(100vh-80px)]">
    
    <!-- Background: Campuran Beberapa Poster Film Semi Transparan (Sama seperti di Index/Beranda) -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none select-none opacity-45 scale-105">
        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-3 sm:gap-4 -rotate-1 -translate-y-4">
            @php
                $bgMovies = (isset($allMovies) && count($allMovies)) ? $allMovies : \App\Models\Movie::where('is_showing', true)->get();
            @endphp
            @for ($i = 0; $i < 4; $i++)
                @foreach ($bgMovies as $m)
                <div class="aspect-[2/3] rounded-xl overflow-hidden shadow-2xl bg-slate-900 border border-slate-800/60">
                    <img src="{{ $m->poster_url }}" alt="{{ $m->title }}" class="w-full h-full object-cover">
                </div>
                @endforeach
            @endfor
        </div>
    </div>

    <!-- Gradient Vignette Gelap (Disesuaikan agar poster lebih terang dan jelas) -->
    <div class="absolute inset-0 bg-slate-950/55 pointer-events-none"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-slate-950/80 pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-md">
        
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-tr from-amber-500 to-amber-300 text-slate-950 font-bold text-2xl shadow-lg shadow-amber-500/20 mb-3">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h1 class="text-2xl font-black text-white">Daftar Akun CineTix</h1>
            <p class="text-xs text-slate-400 mt-1">Buat akun untuk memesan tiket dan menyimpan riwayat nonton</p>
        </div>

        <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800/90 rounded-3xl p-6 sm:p-8 shadow-2xl">
            
            @if($errors->any())
            <div class="mb-5 p-3.5 bg-red-500/10 border border-red-500/30 rounded-xl text-red-400 text-xs flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                <span>{{ $errors->first() }}</span>
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Nama Lengkap *</label>
                    <div class="relative">
                        <i class="fa-solid fa-user absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="text" name="name" required placeholder="Contoh: Budi Santoso"
                               value="{{ old('name') }}"
                               class="w-full pl-9 pr-4 py-2.5 bg-slate-800/90 border border-slate-700 rounded-xl text-xs sm:text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Email *</label>
                    <div class="relative">
                        <i class="fa-solid fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="email" name="email" required placeholder="nama@example.com"
                               value="{{ old('email') }}"
                               class="w-full pl-9 pr-4 py-2.5 bg-slate-800/90 border border-slate-700 rounded-xl text-xs sm:text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Nomor WhatsApp / HP</label>
                    <div class="relative">
                        <i class="fa-solid fa-phone absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="tel" name="phone" placeholder="081234567890"
                               value="{{ old('phone') }}"
                               class="w-full pl-9 pr-4 py-2.5 bg-slate-800/90 border border-slate-700 rounded-xl text-xs sm:text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Password *</label>
                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="password" name="password" required placeholder="Minimal 6 karakter"
                               class="w-full pl-9 pr-4 py-2.5 bg-slate-800/90 border border-slate-700 rounded-xl text-xs sm:text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Konfirmasi Password *</label>
                    <div class="relative">
                        <i class="fa-solid fa-check-double absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="password" name="password_confirmation" required placeholder="Ulangi password"
                               class="w-full pl-9 pr-4 py-2.5 bg-slate-800/90 border border-slate-700 rounded-xl text-xs sm:text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
                    </div>
                </div>

                <button type="submit" class="w-full py-3 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 font-black text-sm rounded-xl shadow-lg shadow-amber-500/20 transition-all flex items-center justify-center gap-2 mt-2">
                    <i class="fa-solid fa-user-plus text-xs"></i>
                    <span>Daftar Sekarang</span>
                </button>
            </form>

            <div class="mt-6 text-center text-xs text-slate-400">
                Sudah memiliki akun? 
                <a href="{{ route('login') }}" class="text-amber-400 font-bold hover:underline">Masuk di sini</a>
            </div>

        </div>
    </div>
</main>
@endsection
