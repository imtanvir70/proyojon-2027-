<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Firebase\Messaging\AndroidConfig;

class SosApiController extends Controller
{
    public function trigger(Request $request)
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'battery_level' => 'nullable|integer|between:0,100',
        ]);

        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $now = Carbon::now();
        $alertId = DB::table('sos_alerts')->insertGetId([
            'user_id' => $user->id,
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'battery_level' => $validated['battery_level'] ?? null,
            'status' => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $connectedUserIds = DB::table('family_connections')
            ->where('status', 'accepted')
            ->where(function ($q) use ($user) {
                $q->where('requester_id', $user->id)
                  ->orWhere('receiver_id', $user->id);
            })
            ->get()
            ->map(function ($conn) use ($user) {
                return (int)$conn->requester_id === (int)$user->id ? $conn->receiver_id : $conn->requester_id;
            })
            ->filter()
            ->unique()
            ->values();

        $fcmTokens = DB::table('users')
            ->whereIn('id', $connectedUserIds)
            ->whereNotNull('fcm_token')
            ->pluck('fcm_token')
            ->toArray();

        $dispatchedCount = 0;
        if (count($fcmTokens) > 0) {
            try {
                $message = CloudMessage::new()
                    ->withNotification(Notification::create(
                        '🚨 জরুরি SOS অ্যালার্ট!',
                        $user->name . ' বিপদে পড়েছেন এবং আপনার সাহায্য চাইছেন।'
                    ))
                    ->withData([
                        'type' => 'EMERGENCY_FAMILY_SOS',
                        'title' => '🚨 জরুরি SOS অ্যালার্ট!',
                        'message' => $user->name . ' বিপদে পড়েছেন! লাইভ লোকেশন দেখতে ট্যাপ করুন।',
                        'url' => url('/profile'),
                        'sos_id' => (string) $alertId,
                        'latitude' => (string) $validated['latitude'],
                        'longitude' => (string) $validated['longitude'],
                    ])
                    ->withAndroidConfig(AndroidConfig::fromArray([
                        'priority' => 'high',
                    ]));

                $report = Firebase::messaging()->sendMulticast($message, $fcmTokens);
                $dispatchedCount = $report->successes()->count();
            } catch (\Throwable $e) {
                Log::warning('SOS FCM dispatch failed: ' . $e->getMessage());
            }
        }

        return response()->json([
            'success' => true,
            'sos_id' => $alertId,
            'status' => 'active',
            'notified_members_count' => count($connectedUserIds),
            'fcm_dispatched_count' => $dispatchedCount,
            'payload' => [
                'type' => 'EMERGENCY_FAMILY_SOS',
                'priority' => 'high',
                'sender_name' => $user->name,
                'latitude' => (float) $validated['latitude'],
                'longitude' => (float) $validated['longitude'],
                'battery_level' => $validated['battery_level'] ?? null,
                'timestamp' => $now->toIso8601String(),
            ],
            'message' => 'SOS alert active and family notified.',
        ]);
    }

    public function updateLocation(Request $request, int $id)
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'battery_level' => 'nullable|integer|between:0,100',
        ]);

        $user = Auth::user();
        $alert = DB::table('sos_alerts')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if (!$alert) {
            return response()->json(['success' => false, 'message' => 'Active SOS alert not found'], 404);
        }

        $battery = $validated['battery_level'] ?? $alert->battery_level;
        DB::table('sos_alerts')->where('id', $id)->update([
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'battery_level' => $battery,
            'updated_at' => Carbon::now(),
        ]);

        return response()->json([
            'success' => true,
            'sos_id' => $alert->id,
            'latitude' => (float) $validated['latitude'],
            'longitude' => (float) $validated['longitude'],
            'battery_level' => $battery,
        ]);
    }

    public function resolve(Request $request, int $id)
    {
        $user = Auth::user();
        $alert = DB::table('sos_alerts')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if (!$alert) {
            return response()->json(['success' => false, 'message' => 'Active SOS alert not found'], 404);
        }

        $now = Carbon::now();
        DB::table('sos_alerts')->where('id', $id)->update([
            'status' => 'resolved',
            'resolved_at' => $now,
            'updated_at' => $now,
        ]);

        return response()->json([
            'success' => true,
            'sos_id' => $alert->id,
            'status' => 'resolved',
            'message' => 'SOS marked as resolved ("I am Safe").',
        ]);
    }
}
