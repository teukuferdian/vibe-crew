<nav x-data="{ open: false, blogDropdown: false }" class="sticky top-0 z-40 bg-neutral-950/90 backdrop-blur-md border-b border-neutral-800/80 transition-all duration-300">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('talents.search') }}" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 rounded-2xl bg-neutral-900 border border-neutral-800 flex items-center justify-center overflow-hidden group-hover:border-amber-500/50 transition">
                            <img src="{{ asset('storage/images/logo-crew.png') }}" alt="Vibe Crew Logo" class="w-full h-full object-contain">
                        </div>
                        <span class="font-black text-white text-base tracking-wider group-hover:text-amber-400 transition">VIBE CREW</span>
                    </a>
                </div>

               
<!-- Navigation Links (Desktop) -->
<div class="hidden lg:flex lg:items-center lg:space-x-6 lg:ms-10 text-xs font-semibold uppercase tracking-wider text-neutral-300">

    @auth
        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'text-amber-400 border-b-2 border-amber-400 py-7' : 'hover:text-amber-400 transition py-7' }}">
            Dashboard
        </a>
    @endauth

    <a href="{{ route('talents.search') }}#tentang-kami" class="hover:text-amber-400 transition">
        Tentang Kami
    </a>

    <a href="{{ route('talents.search') }}#layanan" class="hover:text-amber-400 transition">
        Layanan
    </a>

    <a href="{{ route('talents.search') }}#katalog-talent" class="hover:text-amber-400 transition">
        Crew & Talent
    </a>

    <a href="{{ route('talents.search') }}#portofolio" class="hover:text-amber-400 transition">
        Portofolio
    </a>

    <!-- Dropdown Blog & Artikel -->
    <div class="relative"
         @mouseenter="blogDropdown = true"
         @mouseleave="blogDropdown = false">

        <button type="button"
                @click="blogDropdown = !blogDropdown"
                class="flex items-center gap-1.5 hover:text-amber-400 transition focus:outline-none py-2 cursor-pointer uppercase">

            <span>Blog</span>

            <svg class="w-3.5 h-3.5 transition-transform duration-200"
                 :class="blogDropdown ? 'rotate-180 text-amber-400' : ''"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2.5"
                      d="M19 9l-7 7-7-7">
                </path>
            </svg>
        </button>

        <div x-show="blogDropdown"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-2"
             class="absolute left-0 mt-2 w-64 rounded-2xl bg-neutral-900 border border-neutral-800 shadow-2xl py-3 z-50 normal-case"
             style="display: none;">

            <div class="px-4 pb-2 border-b border-neutral-800 text-[10px] text-neutral-500 font-bold uppercase tracking-widest">
                Kategori Artikel
            </div>

            <a href="{{ Route::has('blog.index') ? route('blog.index') : '#' }}"
               class="block px-4 py-2.5 text-xs text-neutral-300 hover:bg-neutral-800 hover:text-amber-400 transition font-medium">
                Semua Artikel & Berita
            </a>

            <a href="#"
               class="block px-4 py-2.5 text-xs text-neutral-300 hover:bg-neutral-800 hover:text-amber-400 transition font-medium">
                Tips & Panduan Event Korporat
            </a>

            <a href="#"
               class="block px-4 py-2.5 text-xs text-neutral-300 hover:bg-neutral-800 hover:text-amber-400 transition font-medium">
                Karier & Dunia Talenta Panggung
            </a>

            <a href="#"
               class="block px-4 py-2.5 text-xs text-neutral-300 hover:bg-neutral-800 hover:text-amber-400 transition font-medium">
                Kisah Sukses & Studi Kasus
            </a>
        </div>
    </div>

    <a href="{{ route('talents.search') }}#kontak" class="hover:text-amber-400 transition">
        Kontak
    </a>
</div>


<!-- Right Side: Settings Dropdown (Auth) OR Login/Register (Guest) -->
<div class="hidden lg:flex lg:items-center lg:ms-6 gap-3">

    @auth

        <!-- Custom Dropdown Alpine.js -->
        <div class="relative" x-data="{ profileDropdown: false }">

            <button type="button"
                    @click="profileDropdown = !profileDropdown"
                    @click.outside="profileDropdown = false"
                    class="inline-flex items-center gap-2.5 px-4 py-2.5 border border-neutral-800 text-xs leading-4 font-bold rounded-xl text-neutral-200 bg-neutral-900 hover:bg-neutral-800 hover:border-amber-500/40 focus:outline-none transition cursor-pointer">

                <div class="w-6 h-6 rounded-full bg-amber-500/20 text-amber-400 flex items-center justify-center font-black text-[11px]">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <span class="max-w-[120px] truncate">
                    {{ Auth::user()->name }}
                </span>

                <svg class="w-3.5 h-3.5 text-neutral-400 transition-transform duration-200"
                     :class="profileDropdown ? 'rotate-180' : ''"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2.5"
                          d="M19 9l-7 7-7-7">
                    </path>
                </svg>
            </button>

            <!-- Profile Dropdown Menu -->
            <div x-show="profileDropdown"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 translate-y-2"
                 class="absolute right-0 mt-2 w-56 rounded-2xl bg-neutral-900 border border-neutral-800 shadow-2xl py-2 z-50"
                 style="display: none;">

                <!-- User Information -->
                <div class="px-4 py-2.5 border-b border-neutral-800">

                    <div class="text-xs font-bold text-white truncate">
                        {{ Auth::user()->name }}
                    </div>

                    <div class="text-[11px] text-neutral-400 truncate">
                        {{ Auth::user()->email }}
                    </div>

                </div>

                <!-- Dropdown Links -->
                <div class="py-1">

                    <a href="{{ route('dashboard') }}"
                       class="block px-4 py-2.5 text-xs text-neutral-300 hover:bg-neutral-800 hover:text-amber-400 transition font-medium">
                        Dashboard
                    </a>

                    <!-- @if (Route::has('profile.edit'))
                        <a href="{{ route('profile.edit') }}"
                           class="block px-4 py-2.5 text-xs text-neutral-300 hover:bg-neutral-800 hover:text-amber-400 transition font-medium">
                            Profile Saya
                        </a>
                    @endif -->

                </div>

                <!-- Authentication Logout -->
                <div class="border-t border-neutral-800 pt-1 mt-1">

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="w-full text-left block px-4 py-2.5 text-xs text-red-400 hover:bg-neutral-800 hover:text-red-300 font-bold transition cursor-pointer">
                            Log Out
                        </button>
                    </form>

                </div>
            </div>
        </div>

    @else

        <!-- Guest Links: Login & Register -->
        @if (Route::has('login'))
            <a href="{{ route('login') }}"
               class="px-4 py-2.5 bg-neutral-900 hover:bg-neutral-800 text-neutral-300 hover:text-white font-bold rounded-xl text-xs transition border border-neutral-800">
                Masuk
            </a>
        @endif

        @if (Route::has('register'))
            <a href="{{ route('register') }}"
               class="px-4 py-2.5 bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600 hover:from-amber-300 text-neutral-950 font-extrabold rounded-xl text-xs transition shadow-lg shadow-amber-500/10">
                Daftar Kru / Akun
            </a>
        @endif

    @endauth

    <!-- WhatsApp Contact -->
    <a href="https://wa.me/6285771059049?text=Halo%20Vibe%20Crew%20Indonesia,%20kami%20ingin%20berkonsultasi%20mengenai%20kebutuhan%20manpower%20event%20kami."
       target="_blank"
       rel="noopener noreferrer"
       class="px-4 py-2.5 bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600 hover:from-amber-300 text-neutral-950 font-extrabold rounded-xl text-xs transition shadow-lg shadow-amber-500/10">
        WhatsApp
    </a>

</div>

            </div>

            <!-- Hamburger (Mobile Menu Button) -->
            <div class="-me-2 flex items-center lg:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-neutral-400 hover:text-white hover:bg-neutral-900 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden lg:hidden bg-neutral-900 border-b border-neutral-800">
        <div class="pt-3 pb-4 space-y-1 px-4 text-xs font-semibold uppercase tracking-wider">
            @auth
                <a href="{{ route('dashboard') }}" @click="open = false" class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-amber-500/10 text-amber-400' : 'text-neutral-300 hover:bg-neutral-800' }}">
                    Dashboard
                </a>
            @endauth

            <a href="{{ route('talents.search') }}#tentang-kami" @click="open = false" class="block px-3 py-2.5 rounded-xl text-neutral-300 hover:bg-neutral-800 hover:text-amber-400">Tentang Kami</a>
            <a href="{{ route('talents.search') }}#layanan" @click="open = false" class="block px-3 py-2.5 rounded-xl text-neutral-300 hover:bg-neutral-800 hover:text-amber-400">Layanan</a>
            <a href="{{ route('talents.search') }}#katalog-talent" @click="open = false" class="block px-3 py-2.5 rounded-xl text-neutral-300 hover:bg-neutral-800 hover:text-amber-400">Direktori Talent</a>
            <a href="{{ route('talents.search') }}#portofolio" @click="open = false" class="block px-3 py-2.5 rounded-xl text-neutral-300 hover:bg-neutral-800 hover:text-amber-400">Portofolio</a>

            <!-- Mobile Blog Links -->
            <div class="px-3 py-2 border-t border-neutral-800/80 mt-2 space-y-1.5">
                <span class="text-amber-400 block text-[10px] py-1">Blog & Artikel:</span>
                <a href="{{ Route::has('blog.index') ? route('blog.index') : '#' }}" class="block text-neutral-400 hover:text-white pl-2 normal-case py-1">• Semua Artikel</a>
                <a href="#" class="block text-neutral-400 hover:text-white pl-2 normal-case py-1">• Tips & Panduan Event Korporat</a>
                <a href="#" class="block text-neutral-400 hover:text-white pl-2 normal-case py-1">• Karier & Dunia Talenta Panggung</a>
                <a href="#" class="block text-neutral-400 hover:text-white pl-2 normal-case py-1">• Kisah Sukses & Studi Kasus</a>
            </div>

            <a href="{{ route('talents.search') }}#kontak" @click="open = false" class="block px-3 py-2.5 rounded-xl text-neutral-300 hover:bg-neutral-800 hover:text-amber-400 border-t border-neutral-800/80">Kontak</a>
        </div>

        <!-- Responsive Settings Options (Auth vs Guest) -->
        <div class="pt-4 pb-5 border-t border-neutral-800 px-4">
            @auth
                <div class="flex items-center gap-3 px-2 mb-3">
                    <div class="w-9 h-9 rounded-full bg-amber-500/20 text-amber-400 flex items-center justify-center font-black text-sm">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div>
                        <div class="font-bold text-sm text-white">{{ Auth::user()->name }}</div>
                        <div class="font-medium text-xs text-neutral-400">{{ Auth::user()->email }}</div>
                    </div>
                </div>

                <div class="space-y-1.5 text-xs">
                    <a href="{{ route('dashboard') }}" class="block px-3 py-2.5 rounded-xl text-neutral-300 hover:bg-neutral-800 hover:text-amber-400 font-semibold">
                        Dashboard
                    </a>

                    <!-- @if (Route::has('profile.edit'))
                        <a href="{{ route('profile.edit') }}" class="block px-3 py-2.5 rounded-xl text-neutral-300 hover:bg-neutral-800 hover:text-amber-400 font-semibold">
                            Profile Saya
                        </a>
                    @endif -->

                    <!-- Authentication Logout -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left block px-3 py-2.5 rounded-xl text-red-400 hover:bg-neutral-800 font-bold cursor-pointer">
                            Log Out
                        </button>
                    </form>
                </div>
            @else
                <div class="grid grid-cols-2 gap-3">
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="py-3 bg-neutral-800 hover:bg-neutral-700 text-white font-bold text-xs text-center rounded-xl border border-neutral-700">
                            Masuk
                        </a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="py-3 bg-amber-500 hover:bg-amber-400 text-neutral-950 font-extrabold text-xs text-center rounded-xl">
                            Daftar
                        </a>
                    @endif
                </div>
            @endauth
        </div>
    </div>
</nav>