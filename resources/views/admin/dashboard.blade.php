<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - CineTix Laravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #0b0f19; color: #f3f4f6; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col">

    <!-- Admin Navbar -->
    <header class="bg-slate-900 border-b border-slate-800 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-500 text-slate-950 flex items-center justify-center font-bold text-lg shadow-md shadow-amber-500/20">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </div>
                    <div>
                        <span class="text-xl font-extrabold text-white">CineTix <span class="text-amber-400">Laravel Admin</span></span>
                        <span class="block text-[10px] uppercase tracking-wider text-slate-400 font-bold -mt-1">Panel Pengelola Bioskop</span>
                    </div>
                </a>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" target="_blank" class="hidden sm:flex items-center gap-2 px-3.5 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs rounded-xl border border-slate-700 transition-colors">
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    <span>Buka Website</span>
                </a>

                <div class="flex items-center gap-3 pl-3 border-l border-slate-800 text-xs">
                    <div class="text-right hidden sm:block">
                        <span class="font-bold text-white block">{{ Auth::user()->name }}</span>
                        <span class="text-[10px] text-amber-400 font-semibold uppercase">Administrator</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="p-2.5 bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white rounded-xl border border-red-500/20 transition-all" title="Logout">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full">
        
        <!-- Welcome Banner & Tambah Film CTA -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 bg-gradient-to-r from-slate-900 to-slate-900/60 p-6 rounded-3xl border border-slate-800 shadow-xl">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Kelola Katalog Film</h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-1">Tambah film baru, atur status tayang, dan pantau penjualan tiket bioskop.</p>
            </div>
            <div>
                <a href="{{ route('admin.movies.create') }}" class="inline-flex items-center gap-2 px-6 py-3.5 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 font-black text-sm rounded-xl shadow-lg shadow-amber-500/20 transition-all hover:scale-105 active:scale-95">
                    <i class="fa-solid fa-plus text-xs"></i>
                    <span>Tambah Film Baru</span>
                </a>
            </div>
        </div>

        @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/30 rounded-2xl text-emerald-400 text-xs flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-base"></i>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        <!-- 4 Stat Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
            <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl flex items-center justify-between">
                <div>
                    <span class="text-xs text-slate-400 font-semibold block mb-1">Total Film</span>
                    <span class="text-2xl font-black text-white">{{ number_format($totalMovies) }}</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-film"></i>
                </div>
            </div>

            <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl flex items-center justify-between">
                <div>
                    <span class="text-xs text-slate-400 font-semibold block mb-1">Jadwal Tayang</span>
                    <span class="text-2xl font-black text-white">{{ number_format($totalShowtimes) }}</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-500/10 border border-blue-500/20 text-blue-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
            </div>

            <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl flex items-center justify-between">
                <div>
                    <span class="text-xs text-slate-400 font-semibold block mb-1">Tiket Terjual</span>
                    <span class="text-2xl font-black text-white">{{ number_format($totalBookings) }}</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-ticket"></i>
                </div>
            </div>

            <div class="bg-slate-900 border border-slate-800 p-5 rounded-2xl flex items-center justify-between">
                <div>
                    <span class="text-xs text-slate-400 font-semibold block mb-1">Total Pendapatan</span>
                    <span class="text-lg font-black text-amber-400">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-purple-500/10 border border-purple-500/20 text-purple-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-rupiah-sign"></i>
                </div>
            </div>
        </div>

        <!-- Tabel Daftar Film -->
        <div class="bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-xl">
            <div class="p-6 border-b border-slate-800 flex items-center justify-between">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-table-list text-amber-400"></i>
                    <span>Daftar Film Bioskop</span>
                </h3>
                <span class="text-xs text-slate-400 bg-slate-800 px-3 py-1 rounded-lg">
                    Total: {{ $movies->count() }} Judul
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-950/70 border-b border-slate-800 text-slate-400 uppercase font-semibold tracking-wider">
                        <tr>
                            <th class="py-4 px-6">Film</th>
                            <th class="py-4 px-6">Genre & Durasi</th>
                            <th class="py-4 px-6">Rating & Usia</th>
                            <th class="py-4 px-6">Harga Tiket</th>
                            <th class="py-4 px-6">Status</th>
                            <th class="py-4 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @foreach ($movies as $m)
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $m->poster_url }}" alt="poster" class="w-10 h-14 object-cover rounded-lg shadow-sm border border-slate-700 flex-shrink-0">
                                    <div>
                                        <span class="font-bold text-white text-sm block line-clamp-1">{{ $m->title }}</span>
                                        <span class="text-[10px] text-slate-400">Rilis: {{ date('d M Y', strtotime($m->release_date)) }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-medium text-slate-300 block">{{ $m->genre }}</span>
                                <span class="text-[11px] text-slate-500">{{ $m->duration }} Menit</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-1.5">
                                    <span class="px-2 py-0.5 bg-amber-500/10 text-amber-400 font-bold rounded border border-amber-500/20 text-[11px]">
                                        ★ {{ number_format($m->rating, 1) }}
                                    </span>
                                    <span class="px-2 py-0.5 bg-slate-800 text-slate-300 font-semibold rounded border border-slate-700 text-[11px]">
                                        {{ $m->age_rating }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-bold text-amber-400 text-xs">Rp {{ number_format($m->price, 0, ',', '.') }}</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex flex-col gap-1">
                                    @if ($m->is_popular)
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-amber-400">
                                        <i class="fa-solid fa-fire text-[9px]"></i> Populer
                                    </span>
                                    @endif
                                    @if ($m->is_showing)
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-400">
                                        <i class="fa-solid fa-circle text-[6px]"></i> Sedang Tayang
                                    </span>
                                    @else
                                    <span class="text-[10px] text-slate-500">Tidak Tayang</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('booking.create', $m->id) }}" target="_blank" class="p-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-lg transition-colors" title="Lihat di Web">
                                        <i class="fa-solid fa-eye text-xs"></i>
                                    </a>
                                    <form id="delete-form-{{ $m->id }}" action="{{ route('admin.movies.destroy', $m->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete({{ $m->id }}, '{{ addslashes($m->title) }}')" class="p-2 bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white rounded-lg border border-red-500/20 transition-all" title="Hapus Film">
                                            <i class="fa-solid fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <footer class="bg-slate-900 border-t border-slate-800 py-6 text-center text-xs text-slate-500 mt-12">
        &copy; {{ date('Y') }} CineTix Administrator. Sistem Manajemen Bioskop Terpadu Laravel.
    </footer>

    <script>
    function confirmDelete(id, title) {
        Swal.fire({
            title: 'Hapus Film?',
            text: `Apakah Anda yakin ingin menghapus "${title}"? Jadwal tayang film ini juga akan terhapus.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#334155',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            background: '#1e293b',
            color: '#f8fafc'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
    </script>
</body>
</html>
