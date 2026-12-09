<x-app-layout>
    <div class="bg-neutral-950 text-white min-h-screen selection:bg-amber-400 selection:text-black font-sans py-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <div class="flex justify-between items-center border-b border-neutral-800 pb-6">
                <div>
                    <span class="text-amber-400 text-xs font-bold uppercase tracking-widest">Panel Administrator</span>
                    <h1 class="text-2xl sm:text-3xl font-black text-white mt-1">Buat Artikel & Jurnal Baru</h1>
                </div>
                <a href="{{ route('blog.index') }}" class="px-4 py-2 bg-neutral-900 hover:bg-neutral-800 text-neutral-300 rounded-xl text-xs font-bold border border-neutral-800 transition">
                    ← Kembali ke Blog
                </a>
            </div>

            @if ($errors->any())
                <div class="p-4 rounded-2xl bg-red-500/10 border border-red-500/30 text-red-400 text-xs space-y-1">
                    <strong class="font-bold block">Terjadi kesalahan input:</strong>
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('blog.store') }}" method="POST" enctype="multipart/form-data" class="bg-neutral-900 border border-neutral-800 rounded-3xl p-6 sm:p-8 space-y-6 shadow-2xl">
                @csrf

                <div>
                    <label class="block text-xs uppercase tracking-wider text-neutral-300 font-semibold mb-2">Judul Artikel Utama</label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Tips Memilih Usher Profesional untuk Pameran..." 
                           class="w-full bg-neutral-950 border border-neutral-800 rounded-2xl px-4 py-3 text-sm text-white placeholder-neutral-600 focus:outline-none focus:border-amber-400 transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
    <label class="block text-xs uppercase tracking-wider text-neutral-300 font-semibold mb-2">
        Kategori Artikel
    </label>
    <input 
        type="text" 
        name="category" 
        required
        placeholder="Masukkan kategori artikel..."
        class="w-full bg-neutral-950 border border-neutral-800 rounded-2xl px-4 py-3 text-sm text-white placeholder-neutral-500 focus:outline-none focus:border-amber-400 transition"
    >
</div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-neutral-300 font-semibold mb-2">Estimasi Waktu Baca</label>
                        <input type="text" name="read_time" value="{{ old('read_time', '4 Menit Baca') }}" placeholder="Contoh: 4 Menit Baca" 
                               class="w-full bg-neutral-950 border border-neutral-800 rounded-2xl px-4 py-3 text-sm text-white placeholder-neutral-600 focus:outline-none focus:border-amber-400 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-neutral-300 font-semibold mb-2">Banner / Foto Utama Artikel</label>
                    <input type="file" name="image" accept="image/*" required 
                           class="w-full text-xs text-neutral-400 file:mr-4 file:py-3 file:px-4 file:rounded-2xl file:border-0 file:text-xs file:font-bold file:bg-neutral-800 file:text-amber-400 hover:file:bg-neutral-700 cursor-pointer bg-neutral-950 border border-neutral-800 rounded-2xl">
                    <p class="text-[11px] text-neutral-500 mt-1">Format: JPG, PNG, WEBP. Maksimal 2MB. Resolusi disarankan lanskap (1200x630 px).</p>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-neutral-300 font-semibold mb-2">Ringkasan Singkat (Excerpt)</label>
                    <textarea name="excerpt" rows="3" required placeholder="Tuliskan 1-2 kalimat pengantar menarik yang akan muncul sebagai preview di halaman depan..."
                              class="w-full bg-neutral-950 border border-neutral-800 rounded-2xl p-4 text-sm text-white placeholder-neutral-600 focus:outline-none focus:border-amber-400 transition">{{ old('excerpt') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-neutral-300 font-semibold mb-2">Isi Konten Artikel Lengkap</label>
                    <textarea name="content" rows="8" required placeholder="Tuliskan isi artikel secara terperinci di sini..."
                              class="w-full bg-neutral-950 border border-neutral-800 rounded-2xl p-4 text-sm text-white placeholder-neutral-600 focus:outline-none focus:border-amber-400 transition">{{ old('content') }}</textarea>
                    <p class="text-[11px] text-neutral-500 mt-1">Gunakan paragraf baru untuk memisahkan antar sub-bahasan agar nyaman dibaca.</p>
                </div>

                <div class="pt-4 flex items-center justify-end gap-3">
                    <a href="{{ route('blog.index') }}" class="px-6 py-3 bg-neutral-800 text-neutral-300 rounded-2xl text-xs font-bold transition">Batal</a>
                    <button type="submit" class="px-8 py-3 bg-amber-500 hover:bg-amber-400 text-neutral-950 font-extrabold rounded-2xl text-xs transition shadow-lg cursor-pointer">
                        Terbitkan Artikel
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>