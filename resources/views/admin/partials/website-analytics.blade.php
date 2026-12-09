
<!-- ===================================================================== -->
<!-- WEBSITE ANALYTICS -->
<!-- ===================================================================== -->

<div class="space-y-5 mt-6">

    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-2">
        <div>
            <h3 class="text-lg font-bold text-amber-400">
                Website Analytics
            </h3>
            <p class="text-xs text-neutral-400">
                Statistik aktivitas pengunjung website dalam 7 hari terakhir.
            </p>
        </div>

        <span class="text-xs text-neutral-400 bg-neutral-900 border border-neutral-800 px-3 py-2 rounded-xl">
            7 Hari Terakhir
        </span>
    </div>

    <!-- STATISTIK -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">

        <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-4">
            <p class="text-xs text-neutral-400">Total Pengunjung</p>
            <h3 class="text-2xl font-black text-white mt-2">
                {{ number_format($totalVisitors ?? 0) }}
            </h3>
            <p class="text-[11px] text-neutral-500 mt-1">Pengunjung unik</p>
        </div>

        <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-4">
            <p class="text-xs text-neutral-400">Total Page Views</p>
            <h3 class="text-2xl font-black text-sky-400 mt-2">
                {{ number_format($totalPageViews ?? 0) }}
            </h3>
            <p class="text-[11px] text-neutral-500 mt-1">Halaman dilihat</p>
        </div>

        <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-4">
            <p class="text-xs text-neutral-400">Klik WhatsApp</p>
            <h3 class="text-2xl font-black text-green-400 mt-2">
                {{ number_format($totalWhatsappClicks ?? 0) }}
            </h3>
            <p class="text-[11px] text-neutral-500 mt-1">Interaksi WhatsApp</p>
        </div>

        <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-4">
            <p class="text-xs text-neutral-400">Klik Instagram</p>
            <h3 class="text-2xl font-black text-pink-400 mt-2">
                {{ number_format($totalInstagramClicks ?? 0) }}
            </h3>
            <p class="text-[11px] text-neutral-500 mt-1">Interaksi Instagram</p>
        </div>

    </div>

    <!-- GRAFIK PENGUNJUNG -->
    <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-4 sm:p-6">

        <h4 class="font-bold text-white mb-1">Statistik Pengunjung</h4>
        <p class="text-xs text-neutral-400 mb-5">
            Perbandingan pengunjung unik dan jumlah halaman yang dilihat.
        </p>

        <div class="space-y-4">
            @forelse(($analyticsChart ?? collect()) as $item)
                <div>
                    <div class="flex justify-between text-xs mb-2">
                        <span class="text-neutral-300">{{ $item['label'] }}</span>
                        <span class="text-neutral-400">
                            {{ $item['visitors'] }} pengunjung ·
                            {{ $item['page_views'] }} views
                        </span>
                    </div>

                    @php
                        $maxViews = max(1, collect($analyticsChart ?? [])->max('page_views'));
                        $barWidth = min(100, ($item['page_views'] / $maxViews) * 100);
                    @endphp

                    <div class="h-2 bg-neutral-800 rounded-full overflow-hidden">
                        <div
                            class="h-full bg-amber-400 rounded-full transition-all duration-500"
                            style="width: {{ $barWidth }}%">
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-neutral-500 text-center py-8">
                    Belum ada data analytics.
                </p>
            @endforelse
        </div>

    </div>

    <!-- INFORMASI TAMBAHAN -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        <!-- HALAMAN TERPOPULER -->
        <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-4 sm:p-5">

            <h4 class="font-bold text-white mb-4">Halaman Terpopuler</h4>

            <div class="space-y-3">
                @forelse(($popularPages ?? collect()) as $page)
                    <div class="flex justify-between items-center gap-3 border-b border-neutral-800 pb-3">
                        <span class="text-xs text-neutral-300 truncate">
                            {{ $page->page_path ?: '/' }}
                        </span>

                        <span class="text-xs font-bold text-amber-400 whitespace-nowrap">
                            {{ number_format($page->total_views) }} views
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-neutral-500">
                        Belum ada data halaman.
                    </p>
                @endforelse
            </div>

        </div>

        <!-- PERANGKAT PENGUNJUNG -->
        <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-4 sm:p-5">

            <h4 class="font-bold text-white mb-4">Perangkat Pengunjung</h4>

            <div class="space-y-3">
                @forelse(($deviceStats ?? collect()) as $device)
                    <div class="flex justify-between items-center border-b border-neutral-800 pb-3">
                        <span class="text-xs text-neutral-300 capitalize">
                            {{ $device->device_type ?: 'Tidak diketahui' }}
                        </span>

                        <span class="text-xs font-bold text-sky-400">
                            {{ number_format($device->total) }} aktivitas
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-neutral-500">
                        Belum ada data perangkat.
                    </p>
                @endforelse
            </div>

        </div>

        <!-- SUMBER TRAFIK -->
        <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-4 sm:p-5 lg:col-span-2">

            <h4 class="font-bold text-white mb-4">Sumber Traffic</h4>

            <div class="space-y-3">
                @forelse(($trafficSources ?? collect()) as $source)
                    <div class="flex justify-between items-center gap-3 border-b border-neutral-800 pb-3">
                        <span class="text-xs text-neutral-300 truncate">
                            {{ $source->referrer }}
                        </span>

                        <span class="text-xs font-bold text-green-400 whitespace-nowrap">
                            {{ number_format($source->total) }} kunjungan
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-neutral-500">
                        Belum ada data sumber traffic.
                    </p>
                @endforelse
            </div>

        </div>

    </div>

</div>
