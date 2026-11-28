<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function loginView()
    {
        return view('backend.auth.login');
    }

    public function registerView()
    {
        return view('backend.auth.register');
    }

    public function registerProcess(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:admins,email',
                'password' => 'required|min:6',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 400,
                    'message' => $validator->errors()->first()
                ]);
            }

            DB::table('admins')->insert([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Registration successful! Please login.'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine()
            ]);
        }
    }

    public function loginProcess(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 400,
                    'message' => $validator->errors()->first()
                ]);
            }

            $admin = DB::table('admins')->where('email', $request->email)->first();

            if ($admin && Hash::check($request->password, $admin->password)) {
                session()->put('userId', $admin->id);
                return response()->json([
                    'status' => 200,
                    'message' => 'Login successful! Redirecting...'
                ]);
            }

            return response()->json([
                'status' => 401,
                'message' => 'Invalid Email or Password!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine()
            ]);
        }
    }

    public function logout(Request $request)
    {
        session()->forget('userId');
        return redirect('/admin/login');
    }
}