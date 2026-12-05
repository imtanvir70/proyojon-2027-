<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ProfileController extends Controller
{
    public function index()
    {
        if (!session()->has('user_id')) {
            session(['url.intended' => url()->current()]);
            return redirect()->route('login');
        }

        $user = DB::table('users')->where('id', session('user_id'))->first();

        if (!$user) {
            session()->forget('user_id');
            return redirect()->route('login');
        }

        $userPhone = $user->phone ?? null;
        $registeredDonor = null;
        if (!empty($userPhone)) {
            $registeredDonor = DB::table('blood_donors')->where('phone', $userPhone)->first();
        }

        $donorContactLogs = DB::table('donor_contact_logs')
            ->join('users', 'donor_contact_logs.viewer_user_id', '=', 'users.id')
            ->where(function($q) use ($user, $registeredDonor) {
                $q->where('donor_contact_logs.donor_user_id', $user->id);
                if ($registeredDonor) {
                    $q->orWhere('donor_contact_logs.donor_id', $registeredDonor->id);
                }
            })
            ->select(
                'donor_contact_logs.*',
                'users.name as viewer_name',
                'users.phone as viewer_phone',
                'users.avatar as viewer_avatar'
            )
            ->orderBy('donor_contact_logs.id', 'desc')
            ->take(30)
            ->get();

        $bloodRequestsCount = !empty($userPhone)
            ? DB::table('blood_requests')->where('phone', $userPhone)->count()
            : 0;
        $sosCount = DB::table('sos_alerts')->where('user_id', $user->id)->count();
        $familyCount = DB::table('family_connections')
            ->where(function ($q) use ($user) {
                $q->where('requester_id', $user->id)
                  ->orWhere('receiver_id', $user->id);
            })
            ->where('status', 'accepted')
            ->count();

        return view('frontend.profile.index', compact(
            'user',
            'donorContactLogs',
            'registeredDonor',
            'bloodRequestsCount',
            'sosCount',
            'familyCount'
        ));
    }

    public function toggleDonorAvailability(Request $request)
    {
        $userId = auth()->id() ?? session('user_id');
        if (!$userId) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated!'], 401);
        }

        $user = DB::table('users')->where('id', $userId)->first();
        if (!$user || empty($user->phone)) {
            return response()->json([
                'status' => 'redirect',
                'redirect' => route('blood.donor.profile'),
                'message' => 'প্রথমে আপনার ডোনার প্রোফাইল সেটআপ করুন।'
            ]);
        }

        $donor = DB::table('blood_donors')->where('phone', $user->phone)->first();
        if (!$donor) {
            return response()->json([
                'status' => 'redirect',
                'redirect' => route('blood.donor.profile'),
                'message' => 'প্রথমে আপনার ডোনার প্রোফাইল সেটআপ করুন।'
            ]);
        }

        $isActive = $request->boolean('is_active') ? 1 : 0;
        DB::table('blood_donors')->where('id', $donor->id)->update([
            'is_active' => $isActive,
            'updated_at' => Carbon::now(),
        ]);
        Cache::forget('blood:v1:index_data');

        return response()->json([
            'status' => 'success',
            'is_active' => (bool)$isActive,
            'message' => $isActive ? 'রক্তদানের স্ট্যাটাস সক্রিয় করা হয়েছে।' : 'রক্তদানের স্ট্যাটাস বিরতিতে রাখা হয়েছে।'
        ]);
    }

    private function saveAvatarFile($file, $user): string
    {
        $uploadDir = public_path('uploads/avatars');
        File::ensureDirectoryExists($uploadDir);
        $filename = 'avatar_' . $user->id . '_' . time() . '_' . Str::random(6) . '.webp';

        $manager = new ImageManager(new Driver());
        $image = $manager->read($file->getRealPath());
        $image->cover(300, 300);
        $image->toWebp(82)->save($uploadDir . DIRECTORY_SEPARATOR . $filename);

        if (!empty($user->avatar) && str_starts_with($user->avatar, '/uploads/avatars/')) {
            $oldPath = public_path(ltrim($user->avatar, '/'));
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
        }

        return '/uploads/avatars/' . $filename;
    }

    public function updateAvatar(Request $request)
    {
        $userId = auth()->id() ?? session('user_id');
        if (!$userId) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated!'], 401);
        }

        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $user = DB::table('users')->where('id', $userId)->first();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'User not found!'], 404);
        }

        $avatarUrl = $this->saveAvatarFile($request->file('avatar'), $user);
        DB::table('users')->where('id', $userId)->update([
            'avatar' => $avatarUrl,
            'updated_at' => Carbon::now(),
        ]);

        return response()->json([
            'status' => 'success',
            'avatar' => $avatarUrl,
            'message' => 'প্রোফাইল ছবি আপডেট হয়েছে!'
        ]);
    }

    public function update(Request $request)
    {
        $userId = auth()->id() ?? session('user_id');
        if (!$userId) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated!'], 401);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:255',
            'blood_group' => 'nullable|string|max:10',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $user = DB::table('users')->where('id', $userId)->first();

        $updateData = [
            'name' => $request->name,
            'phone' => $request->phone,
            'blood_group' => $request->blood_group,
            'updated_at' => Carbon::now(),
        ];

        if ($request->hasFile('avatar')) {
            $updateData['avatar'] = $this->saveAvatarFile($request->file('avatar'), $user);
        }

        if ($request->email && $request->email !== $user->email) {
            $emailExists = DB::table('users')->where('email', $request->email)->where('id', '!=', $userId)->exists();
            if ($emailExists) {
                return response()->json(['status' => 'error', 'message' => 'এই ইমেইলটি অন্য একজন ব্যবহার করছেন!']);
            }
            $updateData['email'] = $request->email;
        }

        if ($request->password) {
            $updateData['password'] = Hash::make($request->password);
        }

        DB::table('users')->where('id', $userId)->update($updateData);

        return response()->json(['status' => 'success', 'message' => 'প্রোফাইল সফলভাবে আপডেট হয়েছে!']);
    }

    public function destroy(Request $request)
    {
        $userId = auth()->id() ?? session('user_id');
        if (!$userId) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated!'], 401);
        }

        $user = DB::table('users')->where('id', $userId)->first();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'User not found!'], 404);
        }

        DB::transaction(function () use ($user, $userId) {
            if (!empty($user->phone)) {
                DB::table('blood_donors')->where('phone', $user->phone)->delete();
            }
            DB::table('donor_contact_logs')
                ->where('donor_user_id', $userId)
                ->orWhere('viewer_user_id', $userId)
                ->delete();
            DB::table('family_connections')
                ->where('user_id', $userId)
                ->orWhere('member_id', $userId)
                ->delete();
            DB::table('sos_alerts')->where('user_id', $userId)->delete();
            DB::table('personal_access_tokens')
                ->where('tokenable_type', 'App\\Models\\User')
                ->where('tokenable_id', $userId)
                ->delete();
            DB::table('users')->where('id', $userId)->delete();
        });

        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'আপনার অ্যাকাউন্ট ও সকল তথ্য স্থায়ীভাবে মুছে ফেলা হয়েছে।',
                'redirect' => url('/'),
            ]);
        }

        return redirect('/')->with('success', 'আপনার অ্যাকাউন্ট ও সকল তথ্য স্থায়ীভাবে মুছে ফেলা হয়েছে।');
    }

    public function updateFcmToken(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string|max:512',
        ]);

        $userId = auth()->id() ?? session('user_id');
        if (!$userId) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated'], 401);
        }

        DB::table('users')->where('id', $userId)->update([
            'fcm_token' => $request->fcm_token,
            'updated_at' => Carbon::now(),
        ]);

        return response()->json(['status' => 'success']);
    }
}
