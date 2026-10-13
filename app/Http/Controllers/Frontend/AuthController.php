<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function login()
    {
        if (session()->has('user_id') || Auth::check()) return redirect('/');
        if (!session()->has('url.intended')) session(['url.intended' => url()->previous()]);
        return view('frontend.auth.login');
    }

    public function manualLogin(Request $request)
    {
        try {
            $user = DB::table('users')->where('phone', $request->phone)->first();

            if ($user && Hash::check($request->password, $user->password)) {
                session(['user_id' => $user->id]);
                Auth::loginUsingId($user->id);
                return response()->json(['status' => 'success', 'redirect' => session()->pull('url.intended', '/')]);
            }
            return response()->json(['status' => 'error', 'message' => 'ফোন নাম্বার বা পাসওয়ার্ড ভুল!']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    public function manualRegister(Request $request)
    {
        try {
            if (DB::table('users')->where('phone', $request->phone)->first()) {
                return response()->json(['status' => 'error', 'message' => 'এই নাম্বার ইতিমধ্যে ব্যবহৃত!']);
            }

            $userId = DB::table('users')->insertGetId([
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => null,
                'password' => Hash::make($request->password),
                'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($request->name) . '&background=random',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

            session(['user_id' => $userId]);
            Auth::loginUsingId($userId);
            return response()->json(['status' => 'success', 'redirect' => session()->pull('url.intended', '/')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'DB Error: ' . $e->getMessage()]);
        }
    }

    public function googleCallback(Request $request)
    {
        try {
            $verifiedIdToken = Firebase::auth()->verifyIdToken($request->firebase_token, false, 60);
            $claims = $verifiedIdToken->claims();

            $uid = $claims->get('sub');
            $email = $claims->get('email');
            $name = $claims->get('name') ?? 'User';
            $avatar = $claims->get('picture') ?? 'https://ui-avatars.com/api/?name=' . urlencode($name) . '&background=random';

            $user = DB::table('users')->where('firebase_uid', $uid)->orWhere('email', $email)->first();

            if (!$user) {
                $userId = DB::table('users')->insertGetId([
                    'name' => $name,
                    'email' => $email,
                    'firebase_uid' => $uid,
                    'avatar' => $avatar,
                    'password' => Hash::make(Str::random(16)),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            } else {
                $userId = $user->id;
                DB::table('users')->where('id', $userId)->update([
                    'firebase_uid' => $uid,
                    'avatar' => $user->avatar ?? $avatar,
                    'updated_at' => Carbon::now(),
                ]);
            }

            session(['user_id' => $userId]);
            Auth::loginUsingId($userId);
            return response()->json(['status' => 'success', 'redirect' => session()->pull('url.intended', '/')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 401);
        }
    }

    public function logout()
    {
        session()->forget('user_id');
        Auth::logout();
        return redirect()->back();
    }
}
