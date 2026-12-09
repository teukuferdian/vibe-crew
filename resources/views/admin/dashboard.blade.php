
<x-app-layout>
    <div id="admin-dashboard"
         class="py-4 sm:py-8 lg:py-10 bg-neutral-950 text-white min-h-screen overflow-x-hidden"
         x-data="{
            showAddModal: false,
            showEventModal: false,
            editModalOpen: false,
            applicantsModalOpen: false,
            detailModalOpen: false,
            selectedTalent: {},
            selectedEvent: { applications: [] },

            currentTab: 'all',
            searchQuery: '',
            talentPage: 1,
            talentPerPage: 10,

            eventPage: 1,
            eventPerPage: 10,

            get allTalents() {
                return @js($talents ?? []);
            },

            get filteredTalents() {
                return this.allTalents.filter(t => {
                    let matchesTab = this.currentTab === 'all' || t.status === this.currentTab;
                    let q = this.searchQuery.toLowerCase();

                    let matchesSearch = !q ||
                        (t.name && t.name.toLowerCase().includes(q)) ||
                        (t.city && t.city.toLowerCase().includes(q)) ||
                        (t.nickname && t.nickname.toLowerCase().includes(q));

                    return matchesTab && matchesSearch;
                });
            },

            get paginatedTalents() {
                let start = (this.talentPage - 1) * this.talentPerPage;
                return this.filteredTalents.slice(start, start + this.talentPerPage);
            },

            get totalTalentPages() {
                return Math.max(1, Math.ceil(this.filteredTalents.length / this.talentPerPage));
            },

            get allEvents() {
                return @js($events ?? []);
            },

            get paginatedEvents() {
                let start = (this.eventPage - 1) * this.eventPerPage;
                return this.allEvents.slice(start, start + this.eventPerPage);
            },

            get totalEventPages() {
                return Math.max(1, Math.ceil(this.allEvents.length / this.eventPerPage));
            }
         }"
         x-init="$watch('currentTab', () => talentPage = 1); $watch('searchQuery', () => talentPage = 1)">

        <div class="max-w-7xl mx-auto px-3 sm:px-5 lg:px-8 space-y-5 sm:space-y-7">

            <!-- ====================================================== -->
            <!-- HEADER DASHBOARD -->
            <!-- ====================================================== -->

            <div class="flex flex-col xl:flex-row justify-between items-start xl:items-center gap-5 bg-neutral-900/90 p-4 sm:p-6 lg:p-7 rounded-2xl sm:rounded-3xl border border-neutral-800 shadow-2xl">

                <div class="w-full xl:flex-1 min-w-0">

                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-1 rounded-md bg-amber-500/10 text-amber-400 text-[10px] font-bold uppercase tracking-widest border border-amber-500/20">
                            Super Admin Panel
                        </span>

                        <span class="text-neutral-400 text-xs">
                            Vibe Crew Indonesia
                        </span>
                    </div>

                    <h2 class="text-xl sm:text-2xl lg:text-3xl font-black mt-3 tracking-tight leading-tight break-words">
                        Dashboard Manajemen Operasional
                    </h2>

                    <p class="text-neutral-400 text-xs sm:text-sm mt-2 leading-relaxed max-w-2xl">
                        Kelola publikasi job event, pantau pelamar masuk, dan verifikasi kru & video profil.
                    </p>

                </div>

                <div class="w-full xl:w-[380px] flex flex-col gap-3 shrink-0">

                    <a href="{{ route('blog.create') }}"
                       class="w-full min-h-[46px] px-4 py-3 bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600 hover:from-amber-300 hover:to-amber-500 text-neutral-950 font-extrabold rounded-xl text-xs sm:text-sm transition-all duration-300 shadow-lg shadow-amber-500/20 flex items-center justify-center gap-2 text-center">

                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                        </svg>

                        <span>Tulis & Terbitkan Artikel Blog Baru</span>
                    </a>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                        <button type="button"
                                @click="showEventModal = true"
                                class="w-full min-h-[46px] px-3 py-3 bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold rounded-xl text-xs sm:text-sm transition-all shadow-lg flex items-center justify-center text-center">
                            + Buat Event Baru
                        </button>

                        <button type="button"
                                @click="showAddModal = true"
                                class="w-full min-h-[46px] px-3 py-3 bg-amber-500 hover:bg-amber-400 text-neutral-950 font-extrabold rounded-xl text-xs sm:text-sm transition-all shadow-lg flex items-center justify-center text-center">
                            + Tambah Talent
                        </button>

                    </div>
                </div>
            </div>


            <!-- ====================================================== -->
            <!-- NOTIFIKASI FLASH -->
            <!-- ====================================================== -->

            @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs sm:text-sm font-semibold flex items-start gap-3 shadow-lg">
                    <span class="shrink-0">✅</span>
                    <span class="break-words">{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs sm:text-sm shadow-lg">
                    <span class="font-bold">⚠️ Perhatian: Terdapat kesalahan input data:</span>

                    <ul class="list-disc list-inside mt-2 text-[11px] space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <!-- ====================================================== -->
            <!-- STATISTIK RINGKASAN -->
            <!-- ====================================================== -->

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">

                <div class="min-w-0 bg-neutral-900 border border-neutral-800 rounded-2xl p-3 sm:p-4 shadow-xl">
                    <div class="text-neutral-400 text-[10px] sm:text-[11px] uppercase font-semibold leading-relaxed">
                        Event Aktif (Open)
                    </div>
                    <div class="text-xl sm:text-2xl font-black text-emerald-400 mt-1">
                        {{ collect($events ?? [])->where('status', 'open')->count() }}
                    </div>
                </div>

                <div class="min-w-0 bg-neutral-900 border border-neutral-800 rounded-2xl p-3 sm:p-4 shadow-xl">
                    <div class="text-neutral-400 text-[10px] sm:text-[11px] uppercase font-semibold leading-relaxed">
                        Total Talent
                    </div>
                    <div class="text-xl sm:text-2xl font-black text-white mt-1">
                        {{ count($talents ?? []) }}
                    </div>
                </div>

                <div class="min-w-0 bg-neutral-900 border border-neutral-800 rounded-2xl p-3 sm:p-4 shadow-xl">
                    <div class="text-neutral-400 text-[10px] sm:text-[11px] uppercase font-semibold leading-relaxed">
                        Approved
                    </div>
                    <div class="text-xl sm:text-2xl font-black text-emerald-400 mt-1">
                        {{ collect($talents ?? [])->where('status', 'approved')->count() }}
                    </div>
                </div>

                <div class="min-w-0 bg-neutral-900 border border-neutral-800 rounded-2xl p-3 sm:p-4 shadow-xl">
                    <div class="text-neutral-400 text-[10px] sm:text-[11px] uppercase font-semibold leading-relaxed">
                        Pending
                    </div>
                    <div class="text-xl sm:text-2xl font-black text-amber-400 mt-1">
                        {{ collect($talents ?? [])->where('status', 'pending')->count() }}
                    </div>
                </div>

                <div class="col-span-2 sm:col-span-1 min-w-0 bg-neutral-900 border border-neutral-800 rounded-2xl p-3 sm:p-4 shadow-xl">
                    <div class="text-neutral-400 text-[10px] sm:text-[11px] uppercase font-semibold leading-relaxed">
                        Rejected
                    </div>
                    <div class="text-xl sm:text-2xl font-black text-rose-400 mt-1">
                        {{ collect($talents ?? [])->where('status', 'rejected')->count() }}
                    </div>
                </div>

            </div>


            <!-- ====================================================== -->
            <!-- WEBSITE ANALYTICS -->
            <!-- ====================================================== -->

            @include('admin.partials.website-analytics')


            <!-- ====================================================== -->
            <!-- MANAJEMEN ARTIKEL BLOG -->
            <!-- ====================================================== -->

            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl sm:rounded-3xl shadow-2xl overflow-hidden">

                <div class="p-4 sm:p-6 border-b border-neutral-800 flex flex-col sm:flex-row justify-between sm:items-center gap-4">

                    <div class="min-w-0">
                        <h3 class="text-base sm:text-lg font-bold text-amber-400">
                            Manajemen Artikel Blog
                        </h3>

                        <p class="text-xs text-neutral-400 mt-1 leading-relaxed">
                            Kelola artikel yang sudah diterbitkan dan hapus artikel yang sudah tidak relevan.
                        </p>
                    </div>

                    <a href="{{ route('blog.create') }}"
                       class="w-full sm:w-auto shrink-0 min-h-[42px] px-4 py-3 bg-amber-500 hover:bg-amber-400 text-neutral-950 font-extrabold rounded-xl text-xs flex items-center justify-center gap-2 transition">

                        <span>+</span>
                        <span>Tulis Artikel Baru</span>
                    </a>

                </div>

                <div class="p-4 sm:p-6">

                    @if(isset($articles) && $articles->count() > 0)

                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-5">

                            @foreach($articles as $article)

                                <div class="min-w-0 bg-neutral-950 border border-neutral-800 rounded-2xl overflow-hidden flex flex-col">

                                    <div class="w-full aspect-video bg-neutral-900 overflow-hidden">

                                        @if($article->image)
                                            <img
                                                src="{{ asset('storage/' . $article->image) }}"
                                                alt="{{ $article->title }}"
                                                class="w-full h-full object-cover"
                                            >
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-neutral-600 text-sm">
                                                Tidak ada gambar
                                            </div>
                                        @endif

                                    </div>

                                    <div class="p-4 flex flex-col flex-1 gap-3">

                                        <div class="flex items-center justify-between gap-2 flex-wrap">

                                            <span class="px-2.5 py-1 rounded-lg bg-amber-500/10 text-amber-400 border border-amber-500/20 text-[10px] font-bold">
                                                {{ $article->category }}
                                            </span>

                                            <span class="text-[10px] text-neutral-500">
                                                {{ $article->created_at->format('d M Y') }}
                                            </span>

                                        </div>

                                        <div class="min-w-0">
                                            <h4 class="font-bold text-white text-sm leading-relaxed break-words">
                                                {{ $article->title }}
                                            </h4>

                                            <p class="text-xs text-neutral-400 mt-2 leading-relaxed break-words">
                                                {{ \Illuminate\Support\Str::limit($article->excerpt, 110) }}
                                            </p>
                                        </div>

                                        <div class="mt-auto pt-3 border-t border-neutral-800 grid grid-cols-1 sm:grid-cols-2 gap-2">

                                            <a href="{{ route('blog.show', $article->slug) }}"
                                               target="_blank"
                                               class="w-full min-w-0 min-h-[42px] px-3 py-2.5 rounded-xl bg-blue-500/10 hover:bg-blue-500/20 border border-blue-500/20 text-blue-400 text-xs font-bold text-center transition flex items-center justify-center">
                                                Lihat Artikel
                                            </a>

                                            <form action="{{ route('blog.destroy', ['id' => $article->id]) }}"
                                                  method="POST"
                                                  class="w-full"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini secara permanen?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="w-full min-h-[42px] px-3 py-2.5 rounded-xl bg-rose-500/10 hover:bg-rose-500 hover:text-white border border-rose-500/20 text-rose-400 text-xs font-bold transition flex items-center justify-center gap-2">

                                                    <i class="fas fa-trash-alt"></i>
                                                    <span>Hapus Artikel</span>

                                                </button>
                                            </form>

                                        </div>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    @else

                        <div class="py-12 text-center">
                            <div class="text-4xl mb-3">📰</div>

                            <h4 class="text-sm font-bold text-white">
                                Belum Ada Artikel
                            </h4>

                            <p class="text-xs text-neutral-500 mt-1">
                                Artikel yang diterbitkan akan muncul di bagian ini.
                            </p>
                        </div>

                    @endif

                </div>
            </div>


            <!-- ====================================================== -->
            <!-- SECTION 1: MANAJEMEN EVENT -->
            <!-- ====================================================== -->

            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl sm:rounded-3xl shadow-2xl overflow-hidden">

                <div class="p-4 sm:p-6 border-b border-neutral-800 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">

                    <div class="min-w-0">
                        <h3 class="text-base sm:text-lg font-bold text-amber-400">
                            Manajemen Job Event & Pelamar Masuk
                        </h3>

                        <p class="text-xs text-neutral-400 mt-1 leading-relaxed">
                            Pantau talent yang mendaftar dan tutup event jika kuota sudah terpenuhi.
                        </p>
                    </div>

                    <span class="shrink-0 text-xs text-neutral-400 bg-neutral-950 px-3 py-2 rounded-xl border border-neutral-800">
                        Total:
                        <strong class="text-white" x-text="allEvents.length"></strong>
                        Event
                    </span>

                </div>

                <div class="w-full overflow-x-auto overscroll-x-contain">

                    <table class="w-full min-w-[950px] text-left border-collapse">

                        <thead>
                            <tr class="bg-neutral-950/70 text-neutral-400 text-[10px] sm:text-xs uppercase tracking-wider border-b border-neutral-800">

                                <th class="py-4 px-5 min-w-[240px]">Detail Event & Lokasi</th>
                                <th class="py-4 px-4 min-w-[150px]">Role & Fee</th>
                                <th class="py-4 px-4 min-w-[150px] text-center">Pelamar / Kuota</th>
                                <th class="py-4 px-4 min-w-[140px] text-center">Status Event</th>
                                <th class="py-4 px-5 min-w-[180px] text-right">Kontrol Admin</th>

                            </tr>
                        </thead>

                        <tbody class="divide-y divide-neutral-800 text-xs sm:text-sm">

                            <template x-for="ev in paginatedEvents" :key="ev.id">

                                <tr class="hover:bg-neutral-800/40 transition">

                                    <td class="py-4 px-5">
                                        <div class="font-bold text-white text-sm break-words" x-text="ev.title"></div>

                                        <div class="text-xs text-neutral-400 mt-1 leading-relaxed">
                                            📍 <span x-text="ev.location"></span>
                                            <span class="mx-1">•</span>
                                            🗓️ <span x-text="ev.date"></span>
                                        </div>
                                    </td>

                                    <td class="py-4 px-4">
                                        <div class="text-amber-300 font-semibold text-xs break-words" x-text="ev.role_needed"></div>
                                        <div class="text-emerald-400 font-bold text-xs mt-1 break-words" x-text="ev.fee"></div>
                                    </td>

                                    <td class="py-4 px-4 text-center">
                                        <button type="button"
                                                @click="selectedEvent = ev; applicantsModalOpen = true"
                                                class="inline-flex items-center justify-center px-3 py-2 rounded-xl bg-blue-500/10 hover:bg-blue-500/20 text-blue-400 border border-blue-500/20 font-bold text-xs transition whitespace-nowrap">
                                            👥
                                            <span x-text="(ev.applications ? ev.applications.length : 0) + ' / ' + (ev.quota || 5) + ' Pelamar'"></span>
                                        </button>
                                    </td>

                                    <td class="py-4 px-4 text-center">
                                        <span x-show="ev.status === 'open'"
                                              class="inline-flex px-3 py-1.5 rounded-full bg-emerald-500/10 text-emerald-400 text-xs font-bold border border-emerald-500/20 whitespace-nowrap">
                                            Aktif (Open)
                                        </span>

                                        <span x-show="ev.status !== 'open'"
                                              class="inline-flex px-3 py-1.5 rounded-full bg-rose-500/10 text-rose-400 text-xs font-bold border border-rose-500/20 whitespace-nowrap">
                                            Ditutup (Closed)
                                        </span>
                                    </td>

                                    <td class="py-4 px-5">
                                        <div class="flex items-center justify-end gap-2">

                                            <form :action="'/admin/events/' + ev.id + '/toggle-status'" method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        :class="ev.status === 'open'
                                                            ? 'bg-amber-500/10 hover:bg-amber-500/20 text-amber-400 border-amber-500/20'
                                                            : 'bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 border-emerald-500/20'"
                                                        class="min-w-[76px] px-3 py-2 rounded-xl font-bold text-[11px] border transition whitespace-nowrap"
                                                        x-text="ev.status === 'open' ? '🔒 Tutup' : '🔓 Buka'">
                                                </button>
                                            </form>

                                            <form :action="'/admin/events/' + ev.id"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus event ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="min-w-[76px] px-3 py-2 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 font-bold text-[11px] border border-rose-500/20 transition whitespace-nowrap">
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            </template>

                            <template x-if="allEvents.length === 0">
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-neutral-500 text-xs">
                                        Belum ada event yang dibuat.
                                    </td>
                                </tr>
                            </template>

                        </tbody>
                    </table>
                </div>


                <!-- PAGINATION EVENT -->

                <div x-show="totalEventPages > 1"
                     class="px-4 sm:px-6 py-4 bg-neutral-950/50 border-t border-neutral-800 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs">

                    <span class="text-neutral-400">
                        Halaman
                        <strong class="text-white" x-text="eventPage"></strong>
                        dari
                        <strong class="text-white" x-text="totalEventPages"></strong>
                    </span>

                    <div class="flex items-center justify-center gap-1 flex-wrap">

                        <button type="button"
                                @click="if(eventPage > 1) eventPage--"
                                :disabled="eventPage === 1"
                                class="px-3 py-2 rounded-lg bg-neutral-800 disabled:opacity-40 text-white font-bold">
                            Prev
                        </button>

                        <template x-for="page in totalEventPages" :key="page">
                            <button type="button"
                                    @click="eventPage = page"
                                    :class="eventPage === page ? 'bg-amber-500 text-neutral-950 font-black' : 'bg-neutral-900 text-neutral-400 hover:text-white'"
                                    class="min-w-[34px] px-3 py-2 rounded-lg transition"
                                    x-text="page">
                            </button>
                        </template>

                        <button type="button"
                                @click="if(eventPage < totalEventPages) eventPage++"
                                :disabled="eventPage === totalEventPages"
                                class="px-3 py-2 rounded-lg bg-neutral-800 disabled:opacity-40 text-white font-bold">
                            Next
                        </button>

                    </div>
                </div>

            </div>


            <!-- ====================================================== -->
            <!-- SECTION 2: DATABASE TALENT -->
            <!-- ====================================================== -->

            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl sm:rounded-3xl shadow-2xl overflow-hidden">

                <div class="p-4 sm:p-6 border-b border-neutral-800 flex flex-col xl:flex-row justify-between items-stretch xl:items-center gap-4">

                    <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">

                        <button type="button"
                                @click="currentTab = 'all'"
                                :class="currentTab === 'all' ? 'bg-amber-500 text-neutral-950 font-bold' : 'bg-neutral-950 text-neutral-400 hover:text-white'"
                                class="px-4 py-2.5 rounded-xl text-xs transition whitespace-nowrap shrink-0">
                            Semua
                        </button>

                        <button type="button"
                                @click="currentTab = 'approved'"
                                :class="currentTab === 'approved' ? 'bg-amber-500 text-neutral-950 font-bold' : 'bg-neutral-950 text-neutral-400 hover:text-white'"
                                class="px-4 py-2.5 rounded-xl text-xs transition whitespace-nowrap shrink-0">
                            Approved
                        </button>

                        <button type="button"
                                @click="currentTab = 'pending'"
                                :class="currentTab === 'pending' ? 'bg-amber-500 text-neutral-950 font-bold' : 'bg-neutral-950 text-neutral-400 hover:text-white'"
                                class="px-4 py-2.5 rounded-xl text-xs transition whitespace-nowrap shrink-0">
                            Pending
                        </button>

                        <button type="button"
                                @click="currentTab = 'rejected'"
                                :class="currentTab === 'rejected' ? 'bg-amber-500 text-neutral-950 font-bold' : 'bg-neutral-950 text-neutral-400 hover:text-white'"
                                class="px-4 py-2.5 rounded-xl text-xs transition whitespace-nowrap shrink-0">
                            Rejected
                        </button>

                    </div>

                    <div class="w-full xl:w-80 shrink-0">
                        <input type="text"
                               x-model="searchQuery"
                               placeholder="Cari nama, panggilan, atau kota..."
                               class="w-full min-w-0 bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-xs text-white placeholder-neutral-500 focus:border-amber-400 focus:outline-none">
                    </div>

                </div>


                <!-- TABEL TALENT -->

                <div class="w-full overflow-x-auto overscroll-x-contain">

                    <table class="w-full min-w-[1100px] text-left border-collapse">

                        <thead>
                            <tr class="bg-neutral-950/70 text-neutral-400 text-[10px] sm:text-xs uppercase tracking-wider border-b border-neutral-800">

                                <th class="py-4 px-5 min-w-[230px]">Talent & Biodata</th>
                                <th class="py-4 px-4 min-w-[190px]">Kategori Job Role</th>
                                <th class="py-4 px-4 min-w-[170px]">Domisili & Kontak</th>
                                <th class="py-4 px-4 min-w-[120px] text-center">Status</th>
                                <th class="py-4 px-5 min-w-[330px] text-right">Aksi Manajemen</th>

                            </tr>
                        </thead>

                        <tbody class="divide-y divide-neutral-800 text-xs sm:text-sm">

                            <template x-for="talent in paginatedTalents" :key="talent.id">

                                <tr class="hover:bg-neutral-800/40 transition">

                                    <td class="py-4 px-5">

                                        <div class="flex items-center gap-3">

                                            <template x-if="talent.selfie_photo">
                                                <img :src="'/storage/' + talent.selfie_photo"
                                                     alt="Foto"
                                                     class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl object-cover border border-neutral-700 shadow shrink-0">
                                            </template>

                                            <template x-if="!talent.selfie_photo">
                                                <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-neutral-800 border border-neutral-700 flex items-center justify-center text-amber-400 font-bold text-base shrink-0">
                                                    <span x-text="talent.name ? talent.name.charAt(0) : 'T'"></span>
                                                </div>
                                            </template>

                                            <div class="min-w-0">
                                                <div class="font-bold text-white text-sm break-words" x-text="talent.name"></div>

                                                <div class="text-[11px] text-amber-400 font-medium mt-1">
                                                    Panggilan:
                                                    <span x-text="talent.nickname"></span>
                                                </div>

                                                <div class="text-[11px] text-neutral-400 mt-0.5">
                                                    Usia:
                                                    <span x-text="talent.age"></span>
                                                    Th
                                                </div>
                                            </div>

                                        </div>
                                    </td>

                                    <td class="py-4 px-4">
                                        <div class="flex flex-wrap gap-1 max-w-xs">
                                            <template x-for="cat in (Array.isArray(talent.category) ? talent.category : [talent.category])">
                                                <span class="px-2 py-1 rounded-md bg-neutral-950 text-amber-300 text-[10px] font-semibold border border-neutral-800">
                                                    <span x-text="cat"></span>
                                                </span>
                                            </template>
                                        </div>
                                    </td>

                                    <td class="py-4 px-4 text-neutral-300">
                                        <div class="font-medium text-xs break-words">
                                            📍 <span x-text="talent.city"></span>
                                        </div>

                                        <div class="text-[11px] text-neutral-400 mt-1 break-words">
                                            📞 <span x-text="talent.phone"></span>
                                        </div>
                                    </td>

                                    <td class="py-4 px-4 text-center">

                                        <span x-show="talent.status == 'approved'"
                                              class="inline-flex px-2.5 py-1.5 rounded-full bg-emerald-500/10 text-emerald-400 text-[11px] font-bold border border-emerald-500/20">
                                            Approved
                                        </span>

                                        <span x-show="talent.status == 'rejected'"
                                              class="inline-flex px-2.5 py-1.5 rounded-full bg-rose-500/10 text-rose-400 text-[11px] font-bold border border-rose-500/20">
                                            Rejected
                                        </span>

                                        <span x-show="talent.status == 'pending' || !talent.status"
                                              class="inline-flex px-2.5 py-1.5 rounded-full bg-amber-500/10 text-amber-400 text-[11px] font-bold border border-amber-500/20">
                                            Pending
                                        </span>

                                    </td>

                                    <td class="py-4 px-5">

                                        <div class="flex items-center justify-end gap-2 flex-wrap">

                                            <button type="button"
                                                    @click="selectedTalent = talent; detailModalOpen = true"
                                                    class="px-3 py-2 rounded-xl bg-blue-500/10 hover:bg-blue-500/20 text-blue-400 font-bold text-[11px] border border-blue-500/20 transition whitespace-nowrap">
                                                👁️ Review Detail
                                            </button>

                                            <form :action="'/admin/talent/' + talent.id + '/approve'" method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="min-w-[65px] px-3 py-2 rounded-xl bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 font-bold text-[11px] border border-emerald-500/20 transition whitespace-nowrap">
                                                    Setuju
                                                </button>
                                            </form>

                                            <form :action="'/admin/talent/' + talent.id + '/reject'" method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="min-w-[65px] px-3 py-2 rounded-xl bg-amber-500/10 hover:bg-amber-500/20 text-amber-400 font-bold text-[11px] border border-amber-500/20 transition whitespace-nowrap">
                                                    Tolak
                                                </button>
                                            </form>

                                            <button type="button"
                                                    @click.prevent="editModalOpen = true; selectedTalent = talent"
                                                    class="min-w-[65px] px-3 py-2 rounded-xl bg-neutral-800 hover:bg-neutral-700 text-amber-400 font-bold text-[11px] border border-neutral-700 transition whitespace-nowrap">
                                                Edit
                                            </button>

                                            <form :action="'/admin/talents/' + talent.id" method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus talent ini secara permanen?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="min-w-[65px] px-3 py-2 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 font-bold text-[11px] border border-rose-500/20 transition whitespace-nowrap">
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            </template>

                            <template x-if="paginatedTalents.length === 0">
                                <tr>
                                    <td colspan="5" class="py-12 text-center text-neutral-500 text-xs">
                                        Tidak ada data talenta yang sesuai.
                                    </td>
                                </tr>
                            </template>

                        </tbody>
                    </table>
                </div>


                <!-- PAGINATION TALENT -->

                <div class="px-4 sm:px-6 py-4 bg-neutral-950/60 border-t border-neutral-800 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs">

                    <div class="text-neutral-400 text-center sm:text-left leading-relaxed">
                        Menampilkan
                        <strong class="text-white" x-text="paginatedTalents.length"></strong>
                        dari
                        <strong class="text-white" x-text="filteredTalents.length"></strong>
                        talent

                        <span class="hidden sm:inline">•</span>

                        Halaman
                        <strong class="text-amber-400" x-text="talentPage"></strong>
                        /
                        <strong class="text-white" x-text="totalTalentPages"></strong>
                    </div>

                    <div class="flex items-center justify-center gap-1 flex-wrap">

                        <button type="button"
                                @click="if(talentPage > 1) talentPage--"
                                :disabled="talentPage === 1"
                                class="px-3 py-2 rounded-lg bg-neutral-800 hover:bg-neutral-700 disabled:opacity-40 text-white font-bold">
                            « Prev
                        </button>

                        <template x-for="page in totalTalentPages" :key="page">
                            <button type="button"
                                    x-show="page === 1 || page === totalTalentPages || (page >= talentPage - 2 && page <= talentPage + 2)"
                                    @click="talentPage = page"
                                    :class="talentPage === page ? 'bg-amber-500 text-neutral-950 font-black' : 'bg-neutral-900 border border-neutral-800 text-neutral-400 hover:text-white'"
                                    class="min-w-[34px] px-3 py-2 rounded-lg transition"
                                    x-text="page">
                            </button>
                        </template>

                        <button type="button"
                                @click="if(talentPage < totalTalentPages) talentPage++"
                                :disabled="talentPage === totalTalentPages"
                                class="px-3 py-2 rounded-lg bg-neutral-800 hover:bg-neutral-700 disabled:opacity-40 text-white font-bold">
                            Next »
                        </button>

                    </div>
                </div>

            </div>


            <!-- ====================================================== -->
            <!-- MODAL 1: DAFTAR PELAMAR EVENT -->
            <!-- ====================================================== -->

            <div x-show="applicantsModalOpen"
                 x-cloak
                 class="fixed inset-0 z-50 flex items-start sm:items-center justify-center bg-black/85 p-2 sm:p-4 overflow-y-auto overscroll-contain"
                 style="display: none;">

                <div class="bg-neutral-900 border border-neutral-800 rounded-2xl sm:rounded-3xl max-w-2xl w-full p-4 sm:p-6 shadow-2xl my-auto max-h-[calc(100dvh-1rem)] sm:max-h-[90vh] flex flex-col">

                    <div class="flex justify-between items-center gap-3 pb-4 border-b border-neutral-800 shrink-0">

                        <div class="min-w-0">
                            <h3 class="text-base font-bold text-amber-400">
                                Daftar Pelamar Event
                            </h3>

                            <p class="text-xs text-white font-semibold mt-1 break-words"
                               x-text="selectedEvent.title">
                            </p>
                        </div>

                        <button type="button"
                                @click="applicantsModalOpen = false"
                                class="text-neutral-400 hover:text-white font-bold p-2 shrink-0">
                            ✕
                        </button>

                    </div>

                    <div class="overflow-y-auto my-4 space-y-3 flex-1 min-h-0 pr-1">

                        <template x-if="!selectedEvent.applications || selectedEvent.applications.length === 0">
                            <div class="py-10 text-center text-neutral-500 text-xs">
                                Belum ada talent yang melakukan apply pada event ini.
                            </div>
                        </template>

                        <template x-for="app in (selectedEvent.applications || [])" :key="app.id">

                            <div class="bg-neutral-950 border border-neutral-800 p-3 sm:p-4 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">

                                <div class="flex items-center gap-3 min-w-0">

                                    <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-400 font-bold flex items-center justify-center border border-amber-500/20 shrink-0">
                                        <span x-text="app.talent && app.talent.name ? app.talent.name.charAt(0) : 'T'"></span>
                                    </div>

                                    <div class="min-w-0">
                                        <div class="font-bold text-white text-sm break-words"
                                             x-text="app.talent ? app.talent.name : 'Talent'">
                                        </div>

                                        <div class="text-xs text-neutral-400 mt-1 break-words">
                                            📍 <span x-text="app.talent ? app.talent.city : '-'"></span>
                                            <span class="mx-1">•</span>
                                            📞 <span x-text="app.talent ? app.talent.phone : '-'"></span>
                                        </div>
                                    </div>

                                </div>

                                <a :href="'https://wa.me/' + (app.talent ? app.talent.phone.replace(/^0/, '62') : '')"
                                   target="_blank"
                                   class="w-full sm:w-auto shrink-0 px-3 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs transition text-center">
                                    Hubungi WA
                                </a>

                            </div>

                        </template>

                    </div>

                    <div class="pt-3 border-t border-neutral-800 flex justify-end shrink-0">
                        <button type="button"
                                @click="applicantsModalOpen = false"
                                class="w-full sm:w-auto px-5 py-3 rounded-xl bg-neutral-800 hover:bg-neutral-700 text-white font-bold text-xs">
                            Tutup
                        </button>
                    </div>

                </div>
            </div>


            <!-- ====================================================== -->
            <!-- MODAL 2: DETAIL TALENT -->
            <!-- ====================================================== -->

            <div x-show="detailModalOpen"
                 x-cloak
                 class="fixed inset-0 z-50 flex items-start sm:items-center justify-center bg-black/85 p-2 sm:p-4 overflow-y-auto overscroll-contain"
                 style="display: none;">

                <div class="bg-neutral-900 border border-neutral-800 rounded-2xl sm:rounded-3xl max-w-3xl w-full p-4 sm:p-6 lg:p-8 shadow-2xl my-auto max-h-[calc(100dvh-1rem)] sm:max-h-[90vh] flex flex-col text-white">

                    <div class="flex justify-between items-center gap-3 pb-4 border-b border-neutral-800 shrink-0">

                        <div class="min-w-0">
                            <span class="text-[10px] uppercase font-bold text-yellow-400 tracking-wider">
                                Panel Review Super Admin
                            </span>

                            <h3 class="text-lg sm:text-xl font-black text-white break-words"
                                x-text="selectedTalent.name">
                            </h3>
                        </div>

                        <button type="button"
                                @click="detailModalOpen = false"
                                class="text-neutral-400 hover:text-white font-bold p-2 shrink-0">
                            ✕
                        </button>

                    </div>

                    <div class="overflow-y-auto my-4 space-y-6 flex-1 min-h-0 pr-1 text-xs sm:text-sm">

                        <!-- VIDEO PROFIL -->

                        <template x-if="selectedTalent.video_profile">
                            <div class="space-y-2">

                                <h4 class="text-xs uppercase font-bold text-yellow-400">
                                    🎬 Video Profil Kiriman Talenta
                                </h4>

                                <div class="rounded-2xl overflow-hidden border border-neutral-800 bg-neutral-950 aspect-video shadow-lg">
                                    <video controls
                                           class="w-full h-full object-contain"
                                           :src="'/storage/' + selectedTalent.video_profile">
                                    </video>
                                </div>

                            </div>
                        </template>

                        <template x-if="!selectedTalent.video_profile">
                            <div class="p-4 bg-neutral-950 border border-neutral-800 rounded-2xl text-neutral-500 text-center text-xs">
                                ⚠️ Talenta ini belum mengunggah Video Profil.
                            </div>
                        </template>


                        <!-- GALERI FOTO -->

                        <div>

                            <h4 class="text-xs uppercase font-bold text-neutral-400 mb-3">
                                Galeri & Dokumentasi Aktivitas
                            </h4>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

                                <div class="space-y-2">
                                    <span class="text-[10px] text-neutral-500">Foto Selfie</span>

                                    <template x-if="selectedTalent.selfie_photo">
                                        <img :src="'/storage/' + selectedTalent.selfie_photo"
                                             class="w-full h-48 object-cover rounded-2xl border border-neutral-800 shadow">
                                    </template>
                                </div>

                                <div class="space-y-2">
                                    <span class="text-[10px] text-neutral-500">Foto Full Body</span>

                                    <template x-if="selectedTalent.fullbody_photo">
                                        <img :src="'/storage/' + selectedTalent.fullbody_photo"
                                             class="w-full h-48 object-cover rounded-2xl border border-neutral-800 shadow">
                                    </template>
                                </div>

                                <div class="space-y-2">
                                    <span class="text-[10px] text-neutral-500">Foto Dokumentasi Event</span>

                                    <template x-if="selectedTalent.action_photo">
                                        <img :src="'/storage/' + selectedTalent.action_photo"
                                             class="w-full h-48 object-cover rounded-2xl border border-neutral-800 shadow">
                                    </template>
                                </div>

                            </div>
                        </div>


                        <!-- BIODATA FISIK -->

                        <div class="bg-neutral-950 border border-neutral-800 p-4 rounded-2xl grid grid-cols-2 sm:grid-cols-4 gap-4">

                            <div class="min-w-0">
                                <span class="text-neutral-500 text-[10px] uppercase block">Nama Panggilan</span>
                                <strong class="text-white text-sm break-words" x-text="selectedTalent.nickname"></strong>
                            </div>

                            <div class="min-w-0">
                                <span class="text-neutral-500 text-[10px] uppercase block">Usia</span>
                                <strong class="text-white text-sm" x-text="(selectedTalent.age || '-') + ' Tahun'"></strong>
                            </div>

                            <div class="min-w-0">
                                <span class="text-neutral-500 text-[10px] uppercase block">Tinggi / Berat</span>
                                <strong class="text-white text-sm break-words" x-text="(selectedTalent.height || '-') + ' cm / ' + (selectedTalent.weight || '-') + ' kg'"></strong>
                            </div>

                            <div class="min-w-0">
                                <span class="text-neutral-500 text-[10px] uppercase block">Domisili Kota</span>
                                <strong class="text-white text-sm break-words" x-text="selectedTalent.city"></strong>
                            </div>

                        </div>


                        <!-- BIO -->

                        <div class="space-y-2">
                            <span class="text-neutral-500 text-[10px] uppercase block font-bold">
                                Bio & Riwayat Pengalaman Event
                            </span>

                            <div class="bg-neutral-950 p-4 rounded-2xl border border-neutral-800 text-neutral-300 leading-relaxed whitespace-pre-line break-words"
                                 x-text="selectedTalent.bio">
                            </div>
                        </div>


                        <!-- CV -->

                        <template x-if="selectedTalent.cv">
                            <div>
                                <a :href="'/storage/' + selectedTalent.cv"
                                   target="_blank"
                                   class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 bg-neutral-800 hover:bg-neutral-700 text-yellow-400 font-bold rounded-2xl border border-neutral-700 transition text-center">
                                    📄 Buka Dokumen CV Asli Talenta di Tab Baru
                                </a>
                            </div>
                        </template>

                    </div>

                    <div class="pt-4 border-t border-neutral-800 flex justify-end shrink-0">

                        <button type="button"
                                @click="detailModalOpen = false"
                                class="w-full sm:w-auto px-5 py-3 bg-neutral-800 hover:bg-neutral-700 text-white font-bold rounded-xl text-xs">
                            Tutup
                        </button>

                    </div>

                </div>
            </div>


            <!-- ====================================================== -->
            <!-- MODAL 3: BUAT EVENT BARU -->
            <!-- ====================================================== -->

            <div x-show="showEventModal"
                 x-cloak
                 class="fixed inset-0 z-50 flex items-start sm:items-center justify-center bg-black/85 p-2 sm:p-4 overflow-y-auto overscroll-contain"
                 style="display: none;">

                <div class="bg-neutral-900 border border-neutral-800 rounded-2xl sm:rounded-3xl max-w-lg w-full p-4 sm:p-6 shadow-2xl my-auto max-h-[calc(100dvh-1rem)] overflow-y-auto">

                    <div class="flex justify-between items-center gap-3 pb-4 border-b border-neutral-800">

                        <div class="min-w-0">
                            <h3 class="text-base font-bold text-amber-400">
                                Buat Pengumuman Job Event Baru
                            </h3>

                            <p class="text-[11px] text-neutral-400 mt-1">
                                Event ini akan disiarkan ke dashboard talent.
                            </p>
                        </div>

                        <button type="button"
                                @click="showEventModal = false"
                                class="text-neutral-400 hover:text-white font-bold p-2 shrink-0">
                            ✕
                        </button>

                    </div>

                    <form action="{{ route('admin.events.store') }}"
                          method="POST"
                          class="space-y-4 pt-4">

                        @csrf

                        <div>
                            <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                Judul Event
                            </label>

                            <input type="text"
                                   name="title"
                                   required
                                   placeholder="Contoh: Pameran Otomotif Jakarta 2026"
                                   class="w-full min-w-0 bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                            <div>
                                <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                    Lokasi / Kota
                                </label>

                                <input type="text"
                                       name="location"
                                       required
                                       placeholder="Jakarta Pusat"
                                       class="w-full min-w-0 bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                    Tanggal Acara
                                </label>

                                <input type="date"
                                       name="date"
                                       required
                                       class="w-full min-w-0 bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                            </div>

                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                            <div>
                                <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                    Role yang Dibutuhkan
                                </label>

                                <input type="text"
                                       name="role_needed"
                                       required
                                       placeholder="Contoh: Usher / MC"
                                       class="w-full min-w-0 bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                    Kuota Kru
                                </label>

                                <input type="number"
                                       name="quota"
                                       min="1"
                                       value="5"
                                       required
                                       class="w-full min-w-0 bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                            </div>

                        </div>

                        <div>
                            <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                Estimasi Fee / Gaji
                            </label>

                            <input type="text"
                                   name="fee"
                                   required
                                   placeholder="Contoh: Rp 500.000 / hari"
                                   class="w-full min-w-0 bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                Deskripsi & Syarat Detail
                            </label>

                            <textarea name="description"
                                      rows="4"
                                      required
                                      placeholder="Deskripsi tugas dan kriteria kru..."
                                      class="w-full min-w-0 bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none"></textarea>
                        </div>

                        <div class="pt-3 flex flex-col-reverse sm:flex-row justify-end gap-2">

                            <button type="button"
                                    @click="showEventModal = false"
                                    class="w-full sm:w-auto px-5 py-3 rounded-xl bg-neutral-800 hover:bg-neutral-700 text-white text-xs font-bold">
                                Batal
                            </button>

                            <button type="submit"
                                    class="w-full sm:w-auto px-5 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-neutral-950 text-xs font-extrabold">
                                Simpan & Publikasikan
                            </button>

                        </div>

                    </form>

                </div>
            </div>


            <!-- ====================================================== -->
            <!-- MODAL 4: TAMBAH TALENT MANUAL -->
            <!-- ====================================================== -->

            <div x-show="showAddModal"
                 x-cloak
                 class="fixed inset-0 z-50 flex items-start sm:items-center justify-center bg-black/85 p-2 sm:p-4 overflow-y-auto overscroll-contain"
                 style="display: none;">

                <div class="bg-neutral-900 border border-neutral-800 rounded-2xl sm:rounded-3xl max-w-2xl w-full p-4 sm:p-6 shadow-2xl my-auto max-h-[calc(100dvh-1rem)] flex flex-col">

                    <div class="flex justify-between items-center gap-3 pb-4 border-b border-neutral-800 shrink-0">

                        <div class="min-w-0">
                            <h3 class="text-base font-bold text-amber-400">
                                Tambah Talent Manual
                            </h3>

                            <p class="text-[11px] text-neutral-400 mt-1">
                                Daftarkan kru baru secara langsung dari panel admin.
                            </p>
                        </div>

                        <button type="button"
                                @click="showAddModal = false"
                                class="text-neutral-400 hover:text-white font-bold p-2 shrink-0">
                            ✕
                        </button>

                    </div>

                    <form action="{{ route('admin.talents.store') }}"
                          method="POST"
                          enctype="multipart/form-data"
                          class="space-y-4 pt-4 overflow-y-auto min-h-0 pr-1">

                        @csrf

                        <div>
                            <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                   name="name"
                                   required
                                   class="w-full min-w-0 bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                            <div>
                                <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                    Email
                                </label>

                                <input type="email"
                                       name="email"
                                       required
                                       class="w-full min-w-0 bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                    Password
                                </label>

                                <input type="password"
                                       name="password"
                                       required
                                       class="w-full min-w-0 bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                            </div>

                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                            <div>
                                <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                    Nama Panggilan
                                </label>

                                <input type="text"
                                       name="nickname"
                                       required
                                       class="w-full min-w-0 bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                    Domisili Kota
                                </label>

                                <input type="text"
                                       name="city"
                                       required
                                       class="w-full min-w-0 bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                            </div>

                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

                            <div>
                                <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                    Usia
                                </label>

                                <input type="number"
                                       name="age"
                                       required
                                       class="w-full min-w-0 bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                    Tinggi (cm)
                                </label>

                                <input type="number"
                                       name="height"
                                       required
                                       class="w-full min-w-0 bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                    Berat (kg)
                                </label>

                                <input type="number"
                                       name="weight"
                                       required
                                       class="w-full min-w-0 bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                            </div>

                        </div>

                        <div>
                            <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                Nomor WhatsApp
                            </label>

                            <input type="text"
                                   name="phone"
                                   required
                                   class="w-full min-w-0 bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none">
                        </div>


                        <!-- KATEGORI JOB ROLE -->

                        <div>

                            <label class="block text-xs uppercase tracking-wider text-neutral-300 font-semibold mb-2">
                                Job Role Pilihan
                                <span class="text-amber-400 font-normal normal-case">
                                    (Bisa pilih lebih dari satu)
                                </span>
                            </label>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 bg-neutral-950 p-3 sm:p-4 rounded-2xl border border-neutral-800">

                                @php
                                    $jobRoles = [
                                        'SPG (Sales Promotion Girl)',
                                        'SPB (Sales Promotion Boy)',
                                        'Crew Event',
                                        'Runner',
                                        'LO (Liaison Officer)',
                                        'Crew Register',
                                        'Usher',
                                        'Model',
                                        'Brand Ambassador',
                                        'MC',
                                        'Host',
                                        'Booth Assistant',
                                        'Logistik',
                                        'Security Event',
                                        'Promoter',
                                        'Translation / Interpreter',
                                        'KOL / Influencer'
                                    ];
                                @endphp

                                @foreach($jobRoles as $value => $label)

                                    <label class="flex items-center gap-3 p-3 rounded-xl bg-neutral-900 border border-neutral-800 hover:border-amber-500/40 cursor-pointer transition select-none min-w-0">

                                        <input type="checkbox"
                                               name="category[]"
                                               value="{{ $value }}"
                                               class="w-4 h-4 shrink-0 rounded bg-neutral-950 border-neutral-700 text-amber-500 focus:ring-amber-500/20 cursor-pointer">

                                        <span class="text-[11px] text-neutral-200 font-medium leading-relaxed break-words">
                                            {{ $label }}
                                        </span>

                                    </label>

                                @endforeach

                            </div>
                        </div>


                        <!-- BIO -->

                        <div>
                            <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                Bio Pengalaman
                            </label>

                            <textarea name="bio"
                                      rows="3"
                                      required
                                      class="w-full min-w-0 bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none"></textarea>
                        </div>


                        <!-- FOTO -->

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                            <div class="min-w-0">
                                <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                    Foto Selfie
                                </label>

                                <input type="file"
                                       name="selfie_photo"
                                       accept="image/*"
                                       required
                                       class="w-full min-w-0 text-xs text-neutral-400 file:mr-2 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-neutral-800 file:text-white">
                            </div>

                            <div class="min-w-0">
                                <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                    Foto Full Body
                                </label>

                                <input type="file"
                                       name="fullbody_photo"
                                       accept="image/*"
                                       required
                                       class="w-full min-w-0 text-xs text-neutral-400 file:mr-2 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-neutral-800 file:text-white">
                            </div>

                        </div>


                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                            <div class="min-w-0">
                                <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                    Foto Aksi Event
                                </label>

                                <input type="file"
                                       name="action_photo"
                                       accept="image/*"
                                       class="w-full min-w-0 text-xs text-neutral-400 file:mr-2 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-neutral-800 file:text-white">
                            </div>

                            <div class="min-w-0">
                                <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                    Video Profil (Opsional)
                                </label>

                                <input type="file"
                                       name="video_profile"
                                       accept="video/mp4,video/mov,video/avi"
                                       class="w-full min-w-0 text-xs text-neutral-400 file:mr-2 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-neutral-800 file:text-white">
                            </div>

                        </div>


                        <!-- CV -->

                        <div>
                            <label class="block text-xs uppercase text-neutral-300 font-semibold mb-2">
                                Dokumen CV (PDF/Doc)
                            </label>

                            <input type="file"
                                   name="cv"
                                   accept=".pdf,.doc,.docx"
                                   required
                                   class="w-full min-w-0 text-xs text-neutral-400 file:mr-2 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-neutral-800 file:text-white">
                        </div>


                        <!-- TOMBOL FORM -->

                        <div class="pt-3 flex flex-col-reverse sm:flex-row justify-end gap-2 border-t border-neutral-800">

                            <button type="button"
                                    @click="showAddModal = false"
                                    class="w-full sm:w-auto px-5 py-3 rounded-xl bg-neutral-800 hover:bg-neutral-700 text-white text-xs font-bold">
                                Batal
                            </button>

                            <button type="submit"
                                    class="w-full sm:w-auto px-5 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-neutral-950 text-xs font-extrabold">
                                Simpan Talent
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>


    <!-- ====================================================== -->
    <!-- CSS TAMBAHAN RESPONSIVE -->
    <!-- ====================================================== -->

    <style>
        [x-cloak] {
            display: none !important;
        }

        #admin-dashboard {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
        }

        #admin-dashboard * {
            box-sizing: border-box;
        }

        #admin-dashboard button,
        #admin-dashboard a {
            overflow-wrap: anywhere;
        }

        #admin-dashboard input,
        #admin-dashboard textarea,
        #admin-dashboard select {
            max-width: 100%;
            min-width: 0;
        }

        #admin-dashboard table {
            border-collapse: collapse;
        }

        #admin-dashboard th,
        #admin-dashboard td {
            vertical-align: middle;
        }

        #admin-dashboard td {
            line-height: 1.6;
        }

        #admin-dashboard table button,
        #admin-dashboard table a {
            white-space: nowrap;
        }

        #admin-dashboard button {
            transition: all 0.2s ease;
        }

        #admin-dashboard button:focus-visible,
        #admin-dashboard a:focus-visible,
        #admin-dashboard input:focus-visible,
        #admin-dashboard textarea:focus-visible {
            outline: 2px solid #fbbf24;
            outline-offset: 3px;
        }

        #admin-dashboard input[type="file"] {
            width: 100%;
            min-width: 0;
            font-size: 11px;
        }

        #admin-dashboard textarea {
            resize: vertical;
        }

        #admin-dashboard .overflow-x-auto {
            scrollbar-width: thin;
            scrollbar-color: #525252 #171717;
        }

        #admin-dashboard .overflow-x-auto::-webkit-scrollbar {
            height: 6px;
        }

        #admin-dashboard .overflow-x-auto::-webkit-scrollbar-track {
            background: #171717;
        }

        #admin-dashboard .overflow-x-auto::-webkit-scrollbar-thumb {
            background: #525252;
            border-radius: 20px;
        }

        @media (max-width: 640px) {
            #admin-dashboard {
                padding-bottom: 24px;
            }

            #admin-dashboard h2 {
                overflow-wrap: anywhere;
            }

            #admin-dashboard .rounded-3xl {
                border-radius: 18px;
            }

            #admin-dashboard form button {
                min-height: 40px;
            }

            #admin-dashboard input,
            #admin-dashboard textarea,
            #admin-dashboard select {
                font-size: 14px;
            }
        }

        @media (min-width: 641px) and (max-width: 1024px) {
            #admin-dashboard .max-w-7xl {
                padding-left: 20px;
                padding-right: 20px;
            }
        }

        @media (min-width: 1025px) {
            #admin-dashboard .overflow-x-auto {
                scrollbar-gutter: stable;
            }
        }
    </style>


    <!-- ===================================================================== -->
    <!-- MANAJEMEN DOKUMENTASI / PORTOFOLIO EVENT                              -->
    <!-- ===================================================================== -->

    @php
        $eventDocumentations = \App\Models\EventDocumentation::latest('event_date')->get();
    @endphp

    <section class="py-4 sm:py-6 lg:py-8 bg-neutral-950 text-white">

        <div class="max-w-7xl mx-auto px-3 sm:px-5 lg:px-8 space-y-5 sm:space-y-7">

            <!-- HEADER -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl sm:rounded-3xl p-4 sm:p-6 shadow-2xl">

                <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-5">

                    <div class="min-w-0">

                        <span class="inline-flex px-2.5 py-1 rounded-md bg-amber-500/10 text-amber-400 text-[10px] font-bold uppercase tracking-widest border border-amber-500/20">
                            Website Content Management
                        </span>

                        <h2 class="text-xl sm:text-2xl lg:text-3xl font-black mt-3 tracking-tight">
                            Dokumentasi & Portofolio Event
                        </h2>

                        <p class="text-xs sm:text-sm text-neutral-400 mt-2 leading-relaxed max-w-2xl">
                            Kelola dokumentasi kegiatan Vibe Crew Indonesia yang akan ditampilkan pada halaman utama website.
                        </p>

                    </div>

                    <!-- STATISTIK -->
                    <div class="grid grid-cols-2 gap-3 w-full xl:w-[330px] shrink-0">

                        <div class="bg-neutral-950 border border-neutral-800 rounded-xl p-3 sm:p-4">

                            <span class="block text-[10px] sm:text-xs text-neutral-500 font-semibold">
                                Total Dokumentasi
                            </span>

                            <strong class="block text-xl sm:text-2xl font-black text-white mt-1">
                                {{ $eventDocumentations->count() }}
                            </strong>

                        </div>

                        <div class="bg-neutral-950 border border-neutral-800 rounded-xl p-3 sm:p-4">

                            <span class="block text-[10px] sm:text-xs text-neutral-500 font-semibold">
                                Diterbitkan
                            </span>

                            <strong class="block text-xl sm:text-2xl font-black text-emerald-400 mt-1">
                                {{ $eventDocumentations->where('is_published', true)->count() }}
                            </strong>

                        </div>

                    </div>

                </div>
            </div>


            <!-- NOTIFIKASI -->
            @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs sm:text-sm font-semibold flex items-start gap-3">
                    <span>✅</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif


            <!-- FORM TAMBAH DOKUMENTASI -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl sm:rounded-3xl shadow-2xl overflow-hidden">

                <div class="p-4 sm:p-6 border-b border-neutral-800">

                    <h3 class="text-base sm:text-lg font-bold text-amber-400">
                        + Tambahkan Dokumentasi Baru
                    </h3>

                    <p class="text-xs text-neutral-400 mt-1 leading-relaxed">
                        Masukkan informasi kegiatan dan unggah foto dokumentasi untuk portofolio website.
                    </p>

                </div>

                <div class="p-4 sm:p-6">

                    <form
                        action="{{ route('admin.documentations.store') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="space-y-5"
                        x-data="{ preview: null }"
                    >

                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">

                            <!-- JUDUL -->
                            <div class="min-w-0">

                                <label class="block text-xs font-semibold text-neutral-300 mb-2">
                                    Judul Kegiatan
                                </label>

                                <input
                                    type="text"
                                    name="title"
                                    value="{{ old('title') }}"
                                    required
                                    placeholder="Contoh: Indonesia Design Week 2026"
                                    class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white placeholder-neutral-600 focus:border-amber-400 focus:ring-1 focus:ring-amber-400/20 focus:outline-none"
                                >

                            </div>


                            <!-- KATEGORI -->
                            <div class="min-w-0">

                                <label class="block text-xs font-semibold text-neutral-300 mb-2">
                                    Kategori Kegiatan
                                </label>

                                <select
                                    name="category"
                                    required
                                    class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none"
                                >

                                    <option value="">Pilih kategori</option>

                                    @foreach([
                                        'Pameran',
                                        'Corporate Event',
                                        'Konferensi',
                                        'Brand Activation',
                                        'Festival & Hiburan',
                                        'Fashion & Lifestyle',
                                        'Lainnya'
                                    ] as $category)

                                        <option
                                            value="{{ $category }}"
                                            @selected(old('category') === $category)
                                        >
                                            {{ $category }}
                                        </option>

                                    @endforeach

                                </select>

                            </div>


                            <!-- TANGGAL -->
                            <div class="min-w-0">

                                <label class="block text-xs font-semibold text-neutral-300 mb-2">
                                    Tanggal Kegiatan
                                </label>

                                <input
                                    type="date"
                                    name="event_date"
                                    value="{{ old('event_date') }}"
                                    required
                                    class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:border-amber-400 focus:outline-none"
                                >

                            </div>


                            <!-- FOTO -->
                            <div class="min-w-0">

                                <label class="block text-xs font-semibold text-neutral-300 mb-2">
                                    Foto Dokumentasi
                                </label>

                                <input
                                    type="file"
                                    name="image"
                                    accept="image/jpeg,image/png,image/webp"
                                    required
                                    @change="
                                        const file = $event.target.files[0];
                                        preview = file ? URL.createObjectURL(file) : null;
                                    "
                                    class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-3 py-3 text-xs text-neutral-300 file:mr-2 file:bg-amber-500 file:text-neutral-950 file:border-0 file:rounded-lg file:px-3 file:py-2 file:font-bold"
                                >

                                <p class="text-[10px] text-neutral-500 mt-2">
                                    JPG, JPEG, PNG, WEBP. Maksimal 5 MB.
                                </p>

                            </div>

                        </div>


                        <!-- PREVIEW -->
                        <div x-show="preview" x-cloak class="bg-neutral-950 border border-neutral-800 rounded-2xl p-4">

                            <span class="text-xs font-bold text-amber-400 block mb-3">
                                Preview Foto Dokumentasi
                            </span>

                            <img
                                :src="preview"
                                alt="Preview dokumentasi"
                                class="w-full max-w-md h-48 sm:h-56 object-cover rounded-xl border border-neutral-800"
                            >

                        </div>


                        <!-- DESKRIPSI -->
                        <div>

                            <label class="block text-xs font-semibold text-neutral-300 mb-2">
                                Deskripsi Kegiatan
                            </label>

                            <textarea
                                name="description"
                                rows="4"
                                placeholder="Tuliskan keterlibatan Vibe Crew Indonesia dalam kegiatan ini..."
                                class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white placeholder-neutral-600 focus:border-amber-400 focus:outline-none"
                            >{{ old('description') }}</textarea>

                        </div>


                        <!-- PUBLIKASI -->
                        <div class="pt-4 border-t border-neutral-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                            <label class="flex items-start gap-3 text-xs sm:text-sm text-neutral-300 cursor-pointer">

                                <input
                                    type="checkbox"
                                    name="is_published"
                                    value="1"
                                    @checked(old('is_published'))
                                    class="w-4 h-4 mt-0.5 accent-amber-500 rounded shrink-0"
                                >

                                <span>

                                    <strong class="block text-white">
                                        Langsung terbitkan ke halaman utama
                                    </strong>

                                    <span class="text-[11px] text-neutral-500">
                                        Jika tidak dicentang, dokumentasi akan disimpan sebagai draft.
                                    </span>

                                </span>

                            </label>

                            <button
                                type="submit"
                                class="w-full sm:w-auto min-h-[44px] px-6 py-3 bg-amber-500 hover:bg-amber-400 text-neutral-950 font-extrabold text-xs sm:text-sm rounded-xl transition shadow-lg shadow-amber-500/10"
                            >
                                Simpan Dokumentasi
                            </button>

                        </div>

                    </form>

                </div>

            </div>


            <!-- DAFTAR DOKUMENTASI -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl sm:rounded-3xl shadow-2xl overflow-hidden">

                <!-- HEADER DAFTAR -->
                <div class="p-4 sm:p-6 border-b border-neutral-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                    <div>

                        <h3 class="text-base sm:text-lg font-bold text-amber-400">
                            Daftar Dokumentasi Event
                        </h3>

                        <p class="text-xs text-neutral-400 mt-1">
                            Kelola informasi, publikasi, dan foto portofolio kegiatan.
                        </p>

                    </div>

                    <span class="shrink-0 px-3 py-2 rounded-xl bg-neutral-950 border border-neutral-800 text-xs text-neutral-400">
                        Total:
                        <strong class="text-white">
                            {{ $eventDocumentations->count() }}
                        </strong>
                        Dokumentasi
                    </span>

                </div>


                <!-- TABEL DOKUMENTASI -->
                <div class="w-full overflow-x-auto overscroll-x-contain">

                    <table class="w-full min-w-[1000px] text-left border-collapse">

                        <thead>

                            <tr class="bg-neutral-950/70 text-neutral-400 text-[10px] sm:text-xs uppercase tracking-wider border-b border-neutral-800">

                                <th class="py-4 px-5 min-w-[280px]">
                                    Dokumentasi & Informasi
                                </th>

                                <th class="py-4 px-4 min-w-[150px]">
                                    Kategori
                                </th>

                                <th class="py-4 px-4 min-w-[140px]">
                                    Tanggal Kegiatan
                                </th>

                                <th class="py-4 px-4 min-w-[130px] text-center">
                                    Status
                                </th>

                                <th class="py-4 px-5 min-w-[250px] text-right">
                                    Kontrol Admin
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-neutral-800 text-xs sm:text-sm">

                            @forelse($eventDocumentations as $documentation)

                                <tr class="hover:bg-neutral-800/40 transition">

                                    <!-- INFORMASI DOKUMENTASI -->
                                    <td class="py-4 px-5">

                                        <div class="flex items-center gap-3 min-w-0">

                                            <img
                                                src="{{ \Illuminate\Support\Facades\Storage::url($documentation->image) }}"
                                                alt="{{ $documentation->title }}"
                                                class="w-16 h-16 rounded-xl object-cover border border-neutral-700 shrink-0"
                                            >

                                            <div class="min-w-0">

                                                <h4 class="font-bold text-white text-sm break-words">
                                                    {{ $documentation->title }}
                                                </h4>

                                                <p class="text-[11px] text-neutral-500 mt-1 leading-relaxed break-words">
                                                    {{ \Illuminate\Support\Str::limit($documentation->description ?: 'Belum ada deskripsi kegiatan.', 90) }}
                                                </p>

                                            </div>

                                        </div>

                                    </td>


                                    <!-- KATEGORI -->
                                    <td class="py-4 px-4">

                                        <span class="inline-flex px-3 py-1.5 rounded-lg bg-amber-500/10 text-amber-400 border border-amber-500/20 text-[10px] font-bold">
                                            {{ $documentation->category }}
                                        </span>

                                    </td>


                                    <!-- TANGGAL -->
                                    <td class="py-4 px-4">

                                        <span class="text-neutral-300 text-xs whitespace-nowrap">
                                            {{ $documentation->event_date->format('d M Y') }}
                                        </span>

                                    </td>


                                    <!-- STATUS -->
                                    <td class="py-4 px-4 text-center">

                                        @if($documentation->is_published)

                                            <span class="inline-flex px-3 py-1.5 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[10px] font-bold whitespace-nowrap">
                                                Published
                                            </span>

                                        @else

                                            <span class="inline-flex px-3 py-1.5 rounded-full bg-neutral-800 text-neutral-400 border border-neutral-700 text-[10px] font-bold whitespace-nowrap">
                                                Draft
                                            </span>

                                        @endif

                                    </td>


                                    <!-- KONTROL ADMIN -->
                                    <td class="py-4 px-5">

                                        <div class="flex items-center justify-end gap-2">

                                            <!-- EDIT -->
                                            <button
                                                type="button"
                                                onclick="document.getElementById('editDocumentation{{ $documentation->id }}').showModal()"
                                                class="px-3 py-2 rounded-xl bg-blue-500/10 hover:bg-blue-500/20 text-blue-400 font-bold text-[11px] border border-blue-500/20 transition whitespace-nowrap"
                                            >
                                                Edit
                                            </button>


                                            <!-- TOGGLE STATUS -->
                                            <form
                                                action="{{ route('admin.documentations.toggle-status', $documentation->id) }}"
                                                method="POST"
                                            >

                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="px-3 py-2 rounded-xl font-bold text-[11px] border transition whitespace-nowrap
                                                    {{ $documentation->is_published
                                                        ? 'bg-amber-500/10 hover:bg-amber-500/20 text-amber-400 border-amber-500/20'
                                                        : 'bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 border-emerald-500/20' }}"
                                                >
                                                    {{ $documentation->is_published ? 'Jadikan Draft' : 'Terbitkan' }}
                                                </button>

                                            </form>


                                            <!-- HAPUS -->
                                            <form
                                                action="{{ route('admin.documentations.destroy', $documentation->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus dokumentasi ini? Foto yang tersimpan juga akan dihapus.')"
                                            >

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="px-3 py-2 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 hover:text-white font-bold text-[11px] border border-rose-500/20 transition whitespace-nowrap"
                                                >
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>


                                <!-- ====================================================== -->
                                <!-- MODAL EDIT DOKUMENTASI -->
                                <!-- ====================================================== -->

                                <dialog
                                    id="editDocumentation{{ $documentation->id }}"
                                    class="w-[calc(100%-1rem)] sm:w-full max-w-2xl max-h-[90vh] p-0 bg-neutral-900 text-white border border-neutral-800 rounded-2xl sm:rounded-3xl shadow-2xl backdrop:bg-black/80"
                                >

                                    <!-- HEADER MODAL -->
                                    <div class="p-4 sm:p-6 border-b border-neutral-800 flex justify-between items-center gap-3">

                                        <div class="min-w-0">

                                            <h3 class="text-base sm:text-lg font-bold text-amber-400">
                                                Edit Dokumentasi
                                            </h3>

                                            <p class="text-[11px] text-neutral-500 mt-1">
                                                Perbarui informasi portofolio event.
                                            </p>

                                        </div>

                                        <button
                                            type="button"
                                            onclick="document.getElementById('editDocumentation{{ $documentation->id }}').close()"
                                            class="w-9 h-9 rounded-xl bg-neutral-800 hover:bg-neutral-700 text-neutral-300 shrink-0"
                                        >
                                            ✕
                                        </button>

                                    </div>


                                    <!-- FORM EDIT -->
                                    <form
                                        action="{{ route('admin.documentations.update', $documentation->id) }}"
                                        method="POST"
                                        enctype="multipart/form-data"
                                        class="p-4 sm:p-6 space-y-4 overflow-y-auto max-h-[calc(90vh-80px)]"
                                        x-data="{ preview: null }"
                                    >

                                        @csrf
                                        @method('PUT')


                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                                            <!-- JUDUL -->
                                            <div>

                                                <label class="block text-xs text-neutral-400 mb-2">
                                                    Judul Kegiatan
                                                </label>

                                                <input
                                                    type="text"
                                                    name="title"
                                                    value="{{ $documentation->title }}"
                                                    required
                                                    class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-3 py-3 text-sm text-white focus:border-amber-400 focus:outline-none"
                                                >

                                            </div>


                                            <!-- KATEGORI -->
                                            <div>

                                                <label class="block text-xs text-neutral-400 mb-2">
                                                    Kategori
                                                </label>

                                                <select
                                                    name="category"
                                                    required
                                                    class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-3 py-3 text-sm text-white focus:border-amber-400 focus:outline-none"
                                                >

                                                    @foreach([
                                                        'Pameran',
                                                        'Corporate Event',
                                                        'Konferensi',
                                                        'Brand Activation',
                                                        'Festival & Hiburan',
                                                        'Fashion & Lifestyle',
                                                        'Lainnya'
                                                    ] as $category)

                                                        <option
                                                            value="{{ $category }}"
                                                            @selected($documentation->category === $category)
                                                        >
                                                            {{ $category }}
                                                        </option>

                                                    @endforeach

                                                </select>

                                            </div>


                                            <!-- TANGGAL -->
                                            <div>

                                                <label class="block text-xs text-neutral-400 mb-2">
                                                    Tanggal Kegiatan
                                                </label>

                                                <input
                                                    type="date"
                                                    name="event_date"
                                                    value="{{ $documentation->event_date->format('Y-m-d') }}"
                                                    required
                                                    class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-3 py-3 text-sm text-white focus:border-amber-400 focus:outline-none"
                                                >

                                            </div>


                                            <!-- GANTI FOTO -->
                                            <div>

                                                <label class="block text-xs text-neutral-400 mb-2">
                                                    Ganti Foto (Opsional)
                                                </label>

                                                <input
                                                    type="file"
                                                    name="image"
                                                    accept="image/jpeg,image/png,image/webp"
                                                    @change="
                                                        const file = $event.target.files[0];
                                                        preview = file ? URL.createObjectURL(file) : null;
                                                    "
                                                    class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-3 py-3 text-xs text-neutral-300"
                                                >

                                            </div>

                                        </div>


                                        <!-- FOTO SAAT INI -->
                                        <div class="space-y-2">

                                            <label class="block text-xs text-neutral-400">
                                                Foto Saat Ini
                                            </label>

                                            <img
                                                src="{{ \Illuminate\Support\Facades\Storage::url($documentation->image) }}"
                                                alt="{{ $documentation->title }}"
                                                class="w-full max-w-xs h-40 object-cover rounded-xl border border-neutral-800"
                                            >

                                        </div>


                                        <!-- PREVIEW FOTO BARU -->
                                        <div x-show="preview" x-cloak>

                                            <label class="block text-xs text-amber-400 mb-2">
                                                Preview Foto Baru
                                            </label>

                                            <img
                                                :src="preview"
                                                alt="Preview foto baru"
                                                class="w-full max-w-xs h-40 object-cover rounded-xl border border-neutral-800"
                                            >

                                        </div>


                                        <!-- DESKRIPSI -->
                                        <div>

                                            <label class="block text-xs text-neutral-400 mb-2">
                                                Deskripsi Kegiatan
                                            </label>

                                            <textarea
                                                name="description"
                                                rows="4"
                                                class="w-full bg-neutral-950 border border-neutral-800 rounded-xl px-3 py-3 text-sm text-white focus:border-amber-400 focus:outline-none"
                                            >{{ $documentation->description }}</textarea>

                                        </div>


                                        <!-- PUBLIKASI -->
                                        <label class="flex items-start gap-3 p-3 rounded-xl bg-neutral-950 border border-neutral-800 cursor-pointer">

                                            <input
                                                type="checkbox"
                                                name="is_published"
                                                value="1"
                                                @checked($documentation->is_published)
                                                class="w-4 h-4 mt-0.5 accent-amber-500 shrink-0"
                                            >

                                            <span class="text-xs text-neutral-300">

                                                <strong class="block text-white">
                                                    Tampilkan di halaman utama
                                                </strong>

                                                <span class="text-[10px] text-neutral-500">
                                                    Jika tidak dicentang, dokumentasi akan menjadi draft.
                                                </span>

                                            </span>

                                        </label>


                                        <!-- TOMBOL -->
                                        <div class="pt-3 border-t border-neutral-800 flex flex-col-reverse sm:flex-row justify-end gap-2">

                                            <button
                                                type="button"
                                                onclick="document.getElementById('editDocumentation{{ $documentation->id }}').close()"
                                                class="w-full sm:w-auto px-5 py-3 rounded-xl bg-neutral-800 hover:bg-neutral-700 text-white text-xs font-bold"
                                            >
                                                Batal
                                            </button>

                                            <button
                                                type="submit"
                                                class="w-full sm:w-auto px-5 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-neutral-950 text-xs font-extrabold"
                                            >
                                                Simpan Perubahan
                                            </button>

                                        </div>

                                    </form>

                                </dialog>

                            @empty

                                <tr>

                                    <td colspan="5" class="py-14 text-center">

                                        <div class="text-4xl mb-3">
                                            📷
                                        </div>

                                        <h4 class="text-sm font-bold text-white">
                                            Belum Ada Dokumentasi
                                        </h4>

                                        <p class="text-xs text-neutral-500 mt-2">
                                            Unggah dokumentasi kegiatan pertama melalui formulir di atas.
                                        </p>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                <!-- FOOTER TABEL -->
                <div class="px-4 sm:px-6 py-4 bg-neutral-950/50 border-t border-neutral-800 flex flex-col sm:flex-row justify-between items-center gap-2 text-xs">

                    <span class="text-neutral-500 text-center sm:text-left">
                        Menampilkan
                        <strong class="text-white">
                            {{ $eventDocumentations->count() }}
                        </strong>
                        dokumentasi event
                    </span>

                    <span class="text-[10px] text-neutral-600">
                        Geser tabel ke samping untuk melihat seluruh kolom.
                    </span>

                </div>

            </div>

        </div>

    </section>


    <!-- ====================================================== -->
    <!-- CSS TAMBAHAN MODAL DOKUMENTASI -->
    <!-- ====================================================== -->

    <style>
        dialog[open] {
            margin: auto;
        }

        dialog::backdrop {
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(4px);
        }

        dialog {
            scrollbar-width: thin;
            scrollbar-color: #525252 #171717;
        }

        @media (max-width: 640px) {
            dialog {
                max-height: 90dvh;
            }
        }
    </style>

</x-app-layout>
