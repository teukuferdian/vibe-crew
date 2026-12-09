<?php

namespace App\Http\Controllers;

use App\Models\WebsiteAnalytics;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WebsiteAnalyticsController extends Controller
{
    public function track(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_type' => 'required|in:page_view,whatsapp_click,instagram_click',
            'visitor_id' => 'required|string|max:100',
            'page_path' => 'nullable|string|max:2048',
            'page_url' => 'nullable|url|max:2048',
            'referrer' => 'nullable|url|max:2048',
            'element' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data tracking tidak valid.',
            ], 422);
        }

        // Abaikan request dari bot sederhana.
        $userAgent = strtolower($request->userAgent() ?? '');

        $bots = [
            'bot',
            'crawler',
            'spider',
            'slurp',
            'headless',
        ];

        foreach ($bots as $bot) {
            if (str_contains($userAgent, $bot)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Request diabaikan.',
                ]);
            }
        }

        // Simpan ID pengunjung dalam bentuk hash.
        $visitorId = hash('sha256', $request->input('visitor_id'));

        // Deteksi perangkat secara sederhana.
        $deviceType = 'desktop';

        if (preg_match('/tablet|ipad/i', $userAgent)) {
            $deviceType = 'tablet';
        } elseif (preg_match('/mobile|android|iphone/i', $userAgent)) {
            $deviceType = 'mobile';
        }

        WebsiteAnalytics::create([
            'event_type' => $request->input('event_type'),
            'visitor_id' => $visitorId,
            'page_path' => $request->input('page_path'),
            'page_url' => $request->input('page_url'),
            'referrer' => $request->input('referrer'),
            'element' => $request->input('element'),
            'device_type' => $deviceType,
        ]);

        return response()->json([
            'success' => true,
        ]);
    }
}
