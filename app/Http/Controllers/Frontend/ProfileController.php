<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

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

        return view('frontend.profile.index', compact('user', 'donorContactLogs', 'registeredDonor'));
    }

    public function update(Request $request)
    {
        if (!session()->has('user_id')) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated!']);
        }

        $userId = session('user_id');
        $user = DB::table('users')->where('id', $userId)->first();

        $updateData = [
            'name' => $request->name,
            'phone' => $request->phone,
            'blood_group' => $request->blood_group,
            'updated_at' => Carbon::now(),
        ];

        // যদি ম্যানুয়ালি ইমেইল বদলাতে চায় এবং সেই ইমেইল অন্য কারও না হয়
        if ($request->email && $request->email !== $user->email) {
            $emailExists = DB::table('users')->where('email', $request->email)->where('id', '!=', $userId)->exists();
            if ($emailExists) {
                return response()->json(['status' => 'error', 'message' => 'এই ইমেইলটি অন্য একজন ব্যবহার করছেন!']);
            }
            $updateData['email'] = $request->email;
        }

        // যদি পাসওয়ার্ড আপডেট করতে চায়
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
