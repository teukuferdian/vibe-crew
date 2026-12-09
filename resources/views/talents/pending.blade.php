<x-app-layout>
    <div class="py-12 bg-neutral-950 text-white min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full bg-neutral-900 border border-neutral-800 rounded-3xl p-8 shadow-2xl text-center space-y-4">
            <div class="w-16 h-16 bg-amber-500/10 border border-amber-500/20 text-amber-400 rounded-full flex items-center justify-center mx-auto text-2xl font-bold">
                
            </div>
            <h2 class="text-xl font-black text-white">Pendaftaran Sedang Ditinjau</h2>
            <p class="text-xs text-neutral-400 leading-relaxed">
                Halo, <span class="text-white font-bold">{{ $talent->name ?? auth()->user()->name }}</span>. Profil dan dokumen portofolio Anda telah berhasil dikirim dan saat ini sedang menunggu verifikasi oleh Tim Admin Vibe Crew Indonesia.
            </p>
            <div class="pt-4 border-t border-neutral-800">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-2.5 bg-neutral-800 hover:bg-neutral-700 text-neutral-300 font-bold text-xs rounded-xl transition">
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>