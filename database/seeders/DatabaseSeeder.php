<?php

namespace Database\Seeders;

use App\Core\Helpers\Helper;
use App\Models\PracticePatient;
use App\Models\User;
use Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // users
        // 'first_name', 'last_name', 'phone', 'status', 'email', 'password', 'terms_and_privacy'
        $this->command->info('Seeding users...');
        $users = [];
        for ($i = 0; $i < 20; $i++) {
            $users[] = DB::table('users')->insertGetId([
                'first_name' => fake()->firstName,
                'last_name' => fake()->lastName,
                'phone' => $this->fakeMoroccanPhone(),// fake()->phoneNumber(),
                'role' => $i < 10 ? 'doctor' : 'patient',
                'email' => fake()->email,
                'password' => Hash::make('password'),
                'terms_and_privacy' => 1,
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now()
            ]);
        }


        // name slug	type	email	phone	address	city	status	created_at	updated_at	deleted_at
        $this->command->info('Seeding organizations...');
        $organizations = [];
        for ($i = 0; $i < 20; $i++) {
            $name = fake()->firstName . '-' . fake()->streetName;
            $organizations[] = DB::table('organizations')->insertGetId([
                'name' => $name,
                'slug' => str_replace(' ', '', $name) . '-' . str_replace(':', '', fake()->macAddress),
                'type' => 'individual',
                'email' => fake()->email,
                'phone' => $this->fakeMoroccanPhone(), // fake()->phoneNumber,
                'address' => fake()->address,
                'city' => fake()->city,
                'status' => rand(0, 5) < 2 ? 'suspended' : 'active', //active, suspended
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now()
            ]);
        }

        // specialties
        $this->command->info('Seeding specialties...');
        $specialtiesValues = [
            'Family medicine',
            'Pediatrics',
            'OB/GYN',
            'Emergency medicine',
            'Cardiology',
            'Dermatology',
            'Gastroenterology',
            'Neurology',
            'Nephrology',
            'Psychiatry',
            'Urology',
            'Neurosurgery'
        ];
        // name	slug	created_at	updated_at	deleted_at	
        $specialties = [];
        foreach ($specialtiesValues as $sp) {
            $specialties[] = DB::table('specialties')->insertGetId([
                'name' => $sp,
                'slug' => str_replace(' ', '-', $sp),
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now()
            ]);
        }


        // doctor_specialties, doctor_profiles
        $doctors = [];
        // practice_patients, patient_profiles, 
        $patients = [];
        $preferredContact = ['phone', 'email', 'sms', 'whatsapp'];
        // doctors
        $this->command->info('Seeding doctors...');
        foreach ($users as $key => $user) {
            $docProf = DB::table('doctor_profiles')->insertGetId([
                'user_id' => $user,
                'professional_title' => 'Docteur ' . fake()->jobTitle,
                'license_number' => str_replace(':', '', fake()->macAddress),
                'biography' => fake()->paragraphs(rand(3, 5), true),
                'years_experience' => rand(2, 20),
                'verification_status' => 'verified',
                'verified_at' => \Carbon\Carbon::now(),
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now()
            ]);
            // doctor_profile_id	specialty_id	created_at	updated_at	
            $max = rand(2, count($specialties) - 1);
            $sps = array_rand($specialties, $max);

            if ($key == 0) {
                $this->command->info('Seeding doctor_specialties...');
            }
            foreach ($sps as $kk => $s) {
                if ($s <= 0) {
                    continue;
                }
                $docSpec = DB::table('doctor_specialties')->insertGetId([
                    'doctor_profile_id' => $docProf,
                    'specialty_id' => $s,
                    'created_at' => \Carbon\Carbon::now(),
                    'updated_at' => \Carbon\Carbon::now()
                ]);
            }
            // $max = rand(2, count($organizations) - 1);
            // $orgs = array_rand($organizations, $max);
            if ($key == 0) {
                $this->command->info('Seeding organization_members...');
            }
            $docSpec = DB::table('organization_members')->insertGetId([
                'user_id' => $user,
                // 'organization_id' => $organizations[rand(0, count($organizations) - 1)],
                'organization_id' => $organizations[$key],
                'title' => 'Specialist ' . fake()->jobTitle,
                'status' => (rand(0, 5) > 2) ? 'active' : (rand(0, 1) < 1 ? 'invited' : 'suspended'),
                'joined_at' => \Carbon\Carbon::now(),
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now()
            ]);

            $doctors[] = $docProf;
        }

        $this->command->info('Seeding Patients...');
        for ($i = 0; $i < 2000; $i++) {
            $pracPat = DB::table('practice_patients')->insertGetId([
                'organization_id' => $organizations[rand(0, count($organizations) - 1)],
                'created_by' => $doctors[rand(0, count($doctors) - 1)] ?? 1,

                'first_name' => fake()->firstName,
                'last_name' => fake()->lastName,
                'date_of_birth' => fake()->date(),
                'phone' => $this->fakeMoroccanPhone(),// fake()->phoneNumber,
                'address' => fake()->address,
                'email' => fake()->email,
                'gender' => rand(0, 1) > 0 ? 'male' : 'female',
                'preferred_contact' => $preferredContact[rand(0, 3)],
                'insurance' => fake()->domainName,
                'insurance_number' => str_replace(':', '', fake()->macAddress),

                // 'reference' => 'PAT-' . substr(str_replace(':', '', fake()->macAddress), 0, 6),
                'reference' => PracticePatient::createUniqueReference(),
                'status' => rand(0, 5) < 2 ? 'archived' : 'active',
                'first_visit_at' => \Carbon\Carbon::now()->subDays(rand(20, 60)),
                'last_visit_at' => \Carbon\Carbon::now()->subDays(rand(0, 10)),
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now()
            ]);
        }
    }


    private function fakeMoroccanPhone(): string
    {
        $prefix = random_int(0, 1) === 0 ? '+212' : '0';
        $secondDigit = random_int(0, 1) === 0 ? '6' : '7';
        // $remaining = str_repeat('0', 8); // 8 random digits

        // Optionally add spaces (the regex allows optional spaces before each digit)
        $useSpaces = random_int(0, 1) === 0;

        $phone = null;
        if ($useSpaces) {
            $digits = $secondDigit . implode(' ', str_split(fake()->numerify(str_repeat('#', 8))));
            $phone = $prefix . ' ' . $digits;
        }

        $phone = $prefix . $secondDigit . fake()->numerify(str_repeat('#', 8));

        return Helper::normalizePhoneNumber($phone);
    }
}
