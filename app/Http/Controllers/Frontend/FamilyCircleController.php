<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FamilyCircleController extends Controller
{
    private function resolveUser(): ?object
    {
        return Auth::user() ?? (session()->has('user_id') ? DB::table('users')->where('id', session('user_id'))->first() : null);
    }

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

    public function index(Request $request)
    {
        $user = $this->resolveUser();
        if (!$user) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'অননুমোদিত'], 401);
            }
            return redirect()->route('login');
        }

        if (!$request->expectsJson() && !$request->ajax()) {
            return view('frontend.family.index', [
                'user' => $user,
                'titleEn' => 'Family Circle & SOS',
                'titleBn' => 'ফ্যামিলি সার্কেল ও SOS',
            ]);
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
                'name' => $member ? $member->name : 'ব্যবহারকারী',
                'phone' => $member ? $member->phone : 'প্রযোজ্য নয়',
                'email' => $member ? $member->email : '',
                'avatar' => $member ? $member->avatar : null,
                'connected_at' => $conn->updated_at ? Carbon::parse($conn->updated_at)->diffForHumans() : '',
            ];
        });

        $activeInvite = DB::table('family_connections')
            ->where('requester_id', $user->id)
            ->where('status', 'pending')
            ->where('expires_at', '>', Carbon::now())
            ->orderByDesc('created_at')
            ->first();

        $activeExpiresAt = $activeInvite ? Carbon::parse($activeInvite->expires_at) : null;

        return response()->json([
            'success' => true,
            'members' => $accepted,
            'count' => $accepted->count(),
            'max_limit' => 6,
            'active_invite' => $activeInvite ? [
                'invite_code' => $activeInvite->invite_code,
                'invite_url' => url('/family/join/' . $activeInvite->invite_code),
                'expires_at' => $activeExpiresAt->toIso8601String(),
                'expires_in_hours' => max(0, Carbon::now()->diffInHours($activeExpiresAt, false)),
            ] : null,
        ]);
    }

    public function generateInvite(Request $request)
    {
        $user = $this->resolveUser();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'অনুগ্রহ করে প্রথমে লগইন করুন।'], 401);
        }

        if ($this->getAcceptedCount($user->id) >= 6) {
            return response()->json([
                'success' => false,
                'message' => 'আপনার ফ্যামিলি সার্কেল পূর্ণ (সর্বোচ্চ ৬ জন সদস্য যুক্ত করা যাবে)।'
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
                'message' => 'আপনার বিদ্যমান ইনভাইট কোড সক্রিয় রয়েছে।'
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
            'message' => 'নতুন ফ্যামিলি ইনভাইট কোড সফলভাবে তৈরি হয়েছে।'
        ]);
    }

    public function acceptInvite(Request $request)
    {
        $user = $this->resolveUser();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'অনুগ্রহ করে প্রথমে লগইন করুন।'], 401);
        }

        $code = strtoupper(trim((string) $request->input('invite_code', '')));
        if (strlen($code) !== 8) {
            return response()->json(['success' => false, 'message' => 'সঠিক ৮ অক্ষরের ইনভাইট কোড প্রদান করুন।'], 422);
        }

        $connection = DB::table('family_connections')
            ->where('invite_code', $code)
            ->where('status', 'pending')
            ->first();

        if (!$connection) {
            return response()->json(['success' => false, 'message' => 'ইনভাইট কোডটি সঠিক নয় বা ইতিমধ্যে ব্যবহৃত হয়েছে।'], 404);
        }

        if (Carbon::parse($connection->expires_at)->lt(Carbon::now())) {
            return response()->json(['success' => false, 'message' => 'এই ইনভাইট কোডটির মেয়াদের সময়সীমা (২৪ ঘণ্টা) শেষ হয়ে গেছে।'], 422);
        }

        if ((int)$connection->requester_id === (int)$user->id) {
            return response()->json(['success' => false, 'message' => 'আপনি নিজের ইনভাইট কোড নিজেই গ্রহণ করতে পারবেন না।'], 422);
        }

        if ($this->getAcceptedCount($user->id) >= 6) {
            return response()->json(['success' => false, 'message' => 'আপনার ফ্যামিলি সার্কেল পূর্ণ (সর্বোচ্চ ৬ জন)। নতুন সদস্য যোগ করতে আগের সদস্য সরান।'], 422);
        }

        if ($this->getAcceptedCount($connection->requester_id) >= 6) {
            return response()->json(['success' => false, 'message' => 'আমন্ত্রণকারীর ফ্যামিলি সার্কেল পূর্ণ (সর্বোচ্চ ৬ জন)।'], 422);
        }

        $alreadyConnected = DB::table('family_connections')
            ->where('status', 'accepted')
            ->where(function ($q) use ($user, $connection) {
                $q->where(function ($sq) use ($user, $connection) {
                    $sq->where('requester_id', $user->id)->where('receiver_id', $connection->requester_id);
                })->orWhere(function ($sq) use ($user, $connection) {
                    $sq->where('requester_id', $connection->requester_id)->where('receiver_id', $user->id);
                });
            })->exists();

        if ($alreadyConnected) {
            return response()->json(['success' => false, 'message' => 'আপনারা ইতিমধ্যে ফ্যামিলি সার্কেলে যুক্ত আছেন।'], 422);
        }

        DB::table('family_connections')->where('id', $connection->id)->update([
            'receiver_id' => $user->id,
            'status' => 'accepted',
            'updated_at' => Carbon::now(),
        ]);

        $requesterName = DB::table('users')->where('id', $connection->requester_id)->value('name');

        return response()->json([
            'success' => true,
            'message' => 'ফ্যামিলি সার্কেলে সফলভাবে যুক্ত হয়েছেন!',
            'requester_name' => $requesterName ?: 'ব্যবহারকারী',
        ]);
    }

    public function joinByLink(string $code)
    {
        $code = strtoupper(trim($code));
        $user = $this->resolveUser();
        if (!$user) {
            return redirect()->route('login')->with('info', 'ফ্যামিলি ইনভাইট গ্রহণ করতে অনুগ্রহ করে লগইন করুন। কোড: ' . $code);
        }

        $request = new Request(['invite_code' => $code]);
        $response = $this->acceptInvite($request);
        $data = $response->getData(true);

        if ($data['success'] ?? false) {
            return redirect()->route('profile')->with('success', $data['message'] ?? 'ফ্যামিলি সার্কেলে যুক্ত হয়েছেন।');
        }

        return redirect()->route('profile')->with('error', $data['message'] ?? 'ইনভাইট গ্রহণ করা সম্ভব হয়নি।');
    }

    public function removeMember(int $id)
    {
        $user = $this->resolveUser();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'অননুমোদিত'], 401);
        }

        $connection = DB::table('family_connections')
            ->where('id', $id)
            ->where(function ($q) use ($user) {
                $q->where('requester_id', $user->id)
                  ->orWhere('receiver_id', $user->id);
            })
            ->first();

        if (!$connection) {
            return response()->json(['success' => false, 'message' => 'সদস্য সংযোগটি পাওয়া যায়নি।'], 404);
        }

        DB::table('family_connections')->where('id', $id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'সদস্যকে ফ্যামিলি সার্কেল থেকে সফলভাবে অপসারণ করা হয়েছে।'
        ]);
    }
}
