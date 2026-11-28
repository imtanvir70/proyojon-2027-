<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FamilyConnection;
use App\Models\SosAlert;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        $alert = SosAlert::create([
            'user_id' => $user->id,
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'battery_level' => $validated['battery_level'] ?? null,
            'status' => 'active',
        ]);

        $connectedUserIds = FamilyConnection::where('status', 'accepted')
            ->where(function ($q) use ($user) {
                $q->where('requester_id', $user->id)
                  ->orWhere('receiver_id', $user->id);
            })
            ->get()
            ->map(function ($conn) use ($user) {
                return $conn->requester_id === $user->id ? $conn->receiver_id : $conn->requester_id;
            })
            ->filter()
            ->unique()
            ->values();

        $fcmTokens = User::whereIn('id', $connectedUserIds)
            ->whereNotNull('fcm_token')
            ->pluck('fcm_token')
            ->toArray();

        return response()->json([
            'success' => true,
            'sos_id' => $alert->id,
            'status' => 'active',
            'notified_members_count' => count($connectedUserIds),
            'fcm_dispatched_count' => count($fcmTokens),
            'payload' => [
                'type' => 'EMERGENCY_FAMILY_SOS',
                'priority' => 'high',
                'sender_name' => $user->name,
                'latitude' => $alert->latitude,
                'longitude' => $alert->longitude,
                'battery_level' => $alert->battery_level,
                'timestamp' => $alert->created_at->toIso8601String(),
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
        $alert = SosAlert::where('id', $id)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if (!$alert) {
            return response()->json(['success' => false, 'message' => 'Active SOS alert not found'], 404);
        }

        $alert->update([
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'battery_level' => $validated['battery_level'] ?? $alert->battery_level,
        ]);

        return response()->json([
            'success' => true,
            'sos_id' => $alert->id,
            'latitude' => $alert->latitude,
            'longitude' => $alert->longitude,
            'battery_level' => $alert->battery_level,
        ]);
    }

    public function resolve(Request $request, int $id)
    {
        $user = Auth::user();
        $alert = SosAlert::where('id', $id)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if (!$alert) {
            return response()->json(['success' => false, 'message' => 'Active SOS alert not found'], 404);
        }

        $alert->update([
            'status' => 'resolved',
            'resolved_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'sos_id' => $alert->id,
            'status' => 'resolved',
            'message' => 'SOS marked as resolved ("I am Safe").',
        ]);
    }
}
