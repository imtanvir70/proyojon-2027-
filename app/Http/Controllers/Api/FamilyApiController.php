<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FamilyConnection;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class FamilyApiController extends Controller
{
    private function getAcceptedCount(int $userId): int
    {
        return FamilyConnection::where(function ($q) use ($userId) {
            $q->where('requester_id', $userId)
              ->orWhere('receiver_id', $userId);
        })->where('status', 'accepted')->count();
    }

    public function members(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $accepted = FamilyConnection::with(['requester', 'receiver'])
            ->where(function ($q) use ($user) {
                $q->where('requester_id', $user->id)
                  ->orWhere('receiver_id', $user->id);
            })
            ->where('status', 'accepted')
            ->get()
            ->map(function ($conn) use ($user) {
                $member = $conn->requester_id === $user->id ? $conn->receiver : $conn->requester;
                return [
                    'connection_id' => $conn->id,
                    'user_id' => $member ? $member->id : null,
                    'name' => $member ? $member->name : 'Unknown',
                    'phone' => $member ? $member->phone : null,
                    'email' => $member ? $member->email : null,
                    'avatar' => $member ? $member->avatar : null,
                    'connected_at' => $conn->updated_at->toIso8601String(),
                ];
            });

        $activeInvite = FamilyConnection::where('requester_id', $user->id)
            ->where('status', 'pending')
            ->where('expires_at', '>', now())
            ->first();

        return response()->json([
            'success' => true,
            'members' => $accepted,
            'count' => $accepted->count(),
            'max_limit' => 6,
            'active_invite' => $activeInvite ? [
                'invite_code' => $activeInvite->invite_code,
                'invite_url' => url('/family/join/' . $activeInvite->invite_code),
                'expires_at' => $activeInvite->expires_at->toIso8601String(),
            ] : null,
        ]);
    }

    public function invite(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        if ($this->getAcceptedCount($user->id) >= 6) {
            return response()->json([
                'success' => false,
                'message' => 'Family circle full (maximum 6 members allowed).'
            ], 422);
        }

        $existing = FamilyConnection::where('requester_id', $user->id)
            ->where('status', 'pending')
            ->where('expires_at', '>', now())
            ->first();

        if ($existing) {
            return response()->json([
                'success' => true,
                'invite_code' => $existing->invite_code,
                'invite_url' => url('/family/join/' . $existing->invite_code),
                'expires_at' => $existing->expires_at->toIso8601String(),
            ]);
        }

        do {
            $code = strtoupper(Str::random(8));
        } while (FamilyConnection::where('invite_code', $code)->exists());

        $connection = FamilyConnection::create([
            'requester_id' => $user->id,
            'invite_code' => $code,
            'status' => 'pending',
            'expires_at' => now()->addHours(24),
        ]);

        return response()->json([
            'success' => true,
            'invite_code' => $connection->invite_code,
            'invite_url' => url('/family/join/' . $connection->invite_code),
            'expires_at' => $connection->expires_at->toIso8601String(),
        ]);
    }

    public function accept(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $code = strtoupper(trim((string) $request->input('invite_code', '')));
        $connection = FamilyConnection::where('invite_code', $code)
            ->where('status', 'pending')
            ->first();

        if (!$connection) {
            return response()->json(['success' => false, 'message' => 'Invalid or already used invite code'], 404);
        }

        if ($connection->expires_at < now()) {
            return response()->json(['success' => false, 'message' => 'Invite code has expired'], 422);
        }

        if ($connection->requester_id === $user->id) {
            return response()->json(['success' => false, 'message' => 'Cannot accept your own invite'], 422);
        }

        if ($this->getAcceptedCount($user->id) >= 6 || $this->getAcceptedCount($connection->requester_id) >= 6) {
            return response()->json(['success' => false, 'message' => 'Maximum family member limit (6) reached'], 422);
        }

        $connection->update([
            'receiver_id' => $user->id,
            'status' => 'accepted',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Family connection accepted successfully',
        ]);
    }

    public function remove(int $id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $connection = FamilyConnection::where('id', $id)
            ->where(function ($q) use ($user) {
                $q->where('requester_id', $user->id)
                  ->orWhere('receiver_id', $user->id);
            })
            ->first();

        if (!$connection) {
            return response()->json(['success' => false, 'message' => 'Connection not found'], 404);
        }

        $connection->delete();

        return response()->json([
            'success' => true,
            'message' => 'Family member removed successfully',
        ]);
    }
}
