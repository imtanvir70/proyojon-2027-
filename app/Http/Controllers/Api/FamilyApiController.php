<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FamilyApiController extends Controller
{
    private function getAcceptedCount(int $userId): int
    {
        return DB::table('family_connections')
            ->where(function ($q) use ($userId) {
                $q->where('requester_id', $userId)
                  ->orWhere('receiver_id', $userId);
            })
            ->where('status', 'accepted')
            ->count();
    }

    public function members(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $connections = DB::table('family_connections')
            ->where(function ($q) use ($user) {
                $q->where('requester_id', $user->id)
                  ->orWhere('receiver_id', $user->id);
            })
            ->where('status', 'accepted')
            ->get();

        $memberIds = $connections->map(function ($conn) use ($user) {
            return (int)$conn->requester_id === (int)$user->id ? $conn->receiver_id : $conn->requester_id;
        })->filter()->unique()->values()->all();

        $usersMap = !empty($memberIds)
            ? DB::table('users')->whereIn('id', $memberIds)->get()->keyBy('id')
            : collect();

        $accepted = $connections->map(function ($conn) use ($user, $usersMap) {
            $memberId = (int)$conn->requester_id === (int)$user->id ? $conn->receiver_id : $conn->requester_id;
            $member = $usersMap->get($memberId);
            return [
                'connection_id' => $conn->id,
                'user_id' => $member ? $member->id : null,
                'name' => $member ? $member->name : 'Unknown',
                'phone' => $member ? $member->phone : null,
                'email' => $member ? $member->email : null,
                'avatar' => $member ? $member->avatar : null,
                'connected_at' => Carbon::parse($conn->updated_at)->toIso8601String(),
            ];
        });

        $activeInvite = DB::table('family_connections')
            ->where('requester_id', $user->id)
            ->where('status', 'pending')
            ->where('expires_at', '>', Carbon::now())
            ->first();

        return response()->json([
            'success' => true,
            'members' => $accepted,
            'count' => $accepted->count(),
            'max_limit' => 6,
            'active_invite' => $activeInvite ? [
                'invite_code' => $activeInvite->invite_code,
                'invite_url' => url('/family/join/' . $activeInvite->invite_code),
                'expires_at' => Carbon::parse($activeInvite->expires_at)->toIso8601String(),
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

        $existing = DB::table('family_connections')
            ->where('requester_id', $user->id)
            ->where('status', 'pending')
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if ($existing) {
            return response()->json([
                'success' => true,
                'invite_code' => $existing->invite_code,
                'invite_url' => url('/family/join/' . $existing->invite_code),
                'expires_at' => Carbon::parse($existing->expires_at)->toIso8601String(),
            ]);
        }

        do {
            $code = strtoupper(Str::random(8));
        } while (DB::table('family_connections')->where('invite_code', $code)->exists());

        $now = Carbon::now();
        $expiresAt = $now->copy()->addHours(24);
        DB::table('family_connections')->insert([
            'requester_id' => $user->id,
            'invite_code' => $code,
            'status' => 'pending',
            'expires_at' => $expiresAt,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return response()->json([
            'success' => true,
            'invite_code' => $code,
            'invite_url' => url('/family/join/' . $code),
            'expires_at' => $expiresAt->toIso8601String(),
        ]);
    }

    public function accept(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $code = strtoupper(trim((string) $request->input('invite_code', '')));
        $connection = DB::table('family_connections')
            ->where('invite_code', $code)
            ->where('status', 'pending')
            ->first();

        if (!$connection) {
            return response()->json(['success' => false, 'message' => 'Invalid or already used invite code'], 404);
        }

        if (Carbon::parse($connection->expires_at)->lt(Carbon::now())) {
            return response()->json(['success' => false, 'message' => 'Invite code has expired'], 422);
        }

        if ((int)$connection->requester_id === (int)$user->id) {
            return response()->json(['success' => false, 'message' => 'Cannot accept your own invite'], 422);
        }

        if ($this->getAcceptedCount($user->id) >= 6 || $this->getAcceptedCount($connection->requester_id) >= 6) {
            return response()->json(['success' => false, 'message' => 'Maximum family member limit (6) reached'], 422);
        }

        DB::table('family_connections')->where('id', $connection->id)->update([
            'receiver_id' => $user->id,
            'status' => 'accepted',
            'updated_at' => Carbon::now(),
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

        $connection = DB::table('family_connections')
            ->where('id', $id)
            ->where(function ($q) use ($user) {
                $q->where('requester_id', $user->id)
                  ->orWhere('receiver_id', $user->id);
            })
            ->first();

        if (!$connection) {
            return response()->json(['success' => false, 'message' => 'Connection not found'], 404);
        }

        DB::table('family_connections')->where('id', $id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Family member removed successfully',
        ]);
    }
}
