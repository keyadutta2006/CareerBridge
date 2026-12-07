<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $this->user();

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $this->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        if ($user->isStudent()) {
            $this->updateStudent($request, $user);
        } elseif ($user->isCompany()) {
            $this->updateCompany($request, $user);
        }

        return back()->with('success', 'Profile updated successfully.');
    }

    private function updateStudent(Request $request, $user): void
    {
        $student = $user->student;
        if (! $student) {
            return;
        }

        $data = $request->validate([
            'roll_number' => ['nullable', 'string', 'max:50'],
            'course' => ['nullable', 'string', 'max:100'],
            'department' => ['nullable', 'string', 'max:100'],
            'batch' => ['nullable', 'string', 'max:20'],
            'cgpa' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'skills' => ['nullable', 'string', 'max:1000'],
            'qualifications' => ['nullable', 'string', 'max:1000'],
            'about' => ['nullable', 'string'],
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        if ($request->hasFile('resume')) {
            if ($student->resume_path) {
                Storage::disk('public')->delete($student->resume_path);
            }
            $data['resume_path'] = $request->file('resume')->store('resumes', 'public');
        }

        $student->update($data);
    }

    private function updateCompany(Request $request, $user): void
    {
        $company = $user->company;
        if (! $company) {
            return;
        }

        $data = $request->validate([
            'company_name' => ['nullable', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'description' => ['nullable', 'string'],
            'company_phone' => ['nullable', 'string', 'max:20'],
            'company_address' => ['nullable', 'string', 'max:255'],
        ]);

        $company->update([
            'name' => $data['company_name'] ?? $company->name,
            'industry' => $data['industry'] ?? $company->industry,
            'location' => $data['location'] ?? $company->location,
            'website' => $data['website'] ?? $company->website,
            'description' => $data['description'] ?? $company->description,
            'phone' => $data['company_phone'] ?? $company->phone,
            'address' => $data['company_address'] ?? $company->address,
        ]);
    }
}