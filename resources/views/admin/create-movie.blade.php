<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Film Baru - CineTix Laravel Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #0b0f19; color: #f3f4f6; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-slate-900 border-b border-slate-800 sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="w-9 h-9 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-arrow-left text-sm"></i>
                </a>
                <h1 class="text-lg font-bold text-white">Tambah Film Bioskop</h1>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-xs text-slate-400 hover:text-white">Batal & Kembali</a>
        </div>
    </header>

    <main class="flex-grow max-w-5xl mx-auto px-4 sm:px-6 py-10 w-full">
        
        @if($errors->any())
        <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-2xl text-red-400 text-xs flex items-center gap-3">
            <i class="fa-solid fa-triangle-exclamation text-base"></i>
            <span>{{ $errors->first() }}</span>
        </div>
        @endif

        <form method="POST" action="{{ route('admin.movies.store') }}" class="bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl space-y-8">
            @csrf
            
            <!-- Section 1: Informasi Dasar Film -->
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-amber-400 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-film"></i> 1. Informasi Utama Film
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Judul Film *</label>
                        <input type="text" name="title" required placeholder="Contoh: Gladiator II / Transformers: Rise" 
                               value="{{ old('title') }}"
                               class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Genre Film *</label>
                        <input type="text" name="genre" required placeholder="Contoh: Action / Sci-Fi" 
                               value="{{ old('genre') }}"
                               class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Durasi (Menit) *</label>
                        <input type="number" name="duration" required min="30" max="360" placeholder="120" 
                               value="{{ old('duration', 120) }}"
                               class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Rating (0 - 10)</label>
                        <input type="number" step="0.1" name="rating" min="1" max="10" placeholder="8.5" 
                               value="{{ old('rating', '8.5') }}"
                               class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Klasifikasi Usia</label>
                        <select name="age_rating" class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-amber-500">
                            <option value="SU">SU (Semua Umur)</option>
                            <option value="13+" selected>13+ (Remaja)</option>
                            <option value="17+">17+ (Dewasa)</option>
                            <option value="21+">21+ (Dewasa Khusus)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Tanggal Rilis</label>
                        <input type="date" name="release_date" value="{{ old('release_date', date('Y-m-d')) }}"
                               class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Harga Tiket Satuan (Rp) *</label>
                        <input type="number" step="1000" name="price" required placeholder="45000" 
                               value="{{ old('price', '45000') }}"
                               class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Sinopsis Film *</label>
                        <textarea name="synopsis" rows="3" required placeholder="Tuliskan jalan cerita singkat film ini..."
                                  class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-amber-500">{{ old('synopsis') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Section 2: Media & Trailer -->
            <div class="pt-6 border-t border-slate-800">
                <h2 class="text-sm font-bold uppercase tracking-wider text-amber-400 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-photo-film"></i> 2. Media Gambar & Trailer Video
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">URL Gambar Poster *</label>
                        <input type="url" name="poster_url" required 
                               placeholder="https://images.unsplash.com/... atau URL gambar lainnya" 
                               value="{{ old('poster_url', 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=600&auto=format&fit=crop&q=80') }}"
                               class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">URL Video Trailer YouTube *</label>
                        <input type="text" name="trailer_url" required 
                               placeholder="Contoh: https://www.youtube.com/watch?v=... atau https://www.youtube.com/embed/..." 
                               value="{{ old('trailer_url', 'https://www.youtube.com/embed/Way9Dexny3w') }}"
                               class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">URL Banner Landscape (Opsional)</label>
                        <input type="url" name="banner_url" placeholder="https://images.unsplash.com/... (Ukuran layar lebar)" 
                               value="{{ old('banner_url') }}"
                               class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>
                </div>

                <div class="flex items-center gap-6 mt-5 p-4 bg-slate-800/40 rounded-2xl border border-slate-800">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-200">
                        <input type="checkbox" name="is_popular" value="1" checked class="w-4 h-4 rounded text-amber-500 focus:ring-0 bg-slate-700">
                        <span>Tampilkan di Indeks Film Populer</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-200">
                        <input type="checkbox" name="is_showing" value="1" checked class="w-4 h-4 rounded text-amber-500 focus:ring-0 bg-slate-700">
                        <span>Status Sedang Tayang di Bioskop</span>
                    </label>
                </div>
            </div>

            <!-- Section 3: Buat Jadwal Tayang Awal -->
            <div class="pt-6 border-t border-slate-800">
                <h2 class="text-sm font-bold uppercase tracking-wider text-amber-400 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-clock"></i> 3. Jadwal Tayang Awal (Langsung Aktif)
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Pilih Bioskop</label>
                        <select name="cinema_id" class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-amber-500">
                            @foreach ($cinemas as $c)
                                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->city }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Nama Studio</label>
                        <input type="text" name="studio_name" value="Studio 1 Premiere" 
                               class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Jam Tayang</label>
                        <input type="time" name="show_time" value="14:00" 
                               class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-xs sm:text-sm text-white focus:outline-none focus:border-amber-500">
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-6 border-t border-slate-800 flex items-center justify-end gap-4">
                <a href="{{ route('admin.dashboard') }}" class="px-5 py-3 rounded-xl border border-slate-700 text-slate-300 text-xs font-bold hover:bg-slate-800 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-8 py-3 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 font-black text-sm rounded-xl shadow-lg shadow-amber-500/20 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-check"></i>
                    <span>Simpan & Terbitkan Film</span>
                </button>
            </div>

        </form>
    </main>

</body>
</html>
