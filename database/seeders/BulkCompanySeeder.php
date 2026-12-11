<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BulkCompanySeeder extends Seeder
{
    public function run(): void
    {
        $prefixes = [
            'Tech', 'Data', 'Pixel', 'Code', 'Cloud', 'Smart', 'Next', 'Blue',
            'Green', 'Orbit', 'Quantum', 'Vertex', 'Apex', 'Prime', 'Global', 'United',
            'Silver', 'Golden', 'Bright', 'Swift', 'Rapid', 'Core', 'Hyper', 'Mega',
            'Ultra', 'Pro', 'Elite', 'Vivid', 'Lucid', 'Nimble',
        ];
        $middles = [
            'Wave', 'Crest', 'Forge', 'Bridge', 'Matrix', 'Sphere', 'Logic', 'Works',
            'Labs', 'Soft', 'Edge', 'Hub', 'Point', 'Nest', 'Craft', 'Vista',
            'Net', 'Link', 'Byte', 'Minds',
        ];
        $suffixes = [
            'Solutions', 'Technologies', 'Systems', 'Labs', 'Studio',
            'Consulting', 'Infotech', 'Services', 'Enterprises', 'Pvt Ltd',
        ];

        $industries = [
            'IT Services', 'Software Development', 'Data Analytics', 'Digital Marketing',
            'Cyber Security', 'AI & ML', 'Cloud Services', 'Consulting',
            'Telecom', 'Engineering', 'Media & Design', 'E-commerce',
        ];
        $locations = [
            'Pune', 'Mumbai', 'Bangalore', 'Hyderabad', 'Chennai', 'Delhi',
            'Ahmedabad', 'Surat', 'Vadodara', 'Noida', 'Gurugram', 'Remote',
            'Kolkata', 'Jaipur', 'Kochi', 'Indore', 'Lucknow', 'Nagpur',
        ];
        $descriptionTemplates = [
            '%s is a growing company in the %s sector.',
            '%s builds modern products and services for clients across India.',
            '%s is a product-focused company hiring fresh talent.',
            '%s provides technology services with a strong learning culture.',
        ];

        // Keep generated names distinct from existing companies
        $usedNames = Company::pluck('name')->map(fn ($name) => Str::lower($name))->all();

        for ($n = Company::count(); $n < 500; $n++) {
            // Mixed-radix combination of name parts guarantees unique names
            $a = $n % count($prefixes);
            $b = intdiv($n, count($prefixes)) % count($middles);
            $c = intdiv($n, count($prefixes) * count($middles)) % count($suffixes);

            do {
                $name = $prefixes[$a].$middles[$b].' '.$suffixes[$c];
                if (in_array(Str::lower($name), $usedNames, true)) {
                    $b = ($b + 1) % count($middles);
                    if ($b === 0) {
                        $c = ($c + 1) % count($suffixes);
                    }
                }
            } while (in_array(Str::lower($name), $usedNames, true));

            $usedNames[] = Str::lower($name);

            $user = User::create([
                'name' => $name,
                // Number suffix guarantees a unique email on every re-run/index
                'email' => Str::slug($name).($n + 1).'@company.test',
                'password' => Hash::make('password'),
                'role' => 'company',
            ]);

            $industry = $industries[$n % count($industries)];
            $location = $locations[($n * 7) % count($locations)];

            Company::create([
                'user_id' => $user->id,
                'name' => $name,
                'industry' => $industry,
                'location' => $location,
                'website' => 'https://example.com',
                'description' => sprintf($descriptionTemplates[$n % count($descriptionTemplates)], $name, Str::lower($industry)),
                'is_verified' => $n % 4 !== 0,
                'phone' => '020-555'.str_pad((string) $n, 4, '0', STR_PAD_LEFT),
                'address' => $location.', India',
            ]);
        }
    }
}
