<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Company;
use App\Models\Internship;
use App\Models\Placement;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@careerbridge.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // CHANGE 1: more companies (first 3 kept in the same order)
        $companyNames = [
            'TechNova Solutions', 'GreenLeaf Analytics', 'PixelForge Studios',
            'CodeCrest Labs', 'DataWave Systems', 'PixelNest Studio',
            'InsightEdge Analytics', 'BrandSpark Media', 'ByteBridge Tech',
            'AppVista Solutions', 'SecureNet Infotech', 'NeuroLogic AI',
            'WordCraft Studio', 'TorqueWorks Engineering', 'PeopleFirst Consulting',
            'NexaSoft Technologies', 'CloudMatrix Pvt Ltd', 'QualityFirst Software',
            'InfraPulse Cloud', 'LinkSphere Telecom', 'HelpDesk Pro Services',
            'Meridian Advisory',
        ];

        $companies = []; // now keyed by company name
        foreach ($companyNames as $name) {
            $user = User::create([
                'name' => $name,
                'email' => strtolower(str_replace(' ', '.', $name)).'@company.test',
                'password' => Hash::make('password'),
                'role' => 'company',
            ]);
            $companies[$name] = Company::create([
                'user_id' => $user->id,
                'name' => $name,
                'industry' => 'IT Services',
                'location' => 'Pune',
                'website' => 'https://example.com',
                'description' => $name.' is a growing company.',
                'is_verified' => true,
                'phone' => '020-1234'.$user->id,
                'address' => 'Pune, Maharashtra',
            ]);
        }

        $students = [];
        foreach (['Asha Rao', 'Bharat Singh', 'Chitra Nair'] as $name) {
            $user = User::create([
                'name' => $name,
                'email' => strtolower(str_replace(' ', '.', $name)).'@student.test',
                'password' => Hash::make('password'),
                'role' => 'student',
            ]);
            $students[] = Student::create([
                'user_id' => $user->id,
                'roll_number' => 'STU'.$user->id,
                'course' => 'B.Tech',
                'department' => 'Computer Science',
                'batch' => '2026',
                'cgpa' => 8.2,
                'skills' => 'PHP, Laravel, MySQL, JavaScript',
                'qualifications' => 'B.Tech in Computer Science',
                'about' => 'Motivated final-year student seeking internships.',
            ]);
        }

        // CHANGE 2a: internships
        // company, title, location, duration, stipend, eligibility, skills, deadline
        $internshipData = [
            ['TechNova Solutions', 'Web Development Intern', 'Pune', '3 months', 15000, 'CGPA >= 6.5, final year', 'PHP, Laravel, MySQL', now()->addMonth()],
            ['GreenLeaf Analytics', 'Web Development Intern', 'Pune', '3 months', 15000, 'CGPA >= 6.5, final year', 'PHP, Laravel, MySQL', now()->addMonth()],
            ['PixelForge Studios', 'Web Development Intern', 'Pune', '3 months', 15000, 'CGPA >= 6.5, final year', 'PHP, Laravel, MySQL', now()->addMonth()],

            ['CodeCrest Labs', 'Web Development Intern', 'Mumbai', '3 months', 12000, 'CGPA >= 6.5, final year', 'HTML, CSS, JavaScript, PHP', '2027-01-10'],
            ['DataWave Systems', 'Python Developer Intern', 'Hyderabad', '3 months', 15000, 'CGPA >= 6.0, 3rd/final year', 'Python, Django, SQL', '2027-01-12'],
            ['PixelNest Studio', 'UI/UX Design Intern', 'Remote', '2 months', 10000, 'CGPA >= 6.0, any year', 'Figma, Wireframing', '2027-01-15'],
            ['InsightEdge Analytics', 'Data Analyst Intern', 'Pune', '3 months', 14000, 'CGPA >= 7.0, final year', 'Excel, SQL, Power BI', '2027-01-18'],
            ['BrandSpark Media', 'Digital Marketing Intern', 'Ahmedabad', '2 months', 8000, 'CGPA >= 6.0, any year', 'SEO, Social Media, Canva', '2027-01-20'],
            ['ByteBridge Tech', 'Laravel/PHP Developer Intern', 'Surat', '6 months', 12000, 'CGPA >= 6.5, 3rd/final year', 'PHP, Laravel, MySQL', '2027-01-22'],
            ['AppVista Solutions', 'Android App Development Intern', 'Bangalore', '4 months', 18000, 'CGPA >= 6.5, final year', 'Kotlin, Android Studio', '2027-01-25'],
            ['SecureNet Infotech', 'Cyber Security Intern', 'Chennai', '3 months', 15000, 'CGPA >= 7.0, final year', 'Networking, Linux, Security basics', '2027-01-28'],
            ['NeuroLogic AI', 'Machine Learning Intern', 'Remote', '6 months', 20000, 'CGPA >= 7.5, final year', 'Python, Pandas, scikit-learn', '2027-01-30'],
            ['WordCraft Studio', 'Content Writing Intern', 'Remote', '2 months', 6000, 'CGPA >= 6.0, any year', 'Writing, Editing, SEO', '2027-02-02'],
            ['TorqueWorks Engineering', 'Mechanical Design Intern', 'Vadodara', '3 months', 10000, 'CGPA >= 6.5, final year', 'AutoCAD, SolidWorks', '2027-02-05'],
            ['PeopleFirst Consulting', 'HR Operations Intern', 'Mumbai', '2 months', 8000, 'CGPA >= 6.0, MBA 1st/2nd year', 'Communication, Recruitment, MS Excel', '2027-02-08'],
        ];

        $internships = [];
        foreach ($internshipData as $idx => [$company, $title, $location, $duration, $stipend, $eligibility, $skills, $deadline]) {
            $internships[] = Internship::create([
                'company_id' => $companies[$company]->id,
                'title' => $title,
                'description' => $title.' position at '.$company.'. Work with the team on real projects.',
                'location' => $location,
                'type' => $idx % 2 === 0 ? 'full-time' : 'part-time',
                'duration' => $duration,
                'stipend' => $stipend,
                'eligibility' => $eligibility,
                'skills' => $skills,
                'deadline' => $deadline,
                'is_published' => true,
            ]);
        }

        // CHANGE 2b: placements
        // company, title, location, salary_package (LPA), eligibility, skills, deadline
        $placementData = [
            ['TechNova Solutions', 'Junior Software Engineer', 'Bangalore', 6.5, 'CGPA >= 7.0', 'Java, Spring, SQL', now()->addMonths(2)],
            ['GreenLeaf Analytics', 'Junior Software Engineer', 'Bangalore', 6.5, 'CGPA >= 7.0', 'Java, Spring, SQL', now()->addMonths(2)],
            ['PixelForge Studios', 'Junior Software Engineer', 'Bangalore', 6.5, 'CGPA >= 7.0', 'Java, Spring, SQL', now()->addMonths(2)],

            ['NexaSoft Technologies', 'Junior Software Engineer', 'Bangalore', 6.0, 'CGPA >= 7.0', 'Java, SQL, OOP', '2027-02-10'],
            ['CloudMatrix Pvt Ltd', 'Full Stack Developer', 'Pune', 7.5, 'CGPA >= 7.0', 'JavaScript, Node.js, React, SQL', '2027-02-12'],
            ['ByteBridge Tech', 'Backend Developer (PHP/Laravel)', 'Ahmedabad', 5.0, 'CGPA >= 6.5', 'PHP, Laravel, MySQL, REST APIs', '2027-02-15'],
            ['DataWave Systems', 'Data Engineer', 'Hyderabad', 9.0, 'CGPA >= 7.5', 'Python, SQL, ETL', '2027-02-18'],
            ['QualityFirst Software', 'QA / Test Engineer', 'Noida', 4.5, 'CGPA >= 6.5', 'Manual Testing, Selenium', '2027-02-20'],
            ['InfraPulse Cloud', 'DevOps Engineer', 'Bangalore', 8.0, 'CGPA >= 7.0', 'Linux, Docker, CI/CD, AWS', '2027-02-22'],
            ['InsightEdge Analytics', 'Business Analyst', 'Mumbai', 6.5, 'CGPA >= 7.0', 'SQL, Excel, Power BI', '2027-02-25'],
            ['LinkSphere Telecom', 'Network Engineer', 'Chennai', 4.5, 'CGPA >= 6.5', 'Networking, Routing, Switching', '2027-02-28'],
            ['TorqueWorks Engineering', 'Graduate Engineer Trainee', 'Vadodara', 4.0, 'CGPA >= 6.5, Mechanical/Electrical', 'AutoCAD, Maintenance', '2027-03-02'],
            ['HelpDesk Pro Services', 'Technical Support Engineer', 'Surat', 3.5, 'CGPA >= 6.0', 'Troubleshooting, Communication', '2027-03-05'],
            ['PixelNest Studio', 'UI Developer (React)', 'Pune', 6.0, 'CGPA >= 7.0', 'React, HTML, CSS, JavaScript', '2027-03-08'],
            ['Meridian Advisory', 'Associate Consultant', 'Gurugram', 7.0, 'CGPA >= 7.0', 'Analysis, Excel, Presentation', '2027-03-10'],
        ];

        $placements = [];
        foreach ($placementData as [$company, $title, $location, $package, $eligibility, $skills, $deadline]) {
            $placements[] = Placement::create([
                'company_id' => $companies[$company]->id,
                'title' => $title,
                'description' => 'Full-time '.$title.' role at '.$company.'.',
                'location' => $location,
                'salary_package' => $package,
                'eligibility' => $eligibility,
                'skills' => $skills,
                'deadline' => $deadline,
                'is_published' => true,
            ]);
        }

        // Top up internships & placements to 85 each (varied types)
        $this->call(BulkOpportunitySeeder::class);

        // Top up registered students to 95 total
        $this->call(BulkStudentSeeder::class);

        // Top up registered companies to 500 total
        $this->call(BulkCompanySeeder::class);

        // Applications: unchanged
        Application::create([
            'student_id' => $students[0]->id,
            'internship_id' => $internships[0]->id,
            'status' => 'shortlisted',
            'cover_letter' => 'I am very interested in this internship.',
            'interview_date' => now()->addWeek(),
            'interview_location' => 'Google Meet',
            'interview_notes' => 'First round technical interview.',
        ]);

        Application::create([
            'student_id' => $students[1]->id,
            'placement_id' => $placements[0]->id,
            'status' => 'applied',
            'cover_letter' => 'I meet the eligibility criteria.',
        ]);

        Application::create([
            'student_id' => $students[2]->id,
            'placement_id' => $placements[1]->id,
            'status' => 'selected',
            'cover_letter' => 'Eager to join your team.',
        ]);

        // Top up applications to 500 total
        $this->call(BulkApplicationSeeder::class);
    }
}