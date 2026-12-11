<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Internship;
use App\Models\Placement;
use Illuminate\Database\Seeder;

class BulkOpportunitySeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::orderBy('id')->get();

        if ($companies->isEmpty()) {
            return;
        }

        $locations = [
            'Pune', 'Mumbai', 'Bangalore', 'Hyderabad', 'Chennai',
            'Delhi', 'Ahmedabad', 'Surat', 'Vadodara', 'Noida',
            'Gurugram', 'Remote', 'Kolkata', 'Jaipur', 'Kochi',
        ];

        // ---- Internships: top up to 85 total ----
        // domain => skills
        $internshipDomains = [
            'Web Development' => 'HTML, CSS, JavaScript, PHP',
            'Frontend Development' => 'React, JavaScript, CSS, Tailwind CSS',
            'Backend Development' => 'Node.js, Express, MySQL, REST APIs',
            'Mobile App Development' => 'Flutter, Dart, Firebase',
            'UI/UX Design' => 'Figma, Wireframing, Prototyping',
            'Data Analytics' => 'Excel, SQL, Power BI, Python',
            'Machine Learning' => 'Python, Pandas, scikit-learn',
            'Artificial Intelligence' => 'Python, TensorFlow, Deep Learning',
            'Cyber Security' => 'Networking, Linux, Security Basics',
            'Cloud Computing' => 'AWS, Azure, Docker Basics',
            'DevOps' => 'Git, CI/CD, Linux, Docker',
            'Digital Marketing' => 'SEO, Social Media, Google Analytics',
            'Content Writing' => 'Writing, Editing, SEO',
            'Human Resources' => 'Recruitment, Communication, MS Excel',
            'Business Development' => 'Sales, CRM, Market Research',
            'Quality Assurance' => 'Manual Testing, Selenium, Bug Tracking',
            'Database Administration' => 'MySQL, PostgreSQL, Query Optimization',
        ];
        $internshipSuffixes = ['Intern', 'Trainee', 'Associate Intern', 'Junior Intern', 'Specialist Intern'];
        $internshipTypes = ['internship', 'part-time', 'full-time'];
        $durations = ['2 months', '3 months', '4 months', '6 months'];
        $eligibilities = [
            'CGPA >= 6.0, any year',
            'CGPA >= 6.5, 3rd/final year',
            'CGPA >= 7.0, final year',
            'CGPA >= 6.0, any branch',
        ];

        $domains = array_keys($internshipDomains);
        $domainCount = count($domains);

        for ($n = Internship::count(); $n < 85; $n++) {
            $domain = $domains[$n % $domainCount];
            $suffix = $internshipSuffixes[intdiv($n, $domainCount)];
            $title = $domain.' '.$suffix;
            $company = $companies[$n % $companies->count()];

            Internship::create([
                'company_id' => $company->id,
                'title' => $title,
                'description' => $title.' opportunity at '.$company->name.'. Work with the team on real projects and build in-demand skills: '.$internshipDomains[$domain].'.',
                'location' => $locations[($n * 5) % count($locations)],
                'type' => $internshipTypes[$n % count($internshipTypes)],
                'duration' => $durations[$n % count($durations)],
                'stipend' => 6000 + (($n * 7) % 15) * 1000,
                'eligibility' => $eligibilities[$n % count($eligibilities)],
                'skills' => $internshipDomains[$domain],
                'deadline' => now()->addDays(20 + $n * 3),
                'is_published' => true,
            ]);
        }

        // ---- Placements: top up to 85 total ----
        // domain => skills
        $placementDomains = [
            'Software Development' => 'Java, Spring, SQL',
            'Full Stack Development' => 'JavaScript, Node.js, React, SQL',
            'Backend Development' => 'PHP, Laravel, MySQL, REST APIs',
            'Frontend Development' => 'React, HTML, CSS, JavaScript',
            'Mobile App Development' => 'Kotlin, Flutter, Android Studio',
            'Data Engineering' => 'Python, SQL, ETL',
            'Data Science' => 'Python, ML, Statistics, SQL',
            'Business Analytics' => 'SQL, Excel, Power BI',
            'Cyber Security' => 'Networking, Linux, Penetration Testing basics',
            'Cloud Engineering' => 'AWS, Docker, Kubernetes basics',
            'DevOps' => 'Linux, Docker, CI/CD, AWS',
            'Quality Assurance' => 'Manual Testing, Selenium, Automation',
            'UI/UX Design' => 'Figma, Design Systems, Prototyping',
            'Digital Marketing' => 'SEO, Performance Marketing, Analytics',
            'Technical Support' => 'Troubleshooting, Communication, Ticketing',
            'Network Engineering' => 'Networking, Routing, Switching',
            'Product Management' => 'Analysis, Excel, Presentation, Roadmapping',
        ];
        $placementSuffixes = ['Engineer', 'Developer', 'Associate', 'Specialist', 'Trainee'];
        $placementDomainsList = array_keys($placementDomains);
        $placementDomainCount = count($placementDomainsList);

        for ($n = Placement::count(); $n < 85; $n++) {
            $domain = $placementDomainsList[$n % $placementDomainCount];
            $suffix = $placementSuffixes[intdiv($n, $placementDomainCount)];
            $title = $domain.' '.$suffix;
            $company = $companies[($n * 3) % $companies->count()];

            Placement::create([
                'company_id' => $company->id,
                'title' => $title,
                'description' => 'Full-time '.$title.' role at '.$company->name.'.',
                'location' => $locations[($n * 4) % count($locations)],
                'salary_package' => 3.5 + (($n * 3) % 18) * 0.5,
                'eligibility' => $eligibilities[$n % count($eligibilities)],
                'skills' => $placementDomains[$domain],
                'deadline' => now()->addDays(30 + $n * 3),
                'is_published' => true,
            ]);
        }
    }
}
