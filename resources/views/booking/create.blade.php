@extends('layouts.app')

@section('title', 'Pesan Kursi - ' . ($movie ? $movie->title : 'Film') . ' - CineTix')

@section('content')
<main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <a href="{{ route('home') }}" class="text-xs text-amber-400 hover:underline flex items-center gap-1 mb-2">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Katalog Film
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white flex items-center gap-2">
                Pesan Tiket & Pilih Kursi
            </h1>
        </div>

        @if ($movie)
        <div class="flex items-center gap-3 bg-slate-900 border border-slate-800 p-3 rounded-xl">
            <img src="{{ $movie->poster_url }}" alt="poster" class="w-12 h-16 object-cover rounded-lg">
            <div>
                <h3 class="text-sm font-bold text-white line-clamp-1">{{ $movie->title }}</h3>
                <span class="text-xs text-amber-400 font-semibold block">{{ $movie->genre }}</span>
                <span class="text-[11px] text-slate-400">{{ $movie->duration }} Menit &bull; {{ $movie->age_rating }}</span>
            </div>
            <button onclick="openTrailer('{{ addslashes($movie->title) }}', '{{ $movie->trailer_url }}')" 
                    class="ml-2 px-3 py-1.5 bg-red-600/20 hover:bg-red-600 border border-red-500/40 text-red-400 hover:text-white rounded-lg text-xs font-bold transition-all">
                <i class="fa-solid fa-play text-[10px]"></i> Trailer
            </button>
        </div>
        @endif
    </div>

    <!-- Step 1: Pilih Bioskop & Jadwal Tayang -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 mb-8 shadow-xl">
        <h2 class="text-sm font-bold uppercase tracking-wider text-amber-400 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-clock"></i> 1. Pilih Bioskop & Waktu Tayang
        </h2>

        @if ($showtimes->isEmpty())
            <div class="p-6 bg-slate-800/50 rounded-xl text-center text-slate-400 text-sm">
                Belum ada jadwal tayang aktif untuk film ini. Silakan pilih film lainnya.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4" id="showtimeSelector">
                @foreach ($showtimes as $st)
                <div class="showtime-card cursor-pointer p-4 rounded-xl border transition-all {{ ($st->id == $selectedShowtimeId) ? 'border-amber-500 bg-amber-500/10 ring-1 ring-amber-500' : 'border-slate-800 bg-slate-800/40 hover:border-slate-700' }}"
                     onclick="selectShowtime({{ $st->id }}, {{ $st->price }}, '{{ addslashes($st->cinema->name) }}', '{{ substr($st->show_time, 0, 5) }}', '{{ $st->show_date }}', '{{ addslashes($st->studio_name) }}', this)">
                    <div class="flex items-start justify-between">
                        <div>
                            <h4 class="font-bold text-white text-sm">{{ $st->cinema->name }}</h4>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $st->cinema->city }} &bull; {{ $st->studio_name }}</p>
                        </div>
                        <span class="text-xs font-extrabold text-amber-400">Rp {{ number_format($st->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="mt-3 flex items-center gap-2">
                        <span class="px-2.5 py-1 bg-slate-800 text-amber-300 font-bold text-xs rounded-lg border border-slate-700 flex items-center gap-1.5">
                            <i class="fa-regular fa-calendar text-[10px]"></i> {{ date('d M Y', strtotime($st->show_date)) }}
                        </span>
                        <span class="px-2.5 py-1 bg-amber-500/20 text-amber-400 font-bold text-xs rounded-lg border border-amber-500/30 flex items-center gap-1.5">
                            <i class="fa-regular fa-clock text-[10px]"></i> {{ substr($st->show_time, 0, 5) }} WIB
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Step 2 & 3: Layout Kursi & Form Pemesanan -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Kolom Kiri: Denah Kursi Bioskop Interaktif -->
        <div class="lg:col-span-8 bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-base font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-couch text-amber-500"></i> 2. Pilih Kursi Bioskop
                    </h2>
                    <p class="text-xs text-slate-400 mt-0.5">Klik kursi yang ingin dipesan. Maksimal 6 kursi per transaksi.</p>
                </div>

                <div id="seatStats" class="text-xs text-slate-300 bg-slate-800 px-3 py-1.5 rounded-lg border border-slate-700">
                    Memuat status kursi...
                </div>
            </div>

            <!-- Layar Bioskop / Screen Effect -->
            <div class="w-full max-w-xl mx-auto my-8">
                <div class="cinema-screen mb-3"></div>
                <p class="text-center text-[10px] uppercase font-bold tracking-[0.3em] text-slate-500">
                    LAYAR BIOSKOP / SCREEN
                </p>
            </div>

            <!-- Kursi Matrix Container -->
            <div id="seatMapContainer" class="flex flex-col items-center gap-2.5 overflow-x-auto py-4">
                <div class="text-slate-500 text-xs py-8 animate-pulse">
                    <i class="fa-solid fa-spinner fa-spin text-lg mb-2 block"></i> Memuat denah kursi bioskop...
                </div>
            </div>

            <!-- Legenda Kursi -->
            <div class="flex items-center justify-center gap-6 mt-8 pt-6 border-t border-slate-800/80 text-xs text-slate-300 flex-wrap">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-md bg-slate-800 border border-slate-700"></div>
                    <span>Tersedia</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-md bg-emerald-500 shadow-sm shadow-emerald-500/50"></div>
                    <span class="text-emerald-400 font-semibold">Pilihan Anda</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-md bg-slate-700 opacity-60 text-center line-through text-[10px] text-slate-900 flex items-center justify-center font-bold">X</div>
                    <span class="text-slate-500">Sudah Terisi</span>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Ringkasan & Form Checkout -->
        <div class="lg:col-span-4 bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl sticky top-28">
            <h2 class="text-base font-bold text-white mb-4 pb-3 border-b border-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-receipt text-amber-500"></i> 3. Ringkasan & Pemesan
            </h2>

            <div class="space-y-3 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-400">Film:</span>
                    <span class="font-bold text-white text-right max-w-[200px] truncate">{{ $movie->title ?? '' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Bioskop:</span>
                    <span id="summaryCinema" class="font-semibold text-slate-200 text-right">-</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Studio & Waktu:</span>
                    <span id="summaryTime" class="font-semibold text-slate-200 text-right">-</span>
                </div>
                <div class="flex justify-between items-center pt-2 border-t border-slate-800">
                    <span class="text-slate-400">Kursi Terpilih:</span>
                    <div id="summarySeatsList" class="flex flex-wrap gap-1 justify-end max-w-[200px]">
                        <span class="text-slate-500 italic">Belum ada kursi</span>
                    </div>
                </div>
                <div class="flex justify-between items-center pt-2 border-t border-slate-800">
                    <span class="text-slate-400">Harga per Tiket:</span>
                    <span id="summaryPricePerSeat" class="font-semibold text-slate-200">Rp 0</span>
                </div>
                <div class="flex justify-between items-center pt-3 border-t border-slate-700/80 text-sm">
                    <span class="font-bold text-white">Total Bayar:</span>
                    <span id="summaryTotalPrice" class="font-black text-amber-400 text-lg">Rp 0</span>
                </div>
            </div>

            <!-- Form Data Pemesan (Otomatis Terisi Jika User Login) -->
            <form id="bookingForm" onsubmit="handleBookingSubmit(event)" class="mt-6 pt-5 border-t border-slate-800 space-y-4">
                @if ($user)
                <div class="p-2.5 bg-amber-500/10 border border-amber-500/20 rounded-xl text-amber-400 text-[11px] flex items-center gap-2">
                    <i class="fa-solid fa-circle-user text-sm"></i>
                    <span>Memesan sebagai <b>{{ $user->name }}</b></span>
                </div>
                @endif

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Nama Lengkap *</label>
                    <input type="text" id="custName" required placeholder="Contoh: Budi Santoso"
                           value="{{ $user->name ?? '' }}"
                           class="w-full px-3.5 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-amber-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Alamat Email *</label>
                    <input type="email" id="custEmail" required placeholder="budi@example.com"
                           value="{{ $user->email ?? '' }}"
                           class="w-full px-3.5 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-amber-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Nomor WhatsApp / HP *</label>
                    <input type="tel" id="custPhone" required placeholder="081234567890"
                           value="{{ $user->phone ?? '' }}"
                           class="w-full px-3.5 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-amber-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Metode Pembayaran</label>
                    <select id="paymentMethod" class="w-full px-3.5 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:border-amber-500">
                        <option value="QRIS">QRIS (GoPay, OVO, Dana, ShopeePay)</option>
                        <option value="BCA Virtual Account">BCA Virtual Account</option>
                        <option value="Mandiri Virtual Account">Mandiri Virtual Account</option>
                        <option value="Kartu Debit / Kredit">Kartu Debit / Kredit</option>
                    </select>
                </div>

                <button type="submit" id="submitBookingBtn" disabled
                        class="w-full py-3.5 mt-2 bg-amber-500 hover:bg-amber-400 disabled:bg-slate-800 disabled:text-slate-600 disabled:cursor-not-allowed text-slate-950 font-extrabold text-sm rounded-xl shadow-lg shadow-amber-500/20 transition-all flex items-center justify-center gap-2">
                    <i class="fa-solid fa-lock text-xs"></i>
                    <span>Bayar & Dapatkan E-Ticket</span>
                </button>
            </form>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
let currentShowtimeId = {{ $selectedShowtimeId ?: 0 }};
let currentPricePerSeat = 0;
let selectedSeats = [];
const maxSeatsAllowed = 6;

document.addEventListener('DOMContentLoaded', () => {
    const firstCard = document.querySelector('.showtime-card');
    if (firstCard) {
        firstCard.click();
    }
});

function selectShowtime(id, price, cinemaName, time, date, studio, element) {
    currentShowtimeId = id;
    currentPricePerSeat = price;
    selectedSeats = [];

    document.querySelectorAll('.showtime-card').forEach(el => {
        el.classList.remove('border-amber-500', 'bg-amber-500/10', 'ring-1', 'ring-amber-500');
        el.classList.add('border-slate-800', 'bg-slate-800/40');
    });
    if (element) {
        element.classList.add('border-amber-500', 'bg-amber-500/10', 'ring-1', 'ring-amber-500');
        element.classList.remove('border-slate-800', 'bg-slate-800/40');
    }

    document.getElementById('summaryCinema').textContent = cinemaName;
    document.getElementById('summaryTime').textContent = studio + ' (' + time + ' WIB)';
    document.getElementById('summaryPricePerSeat').textContent = formatRupiah(price);

    updateSummaryUI();
    loadSeatLayout(id);
}

async function loadSeatLayout(showtimeId) {
    const container = document.getElementById('seatMapContainer');
    const stats = document.getElementById('seatStats');
    
    container.innerHTML = `
        <div class="text-slate-400 text-xs py-8 text-center animate-pulse">
            <i class="fa-solid fa-spinner fa-spin text-xl mb-2 block text-amber-500"></i>
            Mengambil data kursi...
        </div>
    `;

    try {
        const response = await fetch(`{{ route('booking.seats', [], false) }}?showtime_id=${showtimeId}`);
        const result = await response.json();

        if (result.status !== 'success') {
            container.innerHTML = `<div class="text-red-400 text-xs py-6">${result.message}</div>`;
            return;
        }

        const data = result.data;
        stats.innerHTML = `<span class="text-emerald-400 font-bold">${data.available_count}</span> kursi tersedia dari ${data.total_seats}`;

        renderSeatGrid(data.layout);
    } catch (err) {
        container.innerHTML = `<div class="text-red-400 text-xs py-6">Gagal memuat denah kursi: ${err.message}</div>`;
    }
}

function renderSeatGrid(layout) {
    const container = document.getElementById('seatMapContainer');
    container.innerHTML = '';

    layout.forEach(rowGroup => {
        const rowDiv = document.createElement('div');
        rowDiv.className = 'flex items-center gap-2';

        const rowLabel = document.createElement('div');
        rowLabel.className = 'w-6 text-center text-xs font-bold text-amber-400/80';
        rowLabel.textContent = rowGroup.row_label;
        rowDiv.appendChild(rowLabel);

        const seatsContainer = document.createElement('div');
        seatsContainer.className = 'flex items-center gap-1.5 sm:gap-2';

        rowGroup.seats.forEach((seat, idx) => {
            if (idx === 5) {
                const aisle = document.createElement('div');
                aisle.className = 'w-4 sm:w-6';
                seatsContainer.appendChild(aisle);
            }

            const seatBtn = document.createElement('div');
            seatBtn.className = `seat ${seat.status}`;
            seatBtn.textContent = seat.code;
            seatBtn.setAttribute('data-seat', seat.code);

            if (seat.status === 'available') {
                seatBtn.onclick = () => toggleSeatSelection(seat.code, seatBtn);
            }

            seatsContainer.appendChild(seatBtn);
        });

        rowDiv.appendChild(seatsContainer);
        container.appendChild(rowDiv);
    });
}

function toggleSeatSelection(seatCode, seatElement) {
    const index = selectedSeats.indexOf(seatCode);

    if (index > -1) {
        selectedSeats.splice(index, 1);
        seatElement.classList.remove('selected');
        seatElement.classList.add('available');
    } else {
        if (selectedSeats.length >= maxSeatsAllowed) {
            Swal.fire({
                icon: 'warning',
                title: 'Batas Maksimal',
                text: `Maksimal hanya dapat memilih ${maxSeatsAllowed} kursi per transaksi.`,
                background: '#1e293b',
                color: '#f8fafc',
                confirmButtonColor: '#f59e0b'
            });
            return;
        }

        selectedSeats.push(seatCode);
        seatElement.classList.remove('available');
        seatElement.classList.add('selected');
    }

    updateSummaryUI();
}

function updateSummaryUI() {
    const listContainer = document.getElementById('summarySeatsList');
    const totalEl = document.getElementById('summaryTotalPrice');
    const submitBtn = document.getElementById('submitBookingBtn');

    if (selectedSeats.length === 0) {
        listContainer.innerHTML = '<span class="text-slate-500 italic">Belum ada kursi</span>';
        totalEl.textContent = 'Rp 0';
        submitBtn.disabled = true;
    } else {
        listContainer.innerHTML = '';
        selectedSeats.sort().forEach(code => {
            const badge = document.createElement('span');
            badge.className = 'px-2 py-0.5 bg-emerald-500/20 text-emerald-400 font-bold rounded border border-emerald-500/30 text-[11px]';
            badge.textContent = code;
            listContainer.appendChild(badge);
        });

        const total = selectedSeats.length * currentPricePerSeat;
        totalEl.textContent = formatRupiah(total);
        submitBtn.disabled = false;
    }
}

async function handleBookingSubmit(e) {
    e.preventDefault();

    if (selectedSeats.length === 0) {
        Swal.fire('Pilih Kursi', 'Silakan pilih minimal 1 kursi bioskop.', 'warning');
        return;
    }

    const name = document.getElementById('custName').value.trim();
    const email = document.getElementById('custEmail').value.trim();
    const phone = document.getElementById('custPhone').value.trim();
    const payment = document.getElementById('paymentMethod').value;
    const submitBtn = document.getElementById('submitBookingBtn');

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memproses Pesanan...';

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    try {
        const response = await fetch("{{ route('booking.store', [], false) }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                showtime_id: currentShowtimeId,
                customer_name: name,
                customer_email: email,
                customer_phone: phone,
                seats: selectedSeats,
                payment_method: payment
            })
        });

        const result = await response.json();

        if (response.ok && result.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Pemesanan Berhasil!',
                html: `
                    <p class="text-xs text-slate-300 mb-2">Tiket bioskop Anda siap digunakan.</p>
                    <div class="bg-slate-800 p-3 rounded-lg text-left text-xs font-mono mb-2">
                        <div>Kode Booking: <b class="text-amber-400">${result.data.booking_code}</b></div>
                        <div>Kursi: <b class="text-emerald-400">${result.data.seats.join(', ')}</b></div>
                        <div>Total: <b>${formatRupiah(result.data.total_price)}</b></div>
                    </div>
                `,
                background: '#1e293b',
                color: '#f8fafc',
                confirmButtonText: 'Lihat E-Ticket',
                confirmButtonColor: '#f59e0b',
                allowOutsideClick: false
            }).then(() => {
                window.location.href = `{{ route('booking.check') }}?code=${result.data.booking_code}`;
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal Memesan',
                text: result.message || 'Terjadi kesalahan saat memproses pesanan.',
                background: '#1e293b',
                color: '#f8fafc',
                confirmButtonColor: '#ef4444'
            });
            loadSeatLayout(currentShowtimeId);
        }
    } catch (err) {
        Swal.fire('Error', 'Terjadi gangguan jaringan: ' + err.message, 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fa-solid fa-lock text-xs"></i> <span>Bayar & Dapatkan E-Ticket</span>';
    }
}
</script>
@endpush
