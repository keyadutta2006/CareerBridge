<?php

namespace App\Http\Controllers;

use App\Services\UserRegistrationService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function show(): View
    {
        return view('auth.register');
    }

    public function register(
        Request $request,
        UserRegistrationService $registrationService
    ): RedirectResponse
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

        $registrationService->register($data, [
            'course' => $request->input('course', 'B.Tech'),
            'department' => $request->input('department', 'Computer Science'),
        ]);

        return redirect()->route('login')->with('success', 'Registration successful! Please login.');
    }
}