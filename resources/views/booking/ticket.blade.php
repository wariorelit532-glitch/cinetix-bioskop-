@extends('layouts.app')

@section('title', 'Cek & Cetak E-Ticket Bioskop - CineTix')

@section('content')
<main class="flex-grow max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full">
    
    <!-- Header Form Cek Tiket -->
    <div class="no-print mb-8">
        <div class="text-center max-w-lg mx-auto mb-6">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white flex items-center justify-center gap-2">
                <i class="fa-solid fa-qrcode text-amber-500"></i> Cek E-Ticket Bioskop
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1">
                Masukkan kode booking yang didapatkan saat memesan tiket bioskop.
            </p>
        </div>

        <form method="GET" action="{{ route('booking.check') }}" class="max-w-md mx-auto flex items-center gap-2 bg-slate-900 border border-slate-800 p-2 rounded-2xl shadow-lg">
            <i class="fa-solid fa-ticket text-slate-400 pl-3"></i>
            <input type="text" name="code" value="{{ $code }}" required placeholder="Contoh: BK-CINEMA-9821 atau TIX-..."
                   class="w-full bg-transparent border-none text-white text-xs sm:text-sm focus:outline-none uppercase font-mono tracking-wider">
            <button type="submit" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs rounded-xl shadow-md transition-all">
                Cari Tiket
            </button>
        </form>

        @if ($error)
        <div class="max-w-md mx-auto mt-4 p-3 bg-red-500/10 border border-red-500/30 text-red-400 text-xs rounded-xl text-center">
            <i class="fa-solid fa-triangle-exclamation mr-1"></i> {{ $error }}
        </div>
        @endif
    </div>

    <!-- Riwayat Tiket User Jika Belum Memilih Kode Tertentu -->
    @if (!$booking && $userBookings->isNotEmpty())
    <div class="no-print mb-10 bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl">
        <h3 class="text-base font-bold text-white mb-4 flex items-center gap-2">
            <i class="fa-solid fa-clock-rotate-left text-amber-400"></i>
            <span>Riwayat Pemesanan Anda</span>
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach ($userBookings as $ub)
            <a href="{{ route('booking.check') }}?code={{ urlencode($ub->booking_code) }}" class="p-4 bg-slate-800/40 hover:bg-slate-800 border border-slate-700/60 hover:border-amber-500/50 rounded-2xl transition-all flex items-center gap-4">
                <img src="{{ $ub->showtime->movie->poster_url }}" alt="poster" class="w-12 h-16 object-cover rounded-xl shadow-sm border border-slate-700">
                <div class="flex-grow">
                    <span class="text-xs font-mono font-bold text-amber-400 block">{{ $ub->booking_code }}</span>
                    <h4 class="font-bold text-white text-sm line-clamp-1">{{ $ub->showtime->movie->title }}</h4>
                    <p class="text-[11px] text-slate-400">{{ $ub->showtime->cinema->name }} &bull; {{ date('d M Y', strtotime($ub->showtime->show_date)) }}</p>
                </div>
                <div class="text-right">
                    <span class="text-xs font-bold text-emerald-400 block">{{ $ub->total_seats }} Tiket</span>
                    <span class="text-[10px] text-slate-500">Lihat &rarr;</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Tampilan E-Ticket Jika Ditemukan -->
    @if ($booking)
    <div class="ticket-container bg-slate-900 border border-slate-700/80 rounded-3xl overflow-hidden shadow-2xl relative max-w-2xl mx-auto">
        
        <div class="bg-gradient-to-r from-amber-500 via-amber-600 to-amber-700 p-6 text-slate-950 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-slate-950 text-amber-400 flex items-center justify-center font-bold text-xl shadow-md">
                    <i class="fa-solid fa-film"></i>
                </div>
                <div>
                    <h2 class="text-xl font-black tracking-tight leading-none text-slate-950">E-TICKET BIOSKOP</h2>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-slate-900/80">CineTix Official Pass</span>
                </div>
            </div>
            <div class="text-right">
                <span class="text-[10px] uppercase font-bold tracking-wider text-slate-900 block">Status</span>
                <span class="px-3 py-1 bg-slate-950 text-emerald-400 font-extrabold text-xs rounded-full inline-block shadow">
                    <i class="fa-solid fa-circle-check text-[10px] mr-1"></i> LUNAS (PAID)
                </span>
            </div>
        </div>

        <div class="p-6 sm:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row gap-6 items-start">
                <img src="{{ $booking->showtime->movie->poster_url }}" alt="poster" class="w-24 sm:w-28 rounded-xl object-cover shadow-lg border border-slate-700">
                <div class="space-y-2 flex-grow">
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] bg-slate-800 border border-slate-700 text-slate-300 font-bold px-2 py-0.5 rounded">
                            {{ $booking->showtime->movie->age_rating }}
                        </span>
                        <span class="text-xs text-amber-400 font-semibold">{{ $booking->showtime->movie->genre }}</span>
                        <span class="text-xs text-slate-400">&bull; {{ $booking->showtime->movie->duration }} Menit</span>
                    </div>

                    <h3 class="text-xl sm:text-2xl font-black text-white">{{ $booking->showtime->movie->title }}</h3>
                    
                    <div class="text-xs text-slate-300 space-y-0.5 pt-1">
                        <p class="font-bold text-amber-300"><i class="fa-solid fa-location-dot mr-1"></i> {{ $booking->showtime->cinema->name }} ({{ $booking->showtime->cinema->city }})</p>
                        <p class="text-slate-400">{{ $booking->showtime->cinema->address }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-4 bg-slate-950/60 rounded-2xl border border-slate-800 text-xs">
                <div>
                    <span class="text-[10px] text-slate-400 uppercase font-semibold block">Tanggal</span>
                    <span class="font-bold text-white text-sm">{{ date('d M Y', strtotime($booking->showtime->show_date)) }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 uppercase font-semibold block">Jam Tayang</span>
                    <span class="font-bold text-amber-400 text-sm">{{ substr($booking->showtime->show_time, 0, 5) }} WIB</span>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 uppercase font-semibold block">Studio</span>
                    <span class="font-bold text-white text-sm">{{ $booking->showtime->studio_name }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 uppercase font-semibold block">Kursi ({{ $booking->seats->count() }})</span>
                    <span class="font-black text-emerald-400 text-sm">{{ $booking->seats->pluck('seat_number')->implode(', ') }}</span>
                </div>
            </div>

            <div class="pt-6 border-t border-dashed border-slate-700 flex flex-col sm:flex-row items-center justify-between gap-6">
                <div class="space-y-1 text-xs text-slate-300 w-full sm:w-auto text-left">
                    <p><span class="text-slate-400">Kode Booking:</span> <b class="text-amber-400 font-mono text-sm uppercase">{{ $booking->booking_code }}</b></p>
                    <p><span class="text-slate-400">Nama Pemesan:</span> <b class="text-white">{{ $booking->customer_name }}</b></p>
                    <p><span class="text-slate-400">Email:</span> {{ $booking->customer_email }}</p>
                    <p><span class="text-slate-400">Total Pembayaran:</span> <b class="text-amber-400 text-sm font-extrabold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</b></p>
                    <p class="text-[10px] text-slate-400">Waktu Transaksi: {{ date('d/m/Y H:i', strtotime($booking->created_at)) }} WIB</p>
                </div>

                <div class="flex flex-col items-center bg-white p-3 rounded-2xl shadow-lg">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&data={{ urlencode($booking->booking_code) }}" 
                         alt="QR Code" class="w-24 h-24">
                    <span class="text-[9px] font-mono text-slate-900 font-bold mt-1 tracking-wider">{{ $booking->booking_code }}</span>
                </div>
            </div>
        </div>

        <div class="no-print bg-slate-950 p-4 border-t border-slate-800 flex flex-wrap items-center justify-between gap-4">
            <span class="text-xs text-slate-400">Tunjukkan e-ticket ini kepada petugas bioskop saat masuk studio.</span>
            <div class="flex items-center gap-3">
                <button onclick="window.print()" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs rounded-xl flex items-center gap-2 border border-slate-700 transition-all">
                    <i class="fa-solid fa-print"></i> Cetak / Simpan PDF
                </button>
                <a href="{{ route('home') }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs rounded-xl transition-all">
                    Pesan Tiket Lain
                </a>
            </div>
        </div>
    </div>
    @endif

</main>
@endsection
