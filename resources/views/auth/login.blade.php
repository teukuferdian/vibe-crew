
<x-guest-layout>
    <div class="min-h-screen bg-[#080808] text-white relative overflow-hidden flex items-center justify-center px-3 py-6 sm:px-6 sm:py-10">

        {{-- Background Decoration --}}
        <div class="absolute -top-40 -left-40 w-72 sm:w-96 h-72 sm:h-96 bg-amber-500/10 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="absolute -bottom-40 -right-40 w-72 sm:w-96 h-72 sm:h-96 bg-amber-500/10 rounded-full blur-[100px] pointer-events-none"></div>

        <div class="relative z-10 w-full max-w-5xl">

            {{-- Top Navigation --}}
            <div class="flex items-center justify-between mb-5 sm:mb-8 gap-3">
                <a href="{{ url('/') }}"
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

            {{-- Main Card --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 bg-[#111111] border border-white/10 rounded-2xl sm:rounded-3xl overflow-hidden shadow-2xl">

                {{-- Left Branding Section - Desktop --}}
                <div class="hidden lg:flex flex-col justify-between p-8 xl:p-12 bg-gradient-to-br from-[#191919] via-[#111111] to-black relative overflow-hidden">

                    {{-- Background Decoration --}}
                    <div class="absolute top-0 right-0 w-72 h-72 bg-amber-500/10 rounded-full blur-[100px]"></div>
                    <div class="absolute bottom-0 left-0 w-64 h-64 bg-amber-500/5 rounded-full blur-[90px]"></div>

                    <div class="relative z-10">

                        {{-- Logo + Brand Name --}}
                        <div class="flex items-center gap-3 mb-10 xl:mb-12">
                            <img
                                src="{{ asset('storage/images/logo-crew.png') }}"
                                alt="Logo Vibe Crew Indonesia"
                                class="w-14 h-14 xl:w-16 xl:h-16 object-contain flex-shrink-0"
                            >

                            <div class="flex flex-col">
                                <span class="text-lg xl:text-xl font-bold tracking-wider text-white leading-tight">
                                    VIBE CREW
                                </span>
                                <span class="text-[10px] xl:text-xs font-semibold tracking-[0.25em] text-amber-400 mt-1">
                                    INDONESIA
                                </span>
                            </div>
                        </div>

                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-amber-500/30 bg-amber-500/10 text-amber-400 text-[10px] xl:text-xs font-semibold tracking-wider uppercase mb-6">
                            Professional Event Management
                        </span>

                        <h1 class="text-3xl xl:text-5xl font-bold leading-tight mb-6">
                            Building
                            <span class="text-amber-400">Experiences.</span>
                            <br>
                            Delivering
                            <span class="text-amber-400">Excellence.</span>
                        </h1>

                        <p class="text-gray-400 leading-relaxed text-sm max-w-md">
                            Vibe Crew Indonesia hadir sebagai partner profesional
                            dalam menyediakan kebutuhan manpower dan talent
                            untuk berbagai jenis acara, brand activation, hingga
                            event berskala besar.
                        </p>

                        {{-- Service Highlights --}}
                        <div class="mt-8 xl:mt-10 space-y-5">

                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-semibold text-white">Professional Talent</h3>
                                    <p class="text-xs text-gray-500 mt-1">Talent berkualitas dan berpengalaman.</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M17 20h5V4H2v16h5m5-3v3m-4-3h8"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-semibold text-white">Trusted Partnership</h3>
                                    <p class="text-xs text-gray-500 mt-1">Membangun kerja sama yang terpercaya.</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-semibold text-white">Reliable Coordination</h3>
                                    <p class="text-xs text-gray-500 mt-1">Koordinasi acara yang terarah dan profesional.</p>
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

                {{-- Right Login Section --}}
                <div class="p-5 sm:p-8 md:p-10 lg:p-10 xl:p-12 flex flex-col justify-center min-w-0">

                    {{-- Mobile Branding --}}
                    <div class="lg:hidden flex flex-col items-center mb-8">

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

                        <div class="mt-4 text-center">
                            <span class="text-[9px] sm:text-[10px] text-amber-400 font-semibold uppercase tracking-[0.2em]">
                                Professional Event Management
                            </span>
                        </div>
                    </div>

                    {{-- Heading --}}
                    <div class="mb-7 sm:mb-8">
                        <span class="text-amber-400 text-[10px] sm:text-xs font-semibold uppercase tracking-[0.25em]">
                            Member Access
                        </span>

                        <h2 class="text-2xl sm:text-3xl font-bold mt-3 text-white">
                            Login
                        </h2>

                        <p class="text-xs sm:text-sm text-gray-400 mt-2 leading-relaxed">
                            Selamat datang kembali. Silakan masuk ke akun Anda.
                        </p>
                    </div>

                    {{-- Session Status --}}
                    <x-auth-session-status
                        class="mb-5"
                        :status="session('status')"
                    />

                    {{-- Login Form --}}
                    <form method="POST" action="{{ route('login') }}" class="space-y-5 sm:space-y-6">
                        @csrf

                        {{-- Email --}}
                        <div>
                            <label for="email" class="block text-xs sm:text-sm font-medium text-gray-300 mb-2">
                                Alamat Email
                            </label>

                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>

                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="nama@email.com"
                                    class="w-full min-w-0 bg-[#1a1a1a] border border-white/10 rounded-xl pl-12 pr-4 py-3.5 text-sm text-white placeholder-gray-600 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition outline-none"
                                >
                            </div>

                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        {{-- Password --}}
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <label for="password" class="block text-xs sm:text-sm font-medium text-gray-300">
                                    Password
                                </label>

                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}"
                                       class="text-[10px] sm:text-xs text-amber-400 hover:text-amber-300 transition whitespace-nowrap">
                                        Lupa Password?
                                    </a>
                                @endif
                            </div>

                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm2-10V7a4 4 0 118 0v4"/>
                                    </svg>
                                </div>

                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan password"
                                    class="w-full min-w-0 bg-[#1a1a1a] border border-white/10 rounded-xl pl-12 pr-4 py-3.5 text-sm text-white placeholder-gray-600 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition outline-none"
                                >
                            </div>

                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        {{-- Remember Me --}}
                        <div class="flex items-center">
                            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                                <input
                                    id="remember_me"
                                    type="checkbox"
                                    name="remember"
                                    class="rounded border-gray-600 bg-[#1a1a1a] text-amber-500 shadow-sm focus:ring-amber-500 focus:ring-offset-[#111111]"
                                >

                                <span class="ms-2 text-xs sm:text-sm text-gray-400">
                                    Ingat saya
                                </span>
                            </label>
                        </div>

                        {{-- Login Button --}}
                        <button
                            type="submit"
                            class="w-full flex items-center justify-center gap-2 py-3.5 px-4 rounded-xl bg-amber-500 hover:bg-amber-400 active:bg-amber-600 text-black font-bold text-xs sm:text-sm tracking-wide transition duration-200 shadow-lg shadow-amber-500/10"
                        >
                            Masuk ke Akun

                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M5 12h14m-6-6l6 6-6 6"/>
                            </svg>
                        </button>

                        {{-- Google Login --}}
                        @if (Route::has('auth.google'))
                            <div class="relative py-2">
                                <div class="absolute inset-0 flex items-center">
                                    <div class="w-full border-t border-white/10"></div>
                                </div>

                                <div class="relative flex justify-center">
                                    <span class="px-4 bg-[#111111] text-[10px] sm:text-xs text-gray-500">
                                        Atau masuk dengan
                                    </span>
                                </div>
                            </div>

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

                                Masuk dengan Google
                            </a>
                        @endif
                    </form>

                    {{-- Register Link --}}
                    @if (Route::has('register'))
                        <div class="mt-7 sm:mt-8 text-center">
                            <p class="text-xs sm:text-sm text-gray-500">
                                Belum memiliki akun?

                                <a href="{{ route('register') }}"
                                   class="text-amber-400 font-semibold hover:text-amber-300 transition">
                                    Daftar Sekarang
                                </a>
                            </p>
                        </div>
                    @endif

                    {{-- Mobile Footer --}}
                    <div class="lg:hidden mt-8 pt-5 border-t border-white/10 text-center">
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
