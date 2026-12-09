
<x-app-layout>
    <div
        class="min-h-screen bg-neutral-950 text-white py-6 sm:py-10"
        x-data="{
            activeTab: 'events',
            editModal: false
        }"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- HEADER DASHBOARD -->
            <section class="relative overflow-hidden rounded-3xl border border-neutral-800 bg-neutral-900 shadow-2xl">

                <div class="absolute inset-0 pointer-events-none">
                    <div class="absolute -top-24 -right-20 w-72 h-72 bg-amber-500/10 blur-3xl rounded-full"></div>
                    <div class="absolute -bottom-32 left-1/3 w-72 h-72 bg-amber-500/5 blur-3xl rounded-full"></div>
                </div>

                <div class="relative p-5 sm:p-8 lg:p-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">

                    <div class="flex items-center gap-4 sm:gap-5 min-w-0">

                        <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-neutral-800 border border-neutral-700 flex items-center justify-center overflow-hidden shrink-0">
                            @if($talent->selfie_photo)
                                <img
                                    src="{{ Storage::url($talent->selfie_photo) }}"
                                    alt="{{ $talent->name }}"
                                    class="w-full h-full object-contain"
                                >
                            @else
                                <span class="text-2xl font-black text-amber-400">
                                    {{ strtoupper(substr($talent->name, 0, 1)) }}
                                </span>
                            @endif
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-3">
                                <span class="px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-[10px] sm:text-xs font-bold">
                                    Akun Terverifikasi
                                </span>

                                <span class="text-[10px] sm:text-xs text-neutral-500">
                                    Talent Vibe Crew Indonesia
                                </span>
                            </div>

                            <h1 class="text-xl sm:text-3xl font-black tracking-tight break-words">
                                Selamat datang, {{ $talent->name }}
                            </h1>

                            <p class="text-xs sm:text-sm text-neutral-400 mt-3 leading-relaxed">
                                Kelola informasi profil dan temukan peluang pekerjaan event terbaru.
                            </p>
                        </div>

                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 shrink-0">

                        <button
                            type="button"
                            @click="editModal = true"
                            class="px-5 py-3 bg-amber-500 hover:bg-amber-400 text-neutral-950 font-bold rounded-xl text-xs sm:text-sm transition shadow-lg shadow-amber-500/10"
                        >
                            Edit Profil
                        </button>

                        <a
                            href="#profile-section"
                            @click="activeTab = 'profile'"
                            class="px-5 py-3 bg-neutral-800 hover:bg-neutral-700 border border-neutral-700 text-white font-semibold rounded-xl text-xs sm:text-sm transition text-center"
                        >
                            Lihat Portofolio
                        </a>

                    </div>

                </div>
            </section>


            <!-- NOTIFIKASI SISTEM -->
            @if(session('success'))
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400">
                    <div class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center shrink-0">
                        <span class="font-bold">✓</span>
                    </div>

                    <div>
                        <p class="text-sm font-bold">Berhasil</p>
                        <p class="text-xs mt-2 text-emerald-300/80 leading-relaxed">
                            {{ session('success') }}
                        </p>
                    </div>
                </div>
            @endif


            <!-- NAVIGASI DASHBOARD -->
            <section class="space-y-5">

                <div>
                    <h2 class="text-lg sm:text-xl font-bold">
                        Dashboard Talent
                    </h2>

                    <p class="text-xs text-neutral-500 mt-2 leading-relaxed">
                        Pusat informasi dan pengelolaan akun talent.
                    </p>
                </div>

                <div class="flex gap-2 border-b border-neutral-800 overflow-x-auto">

                    <button
                        type="button"
                        @click="activeTab = 'events'"
                        :class="activeTab === 'events'
                            ? 'text-amber-400 border-amber-400'
                            : 'text-neutral-500 border-transparent hover:text-white'"
                        class="px-4 sm:px-5 py-3 text-xs sm:text-sm font-bold border-b-2 whitespace-nowrap transition"
                    >
                        Peluang Event
                    </button>

                    <button
                        type="button"
                        @click="activeTab = 'applications'"
                        :class="activeTab === 'applications'
                            ? 'text-amber-400 border-amber-400'
                            : 'text-neutral-500 border-transparent hover:text-white'"
                        class="px-4 sm:px-5 py-3 text-xs sm:text-sm font-bold border-b-2 whitespace-nowrap transition"
                    >
                        Riwayat Lamaran
                        <span class="ml-1 text-amber-400">
                            {{ $applications->count() }}
                        </span>
                    </button>

                    <button
                        type="button"
                        @click="activeTab = 'notifications'"
                        :class="activeTab === 'notifications'
                            ? 'text-amber-400 border-amber-400'
                            : 'text-neutral-500 border-transparent hover:text-white'"
                        class="px-4 sm:px-5 py-3 text-xs sm:text-sm font-bold border-b-2 whitespace-nowrap transition"
                    >
                        Notifikasi

                        @if($unreadNotifications->count() > 0)
                            <span class="ml-1 px-2 py-0.5 rounded-full bg-amber-500 text-neutral-950 text-[10px]">
                                {{ $unreadNotifications->count() }}
                            </span>
                        @endif
                    </button>

                    <button
                        type="button"
                        @click="activeTab = 'history'"
                        :class="activeTab === 'history'
                            ? 'text-amber-400 border-amber-400'
                            : 'text-neutral-500 border-transparent hover:text-white'"
                        class="px-4 sm:px-5 py-3 text-xs sm:text-sm font-bold border-b-2 whitespace-nowrap transition"
                    >
                        Riwayat Pekerjaan
                    </button>

                    <button
                        type="button"
                        @click="activeTab = 'profile'"
                        :class="activeTab === 'profile'
                            ? 'text-amber-400 border-amber-400'
                            : 'text-neutral-500 border-transparent hover:text-white'"
                        class="px-4 sm:px-5 py-3 text-xs sm:text-sm font-bold border-b-2 whitespace-nowrap transition"
                    >
                        Portofolio Saya
                    </button>

                </div>
            </section>


            <!-- ====================================================== -->
            <!-- TAB 1: PELUANG EVENT -->
            <!-- ====================================================== -->

            <section x-show="activeTab === 'events'" x-cloak class="space-y-6">

                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">

                    <div>
                        <h3 class="text-lg font-bold text-white">
                            Event Tersedia
                        </h3>

                        <p class="text-xs text-neutral-500 mt-2 leading-relaxed">
                            Temukan pekerjaan dan ajukan lamaran pada event yang sesuai.
                        </p>
                    </div>

                    <div class="text-xs text-neutral-400 bg-neutral-900 border border-neutral-800 px-4 py-3 rounded-xl">
                        Total event:
                        <span class="text-amber-400 font-bold">
                            {{ isset($upcomingEvents) ? $upcomingEvents->count() : 0 }}
                        </span>
                    </div>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                    @forelse($upcomingEvents as $event)

                        <article class="group bg-neutral-900 border border-neutral-800 hover:border-amber-500/40 rounded-2xl p-5 sm:p-6 flex flex-col justify-between gap-5 transition duration-300 shadow-lg">

                            <div class="space-y-5">

                                <div class="flex justify-between items-start gap-3">

                                    <div class="w-11 h-11 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                                        </svg>
                                    </div>

                                    <span class="px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[10px] font-bold">
                                        Open Recruitment
                                    </span>

                                </div>

                                <div>
                                    <p class="text-[11px] font-semibold text-amber-400">
                                        {{ $event->date }}
                                    </p>

                                    <h4 class="text-lg font-bold text-white mt-3 leading-snug group-hover:text-amber-400 transition break-words">
                                        {{ $event->title }}
                                    </h4>

                                    <p class="text-xs text-neutral-400 mt-3 leading-relaxed">
                                        {{ $event->location }}
                                    </p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                                    <div class="bg-neutral-950 border border-neutral-800 rounded-xl p-4 min-w-0">
                                        <p class="text-[10px] text-neutral-500 uppercase font-semibold">
                                            Kebutuhan Role
                                        </p>

                                        <p class="text-xs text-white font-bold mt-3 break-words">
                                            {{ $event->role_needed }}
                                        </p>
                                    </div>

                                    <div class="bg-neutral-950 border border-neutral-800 rounded-xl p-4 min-w-0">
                                        <p class="text-[10px] text-neutral-500 uppercase font-semibold">
                                            Estimasi Fee
                                        </p>

                                        <p class="text-xs text-emerald-400 font-bold mt-3 break-words">
                                            {{ $event->fee }}
                                        </p>
                                    </div>

                                </div>

                                <details class="group/detail">
                                    <summary class="cursor-pointer list-none flex items-center justify-between gap-3 bg-neutral-950 border border-neutral-800 hover:border-amber-500/40 rounded-xl px-4 py-4 text-xs font-semibold text-amber-400 transition">
                                        Lihat Detail Event
                                        <span class="group-open/detail:rotate-180 transition">⌄</span>
                                    </summary>

                                    <div class="mt-3 p-4 sm:p-5 rounded-xl bg-neutral-950 border border-neutral-800 space-y-4">

                                        <div>
                                            <p class="text-[10px] text-neutral-500 uppercase font-bold">Nama Event</p>
                                            <p class="text-sm text-white mt-2 break-words">{{ $event->title }}</p>
                                        </div>

                                        <div>
                                            <p class="text-[10px] text-neutral-500 uppercase font-bold">Tanggal</p>
                                            <p class="text-xs text-neutral-300 mt-2">{{ $event->date }}</p>
                                        </div>

                                        <div>
                                            <p class="text-[10px] text-neutral-500 uppercase font-bold">Lokasi</p>
                                            <p class="text-xs text-neutral-300 mt-2 break-words">{{ $event->location }}</p>
                                        </div>

                                        <div>
                                            <p class="text-[10px] text-neutral-500 uppercase font-bold">Posisi yang Dibutuhkan</p>
                                            <p class="text-xs text-neutral-300 mt-2">{{ $event->role_needed }}</p>
                                        </div>

                                        <div>
                                            <p class="text-[10px] text-neutral-500 uppercase font-bold">Fee</p>
                                            <p class="text-xs text-emerald-400 font-bold mt-2">{{ $event->fee }}</p>
                                        </div>

                                        <div>
                                            <p class="text-[10px] text-neutral-500 uppercase font-bold">Kuota</p>
                                            <p class="text-xs text-neutral-300 mt-2">
                                                {{ $event->quota ?? '-' }} orang
                                            </p>
                                        </div>

                                    </div>
                                </details>

                            </div>

                            <div class="pt-5 border-t border-neutral-800">

                                @if(in_array($event->id, $appliedEventIds ?? []))

                                    <button
                                        type="button"
                                        disabled
                                        class="w-full py-3.5 bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 font-bold text-xs rounded-xl cursor-not-allowed"
                                    >
                                        Lamaran Sudah Dikirim
                                    </button>

                                @else

                                    <form action="{{ route('talent.event.apply', $event->id) }}" method="POST">
                                        @csrf

                                        <button
                                            type="submit"
                                            class="w-full py-3.5 bg-amber-500 hover:bg-amber-400 text-neutral-950 font-bold text-xs rounded-xl transition shadow-lg shadow-amber-500/10"
                                        >
                                            Ajukan Lamaran
                                        </button>
                                    </form>

                                @endif

                            </div>

                        </article>

                    @empty

                        <div class="col-span-full bg-neutral-900 border border-neutral-800 rounded-2xl p-10 sm:p-16 text-center">

                            <div class="w-16 h-16 mx-auto rounded-2xl bg-neutral-800 flex items-center justify-center mb-6">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-neutral-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                                </svg>
                            </div>

                            <h4 class="text-base font-bold text-white">
                                Belum Ada Event Tersedia
                            </h4>

                            <p class="text-xs text-neutral-500 mt-3 max-w-sm mx-auto leading-relaxed">
                                Saat ini belum ada lowongan event yang dibuka oleh admin. Silakan periksa kembali secara berkala.
                            </p>

                        </div>

                    @endforelse

                </div>

            </section>


            <!-- ====================================================== -->
            <!-- TAB 2: RIWAYAT LAMARAN -->
            <!-- ====================================================== -->

            <section x-show="activeTab === 'applications'" x-cloak class="space-y-6">

                <div>
                    <h3 class="text-lg font-bold">Riwayat Lamaran</h3>
                    <p class="text-xs text-neutral-500 mt-2 leading-relaxed">
                        Pantau seluruh proses lamaran event yang pernah Anda ajukan.
                    </p>
                </div>

                <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden">

                    @forelse($applications as $application)

                        <div class="p-5 sm:p-6 border-b border-neutral-800 last:border-0 flex flex-col sm:flex-row sm:items-center justify-between gap-5">

                            <div class="min-w-0">
                                <h4 class="text-sm font-bold text-white break-words">
                                    {{ $application->event->title ?? 'Event tidak tersedia' }}
                                </h4>

                                <p class="text-xs text-neutral-500 mt-3 leading-relaxed">
                                    {{ $application->event->date ?? '-' }}
                                    ·
                                    {{ $application->event->location ?? '-' }}
                                </p>

                                <p class="text-[10px] text-neutral-600 mt-3">
                                    Diajukan pada:
                                    {{ $application->created_at->format('d M Y, H:i') }}
                                </p>
                            </div>

                            <div class="shrink-0">
                                @if($application->completed_at)
                                    <span class="inline-flex px-3 py-2 rounded-lg bg-blue-500/10 border border-blue-500/20 text-blue-400 text-[10px] font-bold">
                                        Pekerjaan Selesai
                                    </span>
                                @elseif($application->status === 'accepted')
                                    <span class="inline-flex px-3 py-2 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-[10px] font-bold">
                                        Diterima
                                    </span>
                                @elseif($application->status === 'rejected')
                                    <span class="inline-flex px-3 py-2 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400 text-[10px] font-bold">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex px-3 py-2 rounded-lg bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-bold">
                                        Menunggu Seleksi
                                    </span>
                                @endif
                            </div>

                        </div>

                    @empty

                        <div class="p-10 sm:p-14 text-center">
                            <h4 class="text-sm font-bold text-white">Belum Ada Riwayat Lamaran</h4>
                            <p class="text-xs text-neutral-500 mt-3 leading-relaxed">
                                Lamaran event yang Anda ajukan akan muncul di halaman ini.
                            </p>
                        </div>

                    @endforelse

                </div>

            </section>


            <!-- ====================================================== -->
            <!-- TAB 3: NOTIFIKASI -->
            <!-- ====================================================== -->

            <section x-show="activeTab === 'notifications'" x-cloak class="space-y-6">

                <div>
                    <h3 class="text-lg font-bold">Notifikasi Lamaran</h3>
                    <p class="text-xs text-neutral-500 mt-2 leading-relaxed">
                        Informasi terbaru mengenai hasil seleksi lamaran event Anda.
                    </p>
                </div>

                <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden">

                    @forelse($allNotifications as $notification)

                        <div class="p-5 sm:p-6 border-b border-neutral-800 last:border-0 flex gap-4">

                            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0
                                {{ $notification->read_at ? 'bg-neutral-800 text-neutral-400' : 'bg-amber-500/10 text-amber-400' }}">
                                <span class="font-bold">!</span>
                            </div>

                            <div class="flex-1 min-w-0">

                                <div class="flex flex-wrap items-center gap-2">
                                    <h4 class="text-sm font-bold text-white break-words">
                                        {{ $notification->data['title'] ?? 'Notifikasi' }}
                                    </h4>

                                    @if(!$notification->read_at)
                                        <span class="px-2 py-1 rounded-full bg-amber-500/10 text-amber-400 text-[9px] font-bold">
                                            BARU
                                        </span>
                                    @endif
                                </div>

                                <p class="text-xs text-neutral-400 mt-3 leading-7 break-words [overflow-wrap:anywhere]">
                                    {{ $notification->data['message'] ?? '' }}
                                </p>

                                <p class="text-xs text-amber-400 mt-3 break-words">
                                    {{ $notification->data['event_title'] ?? '' }}
                                </p>

                                <p class="text-[10px] text-neutral-600 mt-3">
                                    {{ $notification->created_at->format('d M Y, H:i') }}
                                </p>

                                @if(!$notification->read_at)
                                    <form
                                        action="{{ route('talent.notifications.read', $notification->id) }}"
                                        method="POST"
                                        class="mt-4"
                                    >
                                        @csrf

                                        <button
                                            type="submit"
                                            class="text-xs text-amber-400 hover:text-amber-300 font-bold"
                                        >
                                            Tandai sudah dibaca
                                        </button>
                                    </form>
                                @endif

                            </div>

                        </div>

                    @empty

                        <div class="p-10 sm:p-14 text-center">
                            <h4 class="text-sm font-bold text-white">
                                Belum Ada Notifikasi
                            </h4>

                            <p class="text-xs text-neutral-500 mt-3 leading-relaxed">
                                Notifikasi perubahan status lamaran akan muncul di sini.
                            </p>
                        </div>

                    @endforelse

                </div>

            </section>


            <!-- ====================================================== -->
            <!-- TAB 4: RIWAYAT PEKERJAAN -->
            <!-- ====================================================== -->

            <section x-show="activeTab === 'history'" x-cloak class="space-y-6">

                <div>
                    <h3 class="text-lg font-bold">Riwayat Pekerjaan</h3>
                    <p class="text-xs text-neutral-500 mt-2 leading-relaxed">
                        Daftar event yang telah Anda selesaikan bersama Vibe Crew Indonesia.
                    </p>
                </div>

                <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden">

                    @forelse($completedJobs as $job)

                        <div class="p-5 sm:p-6 border-b border-neutral-800 last:border-0">

                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5">

                                <div class="min-w-0">
                                    <h4 class="text-sm font-bold text-white break-words">
                                        {{ $job->event->title ?? 'Event tidak tersedia' }}
                                    </h4>

                                    <p class="text-xs text-neutral-400 mt-3">
                                        {{ $job->event->location ?? '-' }}
                                    </p>

                                    <p class="text-xs text-neutral-500 mt-2">
                                        Tanggal event: {{ $job->event->date ?? '-' }}
                                    </p>

                                    <p class="text-xs text-neutral-500 mt-2">
                                        Fee: {{ $job->event->fee ?? '-' }}
                                    </p>

                                    <p class="text-[10px] text-neutral-600 mt-3">
                                        Diselesaikan:
                                        {{ $job->completed_at ? $job->completed_at->format('d M Y, H:i') : '-' }}
                                    </p>
                                </div>

                                <span class="inline-flex px-3 py-2 rounded-lg bg-blue-500/10 border border-blue-500/20 text-blue-400 text-[10px] font-bold shrink-0">
                                    SELESAI
                                </span>

                            </div>

                        </div>

                    @empty

                        <div class="p-10 sm:p-14 text-center">
                            <h4 class="text-sm font-bold text-white">
                                Belum Ada Riwayat Pekerjaan
                            </h4>

                            <p class="text-xs text-neutral-500 mt-3 leading-relaxed">
                                Pekerjaan yang sudah selesai akan tercatat di halaman ini.
                            </p>
                        </div>

                    @endforelse

                </div>

            </section>


            <!-- ====================================================== -->
            <!-- TAB 5: PORTOFOLIO -->
            <!-- ====================================================== -->

            <section
                id="profile-section"
                x-show="activeTab === 'profile'"
                x-cloak
                class="space-y-7"
            >

                <!-- JUDUL PORTOFOLIO -->
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-5">

                    <div class="min-w-0 space-y-2">
                        <h3 class="text-lg sm:text-xl font-bold text-white">
                            Portofolio Profesional
                        </h3>

                        <p class="text-xs text-neutral-500 leading-relaxed">
                            Informasi identitas, kemampuan, dan dokumen pendukung Anda.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="editModal = true"
                        class="px-4 py-3 bg-neutral-900 border border-neutral-700 hover:border-amber-500/50 text-amber-400 rounded-xl text-xs font-bold transition shrink-0"
                    >
                        Perbarui Portofolio
                    </button>

                </div>


                <!-- KELENGKAPAN PORTOFOLIO -->
                <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-5 sm:p-6 space-y-5">

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">

                        <div class="space-y-2">
                            <h4 class="text-sm font-bold text-white">
                                Kelengkapan Portofolio
                            </h4>

                            <p class="text-xs text-neutral-500 leading-relaxed">
                                Lengkapi informasi dan dokumen agar profil Anda lebih siap untuk proses seleksi.
                            </p>
                        </div>

                        <span class="text-2xl font-black text-amber-400 shrink-0">
                            {{ $portfolioPercentage }}%
                        </span>

                    </div>

                    <div class="w-full h-2.5 rounded-full bg-neutral-800 overflow-hidden">
                        <div
                            class="h-full rounded-full bg-amber-500 transition-all duration-500"
                            style="width: {{ $portfolioPercentage }}%"
                        ></div>
                    </div>

                    <p class="text-[11px] text-neutral-500 leading-relaxed">
                        {{ $portfolioPercentage == 100
                            ? 'Portofolio Anda sudah lengkap.'
                            : 'Masih ada informasi atau dokumen yang perlu dilengkapi.' }}
                    </p>

                </div>


                <!-- PROFIL UTAMA -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <!-- FOTO PROFIL -->
                    <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-5 sm:p-6">

                        <div class="flex flex-col items-center text-center">

                            <div class="w-full max-w-[220px] aspect-square rounded-2xl overflow-hidden border border-neutral-700 bg-neutral-950 flex items-center justify-center">

                                @if($talent->selfie_photo)
                                    <img
                                        src="{{ Storage::url($talent->selfie_photo) }}"
                                        alt="Foto profil {{ $talent->name }}"
                                        class="w-full h-full object-contain"
                                    >
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-4xl font-black text-amber-400">
                                        {{ strtoupper(substr($talent->name, 0, 1)) }}
                                    </div>
                                @endif

                            </div>

                            <h4 class="text-lg font-bold text-white mt-6 break-words">
                                {{ $talent->name }}
                            </h4>

                            <p class="text-xs text-amber-400 mt-2">
                                {{ $talent->nickname ?: 'Talent Vibe Crew' }}
                            </p>

                            <div class="mt-5 px-4 py-2 bg-emerald-500/10 border border-emerald-500/20 rounded-full">
                                <span class="text-[10px] font-bold text-emerald-400">
                                    APPROVED TALENT
                                </span>
                            </div>

                            <div class="w-full border-t border-neutral-800 mt-6 pt-6 grid grid-cols-2 gap-5">

                                <div class="min-w-0">
                                    <p class="text-[10px] text-neutral-500 uppercase font-semibold">
                                        Domisili
                                    </p>
                                    <p class="text-xs text-white font-semibold mt-3 break-words">
                                        {{ $talent->city ?: '-' }}
                                    </p>
                                </div>

                                <div class="min-w-0">
                                    <p class="text-[10px] text-neutral-500 uppercase font-semibold">
                                        Pengalaman
                                    </p>
                                    <p class="text-xs text-white font-semibold mt-3 break-words">
                                        {{ $talent->experience_years ?: '-' }}
                                    </p>
                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- INFORMASI PERSONAL -->
                    <div class="min-w-0 lg:col-span-2 bg-neutral-900 border border-neutral-800 rounded-2xl p-5 sm:p-7">

                        <div class="flex items-center justify-between gap-3 border-b border-neutral-800 pb-5 mb-7">
                            <div>
                                <h4 class="font-bold text-white">
                                    Informasi Personal
                                </h4>
                                <p class="text-[11px] text-neutral-500 mt-2 leading-relaxed">
                                    Data identitas dan informasi dasar talent.
                                </p>
                            </div>

                            <div class="w-9 h-9 rounded-xl bg-neutral-800 flex items-center justify-center text-amber-400 shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0"/>
                                </svg>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-10 gap-y-7">

                            <div class="min-w-0">
                                <p class="text-[10px] text-neutral-500 uppercase font-bold tracking-wider">
                                    Nama Lengkap
                                </p>
                                <p class="text-sm text-white font-semibold mt-3 leading-relaxed break-words">
                                    {{ $talent->name ?: '-' }}
                                </p>
                            </div>

                            <div class="min-w-0">
                                <p class="text-[10px] text-neutral-500 uppercase font-bold tracking-wider">
                                    Nama Panggilan
                                </p>
                                <p class="text-sm text-white font-semibold mt-3 leading-relaxed break-words">
                                    {{ $talent->nickname ?: '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-[10px] text-neutral-500 uppercase font-bold tracking-wider">
                                    Usia
                                </p>
                                <p class="text-sm text-white font-semibold mt-3 leading-relaxed">
                                    {{ $talent->age ? $talent->age . ' Tahun' : '-' }}
                                </p>
                            </div>

                            <div class="min-w-0">
                                <p class="text-[10px] text-neutral-500 uppercase font-bold tracking-wider">
                                    Domisili Kota
                                </p>
                                <p class="text-sm text-white font-semibold mt-3 leading-relaxed break-words">
                                    {{ $talent->city ?: '-' }}
                                </p>
                            </div>

                            <div class="min-w-0">
                                <p class="text-[10px] text-neutral-500 uppercase font-bold tracking-wider">
                                    Nomor WhatsApp
                                </p>
                                <p class="text-sm text-white font-semibold mt-3 leading-relaxed break-words">
                                    {{ $talent->phone ?: '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-[10px] text-neutral-500 uppercase font-bold tracking-wider">
                                    Tinggi / Berat Badan
                                </p>
                                <p class="text-sm text-white font-semibold mt-3 leading-relaxed">
                                    {{ $talent->height ?: '-' }} cm / {{ $talent->weight ?: '-' }} kg
                                </p>
                            </div>

                            <div class="min-w-0">
                                <p class="text-[10px] text-neutral-500 uppercase font-bold tracking-wider">
                                    Pengalaman Kerja
                                </p>
                                <p class="text-sm text-white font-semibold mt-3 leading-relaxed break-words">
                                    {{ $talent->experience_years ?: '-' }}
                                </p>
                            </div>

                        </div>

                        <div class="border-t border-neutral-800 mt-8 pt-6">

                            <p class="text-[10px] text-neutral-500 uppercase font-bold tracking-wider">
                                Alamat Lengkap
                            </p>

                            <p class="text-sm text-neutral-300 leading-7 mt-3 break-words [overflow-wrap:anywhere]">
                                {{ $talent->address ?: 'Alamat belum dilengkapi.' }}
                            </p>

                        </div>

                    </div>

                </div>


                <!-- KATEGORI PEKERJAAN DAN BIO -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    <!-- KATEGORI -->
                    <div class="min-w-0 bg-neutral-900 border border-neutral-800 rounded-2xl p-5 sm:p-6">

                        <h4 class="font-bold text-white">
                            Kategori Pekerjaan
                        </h4>

                        <p class="text-[11px] text-neutral-500 mt-2 leading-relaxed">
                            Bidang pekerjaan yang Anda pilih.
                        </p>

                        @php
                            $profileCategories = is_array($talent->category)
                                ? $talent->category
                                : (is_string($talent->category) && $talent->category !== ''
                                    ? [$talent->category]
                                    : []);

                            if (is_string($talent->category)) {
                                $decodedCategories = json_decode($talent->category, true);

                                if (json_last_error() === JSON_ERROR_NONE && is_array($decodedCategories)) {
                                    $profileCategories = $decodedCategories;
                                }
                            }
                        @endphp

                        <div class="flex flex-wrap gap-3 mt-6">

                            @forelse($profileCategories as $category)
                                <span class="px-3 py-2 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 text-xs font-semibold break-words">
                                    {{ $category }}
                                </span>
                            @empty
                                <p class="text-xs text-neutral-500">
                                    Belum ada kategori pekerjaan.
                                </p>
                            @endforelse

                        </div>

                    </div>


                    <!-- BIO -->
                    <div class="min-w-0 bg-neutral-900 border border-neutral-800 rounded-2xl p-5 sm:p-6">

                        <h4 class="font-bold text-white">
                            Profil Profesional
                        </h4>

                        <p class="text-[11px] text-neutral-500 mt-2 leading-relaxed">
                            Deskripsi singkat mengenai diri dan pengalaman Anda.
                        </p>

                        <div class="mt-5 bg-neutral-950 border border-neutral-800 rounded-xl p-4 sm:p-5 min-h-28 w-full overflow-hidden">
                            <p class="text-sm text-neutral-300 leading-7 whitespace-pre-line break-words [overflow-wrap:anywhere] max-w-full">
                                {{ $talent->bio ?: 'Anda belum menambahkan deskripsi profesional.' }}
                            </p>
                        </div>

                    </div>

                </div>


                <!-- DOKUMEN DAN FOTO PORTOFOLIO -->
                <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-5 sm:p-7 space-y-6">

                    <div>
                        <h4 class="font-bold text-white">
                            Dokumen & Foto Portofolio
                        </h4>

                        <p class="text-[11px] text-neutral-500 mt-2 leading-relaxed">
                            Berkas pendukung yang tersimpan dalam akun Anda.
                        </p>
                    </div>


                    <!-- DOKUMEN CV -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5 bg-neutral-950 border border-neutral-800 rounded-xl p-4 sm:p-5">

                        <div class="flex items-center gap-4 min-w-0">

                            <div class="w-11 h-11 rounded-xl bg-red-500/10 text-red-400 flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M14 3v5h5M9 13h6M9 17h6"/>
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <p class="text-sm font-bold text-white">
                                    Curriculum Vitae
                                </p>

                                <p class="text-[11px] text-neutral-500 mt-2 leading-relaxed">
                                    Dokumen identitas dan pengalaman kerja.
                                </p>
                            </div>

                        </div>

                        @if($talent->cv)
                            <a
                                href="{{ Storage::url($talent->cv) }}"
                                target="_blank"
                                class="px-4 py-3 bg-neutral-800 hover:bg-neutral-700 border border-neutral-700 text-amber-400 rounded-xl text-xs font-bold text-center transition shrink-0"
                            >
                                Lihat Dokumen
                            </a>
                        @else
                            <span class="text-xs text-neutral-500">
                                Belum diunggah
                            </span>
                        @endif

                    </div>


                    <!-- GALERI FOTO -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">

                        <!-- FOTO SELFIE -->
                        <div class="min-w-0 space-y-3">

                            <p class="text-xs font-semibold text-neutral-300">
                                Foto Selfie
                            </p>

                            <div class="w-full aspect-[4/5] sm:aspect-[3/4] rounded-xl overflow-hidden bg-neutral-950 border border-neutral-800 flex items-center justify-center p-2">

                                @if($talent->selfie_photo)
                                    <img
                                        src="{{ Storage::url($talent->selfie_photo) }}"
                                        alt="Foto Selfie"
                                        loading="lazy"
                                        class="w-full h-full object-contain"
                                    >
                                @else
                                    <div class="text-xs text-neutral-500 text-center">
                                        Belum ada foto
                                    </div>
                                @endif

                            </div>

                        </div>


                        <!-- FOTO FULL BODY -->
                        <div class="min-w-0 space-y-3">

                            <p class="text-xs font-semibold text-neutral-300">
                                Foto Full Body
                            </p>

                            <div class="w-full aspect-[4/5] sm:aspect-[3/4] rounded-xl overflow-hidden bg-neutral-950 border border-neutral-800 flex items-center justify-center p-2">

                                @if($talent->fullbody_photo)
                                    <img
                                        src="{{ Storage::url($talent->fullbody_photo) }}"
                                        alt="Foto Full Body"
                                        loading="lazy"
                                        class="w-full h-full object-contain"
                                    >
                                @else
                                    <div class="text-xs text-neutral-500 text-center">
                                        Belum ada foto
                                    </div>
                                @endif

                            </div>

                        </div>


                        <!-- FOTO AKTIVITAS EVENT -->
                        <div class="min-w-0 space-y-3">

                            <p class="text-xs font-semibold text-neutral-300">
                                Foto Aktivitas Event
                            </p>

                            <div class="w-full aspect-[4/5] sm:aspect-[3/4] rounded-xl overflow-hidden bg-neutral-950 border border-neutral-800 flex items-center justify-center p-2">

                                @if($talent->action_photo)
                                    <img
                                        src="{{ Storage::url($talent->action_photo) }}"
                                        alt="Foto Aktivitas Event"
                                        loading="lazy"
                                        class="w-full h-full object-contain"
                                    >
                                @else
                                    <div class="text-xs text-neutral-500 text-center">
                                        Belum ada foto
                                    </div>
                                @endif

                            </div>

                        </div>

                        <!-- VIDEO PROFIL -->
<div class="border-t border-neutral-800 pt-6 mt-6 space-y-4">

    <div>
        <h4 class="text-sm font-bold text-white">
            Video Profil
        </h4>

        <p class="text-xs text-neutral-500 mt-1 leading-relaxed">
            Video perkenalan singkat untuk membantu tim Vibe Crew Indonesia mengenal kemampuan dan kepribadian Anda.
        </p>
    </div>

    @if($talent->video_profile)

        <div class="bg-neutral-950 border border-neutral-800 rounded-2xl p-3 sm:p-5">

            <div class="w-full max-w-3xl mx-auto overflow-hidden rounded-xl bg-black border border-neutral-800">

                <video
                    controls
                    playsinline
                    preload="metadata"
                    class="block w-full h-auto max-h-[550px] object-contain"
                >
                    <source
                        src="{{ Storage::url($talent->video_profile) }}"
                        type="video/mp4"
                    >

                    Browser Anda tidak mendukung pemutaran video.
                </video>

            </div>

            <p class="text-[11px] text-neutral-500 mt-3 text-center">
                Video profil Anda tersimpan di portofolio.
            </p>

        </div>

    @else

        <div class="bg-neutral-950 border border-dashed border-neutral-700 rounded-2xl p-8 sm:p-10 text-center">

            <div class="w-14 h-14 mx-auto rounded-2xl bg-neutral-800 flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-neutral-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M15 10l4.5-3A1 1 0 0121 7.8v8.4a1 1 0 01-1.5.8L15 14M4 6h11a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V8a2 2 0 012-2z"/>
                </svg>
            </div>

            <h5 class="text-sm font-bold text-white">
                Belum Ada Video Profil
            </h5>

            <p class="text-xs text-neutral-500 mt-2">
                Tambahkan video perkenalan agar portofolio Anda semakin lengkap.
            </p>

        </div>

    @endif

</div>

                    </div>

                </div>

            </section>


            <!-- ====================================================== -->
            <!-- MODAL EDIT PROFIL -->
            <!-- ====================================================== -->

            <div
                x-show="editModal"
                x-cloak
                x-transition.opacity
                @keydown.escape.window="editModal = false"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm p-3 sm:p-5"
                style="display: none;"
            >

                <div
                    @click.outside="editModal = false"
                    x-transition
                    class="bg-neutral-900 border border-neutral-800 rounded-2xl sm:rounded-3xl w-full max-w-3xl max-h-[92vh] overflow-hidden shadow-2xl flex flex-col"
                >

                    <!-- MODAL HEADER -->
                    <div class="flex items-center justify-between gap-4 px-5 sm:px-7 py-5 border-b border-neutral-800 shrink-0">

                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-white">
                                Edit Portofolio
                            </h3>

                            <p class="text-[11px] text-neutral-500 mt-2 leading-relaxed">
                                Perbarui informasi dan dokumen profil Anda.
                            </p>
                        </div>

                        <button
                            type="button"
                            @click="editModal = false"
                            class="w-9 h-9 rounded-xl bg-neutral-800 hover:bg-neutral-700 text-neutral-400 hover:text-white transition shrink-0"
                        >
                            ✕
                        </button>

                    </div>


                    <!-- FORM -->
                    <form
                        action="{{ route('talent.profile.update') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="overflow-y-auto p-5 sm:p-7 space-y-7"
                    >
                        @csrf
                        @method('PUT')


                        <!-- IDENTITAS -->
                        <div class="space-y-5">

                            <div>
                                <h4 class="text-sm font-bold text-amber-400">
                                    Informasi Identitas
                                </h4>

                                <p class="text-[10px] text-neutral-500 mt-2">
                                    Lengkapi informasi dasar profil Anda.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                                <div>
                                    <label class="block text-xs text-neutral-400 mb-3">
                                        Nama Lengkap
                                    </label>

                                    <input
                                        type="text"
                                        name="name"
                                        value="{{ old('name', $talent->name) }}"
                                        required
                                        class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                                    >
                                </div>

                                <div>
                                    <label class="block text-xs text-neutral-400 mb-3">
                                        Nama Panggilan
                                    </label>

                                    <input
                                        type="text"
                                        name="nickname"
                                        value="{{ old('nickname', $talent->nickname) }}"
                                        required
                                        class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                                    >
                                </div>

                                <div>
                                    <label class="block text-xs text-neutral-400 mb-3">
                                        Usia
                                    </label>

                                    <input
                                        type="number"
                                        name="age"
                                        value="{{ old('age', $talent->age) }}"
                                        required
                                        class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                                    >
                                </div>

                                <div>
                                    <label class="block text-xs text-neutral-400 mb-3">
                                        Domisili Kota
                                    </label>

                                    <input
                                        type="text"
                                        name="city"
                                        value="{{ old('city', $talent->city) }}"
                                        required
                                        class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                                    >
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="block text-xs text-neutral-400 mb-3">
                                        Nomor WhatsApp
                                    </label>

                                    <input
                                        type="text"
                                        name="phone"
                                        value="{{ old('phone', $talent->phone) }}"
                                        required
                                        class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                                    >
                                </div>

                            </div>

                        </div>


                        <!-- KATEGORI -->
                        <div class="border-t border-neutral-800 pt-6 space-y-5">

                            <div>
                                <h4 class="text-sm font-bold text-amber-400">
                                    Kategori Pekerjaan
                                </h4>

                                <p class="text-[10px] text-neutral-500 mt-2">
                                    Pilih bidang pekerjaan yang sesuai dengan kemampuan Anda.
                                </p>
                            </div>

                            @php
                                $roles = [
                                    'SPG (Sales Promotion Girl)',
                                    'SPB (Sales Promotion Boy)',
                                    'Crew Event',
                                    'Runner',
                                    'LO (Liaison Officer)',
                                    'Usher',
                                    'Model',
                                    'MC',
                                    'Host',
                                    'Promoter'
                                ];

                                $talentCategories = is_array($talent->category)
                                    ? $talent->category
                                    : (is_string($talent->category) && $talent->category !== ''
                                        ? [$talent->category]
                                        : []);

                                if (is_string($talent->category)) {
                                    $decodedTalentCategories = json_decode($talent->category, true);

                                    if (json_last_error() === JSON_ERROR_NONE && is_array($decodedTalentCategories)) {
                                        $talentCategories = $decodedTalentCategories;
                                    }
                                }

                                $selectedCategories = old('category', $talentCategories);
                            @endphp

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">

                                @foreach($roles as $role)

                                    <label class="flex items-center gap-3 bg-neutral-950 border border-neutral-800 hover:border-amber-500/40 rounded-xl px-3 py-4 cursor-pointer transition">

                                        <input
                                            type="checkbox"
                                            name="category[]"
                                            value="{{ $role }}"
                                            {{ in_array($role, $selectedCategories ?? []) ? 'checked' : '' }}
                                            class="rounded border-neutral-700 bg-neutral-900 text-amber-500 focus:ring-amber-500"
                                        >

                                        <span class="text-xs text-neutral-300 leading-relaxed">
                                            {{ $role }}
                                        </span>

                                    </label>

                                @endforeach

                            </div>

                        </div>


                        <!-- FISIK DAN PENGALAMAN -->
                        <div class="border-t border-neutral-800 pt-6 space-y-5">

                            <div>
                                <h4 class="text-sm font-bold text-amber-400">
                                    Informasi Fisik & Pengalaman
                                </h4>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

                                <div>
                                    <label class="block text-xs text-neutral-400 mb-3">
                                        Tinggi Badan (cm)
                                    </label>

                                    <input
                                        type="number"
                                        name="height"
                                        value="{{ old('height', $talent->height) }}"
                                        required
                                        class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-500 outline-none"
                                    >
                                </div>

                                <div>
                                    <label class="block text-xs text-neutral-400 mb-3">
                                        Berat Badan (kg)
                                    </label>

                                    <input
                                        type="number"
                                        name="weight"
                                        value="{{ old('weight', $talent->weight) }}"
                                        required
                                        class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-500 outline-none"
                                    >
                                </div>

                                <div>
                                    <label class="block text-xs text-neutral-400 mb-3">
                                        Pengalaman
                                    </label>

                                    <select
                                        name="experience_years"
                                        required
                                        class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-3 py-3 text-xs text-white focus:border-amber-500 outline-none"
                                    >
                                        <option value="Fresh / Pemula (< 1 Tahun)" {{ old('experience_years', $talent->experience_years) == 'Fresh / Pemula (< 1 Tahun)' ? 'selected' : '' }}>
                                            Fresh / Pemula
                                        </option>

                                        <option value="1 - 2 Tahun" {{ old('experience_years', $talent->experience_years) == '1 - 2 Tahun' ? 'selected' : '' }}>
                                            1 - 2 Tahun
                                        </option>

                                        <option value="3 - 5 Tahun" {{ old('experience_years', $talent->experience_years) == '3 - 5 Tahun' ? 'selected' : '' }}>
                                            3 - 5 Tahun
                                        </option>

                                        <option value="Lebih dari 5 Tahun" {{ old('experience_years', $talent->experience_years) == 'Lebih dari 5 Tahun' ? 'selected' : '' }}>
                                            Lebih dari 5 Tahun
                                        </option>

                                    </select>
                                </div>

                            </div>

                        </div>


                        <!-- ALAMAT DAN BIO -->
                        <div class="border-t border-neutral-800 pt-6 space-y-5">

                            <div>
                                <label class="block text-xs text-neutral-400 mb-3">
                                    Alamat Lengkap
                                </label>

                                <textarea
                                    name="address"
                                    rows="3"
                                    required
                                    class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-4 text-sm text-white focus:border-amber-500 outline-none resize-y leading-relaxed"
                                >{{ old('address', $talent->address) }}</textarea>
                            </div>

                            <div>
                                <label class="block text-xs text-neutral-400 mb-3">
                                    Bio Profesional
                                </label>

                                <textarea
                                    name="bio"
                                    rows="5"
                                    required
                                    class="w-full min-w-0 break-words bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-4 text-sm text-white focus:border-amber-500 outline-none resize-y leading-relaxed"
                                >{{ old('bio', $talent->bio) }}</textarea>
                            </div>

                        </div>


                        <!-- UPLOAD BERKAS -->
                        <div class="border-t border-neutral-800 pt-6 space-y-5">

                            <div>
                                <h4 class="text-sm font-bold text-amber-400">
                                    Pembaruan Dokumen & Foto
                                </h4>

                                <p class="text-[10px] text-neutral-500 mt-2 leading-relaxed">
                                    Kosongkan apabila tidak ingin mengganti berkas yang sudah tersimpan.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                                <div class="bg-neutral-950 border border-neutral-800 rounded-xl p-4">
                                    <label class="block text-xs font-semibold text-neutral-300 mb-4">
                                        Curriculum Vitae
                                    </label>

                                    <input
                                        type="file"
                                        name="cv"
                                        accept=".pdf,.doc,.docx"
                                        class="w-full min-w-0 text-xs text-neutral-400 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-neutral-800 file:text-amber-400"
                                    >
                                </div>

                                <div class="bg-neutral-950 border border-neutral-800 rounded-xl p-4">
                                    <label class="block text-xs font-semibold text-neutral-300 mb-4">
                                        Foto Selfie
                                    </label>

                                    <input
                                        type="file"
                                        name="selfie_photo"
                                        accept="image/*"
                                        class="w-full min-w-0 text-xs text-neutral-400 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-neutral-800 file:text-amber-400"
                                    >
                                </div>

                                <div class="bg-neutral-950 border border-neutral-800 rounded-xl p-4">
                                    <label class="block text-xs font-semibold text-neutral-300 mb-4">
                                        Foto Full Body
                                    </label>

                                    <input
                                        type="file"
                                        name="fullbody_photo"
                                        accept="image/*"
                                        class="w-full min-w-0 text-xs text-neutral-400 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-neutral-800 file:text-amber-400"
                                    >
                                </div>

                                <div class="bg-neutral-950 border border-neutral-800 rounded-xl p-4">
                                    <label class="block text-xs font-semibold text-neutral-300 mb-4">
                                        Foto Aktivitas Event
                                    </label>

                                    <input
                                        type="file"
                                        name="action_photo"
                                        accept="image/*"
                                        class="w-full min-w-0 text-xs text-neutral-400 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-neutral-800 file:text-amber-400"
                                    >
                                </div>

                            </div>

                        </div>


                        <!-- FOOTER MODAL -->
                        <div class="sticky bottom-0 bg-neutral-900 border-t border-neutral-800 pt-5 flex flex-col-reverse sm:flex-row justify-end gap-3">

                            <button
                                type="button"
                                @click="editModal = false"
                                class="px-5 py-3 bg-neutral-800 hover:bg-neutral-700 text-neutral-300 font-bold rounded-xl text-xs transition"
                            >
                                Batal
                            </button>

                            <button
                                type="submit"
                                class="px-6 py-3 bg-amber-500 hover:bg-amber-400 text-neutral-950 font-bold rounded-xl text-xs transition shadow-lg shadow-amber-500/10"
                            >
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
