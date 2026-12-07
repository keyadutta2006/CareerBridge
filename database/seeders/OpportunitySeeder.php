<?php

namespace Database\Seeders;

use App\Models\Opportunity;
use Illuminate\Database\Seeder;

class OpportunitySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            // type, title, company, location, min_cgpa, year_requirement, last_date
            ['Internship', 'Web Development Intern', 'CodeCrest Labs', 'Mumbai', 6.5, 'Final year', '2027-01-10'],
            ['Internship', 'Python Developer Intern', 'DataWave Systems', 'Hyderabad', 6.0, '3rd/final year', '2027-01-12'],
            ['Internship', 'UI/UX Design Intern', 'PixelNest Studio', 'Remote', 6.0, 'Any year', '2027-01-15'],
            ['Internship', 'Data Analyst Intern', 'InsightEdge Analytics', 'Pune', 7.0, 'Final year', '2027-01-18'],
            ['Internship', 'Digital Marketing Intern', 'BrandSpark Media', 'Ahmedabad', 6.0, 'Any year', '2027-01-20'],
            ['Internship', 'Laravel/PHP Developer Intern', 'ByteBridge Tech', 'Surat', 6.5, '3rd/final year', '2027-01-22'],
            ['Internship', 'Android App Development Intern', 'AppVista Solutions', 'Bangalore', 6.5, 'Final year', '2027-01-25'],
            ['Internship', 'Cyber Security Intern', 'SecureNet Infotech', 'Chennai', 7.0, 'Final year', '2027-01-28'],
            ['Internship', 'Machine Learning Intern', 'NeuroLogic AI', 'Remote', 7.5, 'Final year', '2027-01-30'],
            ['Internship', 'Content Writing Intern', 'WordCraft Studio', 'Remote', 6.0, 'Any year', '2027-02-02'],
            ['Internship', 'Mechanical Design Intern', 'TorqueWorks Engineering', 'Vadodara', 6.5, 'Final year', '2027-02-05'],
            ['Internship', 'HR Operations Intern', 'PeopleFirst Consulting', 'Mumbai', 6.0, 'MBA 1st/2nd year', '2027-02-08'],

            ['Placement', 'Junior Software Engineer', 'NexaSoft Technologies', 'Bangalore', 7.0, null, '2027-02-10'],
            ['Placement', 'Full Stack Developer', 'CloudMatrix Pvt Ltd', 'Pune', 7.0, null, '2027-02-12'],
            ['Placement', 'Backend Developer (PHP/Laravel)', 'ByteBridge Tech', 'Ahmedabad', 6.5, null, '2027-02-15'],
            ['Placement', 'Data Engineer', 'DataWave Systems', 'Hyderabad', 7.5, null, '2027-02-18'],
            ['Placement', 'QA / Test Engineer', 'QualityFirst Software', 'Noida', 6.5, null, '2027-02-20'],
            ['Placement', 'DevOps Engineer', 'InfraPulse Cloud', 'Bangalore', 7.0, null, '2027-02-22'],
            ['Placement', 'Business Analyst', 'InsightEdge Analytics', 'Mumbai', 7.0, null, '2027-02-25'],
            ['Placement', 'Network Engineer', 'LinkSphere Telecom', 'Chennai', 6.5, null, '2027-02-28'],
            ['Placement', 'Graduate Engineer Trainee', 'TorqueWorks Engineering', 'Vadodara', 6.5, 'Mechanical/Electrical', '2027-03-02'],
            ['Placement', 'Technical Support Engineer', 'HelpDesk Pro Services', 'Surat', 6.0, null, '2027-03-05'],
            ['Placement', 'UI Developer (React)', 'PixelNest Studio', 'Pune', 7.0, null, '2027-03-08'],
            ['Placement', 'Associate Consultant', 'Meridian Advisory', 'Gurugram', 7.0, null, '2027-03-10'],
        ];

        foreach ($rows as [$type, $title, $company, $location, $cgpa, $year, $date]) {
            Opportunity::updateOrCreate(
                ['type' => $type, 'title' => $title, 'company' => $company],
                [
                    'location' => $location,
                    'min_cgpa' => $cgpa,
                    'year_requirement' => $year,
                    'last_date' => $date,
                ]
            );
        }
    }
}