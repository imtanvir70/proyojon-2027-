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
    private function resolveRedirectUrl(Request $request): string
    {
        $intended = $request->session()->pull('url.intended', '/');
        if (!is_string($intended) || $intended === '' || str_starts_with($intended, '//')) {
            return '/';
        }
        if (str_starts_with($intended, '/')) {
            return $intended;
        }
        $appHost = parse_url(config('app.url'), PHP_URL_HOST);
        $targetHost = parse_url($intended, PHP_URL_HOST);
        if ($appHost && $targetHost && strcasecmp($appHost, $targetHost) === 0) {
            return $intended;
        }
        return '/';
    }

    public function login(Request $request)
    {
        if (session()->has('user_id') || Auth::check()) {
            return redirect('/');
        }
        if (!$request->session()->has('url.intended')) {
            $prev = url()->previous();
            $loginUrl = route('login');
            if ($prev && !str_starts_with($prev, $loginUrl)) {
                $request->session()->put('url.intended', $prev);
            }
        }
        return view('frontend.auth.login');
    }

    public function manualLogin(Request $request)
    {
        try {
            $request->validate([
                'phone' => ['required', 'string', 'max:30'],
                'password' => ['required', 'string'],
            ]);

            $user = DB::table('users')->where('phone', $request->phone)->first();

            if ($user && Hash::check($request->password, $user->password)) {
                session(['user_id' => $user->id]);
                Auth::loginUsingId($user->id, true);
                return response()->json([
                    'status' => 'success',
                    'redirect' => $this->resolveRedirectUrl($request),
                ]);
            }

            return response()->json([
                'status' => 'error',
                'message' => 'ফোন নাম্বার বা পাসওয়ার্ড ভুল!',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->validator->errors()->first(),
                'errors' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function manualRegister(Request $request)
    {
        try {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'phone' => ['required', 'string', 'max:30'],
                'password' => ['required', 'string', 'min:6'],
            ]);

            if (DB::table('users')->where('phone', $request->phone)->exists()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'এই নাম্বার ইতিমধ্যে ব্যবহৃত!',
                ]);
            }

            $now = Carbon::now();
            $userId = DB::table('users')->insertGetId([
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => null,
                'password' => Hash::make($request->password),
                'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($request->name) . '&background=random',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            session(['user_id' => $userId]);
            Auth::loginUsingId($userId, true);

            return response()->json([
                'status' => 'success',
                'redirect' => $this->resolveRedirectUrl($request),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->validator->errors()->first(),
                'errors' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'DB Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function googleCallback(Request $request)
    {
        try {
            $request->validate([
                'firebase_token' => ['required', 'string'],
            ]);

            $verifiedIdToken = Firebase::auth()->verifyIdToken($request->firebase_token, false, 60);
            $claims = $verifiedIdToken->claims();

            $uid = $claims->get('sub');
            $email = $claims->get('email');
            $name = $claims->get('name') ?? 'User';
            $avatar = $claims->get('picture') ?? 'https://ui-avatars.com/api/?name=' . urlencode($name) . '&background=random';

            $user = DB::table('users')
                ->where('firebase_uid', $uid)
                ->when(!empty($email), fn ($q) => $q->orWhere('email', $email))
                ->first();

            $now = Carbon::now();

            if (!$user) {
                $userId = DB::table('users')->insertGetId([
                    'name' => $name,
                    'email' => $email,
                    'firebase_uid' => $uid,
                    'avatar' => $avatar,
                    'password' => Hash::make(Str::random(16)),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            } else {
                $userId = $user->id;
                DB::table('users')->where('id', $userId)->update([
                    'firebase_uid' => $uid,
                    'email' => $user->email ?? $email,
                    'avatar' => $user->avatar ?? $avatar,
                    'updated_at' => $now,
                ]);
            }

            session(['user_id' => $userId]);
            Auth::loginUsingId($userId, true);

            return response()->json([
                'status' => 'success',
                'redirect' => $this->resolveRedirectUrl($request),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->validator->errors()->first(),
                'errors' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 401);
        }
    }

    public function logout()
    {
        session()->forget('user_id');
        Auth::logout();
        return redirect('/');
    }
}