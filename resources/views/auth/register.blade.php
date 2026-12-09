
<x-guest-layout>
    <div class="min-h-screen bg-[#080808] text-white relative overflow-hidden flex items-center justify-center px-3 py-6 sm:px-6 sm:py-10">

        {{-- Background Decoration --}}
        <div class="absolute -top-40 -left-40 w-72 h-72 sm:w-96 sm:h-96 bg-amber-500/10 rounded-full blur-[110px] pointer-events-none"></div>
        <div class="absolute -bottom-40 -right-40 w-72 h-72 sm:w-96 sm:h-96 bg-amber-500/10 rounded-full blur-[110px] pointer-events-none"></div>

        <div class="relative z-10 w-full max-w-5xl">

            {{-- Top Navigation --}}
            <div class="flex items-center justify-between gap-3 mb-5 sm:mb-8">
                <a href="{{ route('talents.search') }}"
                   class="inline-flex items-center gap-2 text-xs sm:text-sm text-gray-400 hover:text-amber-400 transition">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 19l-7-7 7-7"/>
                    </svg>
                    <span>Kembali ke Beranda</span>
                </a>

                <span class="text-[9px] sm:text-xs tracking-[0.2em] uppercase text-gray-500 whitespace-nowrap">
                    Vibe Crew Portal
                </span>
            </div>

            {{-- Main Container --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 bg-[#111111] border border-white/10 rounded-2xl sm:rounded-3xl overflow-hidden shadow-2xl">

                {{-- LEFT BRANDING SECTION - DESKTOP --}}
                <div class="hidden lg:flex flex-col justify-between p-8 xl:p-12 bg-gradient-to-br from-[#191919] via-[#111111] to-black relative overflow-hidden">

                    {{-- Decoration --}}
                    <div class="absolute top-0 right-0 w-72 h-72 bg-amber-500/10 rounded-full blur-[100px] pointer-events-none"></div>
                    <div class="absolute bottom-0 left-0 w-64 h-64 bg-amber-500/5 rounded-full blur-[90px] pointer-events-none"></div>

                    <div class="relative z-10">

                        {{-- Logo and Brand --}}
                        <div class="flex items-center gap-3 mb-12">
                            <img
                                src="{{ asset('storage/images/logo-crew.png') }}"
                                alt="Logo Vibe Crew Indonesia"
                                class="w-16 h-16 object-contain flex-shrink-0"
                            >

                            <div class="flex flex-col">
                                <span class="text-xl font-bold tracking-wider text-white leading-tight">
                                    VIBE CREW
                                </span>
                                <span class="text-xs font-semibold tracking-[0.25em] text-amber-400 mt-1">
                                    INDONESIA
                                </span>
                            </div>
                        </div>

                        {{-- Badge --}}
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-amber-500/30 bg-amber-500/10 text-amber-400 text-xs font-semibold tracking-wider uppercase mb-6">
                            Join Our Community
                        </span>

                        {{-- Heading --}}
                        <h1 class="text-4xl xl:text-5xl font-bold leading-tight mb-6">
                            Be Part of
                            <span class="text-amber-400">Our Crew.</span>
                            <br>
                            Create
                            <span class="text-amber-400">Experiences.</span>
                        </h1>

                        <p class="text-gray-400 leading-relaxed text-sm max-w-md">
                            Vibe Crew Indonesia hadir sebagai partner profesional
                            dalam menyediakan kebutuhan manpower dan talent
                            untuk berbagai jenis acara, brand activation, hingga
                            event berskala besar.
                        </p>

                        {{-- Benefits --}}
                        <div class="mt-10 space-y-5">

                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M17 20h5V4H2v16h5m5-3v3m-4-3h8"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-semibold text-white">Professional Network</h3>
                                    <p class="text-xs text-gray-500 mt-1">Terhubung dengan peluang di industri event.</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-semibold text-white">New Opportunities</h3>
                                    <p class="text-xs text-gray-500 mt-1">Temukan kesempatan kerja dan pengalaman baru.</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-semibold text-white">Trusted Partnership</h3>
                                    <p class="text-xs text-gray-500 mt-1">Berkembang bersama tim yang profesional.</p>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Desktop Footer --}}
                    <div class="relative z-10 pt-8 mt-10 border-t border-white/10">
                        <p class="text-xs text-gray-500 tracking-wide">
                            © {{ date('Y') }} Vibe Crew Indonesia. All rights reserved.
                        </p>
                    </div>
                </div>

                {{-- RIGHT REGISTER SECTION --}}
                <div class="p-5 sm:p-8 md:p-10 lg:p-9 xl:p-11 flex flex-col justify-center min-w-0">

                    {{-- Mobile Branding --}}
                    <div class="lg:hidden flex flex-col items-center mb-7 sm:mb-8">

                        <div class="flex items-center justify-center gap-3">
                            <img
                                src="{{ asset('storage/images/logo-crew.png') }}"
                                alt="Logo Vibe Crew Indonesia"
                                class="w-14 h-14 sm:w-16 sm:h-16 object-contain flex-shrink-0"
                            >

                            <div class="flex flex-col">
                                <span class="text-lg sm:text-xl font-bold tracking-wider text-white leading-tight">
                                    VIBE CREW
                                </span>
                                <span class="text-[10px] sm:text-xs font-semibold tracking-[0.25em] text-amber-400 mt-1">
                                    INDONESIA
                                </span>
                            </div>
                        </div>

                        <span class="text-[9px] sm:text-[10px] text-amber-400 font-semibold uppercase tracking-[0.2em] mt-4">
                            Professional Event Management
                        </span>
                    </div>

                    {{-- Heading --}}
                    <div class="mb-6 sm:mb-7">
                        <span class="text-amber-400 text-[10px] sm:text-xs font-semibold uppercase tracking-[0.25em]">
                            Create Account
                        </span>

                        <h2 class="text-2xl sm:text-3xl font-bold mt-3 text-white">
                            Gabung Vibe Crew
                        </h2>

                        <p class="text-xs sm:text-sm text-gray-400 mt-2 leading-relaxed">
                            Daftarkan diri Anda sebagai talenta profesional atau klien.
                        </p>
                    </div>

                    {{-- REGISTER FORM --}}
                    <form method="POST" action="{{ route('register') }}" class="space-y-4">
                        @csrf

                        {{-- Nama Lengkap --}}
                        <div class="space-y-1.5">
                            <label for="name" class="block text-[11px] sm:text-xs uppercase tracking-wider text-neutral-300 font-semibold">
                                Nama Lengkap
                            </label>

                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-neutral-500 pointer-events-none">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </span>

                                <input
                                    id="name"
                                    type="text"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    autofocus
                                    autocomplete="name"
                                    placeholder="Nama lengkap Anda"
                                    class="w-full min-w-0 bg-[#1a1a1a] border border-white/10 rounded-xl pl-11 sm:pl-12 pr-4 py-3.5 text-xs sm:text-sm text-white placeholder-gray-600 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition outline-none"
                                >
                            </div>

                            <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs text-rose-400" />
                        </div>

                        {{-- Email --}}
                        <div class="space-y-1.5">
                            <label for="email" class="block text-[11px] sm:text-xs uppercase tracking-wider text-neutral-300 font-semibold">
                                Email
                            </label>

                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-neutral-500 pointer-events-none">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </span>

                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="username"
                                    placeholder="nama@email.com"
                                    class="w-full min-w-0 bg-[#1a1a1a] border border-white/10 rounded-xl pl-11 sm:pl-12 pr-4 py-3.5 text-xs sm:text-sm text-white placeholder-gray-600 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition outline-none"
                                >
                            </div>

                            <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-rose-400" />
                        </div>

                        {{-- Role Selection --}}
                        <div class="space-y-1.5">
                            <label for="role" class="block text-[11px] sm:text-xs uppercase tracking-wider text-neutral-300 font-semibold">
                                Daftar Sebagai
                            </label>

                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-neutral-500 pointer-events-none">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </span>

                                <select
                                    id="role"
                                    name="role"
                                    required
                                    class="w-full min-w-0 bg-[#1a1a1a] border border-white/10 rounded-xl pl-11 sm:pl-12 pr-10 py-3.5 text-xs sm:text-sm text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition outline-none appearance-none cursor-pointer"
                                >
                                    <option value="talent" class="bg-[#1a1a1a]" {{ old('role') == 'talent' ? 'selected' : '' }}>
                                        Talent / Crew Event
                                    </option>

                                    <!-- <option value="user" class="bg-[#1a1a1a]" {{ old('role') == 'user' ? 'selected' : '' }}>
                                        User / Klien (Pencari Talenta)
                                    </option> -->
                                </select>

                                <span class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-neutral-500 pointer-events-none">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </span>
                            </div>

                            <x-input-error :messages="$errors->get('role')" class="mt-1 text-xs text-rose-400" />
                        </div>

                        {{-- Password --}}
                        <div class="space-y-1.5">
                            <label for="password" class="block text-[11px] sm:text-xs uppercase tracking-wider text-neutral-300 font-semibold">
                                Password
                            </label>

                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-neutral-500 pointer-events-none">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </span>

                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Masukkan password"
                                    class="w-full min-w-0 bg-[#1a1a1a] border border-white/10 rounded-xl pl-11 sm:pl-12 pr-4 py-3.5 text-xs sm:text-sm text-white placeholder-gray-600 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition outline-none"
                                >
                            </div>

                            <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-rose-400" />
                        </div>

                        {{-- Confirm Password --}}
                        <div class="space-y-1.5">
                            <label for="password_confirmation" class="block text-[11px] sm:text-xs uppercase tracking-wider text-neutral-300 font-semibold">
                                Konfirmasi Password
                            </label>

                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-neutral-500 pointer-events-none">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                </span>

                                <input
                                    id="password_confirmation"
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Ulangi password"
                                    class="w-full min-w-0 bg-[#1a1a1a] border border-white/10 rounded-xl pl-11 sm:pl-12 pr-4 py-3.5 text-xs sm:text-sm text-white placeholder-gray-600 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition outline-none"
                                >
                            </div>

                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs text-rose-400" />
                        </div>

                        {{-- Submit Button --}}
                        <button
                            type="submit"
                            class="w-full mt-3 py-3.5 px-4 bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600 hover:from-amber-300 hover:to-amber-500 text-black font-bold rounded-xl text-xs sm:text-sm transition duration-200 active:scale-[0.99] shadow-lg shadow-amber-500/10 flex items-center justify-center gap-2 group"
                        >
                            <span>Daftarkan Akun</span>

                            <svg class="w-4 h-4 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                      d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>

                        {{-- Google Divider --}}
                        <div class="relative py-2">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-white/10"></div>
                            </div>

                            <div class="relative flex justify-center">
                                <span class="px-4 bg-[#111111] text-[10px] sm:text-xs text-gray-500">
                                    Atau daftar dengan
                                </span>
                            </div>
                        </div>

                        {{-- Google Register --}}
                        @if (Route::has('auth.google'))
                            <a
                                href="{{ route('auth.google') }}"
                                class="w-full flex items-center justify-center gap-3 py-3.5 px-4 rounded-xl bg-white hover:bg-gray-100 active:bg-gray-200 text-gray-800 font-semibold text-xs sm:text-sm transition duration-200 border border-gray-200"
                            >
                                <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 48 48">
                                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.76 7.18l7.73 6C44.42 37.96 46.98 31.85 46.98 24.55z"/>
                                    <path fill="#FBBC05" d="M10.53 28.59A14.4 14.4 0 019.75 24c0-1.59.27-3.13.75-4.59l-7.98-6.19A23.9 23.9 0 000 24c0 3.87.93 7.52 2.56 10.78l7.97-6.19z"/>
                                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.91-5.8l-7.73-6c-2.15 1.45-4.92 2.3-8.18 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                                </svg>

                                Daftar dengan Google
                            </a>
                        @endif

                        {{-- Login Link --}}
                        <div class="text-center pt-4 border-t border-white/10 text-xs sm:text-sm text-gray-400">
                            Sudah punya akun?

                            <a href="{{ route('login') }}"
                               class="text-amber-400 font-semibold hover:text-amber-300 transition ml-1">
                                Login di sini
                            </a>
                        </div>

                    </form>

                    {{-- Mobile Footer --}}
                    <div class="lg:hidden mt-7 pt-5 border-t border-white/10 text-center">
                        <p class="text-[10px] sm:text-xs text-gray-600">
                            © {{ date('Y') }} Vibe Crew Indonesia. All rights reserved.
                        </p>
                    </div>

                </div>
            </div>

            {{-- Desktop Footer --}}
            <div class="hidden lg:block text-center mt-7">
                <p class="text-xs text-gray-600 tracking-wide">
                    Your Professional Event Management Partner
                </p>
            </div>

        </div>
    </div>
</x-guest-layout>
