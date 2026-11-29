@extends('layouts.app')

@section('title', 'Masuk Akun - CineTix')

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
                <i class="fa-solid fa-film"></i>
            </div>
            <h1 class="text-2xl font-black text-white">Masuk ke CineTix</h1>
            <p class="text-xs text-slate-400 mt-1">Masuk untuk memesan tiket atau mengelola film bioskop</p>
        </div>

        <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800/90 rounded-3xl p-6 sm:p-8 shadow-2xl relative">
            
            @if(session('success'))
            <div class="mb-5 p-3.5 bg-emerald-500/10 border border-emerald-500/30 rounded-xl text-emerald-400 text-xs flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-sm"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if(session('error'))
            <div class="mb-5 p-3.5 bg-red-500/10 border border-red-500/30 rounded-xl text-red-400 text-xs flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            @if($errors->any())
            <div class="mb-5 p-3.5 bg-red-500/10 border border-red-500/30 rounded-xl text-red-400 text-xs flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                <span>{{ $errors->first() }}</span>
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                @if($returnUrl)
                <input type="hidden" name="return" value="{{ $returnUrl }}">
                @endif

                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Email</label>
                    <div class="relative">
                        <i class="fa-solid fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="email" name="email" required placeholder="nama@example.com"
                               value="{{ old('email') }}"
                               class="w-full pl-9 pr-4 py-2.5 bg-slate-800/90 border border-slate-700 rounded-xl text-xs sm:text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Password</label>
                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="password" name="password" required placeholder="••••••••"
                               class="w-full pl-9 pr-4 py-2.5 bg-slate-800/90 border border-slate-700 rounded-xl text-xs sm:text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 text-slate-400 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded text-amber-500 focus:ring-0 bg-slate-800 border-slate-700">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-3 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 font-black text-sm rounded-xl shadow-lg shadow-amber-500/20 transition-all flex items-center justify-center gap-2 mt-2">
                    <i class="fa-solid fa-right-to-bracket text-xs"></i>
                    <span>Masuk Sekarang</span>
                </button>
            </form>

            <div class="mt-6 text-center text-xs text-slate-400">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-amber-400 font-bold hover:underline">Daftar Akun Baru</a>
            </div>

            <!-- Demo Account Quick Buttons -->
            <div class="mt-6 pt-5 border-t border-slate-800/80">
                <span class="text-[10px] uppercase font-bold tracking-wider text-slate-500 block mb-2 text-center">
                    Akun Uji Coba Cepat (Klik untuk Mengisi):
                </span>
                <div class="grid grid-cols-2 gap-2 text-[11px]">
                    <button type="button" onclick="fillDemo('admin@cinetix.com', 'admin123')"
                            class="p-2 bg-slate-800/80 hover:bg-slate-800 border border-slate-700 rounded-lg text-left text-slate-300 transition-colors">
                        <b class="text-amber-400 block font-semibold"><i class="fa-solid fa-shield mr-1"></i> Admin</b>
                        <span class="text-[10px] text-slate-500">admin@cinetix.com</span>
                    </button>
                    <button type="button" onclick="fillDemo('user@example.com', 'user123')"
                            class="p-2 bg-slate-800/80 hover:bg-slate-800 border border-slate-700 rounded-lg text-left text-slate-300 transition-colors">
                        <b class="text-emerald-400 block font-semibold"><i class="fa-solid fa-user mr-1"></i> User</b>
                        <span class="text-[10px] text-slate-500">user@example.com</span>
                    </button>
                </div>
            </div>

        </div>
    </div>
</main>

@push('scripts')
<script>
function fillDemo(email, pass) {
    document.querySelector('input[name="email"]').value = email;
    document.querySelector('input[name="password"]').value = pass;
}
</script>
@endpush
@endsection
