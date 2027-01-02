<?php

namespace Database\Seeders;

use App\Core\Helpers\Helper;
use App\Models\DoctorProfile;
use App\Models\PracticePatient;
use App\Models\User;
use Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */



    public function run(): void
    {
        $this->command->info('Droping tables...');
        // DB::statement('DROP TABLE IF EXISTS `appointments`, `appointment_preferences`, `appointment_types`, `availability_exceptions`, `cache`, `cache_locks`, `consultations`, `consultation_documents`, `consultation_summaries`, `doctor_profiles`, `doctor_specialties`, `failed_jobs`, `jobs`, `job_batches`, `migrations`, `model_has_permissions`, `model_has_roles`, `organizations`, `organization_members`, `passkeys`, `password_reset_tokens`, `patient_notes`, `patient_records`, `permissions`, `practice_patients`, `roles`, `role_has_permissions`, `sessions`, `specialties`, `users`, `working_hours`;');
        DB::statement('DROP TABLE `appointments`, `appointment_preferences`, `appointment_types`, `availability`, `availability_exceptions`, `cache`, `cache_locks`, `consultations`, `consultation_documents`, `consultation_summaries`, `doctor_profiles`, `doctor_specialties`, `failed_jobs`, `jobs`, `job_batches`, `migrations`, `model_has_permissions`, `model_has_roles`, `organizations`, `organization_members`, `passkeys`, `password_reset_tokens`, `patient_notes`, `patient_records`, `permissions`, `practice_patients`, `roles`, `role_has_permissions`, `sessions`, `specialties`, `users`, `working_hours`;');

        $this->command->info('Running migration...');
        Artisan::call('migrate');

        // users / doctors
        $this->command->info('Seeding users...');
        $users = $this->createUsers(50);
        // organizations
        $this->command->info('Seeding organizations...');
        $organizations = $this->createOrganizations(10);

        // specialties
        $this->command->info('Seeding specialties...');
        $specialties = $this->createSpecialties();


        $doctorData = [];
        $this->command->info('Seeding doctors...');
        $doctorProfiles = $this->createDoctors($users, $doctorData);

        $this->command->info('Seeding doctor_specialties...');
        $doctorSpecialities = $this->assignDoctorSpecialties($doctorProfiles, $specialties, $doctorData);

        $this->command->info('Seeding organization_members...');
        $organizationMembers = $this->assignOrganizationMembers($organizations, $doctorData);

        $this->command->info('Seeding availability...');
        $this->createAvailability($doctorData);

        $this->command->info('Seeding Patients...');
        $practicePatients = $this->createPracticePatients($doctorProfiles, $doctorData);

        // appointments
        $this->command->info('Seeding Appointments...');
        $appointments = $this->createAppointments($doctorData);

        // patient records
        $this->command->info('Seeding Patient records...');
        $patientRecords = $this->createPatientRecords($doctorData);

        $this->command->info('DONE!!!');
    }

    private function createUsers($count = 20): array
    {
        $users = [];
        for ($i = 0; $i < $count; $i++) {
            $users[] = DB::table('users')->insertGetId([
                'first_name' => fake()->firstName,
                'last_name' => fake()->lastName,
                'phone' => $this->fakeMoroccanPhone(),
                'role' => $i < 10 ? 'doctor' : 'patient',
                'email' => fake()->email,
                'password' => Hash::make('password'),
                'terms_and_privacy' => 1,
                // 'created_at' => \Carbon\Carbon::now(),
                // 'updated_at' => \Carbon\Carbon::now()
                'created_at' => \Carbon\Carbon::now()->subDays(rand(1, 60)),
                'updated_at' => \Carbon\Carbon::now()->subDays(rand(1, 60))
            ]);
        }

        return $users;
    }

    private function createOrganizations($count = 10)
    {
        $organizations = [];
        for ($i = 0; $i < $count; $i++) {
            $name = fake()->firstName . '-' . fake()->streetName;
            $organizations[] = DB::table('organizations')->insertGetId([
                'name' => $name,
                'slug' => str_replace(' ', '', $name) . '-' . str_replace(':', '', fake()->macAddress),
                'type' => 'individual',
                'email' => fake()->email,
                'phone' => $this->fakeMoroccanPhone(),
                'address' => fake()->address,
                'city' => fake()->city,
                'status' => rand(0, 5) < 2 ? 'suspended' : 'active',
                'latitude' => fake()->latitude,
                'longitude' => fake()->longitude,
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now()
            ]);
        }

        return $organizations;
    }

    private function createSpecialties()
    {
        $specialtiesValues = [
            'Family medicine' => 'specialties/outpatient',
            'Pediatrics' => 'specialties/pediatrics',
            'OB/GYN' => 'specialties/gynecology',
            'Emergency medicine' => 'specialties/accident-and-emergency',
            'Cardiology' => 'specialties/cardiology',
            'Dermatology' => 'specialties/dermatology',
            'Gastroenterology' => 'specialties/gastroenterology',
            'Neurology' => 'specialties/neurosurgery',
            'Nephrology' => 'specialties/nephrology',
            'Psychiatry' => 'specialties/psychology',
            'Urology' => 'specialties/urology',
            'Neurosurgery' => 'specialties/neurosurgery',
        ];

        $specialties = [];
        foreach ($specialtiesValues as $sp => $icon) {
            $specialties[] = DB::table('specialties')->insertGetId([
                'name' => $sp,
                'description' => fake()->paragraph(),
                'slug' => str_replace(' ', '-', $sp),
                'icon' => $icon,

                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now()
            ]);
        }

        return $specialties;
    }

    private function createDoctors($users, &$doctorData)
    {
        $languages = ['Arabic', 'French', 'English', 'German', 'Spanish'];
        $services = [
            ['name' => 'Routine check-up / Annual physical', 'description' => 'Comprehensive assessment of overall health, including vital signs, medical history review, and baseline screening.'],
            ['name' => 'Preventive care & screenings', 'description' => 'Early detection of conditions like cancer, heart disease, and diabetes through tests such as mammograms, colonoscopies, and cholesterol checks.'],
            ['name' => 'Vaccinations & immunizations', 'description' => 'Administration of vaccines (flu, hepatitis, HPV, tetanus, etc.) to protect against infectious diseases.'],
            ['name' => 'Acute illness treatment', 'description' => 'Diagnosis and treatment of short-term conditions like infections, flu, sore throat, sprains, and minor injuries.'],
            ['name' => 'Laboratory & diagnostic testing', 'description' => 'Ordering and interpreting blood tests, urine tests, biopsies, and other lab work to identify or monitor conditions.'],
            ['name' => 'Pediatric care', 'description' => 'Well-child visits, growth monitoring, developmental assessments, and childhood immunizations.'],
            ['name' => 'Geriatric care', 'description' => 'Age-appropriate assessments, medication management, cognitive screening, and fall prevention for older adults.'],
            ['name' => 'Lifestyle & health counseling', 'description' => 'Guidance on nutrition, exercise, weight management, smoking cessation, and sleep.'],
            ['name' => 'Allergy testing & treatment', 'description' => 'Identifying allergens and managing conditions through immunotherapy or medication.'],
            ['name' => 'Rehabilitation & physical therapy', 'description' => 'Restoring movement and function after injury, surgery, or illness.'],
            ['name' => 'Palliative & end-of-life care', 'description' => 'Pain and symptom management for seriously ill patients, including hospice support.']
        ];

        // $docId = DB::table('doctor_profiles')->insertGetId([
        //     'user_id' => $user,
        //     'professional_title' => 'Docteur ' . fake()->jobTitle,
        //     'license_number' => str_replace(':', '', fake()->macAddress),
        //     'biography' => fake()->paragraphs(rand(3, 5), true),
        //     'years_experience' => rand(2, 20),
        //     'verification_status' => 'verified',
        //     'verified_at' => \Carbon\Carbon::now(),
        //     // 'created_at' => \Carbon\Carbon::now(),
        //     // 'updated_at' => \Carbon\Carbon::now()
        //     'created_at' => \Carbon\Carbon::now()->subDays(rand(1, 60)),
        //     'updated_at' => \Carbon\Carbon::now()->subDays(rand(1, 60))
        // ]);
        $doctorProfiles = [];
        foreach ($users as $key => $user) {
            $education = collect(range(1, fake()->numberBetween(1, 5)))
                ->map(fn() => [
                    'degree' => fake()->randomElement([
                        'Doctor en Médecine',
                        'Diplôme d\'Études Spécialisées',
                        'Chef de Clinique',
                        'Chargé de Cours',
                        'Doctorat',
                        'Master',
                    ]),
                    'institution' => fake()->randomElement([
                        'Mohammed V University, Rabat',
                        'Hassan II University, Casablanca',
                        'Sidi Mohamed Ben Abdellah University, Fes',
                        'Cadi Ayyad University, Marrakech',
                        'Mohammed VI University of Health Sciences, Casablanca',
                        'Ibn Zohr University, Agadir',
                        'Abdelmalek Essaadi University, Tangier',
                        'CHU Ibn Sina, Rabat',
                        'CHU Ibn Rochd, Casablanca',
                        'CHU Hassan II, Fes',
                        'CHU Mohammed VI, Marrakech',
                        'Cheikh Zaid Hospital, Rabat',
                        'Cheikh Khalifa Hospital, Casablanca',
                        'Hôpital Militaire Mohammed V, Rabat',
                        'Institut National d\'Oncologie, Rabat',
                    ]),
                    'year' => fake()->numberBetween(1985, 2025),
                ])
                ->values()
                ->toArray();

            $slug = DoctorProfile::generateSlug(
                User::find((int) $user)->name
            );

            $doc = DoctorProfile::create([
                'user_id' => $user,
                'slug' => $slug,
                'professional_title' => 'Docteur ' . fake()->jobTitle,
                'license_number' => str_replace(':', '', fake()->macAddress),
                'biography' => fake()->paragraphs(rand(3, 5), true),
                'years_experience' => rand(2, 20),
                'location' => fake()->address,

                'services' => collect($services)->random(fake()->numberBetween(1, 10))->toArray(),
                'languages' => collect($languages)->random(fake()->numberBetween(1, 4))->toArray(),
                'education' => $education,

                'verification_status' => 'verified',
                'verified_at' => \Carbon\Carbon::now(rand(1, 60)),
                'created_at' => \Carbon\Carbon::now()->subDays(rand(1, 60)),
                'updated_at' => \Carbon\Carbon::now()->subDays(rand(1, 60))
            ]);
            $docId = $doc->id;
            $doctorProfiles[] = $docId;

            $doctorData[$docId]['user_id'] = $user;
        }

        return $doctorProfiles;
    }

    private function assignDoctorSpecialties($doctorProfiles, $specialties, &$doctorData)
    {
        $doctorSpecialties = [];
        foreach ($doctorProfiles as $key => $doc) {
            $spCount = rand(4, count($specialties) - 1);
            $spcs = array_rand($specialties, $spCount);

            foreach ($spcs as $kk => $s) {
                if ($s <= 0) {
                    continue;
                }
                $id = DB::table('doctor_specialties')->insertGetId([
                    'doctor_profile_id' => $doc,
                    'specialty_id' => $s,
                    'created_at' => \Carbon\Carbon::now(),
                    'updated_at' => \Carbon\Carbon::now()
                ]);

                $doctorSpecialties[$doc][] = $id;

                $doctorData[$doc]['specialties'][] = $s;
            }

        }

        return $doctorSpecialties;
    }

    // private function assignOrganizationMembers($users, $organizations, &$doctorData)
    private function assignOrganizationMembers($organizations, &$doctorData)
    {
        $organizationMembers = [];
        foreach ($doctorData as $key => $doc) {
            $orgCount = rand(2, count($organizations) - 1);
            $orgs = array_rand($organizations, $orgCount);

            foreach ($orgs as $kk => $o) {
                if ($o <= 0) {
                    continue;
                }

                $id = DB::table('organization_members')->insertGetId([
                    'user_id' => $doc['user_id'],
                    // doctor id starts at one
                    'organization_id' => $o,
                    'title' => 'Specialist ' . fake()->jobTitle,
                    'status' => (rand(0, 5) > 2) ? 'active' : (rand(0, 1) < 1 ? 'invited' : 'suspended'),
                    'joined_at' => \Carbon\Carbon::now(),
                    'created_at' => \Carbon\Carbon::now(),
                    'updated_at' => \Carbon\Carbon::now()
                ]);

                $organizationMembers[$doc['user_id']][] = $id;

                // at the start all the users are doctors, and user ids are the same as doctor ids
                // user_id = doctor_id
                // $doctorData[$key]['organization'][] = $o;
                $doctorData[$key]['organization'][$o] = [];
            }
        }

        return $organizationMembers;
    }

    private function createPracticePatients($doctorProfiles, &$doctorData)
    {
        $preferredContact = ['phone', 'email', 'sms', 'whatsapp'];
        $count = rand(20, 50);

        $practicePatients = [];
        foreach ($doctorData as $key => $doc) {
            foreach ($doc['organization'] as $orgId => $org) {
                for ($i = 0; $i < $count; $i++) {
                    // $organization_id = $doc['organization'][rand(0, count($doc['organization']) - 1)];

                    $pracPat = DB::table('practice_patients')->insertGetId([
                        // 'organization_id' => (int) $doctorData[$doc]['organization'],
                        'organization_id' => $orgId,
                        'created_by' => $doc['user_id'],

                        'first_name' => fake()->firstName,
                        'last_name' => fake()->lastName,
                        'date_of_birth' => fake()->date(),
                        'phone' => $this->fakeMoroccanPhone(),
                        'address' => fake()->address,
                        'email' => fake()->email,
                        'gender' => rand(0, 1) > 0 ? 'male' : 'female',
                        'preferred_contact' => $preferredContact[rand(0, 3)],
                        'insurance' => fake()->domainName,
                        'insurance_number' => str_replace(':', '', fake()->macAddress),

                        'reference' => PracticePatient::createUniqueReference(),
                        'status' => rand(0, 5) < 2 ? 'archived' : 'active',
                        'first_visit_at' => \Carbon\Carbon::now()->subDays(rand(20, 60)),
                        'last_visit_at' => \Carbon\Carbon::now()->subDays(rand(0, 10)),
                        // 'created_at' => \Carbon\Carbon::now(),
                        // 'updated_at' => \Carbon\Carbon::now()
                        'created_at' => \Carbon\Carbon::now()->subDays(rand(1, 60)),
                        'updated_at' => \Carbon\Carbon::now()->subDays(rand(1, 60))
                    ]);

                    // $doctorData[$key]['patients'][$pracPat] = [];
                    $doctorData[$key]['patients'][$orgId][$pracPat] = [];

                    $practicePatients[] = $pracPat;
                }
            }
        }

        return $practicePatients;
    }


    private function createAvailability(&$doctorData)
    {
        $schedules = [
            ['08:00', '18:00'],
            ['09:00', '19:00'],
            ['08:00', '16:00'],
            ['10:00', '20:00'],
        ];

        $satSchedules = [
            ['09:00', '15:00'],
            ['09:00', '14:00'],
        ];
        // $doctorData[$key]['organization'][] = $o;
        foreach ($doctorData as $docId => $doc) {
            foreach ($doc['organization'] as $orgId => $org) {
                // $day = rand(0, 6);
                for ($i = 0; $i < 7; $i++) {
                    // Sunday (0) is closed, Saturday (6) is half-day
                    if ($i === 0)
                        continue;

                    [$start, $end] = $i === 6
                        ? $satSchedules[array_rand($satSchedules)]
                        : $schedules[array_rand($schedules)];

                    $avl = DB::table('availability')->insertGetId([
                        'organization_id' => $orgId,
                        'user_id' => $doc['user_id'],
                        'day_of_week' => $i,
                        'start_time' => $start,
                        'end_time' => $end,
                        'created_at' => \Carbon\Carbon::now(),
                        'updated_at' => \Carbon\Carbon::now()
                    ]);
                }
                $doctorData[$docId]['organization'][$orgId]['availability'][$avl] = [];
            }
        }

    }

    private function createAppointments(&$doctorData)
    {
        $bookingTypes = ['request', 'instant', 'manual'];
        $statuses = ['pending', 'confirmed', 'cancelled', 'rejected', 'completed', 'no_show'];
        $appointmentTypes = ['consultation', 'follow_up', 'checkup', 'emergency', 'other'];
        $appointments = [];

        foreach ($doctorData as $docId => $doc) {
            foreach ($doc['patients'] as $orgId => $patients) {
                foreach ($patients as $patId => $pat) {
                    // foreach ($doc['patients'] as $patId => $pat) {
                    // randomize the appointments count
                    $appointmentsCount = rand(10, 25);

                    for ($i = 0; $i < $appointmentsCount; $i++) {
                        $status = $statuses[rand(0, 5)];
                        $type = $appointmentTypes[rand(0, 4)];

                        // spread the appointments accross 3 months starting from 2 months in the future
                        $day = \Carbon\Carbon::now()->addMonths(2)->subDays(rand(1, 90));
                        // Random start time between 8:00 and 16:45
                        $hour = rand(8, 16);
                        $minute = [0, 15, 30, 45][rand(0, 3)];
                        // start datetime of the appointment
                        $startDate = $day->copy()->setTime($hour, $minute);
                        // Duration: 30, 60, 90 or 120 minutes
                        $duration = [10, 15, 20, 25, 30, 60][rand(0, 5)];
                        $endDate = $startDate->copy()->addMinutes($duration);
                        // $organization_id = $doc['organization'][rand(0, count($doc['organization']) - 1)];

                        $patAppoint = DB::table('appointments')->insertGetId([
                            // 'organization_id' => $doc['organization'],
                            // 'organization_id' => $organization_id,
                            'organization_id' => $orgId,
                            'doctor_user_id' => $doc['user_id'],
                            'practice_patient_id' => $patId,

                            'booking_type' => 'manual',
                            'created_by' => $docId,
                            'appointment_type' => $type,
                            'status' => $status,
                            // appointment must have been confirmed
                            'confirmed_by' => in_array($status, ['confirmed', 'completed']) ? $docId : null,
                            // appointment must have been cancelled
                            // 'cancelled_by' => in_array($status, ['cancelled', 'rejected', 'no_show']) ? $docId : null,
                            'cancelled_by' => ($status === 'cancelled') ? $docId : null,

                            'starts_at' => $startDate,
                            'ends_at' => $endDate,
                            'cancelled_at' => ($status === 'cancelled') ? $day->copy()->addDays(rand(1, 3)) : null,
                            'cancellation_reason' => ($status === 'cancelled') ? fake()->paragraph(rand(1, 3)) : null,
                            // 'confirmed_at' => ($status === 'confirmed') ? $day->copy()->subDays(rand(1, 7)) : null,
                            'confirmed_at' => in_array($status, ['confirmed', 'completed']) ? $day->copy()->subDays(rand(1, 7)) : null,
                            'completed_at' => ($status === 'completed') ? $day->copy()->subDays(rand(1, 7)) : null,
                            'notes' => fake()->paragraphs(rand(1, 3), true),
                            // 'created_at' => \Carbon\Carbon::now(),
                            // 'updated_at' => \Carbon\Carbon::now()
                            'created_at' => \Carbon\Carbon::now()->subDays(rand(1, 60)),
                            'updated_at' => \Carbon\Carbon::now()->subDays(rand(1, 60))
                        ]);

                        $appointments[$patId][] = $patAppoint;
                        // $doctorData[$docId]['patients'][$patId]['appointments'][] = $patAppoint;
                        // $doctorData[$key]['patients'][$organization_id][$pracPat] = [];
                        $doctorData[$docId]['patients'][$orgId][$patId]['appointments'][$patAppoint] = [];
                    }
                }
            }
        }

        return $appointments;
    }

    public function createPatientRecords(&$doctorData)
    {
        $records = [];
        foreach ($doctorData as $docId => $doc) {
            foreach ($doc['patients'] as $orgId => $patients) {
                foreach ($patients as $patId => $appointments) {
                    foreach ($appointments['appointments'] as $appId => $appointment) {
                        $patRecCount = rand(1, 3);

                        for ($i = 0; $i < $patRecCount; $i++) {
                            $title = fake()->sentence();
                            // $appointment_id = rand(0, 2) < 1 ? null : (int)$appId;
                            $extensions = ['pdf', 'jpg', 'docx'];
                            $ext = $extensions[rand(0, count($extensions) - 1)];
                            $type = $ext == 'jpg' ? 'image' : $ext;

                            $cols = [
                                'organization_id' => $orgId,
                                'practice_patient_id' => $patId,
                                'uploaded_by' => $docId,

                                'title' => $title,
                                'original_name' => str_replace([' ', '.'], '_', fake()->sentence()) . '.' . $ext,
                                // 'storage_path' => "patient_records/doctor/$docId/patient/$patId/" . str_replace([' ', '.'], '_', fake()->sentence()) . '.' . $ext,
                                'storage_path' => 'patient_records/' . $orgId . '/patient/' . $patId . '/' . str_replace([' ', '.'], '_', fake()->sentence()) . '.' . $ext,
                                'mime_type' => 'file/' . $ext,
                                'file_size' => rand(10000, 80000),
                                'document_type' => $type,
                                'notes' => rand(0, 3) < 1 ? '' : fake()->paragraphs(rand(1, 4), true),

                                'created_at' => \Carbon\Carbon::now()->subDays(rand(1, 60)),
                                'updated_at' => \Carbon\Carbon::now()->subDays(rand(1, 60))
                            ];

                            if (rand(0, 2) > 0) {
                                $cols['appointment_id'] = (int) $appId;
                            }

                            $patRec = DB::table('patient_records')->insertGetId($cols);

                            $records[$appId]['patient_records'][] = $docId;
                            $doctorData[$docId]['patients'][$orgId][$patId]['appointments'][$appId]['patient_records'][$patRec] = [];
                        }
                    }
                }
            }
        }

        return $records;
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
