<x-app-layout>
    <div
        class="bg-neutral-950 text-white min-h-screen selection:bg-amber-400 selection:text-black overflow-x-hidden font-sans"
        x-data="{ 
            detailModal: false, 
            talent: {}, 
            activeFaq: null 
        }"
        @keydown.escape.window="detailModal = false"
    >

        <!-- ===================================================================== -->
        <!-- 1. HERO SECTION                                                       -->
        <!-- ===================================================================== -->
        <section class="relative bg-neutral-950 text-white overflow-hidden border-b border-amber-500/20">
            <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] sm:w-[900px] h-[400px] bg-amber-500/10 rounded-full blur-[160px] pointer-events-none animate-pulse"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-32 relative z-10 text-center">

                <div class="inline-flex items-center gap-2.5 px-5 py-2 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-bold tracking-widest uppercase mb-8 shadow-inner backdrop-blur-md">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400 animate-ping"></span>
VIBE CREW INDONESIA                </div>

                <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black tracking-tight text-white mb-6 leading-tight">
                    Professional Event <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-300 via-amber-400 to-amber-600"> Talent & Manpower</span> Solutions
                </h1>

                <p class="max-w-2xl mx-auto text-sm sm:text-base text-neutral-400 leading-relaxed mb-10">
Kami menyediakan talent dan tenaga operasional event profesional, mulai dari MC, usher, model, SPG/SPB, hingga event crew. Didukung tim yang berpengalaman dan proses seleksi yang terarah, kami siap membantu kebutuhan manpower untuk berbagai jenis acara, dari kegiatan brand activation hingga event korporat berskala besar.                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="#katalog-talent" class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600 hover:from-amber-300 hover:to-amber-500 text-neutral-950 font-black rounded-2xl text-sm transition-all duration-300 shadow-xl shadow-amber-500/20 flex items-center justify-center gap-2 group transform hover:-translate-y-1">
                        <span>Lihat Katalog Crew</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>

                    <a href="https://wa.me/6285771059049?text=Halo%20Vibe%20Crew%20Indonesia,%20kami%20ingin%20berkonsultasi%20mengenai%20kebutuhan%20manpower%20event%20kami." target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto px-8 py-4 bg-neutral-900 hover:bg-neutral-800 text-amber-400 border border-amber-500/30 font-extrabold rounded-2xl text-sm transition-all duration-300 shadow-lg flex items-center justify-center gap-2 transform hover:-translate-y-1">
                        <span>Konsultasi Kebutuhan Event</span>
                    </a>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-4xl mx-auto mt-20 pt-10 border-t border-neutral-800/80">
                    <div class="p-5 rounded-2xl bg-neutral-900/40 border border-neutral-800/60 backdrop-blur-sm">
                        <div class="text-3xl font-black text-amber-400">100+</div>
                        <div class="text-xs text-neutral-400 mt-1 uppercase font-semibold tracking-wider">Event Ditangani</div>
                    </div>
                    <div class="p-5 rounded-2xl bg-neutral-900/40 border border-neutral-800/60 backdrop-blur-sm">
                        <div class="text-3xl font-black text-white">500+</div>
                        <div class="text-xs text-neutral-400 mt-1 uppercase font-semibold tracking-wider">Talent Terverifikasi</div>
                    </div>
                    <div class="p-5 rounded-2xl bg-neutral-900/40 border border-neutral-800/60 backdrop-blur-sm">
                        <div class="text-3xl font-black text-amber-400">10+</div>
                        <div class="text-xs text-neutral-400 mt-1 uppercase font-semibold tracking-wider">Kota Operasional</div>
                    </div>
                    <div class="p-5 rounded-2xl bg-neutral-900/40 border border-neutral-800/60 backdrop-blur-sm">
                        <div class="text-3xl font-black text-white">24/7</div>
                        <div class="text-xs text-neutral-400 mt-1 uppercase font-semibold tracking-wider">Dukungan Tim</div>
                    </div>
                </div>

            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- 2. ANIMATED TICKER                                                    -->
        <!-- ===================================================================== -->
        <div class="bg-amber-500 text-neutral-950 py-3 overflow-hidden whitespace-nowrap font-black text-xs uppercase tracking-widest shadow-lg">
            <div class="inline-block animate-marquee space-x-12">
                <span>Professional Event Manpower</span> •
                <span>Corporate MC & Moderator</span> •
                <span>Exhibition Usher</span> •
                <span>SPG & SPB Brand Promoter</span> •
                <span>Event Crew & Field Coordinator</span> •
                <span>Trusted Talent Management</span> •
                
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- 3. TENTANG KAMI                                                       -->
        <!-- ===================================================================== -->
        <section id="tentang-kami" class="py-24 bg-neutral-900/20 border-b border-neutral-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

                    <div class="space-y-6">
                        <span class="text-amber-400 text-xs font-bold uppercase tracking-widest">
                            Tentang Kami
                        </span>

                        <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-white leading-tight">
Partner Profesional untuk Setiap Kebutuhan Event Anda                        </h2>

                        <p class="text-neutral-300 text-sm leading-relaxed">
                            <strong class="text-white">Vibe Crew Indonesia</strong> merupakan penyedia layanan talent dan manpower event yang membantu perusahaan, brand, serta event organizer mendapatkan tenaga profesional sesuai kebutuhan acara.
                        </p>
                        <p class="text-neutral-400 text-xs leading-relaxed">
Kami memahami bahwa setiap event memiliki kebutuhan dan karakteristik yang berbeda. Karena itu, kami menghadirkan talent dengan kemampuan, pengalaman, dan penampilan yang sesuai dengan standar pekerjaan masing-masing.

                        <p class="text-neutral-400 text-xs leading-relaxed">
Mulai dari pameran, peluncuran produk, corporate gathering, konferensi, hingga berbagai kegiatan promosi, tim kami siap mendukung kelancaran acara melalui koordinasi yang terarah dan pelayanan yang profesional.                        </p>

                        <div class="pt-4 grid grid-cols-2 gap-4">
                            <div class="p-4 rounded-2xl bg-neutral-900 border border-neutral-800">
                                <span class="block text-amber-400 font-black text-lg">
                                    Standar Tinggi
                                </span>
                                <span class="text-[11px] text-neutral-400">
                                    Kurasi profil & keterampilan mendalam.
                                </span>
                            </div>

                            <div class="p-4 rounded-2xl bg-neutral-900 border border-neutral-800">
                                <span class="block text-white font-black text-lg">
                                    Skala Nasional
                                </span>
                                <span class="text-[11px] text-neutral-400">
                                    Jangkauan operasional multi-kota.
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="relative">
                        <div class="absolute inset-0 bg-amber-500/10 rounded-3xl blur-2xl"></div>

                        <div class="relative bg-neutral-900 border border-neutral-800 p-8 rounded-3xl space-y-6 shadow-2xl">

                            <div class="flex items-center gap-4 border-b border-neutral-800 pb-4">
                                <div class="w-12 h-12 rounded-2xl bg-transparent flex items-center justify-center overflow-hidden">
                                    <img
                                        src="{{ asset('storage/images/logo-crew.png') }}"
                                        alt="Logo Vibe Crew Indonesia"
                                        class="w-full h-full object-contain"
                                    >
                                </div>

                                <div>
                                    <h3 class="font-bold text-white text-base">
                                        Vibe Crew Indonesia
                                    </h3>
                                    <p class="text-xs text-neutral-400">
                                        Operational Excellence & Manpower Solutions
                                    </p>
                                </div>
                            </div>

                            <ul class="space-y-3 text-xs text-neutral-300">
                                <li class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span>Professional MC & Moderator Services</span>
                                </li>

                                <li class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span>Corporate Usher & Brand Promotion Services</span>
                                </li>

                                <li class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span>Event Crew Management & Field Operations</span>
                                </li>
                            </ul>

                            <div class="pt-2">
                                <a href="https://wa.me/6285771059049" target="_blank" rel="noopener noreferrer"
                                   class="block w-full py-3 bg-neutral-950 hover:bg-neutral-800 text-amber-400 text-center font-bold text-xs rounded-xl border border-amber-500/30 transition shadow">
                                    Diskusikan Kebutuhan Anda
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- 4. LAYANAN KAMI                                                       -->
        <!-- ===================================================================== -->
        <section id="layanan" class="py-24 bg-neutral-950 border-b border-neutral-800 relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <div class="text-center max-w-2xl mx-auto">
                    <span class="text-amber-400 text-xs font-bold uppercase tracking-widest">Solusi Kami</span>
                    <h2 class="text-3xl sm:text-4xl font-black mt-2 tracking-tight">Layanan Profesional untuk Berbagai Kebutuhan Event</h2>
                    <p class="text-neutral-400 text-sm mt-2">Kami menghadirkan pilihan talent dan tenaga operasional yang dapat disesuaikan dengan konsep, skala, serta kebutuhan setiap acara.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="p-8 rounded-3xl bg-neutral-900 border border-neutral-800 hover:border-amber-500/50 transition duration-300 group hover:-translate-y-2 shadow-xl">
                        <div class="w-14 h-14 rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center font-bold text-lg mb-6 group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-neutral-950 transition duration-300">MC</div>
                        <h3 class="text-lg font-bold text-white mb-2">Master of Ceremony</h3>
                        <p class="text-xs text-neutral-400 leading-relaxed">MC profesional untuk acara formal maupun informal, mulai dari corporate gathering, konferensi, peluncuran produk, hingga pameran dan hiburan.</p>
                    </div>

                    <div class="p-8 rounded-3xl bg-neutral-900 border border-neutral-800 hover:border-amber-500/50 transition duration-300 group hover:-translate-y-2 shadow-xl">
                        <div class="w-14 h-14 rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center font-bold text-lg mb-6 group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-neutral-950 transition duration-300">US</div>
                        <h3 class="text-lg font-bold text-white mb-2">Usher & Pameran</h3>
                        <p class="text-xs text-neutral-400 leading-relaxed">Talent usher yang komunikatif dan profesional untuk membantu penyambutan tamu, registrasi, pelayanan VIP, serta kebutuhan booth pameran..</p>
                    </div>

                    <div class="p-8 rounded-3xl bg-neutral-900 border border-neutral-800 hover:border-amber-500/50 transition duration-300 group hover:-translate-y-2 shadow-xl">
                        <div class="w-14 h-14 rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center font-bold text-lg mb-6 group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-neutral-950 transition duration-300">SP</div>
                        <h3 class="text-lg font-bold text-white mb-2">SPG & SPB</h3>
                        <p class="text-xs text-neutral-400 leading-relaxed">Talent usher yang komunikatif dan profesional untuk membantu penyambutan tamu, registrasi, pelayanan VIP, serta kebutuhan booth pameran.</p>
                    </div>

                    <div class="p-8 rounded-3xl bg-neutral-900 border border-neutral-800 hover:border-amber-500/50 transition duration-300 group hover:-translate-y-2 shadow-xl">
                        <div class="w-14 h-14 rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center font-bold text-lg mb-6 group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-neutral-950 transition duration-300">CR</div>
                        <h3 class="text-lg font-bold text-white mb-2">Event Crew & Field Operations</h3>
                        <p class="text-xs text-neutral-400 leading-relaxed">Tenaga operasional untuk kebutuhan registrasi, logistik, runner, liaison officer, hingga koordinasi kegiatan di lapangan.</p>
                    </div>

<div class="p-8 rounded-3xl bg-neutral-900 border border-neutral-800 hover:border-amber-500/50 transition duration-300 group hover:-translate-y-2 shadow-xl">
    <div class="w-14 h-14 rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center font-bold text-lg mb-6 group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-neutral-950 transition duration-300">DJ</div>
    <h3 class="text-lg font-bold text-white mb-2">DJ & Performer</h3>
    <p class="text-xs text-neutral-400 leading-relaxed">DJ dan performer profesional untuk berbagai kebutuhan hiburan, festival, konser, brand activation, dan corporate event.</p>
</div>

<div class="p-8 rounded-3xl bg-neutral-900 border border-neutral-800 hover:border-amber-500/50 transition duration-300 group hover:-translate-y-2 shadow-xl">
    <div class="w-14 h-14 rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center font-bold text-lg mb-6 group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-neutral-950 transition duration-300">MD</div>
    <h3 class="text-lg font-bold text-white mb-2">Model & Talent</h3>
    <p class="text-xs text-neutral-400 leading-relaxed">Model dan talent untuk fashion show, photoshoot, kebutuhan iklan, promosi produk, hingga kegiatan komersial dan aktivasi brand.</p>
</div>
                </div>
            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- 5. KATALOG TALENT                                                     -->
        <!-- ===================================================================== -->
        <section id="katalog-talent" class="py-24 bg-neutral-900/20 min-h-screen text-neutral-100 border-b border-neutral-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

                <div class="text-center max-w-2xl mx-auto">
                    <span class="text-amber-400 text-xs font-bold uppercase tracking-widest">DIREKTORI CREW</span>
                    <h2 class="text-3xl sm:text-4xl font-black mt-2 tracking-tight">Temukan Talent & Crew yang Tepat untuk Event Anda</h2>
                    <p class="text-neutral-400 text-sm mt-2">Jelajahi direktori talent Vibe Crew Indonesia dan temukan kandidat sesuai kebutuhan acara Anda. Setiap profil menampilkan informasi dan keahlian talent untuk membantu proses pemilihan menjadi lebih mudah.</p>
                </div>

                <!-- FORM FILTER -->
                <div class="p-6 sm:p-8 rounded-3xl bg-neutral-900/90 border border-amber-500/20 shadow-2xl backdrop-blur-md my-6">
                    <form method="GET" action="{{ route('talents.search') }}#katalog-talent" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-neutral-300 font-semibold mb-2">Cari Nama / Keahlian</label>
                            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Contoh: MC, Jakarta..."
                                   class="w-full bg-neutral-950 border border-neutral-800 rounded-2xl px-4 py-3 text-sm text-white placeholder-neutral-600 focus:outline-none focus:border-amber-400 transition">
                        </div>
                                                <div>
                            <label class="block text-xs uppercase tracking-wider text-neutral-300 font-semibold mb-2">Kategori Talent Lengkap</label>
                            <select name="category" class="w-full bg-neutral-950 border border-neutral-800 rounded-2xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 transition">
                                <option value="">Semua Kategori</option>
                                <option value="MC" {{ request('category') == 'MC' ? 'selected' : '' }}>MC (Master of Ceremony)</option>
                                <option value="Usher" {{ request('category') == 'Usher' ? 'selected' : '' }}>Usher / Pameran</option>
                                <option value="SPG (Sales Promotion Girl)" {{ request('category') == 'SPG (Sales Promotion Girl)' ? 'selected' : '' }}>SPG / Promotor</option>
                                <option value="Crew Event" {{ request('category') == 'Crew Event' ? 'selected' : '' }}>Crew Event / Lapangan</option>
                                <option value="Brand Ambassador" {{ request('category') == 'Brand Ambassador' ? 'selected' : '' }}>Brand Ambassador</option>
                                <option value="Model" {{ request('category') == 'Model' ? 'selected' : '' }}>Model (Fashion/Commercial)</option>
                                <option value="DJ & Performer" {{ request('category') == 'DJ & Performer' ? 'selected' : '' }}>DJ & Performer</option>
                                <option value="Translator" {{ request('category') == 'Translator' ? 'selected' : '' }}>Translator / Interpreter</option>
                            </select>
                        </div>

                        <div class="flex items-center gap-3 pt-2 sm:pt-0">
                            <button type="submit" class="flex-1 py-3 px-5 bg-amber-500 hover:bg-amber-400 text-neutral-950 font-extrabold rounded-2xl text-sm transition shadow-lg cursor-pointer">Cari Katalog</button>
                            <a href="{{ route('talents.search') }}#katalog-talent" class="px-5 py-3 bg-neutral-800 hover:bg-neutral-700 text-neutral-300 rounded-2xl text-sm transition border border-neutral-700 text-center">Reset</a>
                        </div>
                    </form>
                </div>

                <!-- SLIDER KATALOG -->
                <div class="flex overflow-x-auto gap-6 pb-6 pt-2 snap-x snap-mandatory scrollbar-thin scrollbar-thumb-amber-500/40">

                    @forelse($talents ?? [] as $talent)

                        <div class="min-w-[300px] sm:min-w-[340px] md:min-w-[360px] max-w-[360px] shrink-0 snap-start rounded-3xl bg-neutral-900 border border-neutral-800 hover:border-amber-500/50 transition duration-300 overflow-hidden shadow-2xl flex flex-col justify-between group">

                            <div class="relative w-full h-80 bg-neutral-950 overflow-hidden">
                                @if($talent->selfie_photo)
                                    <img src="{{ Storage::url($talent->selfie_photo) }}" alt="{{ $talent->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-amber-400 font-bold text-4xl bg-neutral-950">
                                        {{ substr($talent->name ?? 'T', 0, 1) }}
                                    </div>
                                @endif

                                <div class="absolute inset-0 bg-gradient-to-t from-neutral-950 via-transparent to-transparent opacity-80"></div>

                                <div class="absolute bottom-4 left-4 right-4">
                                    <h3 class="text-xl font-bold text-white drop-shadow-md truncate">{{ $talent->name }}</h3>
                                    <p class="text-xs text-amber-400 font-semibold drop-shadow mt-0.5">
                                        Domisili {{ $talent->city ?? '-' }} • Usia {{ $talent->age ?? '-' }} Tahun
                                    </p>
                                </div>
                            </div>

                            <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                                <div>
                                    <label class="block text-[10px] font-semibold uppercase tracking-wider text-neutral-400 mb-2">Job Role Pilihan:</label>

                                    <div class="flex items-center gap-2 overflow-x-auto pb-2">
                                        @foreach(is_array($talent->category) ? $talent->category : [$talent->category] as $cat)
                                            <span class="whitespace-nowrap px-3 py-1 rounded-xl bg-neutral-950 text-amber-400 text-xs font-medium border border-neutral-800">{{ $cat }}</span>
                                        @endforeach
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-semibold uppercase tracking-wider text-neutral-400 mb-1">Bio & Pengalaman:</label>
                                    <p class="text-xs text-neutral-300 line-clamp-3 leading-relaxed bg-neutral-950/70 p-3.5 rounded-2xl border border-neutral-800/80">
                                        {{ $talent->bio ?? 'Talent profesional berpengalaman.' }}
                                    </p>
                                </div>

                                <div class="pt-2">
                                    <!-- PERBAIKAN TOMBOL DETAIL TALENT -->
                                    <button
    type="button"
    data-talent="{{ json_encode($talent, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}"
    @click="
        talent = JSON.parse($el.getAttribute('data-talent'));
        detailModal = true;
    "
    class="w-full py-3 bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600 hover:from-amber-300 text-neutral-950 font-extrabold text-xs rounded-xl transition text-center shadow-lg cursor-pointer"
>
    Lihat Detail Informasi Crew
</button>
                                </div>
                            </div>

                        </div>

                    @empty
                        <div class="w-full py-16 text-center text-neutral-500 text-sm">
                            Tidak ada talent yang ditemukan sesuai filter.
                        </div>
                    @endforelse

                </div>
            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- 6. PORTOFOLIO EVENT                                                   -->
        <!-- ===================================================================== -->
        <section id="portofolio" class="py-20 bg-black overflow-hidden">

            <div class="max-w-7xl mx-auto px-6">

                <div class="text-center mb-12">
                    <span class="text-amber-500 text-sm font-semibold tracking-[0.3em] uppercase">
                        Dokumentasi Kegiatan
                    </span>

                    <h2 class="text-3xl md:text-4xl font-bold text-white mt-3">
                        Pengalaman Kami di Berbagai <span class="text-amber-500">Event</span>
                    </h2>

                    <p class="text-neutral-400 mt-4 max-w-2xl mx-auto">
                        Berbagai kegiatan yang telah melibatkan dukungan talent dan tenaga operasional Vibe Crew Indonesia. Setiap dokumentasi menjadi bagian dari pengalaman kami dalam mendukung kebutuhan event di berbagai sektor.
                    </p>
                </div>

                <div class="relative w-full">
                    <div
                        class="flex gap-5 overflow-x-auto pb-6 snap-x snap-mandatory scroll-smooth"
                        style="scrollbar-width: thin; scrollbar-color: #d97706 #171717;"
                    >

                        <!-- EVENT 1 -->
                        <div class="group flex-none w-[300px] rounded-3xl overflow-hidden border border-neutral-800 bg-neutral-900 shadow-2xl transition duration-300 hover:border-amber-500/50 snap-start">
                            <div class="relative h-56 overflow-hidden">
                                <img src="{{ Storage::url('images/iims.jpg') }}" alt="Indonesia International Motor Show" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                                <span class="absolute top-4 left-4 bg-amber-500 text-black text-xs font-bold px-3 py-1 rounded-full">EVENT 01</span>
                            </div>
                            <div class="p-6 space-y-3 min-h-[190px]">
                                <h3 class="text-lg font-bold text-white">Indonesia International Motor Show</h3>
                                <p class="text-sm text-neutral-400 leading-relaxed">Dukungan tenaga event profesional dalam kegiatan pameran otomotif yang mempertemukan berbagai brand dan pengunjung dari seluruh Indonesia.</p>
                            </div>
                        </div>

                        <!-- EVENT 2 -->
                        <div class="group flex-none w-[300px] rounded-3xl overflow-hidden border border-neutral-800 bg-neutral-900 shadow-2xl transition duration-300 hover:border-amber-500/50 snap-start">
                            <div class="relative h-56 overflow-hidden">
                                <img src="{{ Storage::url('images/rakernas-kemenkes.jpeg') }}" alt="Rakernas Kementerian Kesehatan" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                                <span class="absolute top-4 left-4 bg-amber-500 text-black text-xs font-bold px-3 py-1 rounded-full">EVENT 02</span>
                            </div>
                            <div class="p-6 space-y-3 min-h-[190px]">
                                <h3 class="text-lg font-bold text-white">Rakernas Kementerian Kesehatan</h3>
                                <p class="text-sm text-neutral-400 leading-relaxed">Keterlibatan tenaga pendukung acara dalam kegiatan rapat kerja nasional dengan kebutuhan pelayanan dan koordinasi yang terstruktur.</p>
                            </div>
                        </div>

                        <!-- EVENT 3 -->
                        <div class="group flex-none w-[300px] rounded-3xl overflow-hidden border border-neutral-800 bg-neutral-900 shadow-2xl transition duration-300 hover:border-amber-500/50 snap-start">
                            <div class="relative h-56 overflow-hidden">
                                <img src="{{ Storage::url('images/summit.jpg') }}" alt="Indonesia Digital Economy Summit" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                                <span class="absolute top-4 left-4 bg-amber-500 text-black text-xs font-bold px-3 py-1 rounded-full">EVENT 03</span>
                            </div>
                            <div class="p-6 space-y-3 min-h-[190px]">
                                <h3 class="text-lg font-bold text-white">Indonesia Digital Economy Summit</h3>
                                <p class="text-sm text-neutral-400 leading-relaxed">Dukungan operasional dalam kegiatan konferensi dan forum yang membahas perkembangan industri ekonomi digital.</p>
                            </div>
                        </div>

                        <!-- EVENT 4 -->
                        <div class="group flex-none w-[300px] rounded-3xl overflow-hidden border border-neutral-800 bg-neutral-900 shadow-2xl transition duration-300 hover:border-amber-500/50 snap-start">
                            <div class="relative h-56 overflow-hidden">
                                <img src="{{ Storage::url('images/surynatio.jpg') }}" alt="Suryanation" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                                <span class="absolute top-4 left-4 bg-amber-500 text-black text-xs font-bold px-3 py-1 rounded-full">EVENT 04</span>
                            </div>
                            <div class="p-6 space-y-3 min-h-[190px]">
                                <h3 class="text-lg font-bold text-white">Suryanation 2025</h3>
                                <p class="text-sm text-neutral-400 leading-relaxed">Dokumentasi keterlibatan tenaga event dalam kegiatan otomotif dan hiburan dengan beragam aktivitas pengunjung.</p>
                            </div>
                        </div>

                        <!-- EVENT 5 -->
                        <div class="group flex-none w-[300px] rounded-3xl overflow-hidden border border-neutral-800 bg-neutral-900 shadow-2xl transition duration-300 hover:border-amber-500/50 snap-start">
                            <div class="relative h-56 overflow-hidden">
                                <img src="{{ Storage::url('images/ifex.jpg') }}" alt="Indonesia International Furniture Expo" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                                <span class="absolute top-4 left-4 bg-amber-500 text-black text-xs font-bold px-3 py-1 rounded-full">EVENT 05</span>
                            </div>
                            <div class="p-6 space-y-3 min-h-[190px]">
                                <h3 class="text-lg font-bold text-white">Indonesia International Furniture Expo</h3>
                                <p class="text-sm text-neutral-400 leading-relaxed">Dukungan manpower dalam kegiatan pameran industri furnitur yang melibatkan peserta pameran dan pengunjung dari berbagai daerah.</p>
                            </div>
                        </div>

                        <!-- EVENT 6 -->
                        <div class="group flex-none w-[300px] rounded-3xl overflow-hidden border border-neutral-800 bg-neutral-900 shadow-2xl transition duration-300 hover:border-amber-500/50 snap-start">
                            <div class="relative h-56 overflow-hidden">
                                <img src="{{ Storage::url('images/IDW.jpeg') }}" alt="Indonesia Design Week" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                                <span class="absolute top-4 left-4 bg-amber-500 text-black text-xs font-bold px-3 py-1 rounded-full">EVENT 06</span>
                            </div>
                            <div class="p-6 space-y-3 min-h-[190px]">
                                <h3 class="text-lg font-bold text-white">Indonesia Design Week 2026</h3>
                                <p class="text-sm text-neutral-400 leading-relaxed">Dukungan tenaga Usher bilingual profesional untuk membantu penyambutan, pelayanan, serta komunikasi dengan pengunjung dan tamu internasional selama kegiatan pameran berlangsung.












Anda mungkin juga tertarik dengan ini.


Iklan
Opsi iklan



Pelajari selengkapnya</p>
                            </div>
                        </div>

                        <!-- EVENT 7 -->
                        <div class="group flex-none w-[300px] rounded-3xl overflow-hidden border border-neutral-800 bg-neutral-900 shadow-2xl transition duration-300 hover:border-amber-500/50 snap-start">
                            <div class="relative h-56 overflow-hidden">
                                <img src="{{ Storage::url('images/gjaw.jpg') }}" alt="Indonesia Exhibition and Trade Show" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                                <span class="absolute top-4 left-4 bg-amber-500 text-black text-xs font-bold px-3 py-1 rounded-full">EVENT 07</span>
                            </div>
                            <div class="p-6 space-y-3 min-h-[190px]">
                                <h3 class="text-lg font-bold text-white">GAIKINDO Auto Week (GJAW) 2026</h3>
                                <p class="text-sm text-neutral-400 leading-relaxed">Dukungan DJ profesional untuk menghadirkan hiburan musik yang menarik, membangun suasana acara, serta memberikan pengalaman yang lebih berkesan bagi pengunjung selama pameran berlangsung.</p>
                            </div>
                        </div>

                        <!-- ================================================================ -->
<!-- DOKUMENTASI TAMBAHAN DARI DASHBOARD ADMIN                        -->
<!-- ================================================================ -->

@php
    $publishedDocumentations = \App\Models\EventDocumentation::where('is_published', true)
        ->orderByDesc('event_date')
        ->get();
@endphp

@foreach($publishedDocumentations as $index => $documentation)

    <div class="group flex-none w-[300px] rounded-3xl overflow-hidden border border-neutral-800 bg-neutral-900 shadow-2xl transition duration-300 hover:border-amber-500/50 snap-start">

        <div class="relative h-56 overflow-hidden">

            <img
                src="{{ Storage::url($documentation->image) }}"
                alt="{{ $documentation->title }}"
                loading="lazy"
                class="w-full h-full object-cover transition duration-500 group-hover:scale-110"
            >

            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>

            <span class="absolute top-4 left-4 bg-amber-500 text-black text-xs font-bold px-3 py-1 rounded-full">
                EVENT {{ str_pad($index + 8, 2, '0', STR_PAD_LEFT) }}
            </span>

            <span class="absolute bottom-4 left-4 bg-black/70 backdrop-blur-sm text-amber-400 text-[10px] font-bold px-3 py-1.5 rounded-full border border-amber-500/20">
                {{ $documentation->category }}
            </span>

        </div>

        <div class="p-6 space-y-3 min-h-[190px]">

            <span class="text-[11px] text-neutral-500 font-medium">
                {{ $documentation->event_date->translatedFormat('d F Y') }}
            </span>

            <h3 class="text-lg font-bold text-white">
                {{ $documentation->title }}
            </h3>

            <p class="text-sm text-neutral-400 leading-relaxed">
                {{ $documentation->description ?: 'Dokumentasi kegiatan Vibe Crew Indonesia.' }}
            </p>

        </div>

    </div>

@endforeach

                    </div>

                    <div class="mt-3 flex items-center justify-center gap-2 text-neutral-500 text-xs">
                        <span class="w-8 h-px bg-amber-500"></span>
                        <span>Geser untuk melihat dokumentasi lainnya</span>
                        <span class="w-8 h-px bg-amber-500"></span>
                    </div>
                </div>

            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- 7. CARA ORDER                                                        -->
        <!-- ===================================================================== -->
        <section class="py-24 bg-neutral-900/30 border-b border-neutral-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <div class="text-center max-w-2xl mx-auto">
                    <span class="text-amber-400 text-xs font-bold uppercase tracking-widest">Mudah & Terstruktur</span>
                    <h2 class="text-3xl sm:text-4xl font-black mt-2 tracking-tight">Cara Order Layanan</h2>
                    <p class="text-neutral-400 text-sm mt-2">Hanya butuh 4 langkah mudah untuk mendatangkan talent profesional ke event Anda.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="p-6 rounded-3xl bg-neutral-900 border border-neutral-800 relative group hover:border-amber-500/40 transition">
                        <span class="absolute top-4 right-6 text-4xl font-black text-neutral-800 group-hover:text-amber-500/20 transition">1</span>
                        <h3 class="text-sm font-bold text-white mb-1 mt-2">Pilih Talent</h3>
                        <p class="text-xs text-neutral-400 leading-relaxed">Jelajahi katalog talent, tonton video profil, dan pilih kandidat yang sesuai.</p>
                    </div>

                    <div class="p-6 rounded-3xl bg-neutral-900 border border-neutral-800 relative group hover:border-amber-500/40 transition">
                        <span class="absolute top-4 right-6 text-4xl font-black text-neutral-800 group-hover:text-amber-500/20 transition">2</span>
                        <h3 class="text-sm font-bold text-white mb-1 mt-2">Konsultasi via WA</h3>
                        <p class="text-xs text-neutral-400 leading-relaxed">Hubungi tim kami untuk mendiskusikan jadwal, kuota kru, dan rincian acara.</p>
                    </div>

                    <div class="p-6 rounded-3xl bg-neutral-900 border border-neutral-800 relative group hover:border-amber-500/40 transition">
                        <span class="absolute top-4 right-6 text-4xl font-black text-neutral-800 group-hover:text-amber-500/20 transition">3</span>
                        <h3 class="text-sm font-bold text-white mb-1 mt-2">Konfirmasi & Kontrak</h3>
                        <p class="text-xs text-neutral-400 leading-relaxed">Finalisasi penawaran harga, penandatanganan kesepakatan, & penjadwalan kru.</p>
                    </div>

                    <div class="p-6 rounded-3xl bg-neutral-900 border border-neutral-800 relative group hover:border-amber-500/40 transition">
                        <span class="absolute top-4 right-6 text-4xl font-black text-neutral-800 group-hover:text-amber-500/20 transition">4</span>
                        <h3 class="text-sm font-bold text-white mb-1 mt-2">Event Sukses</h3>
                        <p class="text-xs text-neutral-400 leading-relaxed">Talent siap bertugas di lokasi acara dengan pengawasan operasional profesional.</p>
                    </div>
                                    </div>
            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- 8. TESTIMONI                                                         -->
        <!-- ===================================================================== -->
        <section class="py-24 bg-neutral-950 border-b border-neutral-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <div class="text-center max-w-2xl mx-auto">
                    <span class="text-amber-400 text-xs font-bold uppercase tracking-widest">Kepercayaan Klien</span>
                    <h2 class="text-3xl sm:text-4xl font-black mt-2 tracking-tight">Apa Kata Mereka?</h2>
                    <p class="text-neutral-400 text-sm mt-2">Ulasan jujur dari para pengambil keputusan dan event manager yang telah bermitra langsung di lapangan.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                    <div class="p-8 rounded-3xl bg-neutral-900 border border-neutral-800 space-y-6 flex flex-col justify-between hover:border-amber-500/40 transition">
                        <div class="space-y-3">
                            <div class="flex text-amber-400 gap-1 text-sm">★★★★★</div>
                            <p class="text-xs text-neutral-300 leading-relaxed italic">
                                "Jujur sempat deg-degan karena butuh 15 usher dadakan untuk pameran otomotif kemarin. Ternyata anak-anak kiriman Vibe Crew gercep banget, on-time sebelum gate dibuka, dan ramah-ramah ke tamu VVIP. Ngebantu banget operasional kita di booth!"
                            </p>
                        </div>
                        <div class="flex items-center gap-3 pt-4 border-t border-neutral-800">
                            <div class="w-10 h-10 rounded-full bg-amber-500/20 text-amber-400 font-bold flex items-center justify-center text-xs">BR</div>
                            <div>
                                <strong class="text-white text-xs block">Bapak Rian Hidayat</strong>
                                <span class="text-neutral-500 text-[11px]">Event Director • PT Aquaforce Sanitama</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-8 rounded-3xl bg-neutral-900 border border-neutral-800 space-y-6 flex flex-col justify-between hover:border-amber-500/40 transition">
                        <div class="space-y-3">
                            <div class="flex text-amber-400 gap-1 text-sm">★★★★★</div>
                            <p class="text-xs text-neutral-300 leading-relaxed italic">
                                "MC bilingual yang kami booking dari sini juara sih. Bisa cairkan suasana gala dinner yang tadinya kaku jadi interaktif banget. Komunikasi sama tim manajemennya juga enak, sat-set, gak bertele-tele."
                            </p>
                        </div>
                        <div class="flex items-center gap-3 pt-4 border-t border-neutral-800">
                            <div class="w-10 h-10 rounded-full bg-amber-500/20 text-amber-400 font-bold flex items-center justify-center text-xs">IS</div>
                            <div>
                                <strong class="text-white text-xs block">Ibu Sinta Maharani</strong>
                                <span class="text-neutral-500 text-[11px]">Corporate Communications Manager</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-8 rounded-3xl bg-neutral-900 border border-neutral-800 space-y-6 flex flex-col justify-between hover:border-amber-500/40 transition">
                        <div class="space-y-3">
                            <div class="flex text-amber-400 gap-1 text-sm">★★★★★</div>
                            <p class="text-xs text-neutral-300 leading-relaxed italic">
                                "Sebagai EO yang sering handle event luar kota, nyari kru lapangan yang tahan banting itu susah-susah gampang. Tapi tim Vibe Crew terbukti solid, kordinasinya rapi, dan ada supervisor di lokasi yang standby 24 jam. Recommended!"
                            </p>
                        </div>
                        <div class="flex items-center gap-3 pt-4 border-t border-neutral-800">
                            <div class="w-10 h-10 rounded-full bg-amber-500/20 text-amber-400 font-bold flex items-center justify-center text-xs">DP</div>
                            <div>
                                <strong class="text-white text-xs block">Dimas Pratama</strong>
                                <span class="text-neutral-500 text-[11px]">Senior Project Manager EO</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- 9. FAQ                                                               -->
        <!-- ===================================================================== -->


<section class="py-24 bg-neutral-900/30 border-b border-neutral-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center max-w-2xl mx-auto">
            <span class="text-amber-400 text-xs font-bold uppercase tracking-widest">Informasi Tambahan</span>
            <h2 class="text-3xl sm:text-4xl font-black mt-2 tracking-tight">Frequently Asked Questions</h2>
            <p class="text-neutral-400 text-sm mt-2">Temukan jawaban atas pertanyaan umum mengenai layanan penyediaan talent dan crew profesional dari Vibe Crew Indonesia.</p>
        </div>

        <div class="space-y-4">

            <!-- FAQ 1 -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden transition">
                <button @click="activeFaq = (activeFaq === 1 ? null : 1)" class="w-full p-5 text-left flex justify-between items-center font-bold text-sm text-white hover:text-amber-400 transition cursor-pointer">
                    <span>Bagaimana Vibe Crew memastikan kualitas talent yang ditugaskan?</span>
                    <span class="text-amber-400 text-lg font-bold" x-text="activeFaq === 1 ? '-' : '+'"></span>
                </button>
                <div x-show="activeFaq === 1" class="px-5 pb-5 text-xs text-neutral-400 leading-relaxed border-t border-neutral-800/80 pt-3" style="display: none;">
                    Setiap talent melalui proses seleksi dan kurasi berdasarkan kebutuhan proyek, termasuk verifikasi identitas, peninjauan profil, serta pengecekan portofolio atau video profil. Sebelum bertugas, talent juga mendapatkan arahan dan briefing terkait standar pelayanan, tanggung jawab, serta ketentuan pelaksanaan acara.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden transition">
                <button @click="activeFaq = (activeFaq === 2 ? null : 2)" class="w-full p-5 text-left flex justify-between items-center font-bold text-sm text-white hover:text-amber-400 transition cursor-pointer">
                    <span>Kapan waktu ideal untuk melakukan pemesanan talent?</span>
                    <span class="text-amber-400 text-lg font-bold" x-text="activeFaq === 2 ? '-' : '+'"></span>
                </button>
                <div x-show="activeFaq === 2" class="px-5 pb-5 text-xs text-neutral-400 leading-relaxed border-t border-neutral-800/80 pt-3" style="display: none;">
                    Untuk memastikan proses persiapan berjalan optimal, pemesanan disarankan dilakukan minimal 7–14 hari sebelum tanggal acara. Waktu tersebut diperlukan untuk menyesuaikan kebutuhan talent, ketersediaan personel, penjadwalan, persiapan kostum apabila diperlukan, serta koordinasi dan briefing sebelum pelaksanaan event.
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden transition">
                <button @click="activeFaq = (activeFaq === 3 ? null : 3)" class="w-full p-5 text-left flex justify-between items-center font-bold text-sm text-white hover:text-amber-400 transition cursor-pointer">
                    <span>Apakah Vibe Crew melayani penugasan di luar Jabodetabek?</span>
                    <span class="text-amber-400 text-lg font-bold" x-text="activeFaq === 3 ? '-' : '+'"></span>
                </button>
                <div x-show="activeFaq === 3" class="px-5 pb-5 text-xs text-neutral-400 leading-relaxed border-t border-neutral-800/80 pt-3" style="display: none;">
                    Ya, Vibe Crew Indonesia melayani kebutuhan penyediaan talent dan crew untuk berbagai wilayah di Indonesia. Penugasan dapat mencakup Jakarta, Bandung, Yogyakarta, Surabaya, Bali, Lombok, serta kota-kota lainnya sesuai kebutuhan proyek. Untuk penugasan di luar wilayah operasional utama, detail teknis dan kebutuhan akomodasi akan dikoordinasikan terlebih dahulu.
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden transition">
                <button @click="activeFaq = (activeFaq === 4 ? null : 4)" class="w-full p-5 text-left flex justify-between items-center font-bold text-sm text-white hover:text-amber-400 transition cursor-pointer">
                    <span>Apa saja jenis talent dan crew yang tersedia?</span>
                    <span class="text-amber-400 text-lg font-bold" x-text="activeFaq === 4 ? '-' : '+'"></span>
                </button>
                <div x-show="activeFaq === 4" class="px-5 pb-5 text-xs text-neutral-400 leading-relaxed border-t border-neutral-800/80 pt-3" style="display: none;">
                    Vibe Crew menyediakan berbagai kategori tenaga profesional, meliputi SPG, SPB, usher, event crew, MC, DJ, model, performer, translator, dan talent lainnya. Setiap kategori dapat disesuaikan dengan konsep, kebutuhan operasional, serta karakteristik acara yang diselenggarakan.
                </div>
            </div>

            <!-- FAQ 5 -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden transition">
                <button @click="activeFaq = (activeFaq === 5 ? null : 5)" class="w-full p-5 text-left flex justify-between items-center font-bold text-sm text-white hover:text-amber-400 transition cursor-pointer">
                    <span>Bagaimana proses pemesanan layanan Vibe Crew?</span>
                    <span class="text-amber-400 text-lg font-bold" x-text="activeFaq === 5 ? '-' : '+'"></span>
                </button>
                <div x-show="activeFaq === 5" class="px-5 pb-5 text-xs text-neutral-400 leading-relaxed border-t border-neutral-800/80 pt-3" style="display: none;">
                    Klien dapat menghubungi tim Vibe Crew melalui kontak yang tersedia untuk menyampaikan kebutuhan acara. Selanjutnya, tim akan melakukan konsultasi terkait jenis layanan, jumlah personel, lokasi, tanggal, durasi, dan konsep kegiatan. Setelah kebutuhan disepakati, tim akan menyampaikan penawaran serta mengoordinasikan proses pemesanan.
                </div>
            </div>

            <!-- FAQ 6 -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden transition">
                <button @click="activeFaq = (activeFaq === 6 ? null : 6)" class="w-full p-5 text-left flex justify-between items-center font-bold text-sm text-white hover:text-amber-400 transition cursor-pointer">
                    <span>Apakah klien dapat menentukan kriteria talent sesuai kebutuhan acara?</span>
                    <span class="text-amber-400 text-lg font-bold" x-text="activeFaq === 6 ? '-' : '+'"></span>
                </button>
                <div x-show="activeFaq === 6" class="px-5 pb-5 text-xs text-neutral-400 leading-relaxed border-t border-neutral-800/80 pt-3" style="display: none;">
                    Tentu. Klien dapat menyampaikan kriteria talent yang dibutuhkan, seperti pengalaman kerja, kemampuan komunikasi, penampilan, keterampilan khusus, kemampuan bahasa asing, hingga persyaratan lain yang relevan. Tim Vibe Crew akan membantu menyesuaikan kandidat berdasarkan kriteria dan ketersediaan talent.
                </div>
            </div>

            <!-- FAQ 7 -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden transition">
                <button @click="activeFaq = (activeFaq === 7 ? null : 7)" class="w-full p-5 text-left flex justify-between items-center font-bold text-sm text-white hover:text-amber-400 transition cursor-pointer">
                    <span>Apakah tersedia layanan untuk event berskala besar?</span>
                    <span class="text-amber-400 text-lg font-bold" x-text="activeFaq === 7 ? '-' : '+'"></span>
                </button>
                <div x-show="activeFaq === 7" class="px-5 pb-5 text-xs text-neutral-400 leading-relaxed border-t border-neutral-800/80 pt-3" style="display: none;">
                    Ya, Vibe Crew dapat membantu kebutuhan tenaga kerja untuk berbagai skala acara, mulai dari kegiatan promosi, pameran, konferensi, gathering perusahaan, hingga konser dan festival. Jumlah personel serta pembagian tugas akan disesuaikan dengan kebutuhan dan cakupan operasional acara.
                </div>
            </div>

            <!-- FAQ 8 -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden transition">
                <button @click="activeFaq = (activeFaq === 8 ? null : 8)" class="w-full p-5 text-left flex justify-between items-center font-bold text-sm text-white hover:text-amber-400 transition cursor-pointer">
                    <span>Bagaimana jika terdapat perubahan jadwal atau kebutuhan selama persiapan acara?</span>
                    <span class="text-amber-400 text-lg font-bold" x-text="activeFaq === 8 ? '-' : '+'"></span>
                </button>
                <div x-show="activeFaq === 8" class="px-5 pb-5 text-xs text-neutral-400 leading-relaxed border-t border-neutral-800/80 pt-3" style="display: none;">
                    Klien dapat menginformasikan perubahan jadwal, jumlah personel, atau kebutuhan teknis lainnya kepada tim Vibe Crew. Setiap perubahan akan ditinjau berdasarkan kesepakatan kerja, ketersediaan talent, dan waktu pemberitahuan agar penyesuaian dapat dikoordinasikan dengan baik sebelum acara berlangsung.
                </div>
            </div>

        </div>
    </div>
</section>



        <!-- ===================================================================== -->
        <!-- SECTION: ARTIKEL & JURNAL TERBARU DI HALAMAN UTAMA                    -->
        <!-- ===================================================================== -->
        <section class="py-24 bg-neutral-900/10 border-b border-neutral-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                    <div>
                        <span class="text-amber-400 text-xs font-bold uppercase tracking-widest">Wawasan & Panduan</span>
                        <h2 class="text-3xl sm:text-4xl font-black mt-2 tracking-tight">Artikel & Jurnal Terbaru</h2>
                        <p class="text-neutral-400 text-sm mt-2">Tips operasional, standar korporat, dan informasi terkini seputar dunia event.</p>
                    </div>
                    <div class="flex items-center gap-3">
                        @auth
                            <!-- @if(Auth::user())
                                <a href="{{ route('blog.create') }}" class="px-5 py-3 bg-neutral-900 hover:bg-neutral-800 text-amber-400 font-bold rounded-2xl text-xs border border-amber-500/30 transition shadow">
                                    + Tulis Artikel Baru (Admin)
                                </a>
                            @endif -->
                        @endauth
                        <a href="{{ route('blog.index') }}" class="px-6 py-3 bg-amber-500 hover:bg-amber-400 text-neutral-950 font-extrabold rounded-2xl text-xs transition shadow-lg">
                            Lihat Semua Artikel →
                        </a>
                    </div>
                </div>

                @php
                    $latestPosts = \App\Models\Article::latest()->take(3)->get();
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @forelse($latestPosts as $post)
                        <article class="rounded-3xl bg-neutral-900 border border-neutral-800 overflow-hidden shadow-2xl hover:border-amber-500/50 transition duration-300 flex flex-col justify-between group">

                            <div class="relative h-52 overflow-hidden bg-neutral-950">
                                @if($post->image && file_exists(public_path('storage/' . $post->image)))
                                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-neutral-950 text-amber-500 font-bold text-sm">VIBE CREW</div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-neutral-950 via-transparent to-transparent opacity-80"></div>
                                <div class="absolute top-4 left-4">
                                    <span class="bg-amber-500 text-neutral-950 font-extrabold text-[10px] px-3 py-1 rounded-full uppercase tracking-wider">
                                        {{ $post->category }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                                <div class="space-y-2">
                                    <span class="text-[11px] text-neutral-500 font-medium">{{ $post->created_at->format('d M Y') }} • {{ $post->read_time }}</span>
                                    <h3 class="text-base font-bold text-white group-hover:text-amber-400 transition line-clamp-2 leading-snug">
                                        {{ $post->title }}
                                    </h3>
                                    <p class="text-xs text-neutral-400 line-clamp-2 leading-relaxed">
                                        {{ $post->excerpt }}
                                    </p>
                                </div>

                                <div class="pt-4 border-t border-neutral-800/80">
                                    <a href="{{ route('blog.show', $post->slug) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-400 hover:text-amber-300 transition">
                                        <span>Baca Artikel</span>
                                        <svg class="w-3.5 h-3.5 transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>

                        </article>
                    @empty
                        <div class="col-span-3 py-12 text-center text-neutral-500 text-xs">
                            Belum ada artikel yang dipublikasikan di beranda.
                        </div>
                    @endforelse
                </div>

            </div>
        </section>

        <!-- ===================================================================== -->
        <!-- 10. FOOTER                                                           -->
                 <!-- ===================================================================== -->
        <footer id="kontak" class="bg-neutral-950 text-neutral-400 text-xs border-t border-neutral-800 pt-16 pb-12 relative overflow-hidden">
            <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[600px] h-[200px] bg-amber-500/5 rounded-full blur-[120px] pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-12">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-10">

                    <div class="space-y-4 md:col-span-1">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('storage/images/logo-crew.png') }}" alt="Vibe Crew Logo" class="h-10 w-auto object-contain">
                            <span class="font-black text-white text-base tracking-wider">VIBE CREW</span>
                        </div>

                        <p class="text-neutral-400 leading-relaxed text-xs">
                            Penyedia talent dan Crew event profesional terdepan di Indonesia untuk solusi tenaga kerja event korporat & pameran skala nasional.
                        </p>
                    </div>

                    <div class="space-y-3">
                        <h4 class="text-white font-bold uppercase tracking-wider text-xs border-b border-neutral-800 pb-2">Menu Utama</h4>
                        <ul class="space-y-2">
                            <li><a href="#tentang-kami" class="hover:text-amber-400 transition">Tentang Kami</a></li>
                            <li><a href="#katalog-talent" class="hover:text-amber-400 transition">Direktori Talent</a></li>
                            <li><a href="{{ route('dashboard') }}" class="hover:text-amber-400 transition">Dashboard Admin</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-amber-400 transition">Pendaftaran Kru Baru</a></li>
                        </ul>
                    </div>

                    <div class="space-y-3">
                        <h4 class="text-white font-bold uppercase tracking-wider text-xs border-b border-neutral-800 pb-2">Kategori Talent</h4>
                        
<ul class="space-y-2">
    <li><span class="text-neutral-500">MC & Host</span></li>
    <li><span class="text-neutral-500">Usher & Registration</span></li>
    <li><span class="text-neutral-500">SPG & SPB</span></li>
    <li><span class="text-neutral-500">Event Crew & Runner</span></li>
    <li><span class="text-neutral-500">Model & Talent</span></li>
    <li><span class="text-neutral-500">LO & Liaison Officer</span></li>
</ul>

                    </div>

                    <div class="space-y-3">
                        <h4 class="text-white font-bold uppercase tracking-wider text-xs border-b border-neutral-800 pb-2">Kantor & Kontak</h4>
                        <p class="text-neutral-400 leading-relaxed">
                            Jl. Sudirman Kav. 52-53, Jakarta Selatan, DKI Jakarta 12190<br>
                            WhatsApp: 0857-7105-9049<br>
                            Email: ferdianklickho9@gmail.com
                        </p>

                        <div class="pt-2">
                            <a href="https://wa.me/6285771059049" target="_blank" rel="noopener noreferrer" class="inline-block px-4 py-2 bg-neutral-900 hover:bg-neutral-800 text-amber-400 font-bold rounded-xl border border-amber-500/30 transition transform hover:scale-105">
                                Hubungi via WhatsApp
                            </a>
                        </div>
                    </div>

                </div>

                <div class="pt-8 border-t border-neutral-800/80 flex flex-col sm:flex-row justify-between items-center gap-4 text-center sm:text-left">
                    <p class="text-[11px] text-neutral-500">
                        &copy; 2026 Vibe Crew Indonesia. All Rights Reserved. Designed with Professional Excellence.
                    </p>

                    <div class="flex items-center gap-6 text-[11px] text-neutral-500">
                        <span class="hover:text-amber-400 transition cursor-pointer">Kebijakan Privasi</span>
                        <span class="hover:text-amber-400 transition cursor-pointer">Syarat & Ketentuan</span>
                    </div>
                </div>
            </div>
        </footer>

        <!-- ===================================================================== -->
        <!-- MODAL DETAIL TALENT                                                   -->
        <!-- ===================================================================== -->
        <div
            x-show="detailModal"
            x-cloak
            x-transition.opacity
            @click.self="detailModal = false"
            class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/85 p-3 sm:p-6 overflow-y-auto"
            style="display: none;"
        >

            <div
                x-show="detailModal"
                x-transition
                class="bg-neutral-900 border border-neutral-800 rounded-3xl max-w-3xl w-full p-6 sm:p-8 shadow-2xl my-6 max-h-[90vh] flex flex-col text-white"
            >

                <!-- HEADER MODAL -->
                <div class="flex justify-between items-center pb-4 border-b border-neutral-800 shrink-0">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-amber-400 tracking-wider">
                            Informasi Lengkap & Portofolio
                        </span>

                        <h3 class="text-xl font-black text-white" x-text="talent.name || 'Detail Talent'"></h3>
                    </div>

                    <button type="button" @click="detailModal = false" class="text-neutral-400 hover:text-white font-bold p-2 cursor-pointer">
                        ✕
                    </button>
                </div>

                <!-- ISI MODAL -->
                <div class="overflow-y-auto my-4 space-y-6 flex-1 pr-2 text-xs sm:text-sm">

                    <!-- VIDEO PROFIL -->
                    <template x-if="talent.video_profile">
                        <div class="space-y-2">
                            <h4 class="text-xs uppercase font-bold text-amber-400">
                                Video Profil Talent
                            </h4>

                            <div class="rounded-2xl overflow-hidden border border-neutral-800 bg-neutral-950 aspect-video shadow-lg">
                                <video
                                    controls
                                    playsinline
                                    class="w-full h-full object-cover"
                                    :src="'/storage/' + String(talent.video_profile).replace(/^\/?storage\//, '')"
                                ></video>
                            </div>
                        </div>
                    </template>

                    <!-- GALERI FOTO -->
                    <div>
                        <h4 class="text-xs uppercase font-bold text-neutral-400 mb-3">
                            Galeri & Dokumentasi Aktivitas
                        </h4>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

                            <div class="space-y-1">
                                <span class="text-[10px] text-neutral-500">Foto Selfie</span>

                                <template x-if="talent.selfie_photo">
                                    <img
                                        :src="'/storage/' + String(talent.selfie_photo).replace(/^\/?storage\//, '')"
                                        alt="Foto selfie talent"
                                        class="w-full h-48 object-cover rounded-2xl border border-neutral-800 shadow"
                                    >
                                </template>
                            </div>

                            <div class="space-y-1">
                                <span class="text-[10px] text-neutral-500">Foto Full Body</span>

                                <template x-if="talent.fullbody_photo">
                                    <img
                                        :src="'/storage/' + String(talent.fullbody_photo).replace(/^\/?storage\//, '')"
                                        alt="Foto full body talent"
                                        class="w-full h-48 object-cover rounded-2xl border border-neutral-800 shadow"
                                    >
                                </template>
                            </div>

                            <div class="space-y-1">
                                <span class="text-[10px] text-neutral-500">Foto Dokumentasi Event</span>

                                <template x-if="talent.action_photo">
                                    <img
                                        :src="'/storage/' + String(talent.action_photo).replace(/^\/?storage\//, '')"
                                        alt="Foto dokumentasi event talent"
                                        class="w-full h-48 object-cover rounded-2xl border border-neutral-800 shadow"
                                    >
                                </template>
                            </div>

                        </div>
                    </div>

                    <!-- INFORMASI TALENT -->
                    <div class="bg-neutral-950 border border-neutral-800 p-4 rounded-2xl grid grid-cols-2 sm:grid-cols-4 gap-4">

                        <div>
                            <span class="text-neutral-500 text-[10px] uppercase block">Nama Panggilan</span>
                            <strong class="text-white text-sm" x-text="talent.nickname || '-'"></strong>
                        </div>

                        <div>
                            <span class="text-neutral-500 text-[10px] uppercase block">Usia</span>
                            <strong class="text-white text-sm" x-text="(talent.age || '-') + ' Tahun'"></strong>
                        </div>

                        <div>
                            <span class="text-neutral-500 text-[10px] uppercase block">Tinggi / Berat</span>
                            <strong class="text-white text-sm" x-text="(talent.height || '-') + ' cm / ' + (talent.weight || '-') + ' kg'"></strong>
                        </div>

                        <div>
                            <span class="text-neutral-500 text-[10px] uppercase block">Domisili Kota</span>
                            <strong class="text-white text-sm" x-text="talent.city || '-'"></strong>
                        </div>

                    </div>

                    <!-- BIO -->
                    <div class="space-y-1">
                        <span class="text-neutral-500 text-[10px] uppercase block font-bold">
                            Bio & Riwayat Pengalaman Event
                        </span>

                        <div
                            class="bg-neutral-950 p-4 rounded-2xl border border-neutral-800 text-neutral-300 leading-relaxed whitespace-pre-line break-words"
                            x-text="talent.bio || 'Belum ada informasi bio dan pengalaman.'"
                        ></div>
                    </div>

                </div>

                <!-- FOOTER MODAL -->
                <div class="pt-4 border-t border-neutral-800 flex flex-col sm:flex-row justify-between items-center gap-3 shrink-0">

                    <a
                        :href="'https://wa.me/6285771059049?text=' + encodeURIComponent('Halo Tim Vibe Crew Indonesia, kami tertarik menggunakan jasa kru ' + (talent.name || '') + ' (' + (talent.nickname || '') + ') untuk kebutuhan event.')"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="w-full sm:w-auto px-6 py-3 bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold rounded-xl text-xs transition text-center shadow-lg"
                    >
                        Booking Jadwal Crew via WhatsApp
                    </a>

                    <button
                        type="button"
                        @click="detailModal = false"
                        class="w-full sm:w-auto px-5 py-3 bg-neutral-800 hover:bg-neutral-700 text-white font-bold rounded-xl text-xs cursor-pointer transition"
                    >
                        Tutup
                    </button>

                </div>

            </div>
        </div>

    </div>
</x-app-layout>

<style>
[x-cloak] {
    display: none !important;
}

@keyframes marquee {
    0% {
        transform: translateX(0%);
    }

    100% {
        transform: translateX(-50%);
    }
}

.animate-marquee {
    display: inline-block;
    animation: marquee 25s linear infinite;
}

.animate-marquee:hover {
    animation-play-state: paused;
}
</style>