<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BulkStudentSeeder extends Seeder
{
    public function run(): void
    {
        $firstNames = [
            'Aarav', 'Vivaan', 'Aditya', 'Vihaan', 'Arjun', 'Sai',
            'Reyansh', 'Krishna', 'Ishaan', 'Rohan', 'Kabir', 'Ananya',
            'Diya', 'Aadhya', 'Myra', 'Sara', 'Ira', 'Prisha',
            'Anika', 'Navya', 'Kiara', 'Angel', 'Riya', 'Meera',
        ];

        // 100 unique surnames - every bulk student gets a different one
        $surnames = [
            'Sharma', 'Verma', 'Patel', 'Singh', 'Kumar', 'Gupta', 'Mehta', 'Shah',
            'Rao', 'Nair', 'Iyer', 'Reddy', 'Khan', 'Das', 'Bose', 'Kulkarni',
            'Desai', 'Joshi', 'Patil', 'More', 'Pawar', 'Shinde', 'Chavan', 'Kadam',
            'Yadav', 'Mishra', 'Tiwari', 'Pandey', 'Dubey', 'Saxena', 'Kapoor', 'Malhotra',
            'Arora', 'Bhatia', 'Khanna', 'Chopra', 'Ahuja', 'Sethi', 'Bansal', 'Aggarwal',
            'Mittal', 'Goel', 'Rastogi', 'Srivastava', 'Tripathi', 'Shukla', 'Awasthi', 'Bajpai',
            'Dixit', 'Lal', 'Bhatt', 'Pant', 'Rawat', 'Bisht', 'Negi', 'Chauhan',
            'Thakur', 'Rana', 'Rajput', 'Parmar', 'Solanki', 'Rathore', 'Jadeja', 'Gohil',
            'Vaghela', 'Makwana', 'Zala', 'Barot', 'Prajapati', 'Chaudhary', 'Rabari', 'Nayak',
            'Sahoo', 'Behera', 'Mohanty', 'Patra', 'Samal', 'Panigrahi', 'Rath', 'Sutar',
            'Mane', 'Kale', 'Jadhav', 'Nikam', 'Sawant', 'Deshmukh', 'Bhonsle', 'Ghorpade',
            'Mohite', 'Salunkhe', 'Ingale', 'Wagh', 'Gaikwad', 'Wadekar', 'Bhide', 'Godbole',
            'Apte', 'Agashe', 'Phadke', 'Karve',
        ];

        // Rename pass: fix surnames of previously seeded bulk students
        // (identified by the numeric suffix in their email) so each is unique.
        Student::with('user')->get()->each(function (Student $student) use ($surnames) {
            $email = $student->user?->email ?? '';

            if (! preg_match('/\.([a-z]+)(\d+)@student\.test$/', $email, $m)) {
                return;
            }

            $index = ((int) $m[2]) - 1;
            $surname = $surnames[$index % count($surnames)];
            $first = explode(' ', $student->user->name)[0];

            $student->user->update([
                'name' => $first.' '.$surname,
                'email' => Str::slug($first).'.'.Str::slug($surname).$m[2].'@student.test',
            ]);

            $student->update([
                'roll_number' => $this->rollNumberFor($index, $student->department, $student->batch ?: '2024'),
            ]);

            if ($index % 3 === 0) {
                $student->update(['resume_path' => $this->generateResume($student)]);
            }
        });

        $courses = ['B.Tech', 'B.Tech', 'B.Tech', 'M.Tech', 'BCA', 'MCA', 'B.Sc', 'BBA', 'MBA'];
        $departments = [
            'Computer Science',
            'Information Technology',
            'Artificial Intelligence & ML',
            'Data Science',
            'Electronics & Communication',
            'Electrical Engineering',
            'Mechanical Engineering',
            'Civil Engineering',
            'Business Administration',
        ];
        $skillsPool = [
            'PHP, Laravel, MySQL, JavaScript',
            'Java, Spring Boot, SQL',
            'Python, Django, REST APIs',
            'React, JavaScript, HTML, CSS',
            'Python, Pandas, Machine Learning',
            'Manual Testing, Selenium, SQL',
            'HTML, CSS, JavaScript, Git',
            'Excel, SQL, Power BI',
        ];
        $aboutPool = [
            'Motivated final-year student seeking internships.',
            'Passionate about learning new technologies and building projects.',
            'Hardworking student with strong fundamentals and teamwork skills.',
            'Eager to apply classroom knowledge to real-world problems.',
        ];

        for ($n = Student::count(); $n < 95; $n++) {
            $first = $firstNames[$n % count($firstNames)];
            // Distinct surname per student index
            $surname = $surnames[$n % count($surnames)];
            $name = $first.' '.$surname;

            $user = User::create([
                'name' => $name,
                // Number suffix guarantees a unique email on every re-run/index
                'email' => Str::slug($first).'.'.Str::slug($surname).($n + 1).'@student.test',
                'password' => Hash::make('password'),
                'role' => 'student',
            ]);

            $course = $courses[$n % count($courses)];
            $department = $departments[$n % count($departments)];
            $batch = (string) (2024 + ($n % 4));

            $record = Student::create([
                'user_id' => $user->id,
                'roll_number' => $this->rollNumberFor($n, $department, $batch),
                'course' => $course,
                'department' => $department,
                'batch' => $batch,
                'cgpa' => 6.0 + (($n * 13) % 39) / 10,
                'skills' => $skillsPool[$n % count($skillsPool)],
                'qualifications' => $course.' in '.$department,
                'about' => $aboutPool[$n % count($aboutPool)],
                'is_verified' => $n % 5 !== 0,
            ]);

            if ($n % 3 === 0) {
                $record->update(['resume_path' => $this->generateResume($record)]);
            }
        }
    }

    /**
     * Generate a simple valid PDF resume for the student and return its path.
     */
    private function generateResume(Student $student): string
    {
        $user = $student->user;

        $lines = array_filter([
            $user?->name,
            'Email: '.($user?->email ?? ''),
            'Roll Number: '.$student->roll_number,
            'Course: '.$student->course.' | Department: '.$student->department,
            'Batch: '.$student->batch.' | CGPA: '.($student->cgpa ? rtrim(rtrim(number_format($student->cgpa, 2), '0'), '.') : '-'),
            'Skills: '.$student->skills,
            'Qualifications: '.$student->qualifications,
            $student->about,
            '',
            'CareerBridge - sample resume',
        ], fn ($line) => $line !== null && $line !== '');

        $filename = 'resumes/'.preg_replace('/[^A-Za-z0-9]+/', '-', $student->roll_number).'-resume.pdf';
        Storage::disk('public')->put($filename, $this->makePdf($lines));

        return $filename;
    }

    private function makePdf(array $lines): string
    {
        $escape = fn (string $text) => str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);

        $stream = '';
        $y = 780;
        foreach (array_values($lines) as $i => $line) {
            $size = $i === 0 ? 18 : 12;
            $stream .= "BT /F1 {$size} Tf 56 {$y} Td ({$escape($line)}) Tj ET\n";
            $y -= $i === 0 ? 34 : 20;
        }

        $objects = [
            '1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj',
            '2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj',
            '3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >> endobj',
            '4 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj',
            '5 0 obj << /Length '.strlen($stream)." >>\nstream\n{$stream}endstream\nendobj",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objects as $object) {
            $offsets[] = strlen($pdf);
            $pdf .= $object."\n";
        }

        $xref = strlen($pdf);
        $pdf .= "xref\n0 6\n0000000000 65535 f \n";
        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }
        $pdf .= "trailer << /Size 6 /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";

        return $pdf;
    }

    /**
     * Varied roll numbers per student, e.g. CS2024006, 2025-IT-007,
     * DS-2026-008, STU/EC/009 - department code + batch + unique serial.
     */
    private function rollNumberFor(int $n, ?string $department, string $batch): string
    {
        $codes = [
            'Computer Science' => 'CS',
            'Information Technology' => 'IT',
            'Artificial Intelligence & ML' => 'AI',
            'Data Science' => 'DS',
            'Electronics & Communication' => 'EC',
            'Electrical Engineering' => 'EE',
            'Mechanical Engineering' => 'ME',
            'Civil Engineering' => 'CE',
            'Business Administration' => 'BA',
        ];

        $code = $codes[$department] ?? 'STU';
        $serial = str_pad((string) ($n + 1), 3, '0', STR_PAD_LEFT);

        return match ($n % 4) {
            0 => "{$code}{$batch}{$serial}",
            1 => "{$batch}-{$code}-{$serial}",
            2 => "{$code}-{$batch}-{$serial}",
            default => "STU/{$code}/{$serial}",
        };
    }
}
