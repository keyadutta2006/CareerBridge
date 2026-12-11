<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6', 'confirmed'],
            'role' => ['required', 'in:student,company,admin'],
            'admin_code' => ['required_if:role,admin', 'nullable', 'string'],
        ]);

        if ($data['role'] === 'admin') {
            $expectedCode = config('app.admin_registration_code');

            if (! $expectedCode || ! hash_equals($expectedCode, $data['admin_code'] ?? '')) {
                return back()->withErrors(['admin_code' => 'Invalid admin registration code.'])->withInput($request->except('password', 'password_confirmation', 'admin_code'));
            }
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);

        if ($data['role'] === 'student') {
            Student::create([
                'user_id' => $user->id,
                'roll_number' => 'STU'.$user->id,
                'course' => $request->input('course', 'B.Tech'),
                'department' => $request->input('department', 'Computer Science'),
            ]);
        } elseif ($data['role'] === 'company') {
            Company::create([
                'user_id' => $user->id,
                'name' => $data['name'],
            ]);
        }

        return redirect()->route('login')->with('success', 'Registration successful! Please login.');
    }
}