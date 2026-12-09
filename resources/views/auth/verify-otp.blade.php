<x-guest-layout>
    <div class="bg-neutral-900 border border-neutral-800 p-6 sm:p-8 rounded-3xl shadow-2xl text-white space-y-5">
        <div class="text-center space-y-2">
            <div class="w-14 h-14 bg-amber-500/10 border border-amber-500/20 text-amber-400 rounded-2xl flex items-center justify-center mx-auto text-2xl">
                🔐
            </div>
            <h2 class="text-xl font-black tracking-tight">Verifikasi Email Anda</h2>
            <p class="text-xs text-neutral-400 leading-relaxed">
                Kami telah mengirimkan 6 digit kode verifikasi OTP ke alamat email:<br>
                <strong class="text-amber-400">{{ $email }}</strong>
            </p>
        </div>

        @if(session('success'))
            <div class="p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs text-center font-semibold">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs text-center font-semibold">
                ⚠️ {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('otp.verify.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-[11px] font-semibold uppercase text-neutral-400 mb-2 text-center">Masukkan 6 Digit Kode OTP</label>
                <input type="text" name="otp" maxlength="6" required autofocus placeholder="000000"
                    class="w-full bg-neutral-950 border border-neutral-800 rounded-2xl px-4 py-3.5 text-center text-2xl font-black tracking-[0.5em] text-amber-400 focus:border-amber-400 focus:outline-none">
            </div>

            <button type="submit" class="w-full py-3 bg-amber-500 hover:bg-amber-400 text-neutral-950 font-extrabold rounded-xl text-xs sm:text-sm transition shadow-lg shadow-amber-500/20 cursor-pointer">
                Verifikasi Sekarang
            </button>
        </form>

        <div class="pt-4 border-t border-neutral-800 flex items-center justify-between text-xs">
            <span class="text-neutral-500">Tidak menerima kode?</span>
            <form method="POST" action="{{ route('otp.resend') }}">
                @csrf
                <button type="submit" class="text-amber-400 hover:underline font-bold cursor-pointer">
                    Kirim Ulang OTP
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>