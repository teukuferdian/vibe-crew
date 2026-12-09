<?php

namespace App\Http\Controllers;

use App\Models\Talent;
use App\Models\Event;
use App\Models\EventApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class TalentController extends Controller
{
    /**
     * Halaman Publik Pencarian Talent (Klien / Umum).
     */
    public function search(Request $request)
    {
        $query = Talent::where('status', 'approved');

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('nickname', 'like', "%{$keyword}%")
                  ->orWhere('city', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('category')) {
            $category = $request->category;
            $query->whereJsonContains('category', $category);
        }

        $talents = $query->latest()->get();

        return view('talents.search', compact('talents'));
    }

    /**
     * Form Pendaftaran Awal Talent.
     */
    public function create()
    {
        $user = auth()->user();
        $talent = Talent::where('user_id', $user->id)->first();

        if ($talent) {
            if ($talent->status === 'approved') {
                return redirect()->route('talent.dashboard');
            }
            return view('talents.pending', compact('talent'));
        }

        return view('talents.register');
    }

    /**
     * Simpan Pendaftaran Portofolio Pertama Kali.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'nickname'         => 'required|string|max:50',
            'age'              => 'required|numeric|min:17|max:50',
            'category'         => 'required|array',
            'city'             => 'required|string|max:50',
            'phone'            => 'required|numeric',
            'address'          => 'required|string',
            'height'           => 'required|numeric',
            'weight'           => 'required|numeric',
            'experience_years' => 'required|string',
            'bio'              => 'required|string|min:10',
            'cv'               => 'required|mimes:pdf,doc,docx|max:3072',
            'selfie_photo'     => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'fullbody_photo'   => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'action_photo'     => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'video_profile' => 'nullable|mimes:mp4,mov,avi,webm|max:10240',
        ]);

        // Simpan Berkas & Foto
$cvPath       = $request->file('cv')->store('talents/cv', 'public');
$selfiePath   = $request->file('selfie_photo')->store('talents/photos', 'public');
$fullbodyPath = $request->file('fullbody_photo')->store('talents/photos', 'public');
$actionPath   = $request->file('action_photo')->store('talents/photos', 'public');

// Simpan Video Profil (Opsional)
$videoPath = null;
if ($request->hasFile('video_profile')) {
    $videoPath = $request->file('video_profile')->store('talents/videos', 'public');
}

Talent::create([
    'user_id'          => $user->id,
    'name'             => $request->name, // atau $user->name
    'nickname'         => $request->nickname,
    'age'              => $request->age,
    'category'         => $request->category,
    'city'             => $request->city,
    'phone'            => $request->phone,
    'address'          => $request->address,
    'height'           => $request->height,
    'weight'           => $request->weight,
    'experience_years' => $request->experience_years,
    'bio'              => $request->bio,
    'cv'               => $cvPath,
    'selfie_photo'     => $selfiePath,
    'fullbody_photo'   => $fullbodyPath,
    'action_photo'     => $actionPath,
    'video_profile'    => $videoPath, // <-- Disimpan di sini
    'status'           => 'approved', // atau 'pending' tergantung controller admin/talent
]);

        return redirect()->route('talent.pending')->with('success', 'Pendaftaran berhasil dikirim dan sedang menunggu verifikasi.');
    }

    /**
     * Dashboard Khusus Talent (Approved).
     */
    public function dashboard()
{
    $talent = Talent::where('user_id', auth()->id())->first();

    if (!$talent) {
        return redirect()->route('talent.register');
    }

    if ($talent->status !== 'approved') {
        return redirect()->route('talent.pending');
    }

    $upcomingEvents = Event::where('status', 'open')
        ->latest()
        ->get();

    $applications = EventApplication::with('event')
        ->where('talent_id', $talent->id)
        ->latest()
        ->get();

    $appliedEventIds = $applications
        ->pluck('event_id')
        ->toArray();

    $completedJobs = $applications
        ->whereNotNull('completed_at')
        ->sortByDesc('completed_at');

    $unreadNotifications = auth()->user()
        ->unreadNotifications()
        ->latest()
        ->get();

    $allNotifications = auth()->user()
        ->notifications()
        ->latest()
        ->take(20)
        ->get();

    /*
     * Perhitungan kelengkapan portofolio.
     * Setiap bagian yang sudah terisi bernilai satu poin.
     */
    $profileFields = [
        $talent->name,
        $talent->nickname,
        $talent->age,
        $talent->city,
        $talent->phone,
        $talent->address,
        $talent->height,
        $talent->weight,
        $talent->experience_years,
        $talent->bio,
        $talent->category,
        $talent->cv,
        $talent->selfie_photo,
        $talent->fullbody_photo,
        $talent->action_photo,
    ];

    $completedProfileFields = collect($profileFields)
        ->filter(function ($value) {
            return !empty($value);
        })
        ->count();

    $portfolioPercentage = (int) round(
        ($completedProfileFields / count($profileFields)) * 100
    );

    return view('talents.dashboard', compact(
        'talent',
        'upcomingEvents',
        'appliedEventIds',
        'applications',
        'completedJobs',
        'unreadNotifications',
        'allNotifications',
        'portfolioPercentage'
    ));
}

    /**
     * Update Profil Mandiri oleh Talent.
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $talent = Talent::where('user_id', $user->id)->firstOrFail();

        $request->validate([
            'name'             => 'required|string|max:100',
            'nickname'         => 'required|string|max:50',
            'age'              => 'required|numeric|min:17|max:50',
            'category'         => 'required|array',
            'city'             => 'required|string|max:50',
            'phone'            => 'required|numeric',
            'address'          => 'required|string',
            'height'           => 'required|numeric',
            'weight'           => 'required|numeric',
            'experience_years' => 'required|string',
            'bio'              => 'required|string|min:10',
            'cv'               => 'nullable|mimes:pdf,doc,docx|max:3072',
            'selfie_photo'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'fullbody_photo'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'action_photo'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only([
            'name', 'nickname', 'age', 'category', 'city', 'phone', 
            'address', 'height', 'weight', 'experience_years', 'bio'
        ]);

        if ($request->hasFile('cv')) {
            if ($talent->cv) Storage::disk('public')->delete($talent->cv);
            $data['cv'] = $request->file('cv')->store('talents/cv', 'public');
        }
        if ($request->hasFile('selfie_photo')) {
            if ($talent->selfie_photo) Storage::disk('public')->delete($talent->selfie_photo);
            $data['selfie_photo'] = $request->file('selfie_photo')->store('talents/photos', 'public');
        }
        if ($request->hasFile('fullbody_photo')) {
            if ($talent->fullbody_photo) Storage::disk('public')->delete($talent->fullbody_photo);
            $data['fullbody_photo'] = $request->file('fullbody_photo')->store('talents/photos', 'public');
        }
        if ($request->hasFile('action_photo')) {
            if ($talent->action_photo) Storage::disk('public')->delete($talent->action_photo);
            $data['action_photo'] = $request->file('action_photo')->store('talents/photos', 'public');
        }
        if ($request->hasFile('video_profile')) {
    if ($talent->video_profile ?? false) Storage::disk('public')->delete($talent->video_profile);
    $data['video_profile'] = $request->file('video_profile')->store('talents/videos', 'public');
}

        $talent->update($data);
        $user->update(['name' => $request->name]);

        return back()->with('success', 'Profil dan kelengkapan berkas Anda berhasil diperbarui!');
    }

    /**
     * Fitur Talent Apply Event.
     */
    public function applyEvent($id)
    {
        $user = auth()->user();
        $talent = Talent::where('user_id', $user->id)->firstOrFail();
        $event = Event::findOrFail($id);

        if ($event->status !== 'open') {
            return back()->with('error', 'Maaf, pendaftaran untuk event ini sudah ditutup.');
        }

        $exists = EventApplication::where('event_id', $event->id)
                    ->where('talent_id', $talent->id)
                    ->exists();

        if ($exists) {
            return back()->with('error', 'Anda sudah mendaftar pada event ini sebelumnya.');
        }

        EventApplication::create([
            'event_id'  => $event->id,
            'talent_id' => $talent->id,
            'status'    => 'applied',
        ]);

        return back()->with('success', 'Berhasil Apply ke event "' . $event->title . '"!');
    }

    public function readNotification($id)
{
    $notification = auth()->user()
        ->notifications()
        ->where('id', $id)
        ->firstOrFail();

    $notification->markAsRead();

    return back()->with('success', 'Notifikasi berhasil dibaca.');
}
}