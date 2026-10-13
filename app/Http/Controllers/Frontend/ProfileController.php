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
        // যদি লগিন করা না থাকে, তবে লগিন পেজে পাঠাবে
        if (!session()->has('user_id')) {
            session(['url.intended' => url()->current()]);
            return redirect()->route('login');
        }

        $user = DB::table('users')->where('id', session('user_id'))->first();

        // যদি কোনো কারণে ইউজার ডাটাবেসে না থাকে, তবে সেশন ক্লিয়ার করে লগিনে পাঠাবে
        if (!$user) {
            session()->forget('user_id');
            return redirect()->route('login');
        }

        return view('frontend.profile.index', compact('user'));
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
}
