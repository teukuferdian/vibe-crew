<?php

namespace App\Http\Controllers;

use App\Models\Talent;
use App\Models\Event;
use App\Models\User;
use App\Models\WebsiteAnalytics;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\EventApplication;
use App\Notifications\EventApplicationStatusNotification;
use App\Models\Article;

class AdminController extends Controller
{
    /**
     * Tampilkan Dashboard Admin beserta daftar talent,
     * event, dan statistik website.
     */
    public function index()
    {
        // ==========================================
        // DATA TALENT DAN EVENT (TETAP DIPERTAHANKAN)
        // ==========================================
        $articles = Article::latest()->get();
        $talents = Talent::with('user')->latest()->get();
        $events  = Event::with(['applications.talent'])->latest()->get();


        // ==========================================
        // WEBSITE ANALYTICS - 7 HARI TERAKHIR
        // ==========================================

        $analyticsStart = Carbon::today()->subDays(6)->startOfDay();

        $analyticsQuery = WebsiteAnalytics::where(
            'created_at',
            '>=',
            $analyticsStart
        );


        // Total pengunjung unik berdasarkan page_view
        $totalVisitors = (clone $analyticsQuery)
            ->where('event_type', 'page_view')
            ->whereNotNull('visitor_id')
            ->distinct()
            ->count('visitor_id');


        // Total halaman yang dilihat
        $totalPageViews = (clone $analyticsQuery)
            ->where('event_type', 'page_view')
            ->count();


        // Total klik WhatsApp
        $totalWhatsappClicks = (clone $analyticsQuery)
            ->where('event_type', 'whatsapp_click')
            ->count();


        // Total klik Instagram
        $totalInstagramClicks = (clone $analyticsQuery)
            ->where('event_type', 'instagram_click')
            ->count();


        // ==========================================
        // DATA GRAFIK PENGUNJUNG 7 HARI
        // ==========================================

        $analyticsChart = collect();

        for ($i = 6; $i >= 0; $i--) {

            $date = Carbon::today()->subDays($i);

            $dailyQuery = (clone $analyticsQuery)
                ->where('event_type', 'page_view')
                ->whereDate('created_at', $date);

            $analyticsChart->push([
                'label' => $date->format('d M'),

                // Pengunjung unik per hari
                'visitors' => (clone $dailyQuery)
                    ->whereNotNull('visitor_id')
                    ->distinct()
                    ->count('visitor_id'),

                // Total halaman dilihat per hari
                'page_views' => (clone $dailyQuery)
                    ->count(),
            ]);
        }


        // ==========================================
        // HALAMAN PALING BANYAK DIKUNJUNGI
        // ==========================================

        $popularPages = (clone $analyticsQuery)
            ->where('event_type', 'page_view')
            ->select(
                'page_path',
                DB::raw('COUNT(*) as total_views')
            )
            ->groupBy('page_path')
            ->orderByDesc('total_views')
            ->limit(5)
            ->get();


        // ==========================================
        // STATISTIK PERANGKAT PENGUNJUNG
        // ==========================================

        $deviceStats = (clone $analyticsQuery)
            ->where('event_type', 'page_view')
            ->select(
                'device_type',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('device_type')
            ->get();


        // ==========================================
        // SUMBER TRAFIK WEBSITE
        // ==========================================

        $trafficSources = (clone $analyticsQuery)
            ->where('event_type', 'page_view')
            ->whereNotNull('referrer')
            ->where('referrer', '!=', '')
            ->select(
                'referrer',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('referrer')
            ->orderByDesc('total')
            ->limit(5)
            ->get();


        // ==========================================
        // TAMPILKAN DASHBOARD
        // ==========================================

        return view('admin.dashboard', compact(
            'talents',
            'events',
            'totalVisitors',
            'totalPageViews',
            'totalWhatsappClicks',
            'totalInstagramClicks',
            'analyticsChart',
            'popularPages',
            'deviceStats',
            'trafficSources',
            'articles'
        ));

        
    }


    /**
     * Tambah Talent Baru secara manual oleh Admin.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:100',
            'email'            => 'required|string|email|max:255|unique:users',
            'password'         => 'required|string|min:8',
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
            'video_profile'    => 'nullable|mimes:mp4,mov,avi,webm|max:10240',
        ]);

        // Buat Akun User Baru
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'talent',
        ]);

        // Simpan Berkas & Foto
        $cvPath       = $request->file('cv')->store('talents/cv', 'public');
        $selfiePath   = $request->file('selfie_photo')->store('talents/photos', 'public');
        $fullbodyPath = $request->file('fullbody_photo')->store('talents/photos', 'public');
        $actionPath   = $request->file('action_photo')->store('talents/photos', 'public');

        $videoPath = null;

        if ($request->hasFile('video_profile')) {
            $videoPath = $request->file('video_profile')->store('talents/videos', 'public');
        }

        // Buat Data Talent (Langsung Approved karena didaftarkan admin)
        Talent::create([
            'user_id'          => $user->id,
            'name'             => $request->name,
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
            'status'           => 'approved',
        ]);

        return back()->with('success', 'Talent baru berhasil didaftarkan secara manual!');
    }


    /**
     * Update data talent oleh Admin.
     */
    public function update(Request $request, $id)
    {
        $talent = Talent::findOrFail($id);
        $user = User::findOrFail($talent->user_id);

        $request->validate([
            'name'             => 'required|string|max:100',
            'nickname'         => 'required|string|max:50',
            'age'              => 'required|numeric|min:17|max:50',
            'city'             => 'required|string|max:50',
            'phone'            => 'required|numeric',
            'address'          => 'required|string',
            'height'           => 'required|numeric',
            'weight'           => 'required|numeric',
            'experience_years' => 'required|string',
            'bio'              => 'required|string',
            'cv'               => 'nullable|mimes:pdf,doc,docx|max:3072',
            'selfie_photo'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'fullbody_photo'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'action_photo'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only([
            'name',
            'nickname',
            'age',
            'city',
            'phone',
            'address',
            'height',
            'weight',
            'experience_years',
            'bio'
        ]);

        if ($request->hasFile('video_profile')) {
            if ($talent->video_profile ?? false) {
                Storage::disk('public')->delete($talent->video_profile);
            }

            $data['video_profile'] = $request->file('video_profile')
                ->store('talents/videos', 'public');
        }

        if ($request->hasFile('cv')) {
            if ($talent->cv) {
                Storage::disk('public')->delete($talent->cv);
            }

            $data['cv'] = $request->file('cv')->store('talents/cv', 'public');
        }

        if ($request->hasFile('selfie_photo')) {
            if ($talent->selfie_photo) {
                Storage::disk('public')->delete($talent->selfie_photo);
            }

            $data['selfie_photo'] = $request->file('selfie_photo')
                ->store('talents/photos', 'public');
        }

        if ($request->hasFile('fullbody_photo')) {
            if ($talent->fullbody_photo) {
                Storage::disk('public')->delete($talent->fullbody_photo);
            }

            $data['fullbody_photo'] = $request->file('fullbody_photo')
                ->store('talents/photos', 'public');
        }

        if ($request->hasFile('action_photo')) {
            if ($talent->action_photo) {
                Storage::disk('public')->delete($talent->action_photo);
            }

            $data['action_photo'] = $request->file('action_photo')
                ->store('talents/photos', 'public');
        }

        $talent->update($data);
        $user->update(['name' => $request->name]);

        return back()->with('success', 'Data talent berhasil diperbarui.');
    }


    /**
     * Hapus talent secara permanen.
     */
    public function destroy($id)
    {
        $talent = Talent::findOrFail($id);
        $user = User::find($talent->user_id);

        if ($talent->cv) {
            Storage::disk('public')->delete($talent->cv);
        }

        if ($talent->selfie_photo) {
            Storage::disk('public')->delete($talent->selfie_photo);
        }

        if ($talent->fullbody_photo) {
            Storage::disk('public')->delete($talent->fullbody_photo);
        }

        if ($talent->action_photo) {
            Storage::disk('public')->delete($talent->action_photo);
        }

        $talent->delete();

        if ($user) {
            $user->delete();
        }

        return back()->with('success', 'Data talent berhasil dihapus permanen.');
    }


    /**
     * Approve status talent.
     */
    public function approve($id)
    {
        $talent = Talent::findOrFail($id);
        $talent->update(['status' => 'approved']);

        return back()->with('success', 'Status talent berhasil diubah menjadi Approved.');
    }


    /**
     * Reject status talent.
     */
    public function reject($id)
    {
        $talent = Talent::findOrFail($id);
        $talent->update(['status' => 'rejected']);

        return back()->with('success', 'Status talent ditolak (Rejected).');
    }


    /**
     * Buat Event Baru oleh Admin.
     */
    public function storeEvent(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'location'    => 'required|string|max:255',
            'date'        => 'required|string|max:100',
            'role_needed' => 'required|string|max:100',
            'fee'         => 'required|string|max:100',
            'quota'       => 'required|integer|min:1',
        ]);

        Event::create([
            'title'       => $request->title,
            'location'    => $request->location,
            'date'        => $request->date,
            'role_needed' => $request->role_needed,
            'fee'         => $request->fee,
            'quota'       => $request->quota,
            'status'      => 'open',
        ]);

        return back()->with('success', 'Event baru berhasil dipublikasikan ke portal talent!');
    }


    /**
     * Tutup atau Buka Kembali Event.
     */
    public function toggleEventStatus($id)
    {
        $event = Event::findOrFail($id);

        $event->status = ($event->status === 'open') ? 'closed' : 'open';
        $event->save();

        $pesan = $event->status === 'closed'
            ? 'Event berhasil ditutup.'
            : 'Event kembali dibuka.';

        return back()->with('success', $pesan);
    }


    /**
     * Hapus Event.
     */
    public function destroyEvent($id)
    {
        Event::findOrFail($id)->delete();

        return back()->with('success', 'Event berhasil dihapus.');
    }

    /**
 * Menerima atau menolak lamaran event talent.
 */
public function updateApplicationStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:accepted,rejected',
    ]);

    $application = EventApplication::with(['event', 'talent.user'])
        ->findOrFail($id);

    if ($application->completed_at) {
        return back()->with('error', 'Lamaran ini sudah ditandai selesai.');
    }

    $newStatus = $request->status;

    if ($application->status === $newStatus) {
        return back()->with('info', 'Status lamaran tidak mengalami perubahan.');
    }

    $application->update([
        'status' => $newStatus,
        'completed_at' => null,
    ]);

    $user = $application->talent->user;

    if ($user) {
        $user->notify(
            new EventApplicationStatusNotification(
                $application->event,
                $newStatus
            )
        );
    }

    $message = $newStatus === 'accepted'
        ? 'Lamaran event berhasil diterima dan talent telah diberi notifikasi.'
        : 'Lamaran event berhasil ditolak dan talent telah diberi notifikasi.';

    return back()->with('success', $message);
}


/**
 * Tandai pekerjaan talent sebagai selesai.
 */
public function completeApplication($id)
{
    $application = EventApplication::findOrFail($id);

    if ($application->status !== 'accepted') {
        return back()->with('error', 'Hanya lamaran yang diterima yang dapat diselesaikan.');
    }

    if ($application->completed_at) {
        return back()->with('info', 'Pekerjaan ini sudah ditandai selesai.');
    }

    $application->update([
        'completed_at' => now(),
    ]);

    return back()->with('success', 'Pekerjaan talent berhasil ditandai selesai.');
}
}
