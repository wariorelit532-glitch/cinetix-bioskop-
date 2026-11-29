<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CineTix - Pemesanan Tiket Bioskop Online')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cinema: {
                            50: '#fffbeb',
                            100: '#fef3c7',
                            500: '#f59e0b',
                            600: '#d97706',
                            900: '#78350f',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Font Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #0b0f19;
            color: #f3f4f6;
            overflow-x: hidden;
        }

        /* Cinema Screen Effect */
        .cinema-screen {
            height: 18px;
            background: linear-gradient(to bottom, #38bdf8, transparent);
            border-top: 4px solid #38bdf8;
            border-radius: 50% 50% 0 0 / 100% 100% 0 0;
            box-shadow: 0 15px 35px rgba(56, 189, 248, 0.45);
            transform: perspective(300px) rotateX(-20deg);
        }

        /* Seat Styles */
        .seat {
            width: 36px;
            height: 34px;
            border-radius: 8px 8px 4px 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            user-select: none;
        }

        .seat.available {
            background-color: #1e293b;
            color: #94a3b8;
            border: 1px solid #334155;
        }

        .seat.available:hover {
            background-color: #3b82f6;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        .seat.selected {
            background-color: #10b981 !important;
            color: #ffffff !important;
            border-color: #059669 !important;
            box-shadow: 0 0 15px rgba(16, 185, 129, 0.6);
            transform: scale(1.08);
        }

        .seat.booked {
            background-color: #475569 !important;
            color: #1e293b !important;
            border-color: #334155 !important;
            cursor: not-allowed;
            opacity: 0.55;
            text-decoration: line-through;
        }

        /* Ticket Cutout Effect */
        .ticket-container {
            background: #1e293b;
            position: relative;
            border: 1px solid #334155;
        }

        .ticket-container::before,
        .ticket-container::after {
            content: '';
            position: absolute;
            top: 65%;
            width: 24px;
            height: 24px;
            background-color: #0b0f19;
            border-radius: 50%;
            border: 1px solid #334155;
            z-index: 10;
        }

        .ticket-container::before {
            left: -13px;
        }

        .ticket-container::after {
            right: -13px;
        }

        @media print {
            body { background: #ffffff !important; color: #000000 !important; }
            .no-print { display: none !important; }
            .ticket-container { background: #ffffff !important; color: #000000 !important; border: 2px dashed #000 !important; box-shadow: none !important; }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col justify-between">

    <!-- Navbar -->
    <header class="sticky top-0 z-40 bg-slate-900/90 backdrop-blur-md border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-amber-500 to-amber-300 flex items-center justify-center text-slate-950 shadow-lg shadow-amber-500/20 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-film text-xl"></i>
                </div>
                <div>
                    <span class="text-2xl font-extrabold tracking-tight bg-gradient-to-r from-amber-400 via-amber-200 to-white bg-clip-text text-transparent">CineTix</span>
                    <span class="block text-[10px] uppercase tracking-widest text-amber-500/80 font-bold -mt-1">Laravel Cinema</span>
                </div>
            </a>

            <!-- Navigation Links (Hanya tampil jika pengguna sudah login) -->
            @auth
            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-300">
                <a href="{{ route('home') }}#beranda" class="hover:text-amber-400 transition-colors">Beranda</a>
                <a href="{{ route('home') }}#populer" class="hover:text-amber-400 transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-fire text-amber-500 text-xs"></i>
                    Film Populer
                </a>
                <a href="{{ route('home') }}#katalog" class="hover:text-amber-400 transition-colors">Jelajah & Cek Film</a>
                <a href="{{ route('booking.check') }}" class="hover:text-amber-400 transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-ticket text-amber-500 text-xs"></i>
                    Cek Tiket
                </a>
            </nav>
            @endauth

            <!-- User Auth & Action Buttons -->
            <div class="flex items-center gap-3">
                @auth
                    @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 text-xs font-bold rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-400 hover:bg-amber-500 hover:text-slate-950 transition-all flex items-center gap-1.5">
                        <i class="fa-solid fa-gauge-high"></i>
                        <span>Panel Admin</span>
                    </a>
                    @endif

                    <div class="flex items-center gap-2 pl-2 border-l border-slate-800 text-xs">
                        <div class="hidden sm:block text-right">
                            <span class="font-bold text-white block max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                            <span class="text-[10px] text-slate-400 capitalize">{{ Auth::user()->role }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="p-2 bg-slate-800 hover:bg-red-500 hover:text-white text-slate-400 rounded-xl transition-all" title="Logout">
                                <i class="fa-solid fa-right-from-bracket"></i>
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-2 text-xs font-bold rounded-xl text-slate-300 hover:text-white hover:bg-slate-800 transition-all">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 text-xs font-bold rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 transition-all shadow-md shadow-amber-500/15">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    @yield('content')

    <!-- Footer Bioskop Profesional -->
    <footer class="bg-slate-900 border-t border-slate-800 text-slate-400 text-sm mt-20 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8">
                
                <!-- Col 1: Brand & Profil -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-amber-500 to-amber-300 flex items-center justify-center text-slate-950 font-bold shadow-lg shadow-amber-500/20">
                            <i class="fa-solid fa-film text-lg"></i>
                        </div>
                        <div>
                            <span class="text-xl font-extrabold text-white tracking-tight">CineTix Cinema</span>
                            <span class="block text-[10px] uppercase tracking-widest text-amber-400 font-bold -mt-0.5">Official Cinema Network</span>
                        </div>
                    </div>
                    
                    <p class="text-slate-400 text-xs sm:text-sm leading-relaxed max-w-sm">
                        Platform pemesanan tiket bioskop online terpercaya di Indonesia. Dapatkan kemudahan menonton film blockbuster favorit dengan pemilihan kursi secara instan dan tanpa antre.
                    </p>

                    <!-- Social Media Links -->
                    <div class="flex items-center gap-3 pt-2">
                        <a href="#" class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-amber-500 hover:text-slate-950 text-slate-400 flex items-center justify-center transition-all text-xs" title="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-red-600 hover:text-white text-slate-400 flex items-center justify-center transition-all text-xs" title="YouTube">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-slate-700 hover:text-white text-slate-400 flex items-center justify-center transition-all text-xs" title="TikTok">
                            <i class="fa-brands fa-tiktok"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-sky-500 hover:text-white text-slate-400 flex items-center justify-center transition-all text-xs" title="X (Twitter)">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-blue-600 hover:text-white text-slate-400 flex items-center justify-center transition-all text-xs" title="Facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                    </div>
                </div>

                <!-- Col 2: Film & Bioskop -->
                <div>
                    <h4 class="text-white font-bold mb-4 uppercase text-xs tracking-wider">Film & Jadwal</h4>
                    <ul class="space-y-2.5 text-xs sm:text-sm">
                        <li><a href="{{ route('home') }}#beranda" class="hover:text-amber-400 transition-colors">Sedang Tayang</a></li>
                        <li><a href="{{ route('home') }}#populer" class="hover:text-amber-400 transition-colors">Film Populer</a></li>
                        <li><a href="{{ route('home') }}#katalog" class="hover:text-amber-400 transition-colors">Semua Kategori Film</a></li>
                        <li><a href="{{ route('home') }}" class="hover:text-amber-400 transition-colors">Jadwal IMAX & Premiere</a></li>
                    </ul>
                </div>

                <!-- Col 3: Layanan & Bantuan -->
                <div>
                    <h4 class="text-white font-bold mb-4 uppercase text-xs tracking-wider">Bantuan & Tiket</h4>
                    <ul class="space-y-2.5 text-xs sm:text-sm">
                        <li><a href="{{ route('booking.check') }}" class="hover:text-amber-400 transition-colors">Cek Status E-Ticket</a></li>
                        <li><a href="#" class="hover:text-amber-400 transition-colors">Panduan Pemesanan Kursi</a></li>
                        <li><a href="#" class="hover:text-amber-400 transition-colors">Ketentuan & Kebijakan</a></li>
                        <li><a href="#" class="hover:text-amber-400 transition-colors">Pusat Bantuan / FAQ</a></li>
                    </ul>
                </div>

                <!-- Col 4: Metode Pembayaran -->
                <div>
                    <h4 class="text-white font-bold mb-4 uppercase text-xs tracking-wider">Pembayaran Resmi</h4>
                    <p class="text-slate-400 text-xs mb-3">Mendukung pembayaran digital aman & otomatis:</p>
                    <div class="grid grid-cols-2 gap-2 text-[11px] font-semibold text-slate-300">
                        <span class="px-2.5 py-1.5 bg-slate-800 rounded-lg border border-slate-700/80 flex items-center gap-1.5">
                            <i class="fa-solid fa-qrcode text-amber-400 text-xs"></i> QRIS
                        </span>
                        <span class="px-2.5 py-1.5 bg-slate-800 rounded-lg border border-slate-700/80 flex items-center gap-1.5">
                            <i class="fa-solid fa-building-columns text-blue-400 text-xs"></i> Bank VA
                        </span>
                        <span class="px-2.5 py-1.5 bg-slate-800 rounded-lg border border-slate-700/80 flex items-center gap-1.5">
                            <i class="fa-solid fa-wallet text-emerald-400 text-xs"></i> E-Wallet
                        </span>
                        <span class="px-2.5 py-1.5 bg-slate-800 rounded-lg border border-slate-700/80 flex items-center gap-1.5">
                            <i class="fa-regular fa-credit-card text-purple-400 text-xs"></i> Kartu Debit
                        </span>
                    </div>
                </div>

            </div>

            <!-- Bottom Copyright Bar -->
            <div class="border-t border-slate-800 mt-12 pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} CineTix Cinema Indonesia. Seluruh Hak Cipta Dilindungi.</p>
                <div class="flex items-center gap-6 mt-3 sm:mt-0 text-[11px]">
                    <a href="#" class="hover:text-slate-400 transition-colors">Privasi</a>
                    <a href="#" class="hover:text-slate-400 transition-colors">Syarat & Ketentuan</a>
                    <a href="#" class="hover:text-slate-400 transition-colors">Hubungi Kami</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Trailer Modal Component -->
    <div id="trailerModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/85 backdrop-blur-md p-4 transition-all">
        <div class="relative w-full max-w-4xl bg-slate-900 border border-slate-700 rounded-2xl overflow-hidden shadow-2xl">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800 bg-slate-900/60">
                <div class="flex items-center gap-2">
                    <i class="fa-brands fa-youtube text-red-500 text-lg"></i>
                    <h3 id="trailerTitle" class="text-base font-bold text-white truncate max-w-md">Trailer Film</h3>
                </div>
                <button onclick="closeTrailer()" class="w-8 h-8 rounded-lg bg-slate-800 text-slate-400 hover:text-white hover:bg-slate-700 flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="relative w-full aspect-video bg-black">
                <iframe id="trailerIframe" class="w-full h-full" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        </div>
    </div>

    <!-- Global Helpers -->
    <script>
        function openTrailer(title, trailerUrl) {
            const modal = document.getElementById('trailerModal');
            const iframe = document.getElementById('trailerIframe');
            const titleEl = document.getElementById('trailerTitle');

            if (!modal || !iframe) return;

            titleEl.textContent = 'Trailer: ' + title;

            let embedUrl = trailerUrl;
            if (embedUrl.includes('youtube.com') || embedUrl.includes('youtu.be')) {
                embedUrl += (embedUrl.includes('?') ? '&' : '?') + 'autoplay=1';
            }

            iframe.src = embedUrl;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeTrailer() {
            const modal = document.getElementById('trailerModal');
            const iframe = document.getElementById('trailerIframe');

            if (!modal || !iframe) return;

            iframe.src = '';
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto';
        }

        function formatRupiah(amount) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(amount);
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeTrailer();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
