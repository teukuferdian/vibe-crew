<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\SendOtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OtpVerificationController extends Controller
{
    public function show()
    {
        $user = auth()->user();

        if ($user->email_verified_at) {
            return redirect()->route('dashboard');
        }

        return view('auth.verify-otp', ['email' => $user->email]);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $user = auth()->user();

        if ($user->otp_code !== $request->otp) {
            return back()->withErrors(['otp' => 'Kode OTP yang Anda masukkan salah.']);
        }

        if (now()->greaterThan($user->otp_expires_at)) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang kode baru.']);
        }

        // Tandai email sudah terverifikasi dan bersihkan OTP
        $user->update([
            'email_verified_at' => now(),
            'otp_code'          => null,
            'otp_expires_at'    => null,
        ]);

        return redirect()->route('talent.register')->with('success', 'Email berhasil diverifikasi! Silakan lengkapi profil talent Anda.');
    }

    public function resend()
    {
        $user = auth()->user();

        if ($user->email_verified_at) {
            return redirect()->route('dashboard');
        }

        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->update([
            'otp_code'       => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        Mail::to($user->email)->send(new SendOtpMail($otp, $user->name));

        return back()->with('success', 'Kode OTP baru telah dikirim ulang ke ' . $user->email);
    }
}