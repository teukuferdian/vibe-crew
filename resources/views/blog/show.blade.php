<x-app-layout>
    <div class="bg-neutral-950 text-white min-h-screen selection:bg-amber-400 selection:text-black font-sans py-20">
        
        <article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            
            <!-- Tombol Kembali -->
            <div>
                <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-neutral-400 hover:text-amber-400 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    <span>Kembali ke Daftar Artikel</span>
                </a>
            </div>

            <!-- Header Artikel -->
            <div class="space-y-4">
                <span class="bg-amber-500/10 border border-amber-500/30 text-amber-400 font-bold text-xs px-3.5 py-1.5 rounded-full uppercase tracking-wider inline-block">
                    {{ $post['category'] }}
                </span>

                <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight leading-tight">
                    {{ $post['title'] }}
                </h1>

                <div class="flex items-center gap-4 text-xs text-neutral-400 pt-2">
                    <span>Ditulis oleh <strong class="text-white">{{ $post['author'] }}</strong></span>
                    <span>•</span>
                    <span>{{ $post['date'] }}</span>
                    <span>•</span>
                    <span>{{ $post['read_time'] }}</span>
                </div>
            </div>

            <!-- Banner Gambar Utama -->
            <div class="rounded-3xl overflow-hidden border border-neutral-800 aspect-video bg-neutral-900 shadow-2xl">
                <img src="{{ asset('storage/' . $post['image']) }}" alt="{{ $post['title'] }}" class="w-full h-full object-cover">
            </div>

            <!-- Isi Konten Artikel -->
            <div class="text-neutral-300 text-sm sm:text-base leading-relaxed space-y-6 bg-neutral-900/50 border border-neutral-800/80 p-8 sm:p-12 rounded-3xl shadow-xl">
                <p class="text-lg font-medium text-amber-400/90 leading-relaxed italic border-l-2 border-amber-500 pl-4">
                    {{ $post['excerpt'] ?? '' }}
                </p>
                <p>
                    {{ $post['content'] }}
                </p>
                <p>
                    Profesionalisme di lapangan menuntut kesiapan mental, koordinasi yang solid, serta pemahaman mendalam terhadap SOP perusahaan klien. Vibe Crew Indonesia terus berkomitmen untuk menghadirkan standar tertinggi dalam setiap penugasan manpower korporat.
                </p>
            </div>

            <!-- Bagian Aksi / CTA Konsultasi -->
            <div class="p-8 sm:p-10 rounded-3xl bg-neutral-900 border border-amber-500/30 text-center space-y-4 shadow-2xl">
                <h3 class="text-xl font-bold text-white">Butuh Tenaga Profesional untuk Event Anda?</h3>
                <p class="text-xs sm:text-sm text-neutral-400 max-w-xl mx-auto">
                    Konsultasikan kebutuhan manpower korporat Anda bersama tim ahli Vibe Crew Indonesia sekarang juga.
                </p>
                <div class="pt-2">
                    <a href="https://wa.me/6285771059049?text=Halo%20Vibe%20Crew%20Indonesia,%20kami%20membaca%20artikel%20di%20website%20dan%20ingin%20berkonsultasi." target="_blank" rel="noopener noreferrer" class="inline-block px-8 py-4 bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600 hover:from-amber-300 text-neutral-950 font-extrabold text-xs rounded-2xl transition shadow-lg">
                        Konsultasi Kebutuhan Event via WhatsApp ↗
                    </a>
                </div>
            </div>

        </article>

    </div>
</x-app-layout>