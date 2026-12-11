<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Internship;
use App\Models\Placement;
use App\Models\Student;
use Illuminate\Database\Seeder;

class BulkApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::orderBy('id')->pluck('id')->all();
        $internships = Internship::orderBy('id')->pluck('id')->all();
        $placements = Placement::orderBy('id')->pluck('id')->all();

        if (empty($students) || (empty($internships) && empty($placements))) {
            return;
        }

        // Avoid duplicate student + opportunity pairs (same rule as ApplicationController@store)
        $existing = [];
        Application::query()->get(['student_id', 'internship_id', 'placement_id'])->each(function ($app) use (&$existing) {
            $existing['s'.$app->student_id.'_i'.$app->internship_id.'_p'.$app->placement_id] = true;
        });

        $statuses = [
            'applied', 'applied', 'applied', 'applied', 'applied',
            'shortlisted', 'shortlisted', 'selected', 'rejected', 'applied',
        ];

        $coverLetters = [
            'I am very interested in this opportunity and meet the eligibility criteria.',
            'I have the required skills and would love to contribute to your team.',
            'This role matches my career goals and my academic background.',
            'I am eager to learn and apply my skills in a real-world setting.',
            'My coursework and projects have prepared me well for this position.',
            'I believe my skills and enthusiasm make me a strong fit for this role.',
        ];

        $interviewLocations = ['Google Meet', 'Zoom', 'Office - Pune', 'Office - Mumbai', 'Campus Placement Cell', 'Microsoft Teams'];
        $interviewNotes = [
            'First round technical interview.',
            'HR screening call.',
            'Technical discussion with the hiring team.',
            'Panel interview scheduled.',
        ];

        $n = Application::count();
        $attempts = 0;

        while (Application::count() < 500 && $attempts < 10000) {
            $attempts++;

            $studentId = $students[($n * 7) % count($students)];
            $useInternship = ! empty($internships) && ($n % 2 === 0 || empty($placements));
            $internshipId = $useInternship ? $internships[($n * 3) % count($internships)] : null;
            $placementId = $useInternship ? null : $placements[($n * 3) % count($placements)];

            $key = 's'.$studentId.'_i'.$internshipId.'_p'.$placementId;
            $n++;

            if (isset($existing[$key])) {
                continue;
            }
            $existing[$key] = true;

            $status = $statuses[$n % count($statuses)];

            $data = [
                'student_id' => $studentId,
                'internship_id' => $internshipId,
                'placement_id' => $placementId,
                'status' => $status,
                'cover_letter' => $coverLetters[$n % count($coverLetters)],
            ];

            if (in_array($status, ['shortlisted', 'selected'], true) && $n % 2 === 0) {
                $data['interview_date'] = now()->addDays(1 + ($n % 14));
                $data['interview_location'] = $interviewLocations[$n % count($interviewLocations)];
                $data['interview_notes'] = $interviewNotes[$n % count($interviewNotes)];
            }

            $application = Application::create($data);

            // Spread application dates over the last ~120 days
            $application->created_at = now()->subDays($n % 120)->subHours($n % 24)->subMinutes(($n * 13) % 60);
            $application->save();
        }
    }
}
