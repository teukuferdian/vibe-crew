<x-app-layout>
    <div class="bg-neutral-950 text-white min-h-screen selection:bg-amber-400 selection:text-black font-sans pb-24">

        <!-- Hero Section Blog -->
        <section class="relative bg-neutral-950 py-20 border-b border-neutral-800 overflow-hidden">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[350px] bg-amber-500/10 rounded-full blur-[160px] pointer-events-none"></div>
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-4">
                <span class="text-amber-400 text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/30">
                    Wawasan & Jurnal Korporat
                </span>
                <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-white">
                    Artikel & Panduan <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-300 via-amber-400 to-amber-600">Vibe Crew</span>
                </h1>
                <p class="max-w-2xl mx-auto text-sm sm:text-base text-neutral-400 leading-relaxed">
                    Temukan tips mendalam seputar manajemen event, standar operasional tenaga kerja, dan strategi sukses mengawal pameran korporat.
                </p>
            </div>
        </section>

        <!-- Daftar Artikel Grid -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-8">
                
                @forelse($posts as $post)
                    <article class="rounded-3xl bg-neutral-900 border border-neutral-800 overflow-hidden shadow-2xl hover:border-amber-500/50 transition duration-300 flex flex-col justify-between group">
                        
                        <!-- Gambar Banner Artikel -->
                        <div class="relative h-64 sm:h-72 overflow-hidden bg-neutral-950">
                            @if($post->image && file_exists(public_path('storage/' . $post->image)))
                                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-neutral-950 text-amber-500 font-bold text-xl">
                                    VIBE CREW JOURNAL
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-neutral-950 via-transparent to-transparent opacity-80"></div>
                            
                            <div class="absolute top-4 left-4">
                                <span class="bg-amber-500 text-neutral-950 font-extrabold text-[11px] px-3.5 py-1.5 rounded-full uppercase tracking-wider shadow-lg">
                                    {{ $post->category }}
                                </span>
                            </div>
                        </div>

                        <!-- Ringkasan Artikel -->
                        <div class="p-8 flex-1 flex flex-col justify-between space-y-6">
                            <div class="space-y-3">
                                <div class="flex items-center gap-3 text-xs text-neutral-400 font-medium">
                                    <span>{{ $post->created_at->format('d M Y') }}</span>
                                    <span>•</span>
                                    <span>{{ $post->read_time }}</span>
                                </div>

                                <h2 class="text-xl sm:text-2xl font-black text-white group-hover:text-amber-400 transition leading-snug">
                                    {{ $post->title }}
                                </h2>

                                <p class="text-xs sm:text-sm text-neutral-400 leading-relaxed line-clamp-3">
                                    {{ $post->excerpt }}
                                </p>
                            </div>

                            <div class="pt-4 border-t border-neutral-800/80 flex items-center justify-between">
                                <span class="text-xs text-neutral-400 font-semibold">Oleh <strong class="text-white">{{ $post->author }}</strong></span>
                                
                                <a href="{{ route('blog.show', $post->slug) }}" class="inline-flex items-center gap-2 text-xs font-bold text-amber-400 hover:text-amber-300 transition cursor-pointer">
                                    <span>Baca Selengkapnya</span>
                                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>

                    </article>
                @empty
                    <div class="col-span-2 py-20 text-center text-neutral-500 text-sm">
                        Belum ada artikel yang dipublikasikan.
                    </div>
                @endforelse

            </div>
        </section>

    </div>
</x-app-layout>