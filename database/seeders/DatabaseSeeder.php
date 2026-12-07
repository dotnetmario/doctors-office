<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // users, 
        // practice_patients, patient_profiles, 
        // organizations, organization_members
        // doctor_specialties, doctor_profiles
        // specialties, 

        // users
        // 'first_name', 'last_name', 'phone', 'status', 'email', 'password', 'terms_and_privacy'
        $users = [];
        for ($i = 0; $i < 100; $i++) {
            $users[] = DB::table('users')->insertGetId([
                'first_name' => fake()->firstName,
                'last_name' => fake()->lastName,
                'phone' => fake()->phoneNumber(),
                'email' => fake()->email,
                'password' => Hash::make('password'),
                'terms_and_privacy' => 1,
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now()
            ]);
        }

        // name slug	type	email	phone	address	city	status	created_at	updated_at	deleted_at
        $organizations = [];
        for ($i = 0; $i < 10; $i++) {
            $name = fake()->firstName . '-' . fake()->streetName;
            $organizations[] = DB::table('organizations')->insertGetId([
                'name' => $name,
                'slug' => str_replace(' ', '', $name) . '-' .fake()->macAddress,
                'type' => 'individual',
                'email' => fake()->email,
                'phone' => fake()->phoneNumber,
                'address' => fake()->address,
                'city' => fake()->city,
                'status' => 'active',
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now()
            ]);
        }

        // specialties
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
        foreach ($users as $key => $user) {
            // doctors
            if ($key < 9) {
                $docProf = DB::table('doctor_profiles')->insertGetId([
                    'user_id' => $user,
                    'professional_title' => 'Docteur Specialist',
                    'license_number' => fake()->macAddress,
                    'biography' => fake()->paragraphs(rand(3, 5), true),
                    'years_experience' => rand(2, 20),
                    'verification_status' => 'verified',
                    'verified_at' => \Carbon\Carbon::now(),
                    'created_at' => \Carbon\Carbon::now(),
                    'updated_at' => \Carbon\Carbon::now()
                ]);
                // doctor_profile_id	specialty_id	created_at	updated_at	
                $max = rand(2, 5);
                for ($i = 0; $i < $max; $i++) {
                    $docSpec = DB::table('doctor_specialties')->insertGetId([
                        'doctor_profile_id' => $docProf,
                        'specialty_id' => $specialties[rand(0, count($specialties) - 1)],
                        'created_at' => \Carbon\Carbon::now(),
                        'updated_at' => \Carbon\Carbon::now()
                    ]);
                }
                $docSpec = DB::table('organization_members')->insertGetId([
                    'user_id' => $user,
                    'organization_id' => $organizations[rand(0, count($organizations) - 1)],
                    'title' => fake()->jobTitle,
                    'status' => 'active',
                    'joined_at' => \Carbon\Carbon::now(),
                    'created_at' => \Carbon\Carbon::now(),
                    'updated_at' => \Carbon\Carbon::now()
                ]);

                $doctors[] = $docProf;
            } else { // patients
                // 	id	user_id	first_name	last_name	date_of_birth	phone	
                // email	gender	created_at	updated_at	deleted_at	
                $patProf = DB::table('patient_profiles')->insertGetId([
                    'user_id' => rand(0, 5) > 2 ? null : $user,
                    'first_name' => fake()->firstName,
                    'last_name' => fake()->lastName,
                    'date_of_birth' => fake()->date(),
                    'phone' => fake()->phoneNumber,
                    'email' => fake()->email,
                    'gender' => rand(0, 1) > 0 ? 'male' : 'female',
                    'created_at' => \Carbon\Carbon::now(),
                    'updated_at' => \Carbon\Carbon::now()
                ]);

                // organization_id	patient_profile_id	created_by	reference_number	
                // status	first_visit_at	last_visit_at	created_at	updated_at	deleted_at	
                $max = rand(2, 5);
                for ($i = 0; $i < $max; $i++) {
                    $pracPat = DB::table('practice_patients')->insertGetId([
                        'organization_id' => $organizations[rand(0, count($organizations) - 1)],
                        'patient_profile_id' => $patProf,
                        'created_by' => $doctors[rand(0, count($doctors) - 1)] ?? 1,

                        'reference_number' => substr(fake()->macAddress, 0, 7),
                        'status' => 'active',
                        'first_visit_at' => \Carbon\Carbon::now()->subDays(rand(10, 30)),
                        'last_visit_at' => \Carbon\Carbon::now()->subDays(rand(0, 10)),
                        'created_at' => \Carbon\Carbon::now(),
                        'updated_at' => \Carbon\Carbon::now()
                    ]);
                }
            }
        }
    }
}
