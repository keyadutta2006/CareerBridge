<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserRegistrationService
{
    public function register(array $data, array $profileData = []): User
    {
        return DB::transaction(function () use ($data, $profileData): User {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => $data['role'],
            ]);

            if ($user->isStudent()) {
                Student::create([
                    'user_id' => $user->id,
                    'roll_number' => 'STU'.$user->id,
                    'course' => $profileData['course'] ?? 'B.Tech',
                    'department' => $profileData['department'] ?? 'Computer Science',
                ]);
            } elseif ($user->isCompany()) {
                Company::create([
                    'user_id' => $user->id,
                    'name' => $user->name,
                ]);
            }

            return $user;
        });
    }
}
