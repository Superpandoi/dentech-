<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Treatment;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create an admin user for Dentech
        User::updateOrCreate(['email' => 'admin@dentech.test'], [
            'name' => 'Dentech Admin',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        // 2. Create patient users
        User::updateOrCreate(['email' => 'jane@dentech.test'], [
            'name' => 'Jane Doe',
            'password' => bcrypt('password'),
            'role' => 'patient',
            'phone' => '+63 9171234567',
            'medical_alerts' => 'Mild sensitivity on lower molars.',
        ]);

        User::updateOrCreate(['email' => 'mark@dentech.test'], [
            'name' => 'Mark Rivera',
            'password' => bcrypt('password'),
            'role' => 'patient',
            'phone' => '+63 9987654321',
            'medical_alerts' => 'Allergic to latex gloves.',
        ]);

        // Adding John Doe via DB table as requested
        DB::table('users')->updateOrInsert(
            ['email' => 'john@example.com'],
            [
                'name' => 'John Doe',
                'password' => bcrypt('password123'),
                'role' => 'patient',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // 3. Seed default treatments
        $treatments = [
            [
                'name' => 'Teeth Cleaning',
                'description' => 'Routine hygiene session to keep your smile bright.',
                'price' => 1200.00,
                'duration' => 45,
                'status' => 'available',
            ],
            [
                'name' => 'Tooth Whitening',
                'description' => 'Brighten teeth with professional whitening.',
                'price' => 8500.00,
                'duration' => 60,
                'status' => 'available',
            ],
            [
                'name' => 'Dental Filling',
                'description' => 'Repair cavity with safe filling.',
                'price' => 1800.00,
                'duration' => 30,
                'status' => 'available',
            ],
            [
                'name' => 'Extraction',
                'description' => 'Remove problematic tooth safely.',
                'price' => 2500.00,
                'duration' => 45,
                'status' => 'available',
            ],
            [
                'name' => 'Braces Consultation',
                'description' => 'Evaluate orthodontic plan for braces.',
                'price' => 1000.00,
                'duration' => 60,
                'status' => 'available',
            ],
            [
                'name' => 'Root Canal Treatment',
                'description' => 'Treat deep tooth infection and save the natural tooth.',
                'price' => 9500.00,
                'duration' => 90,
                'status' => 'available',
            ],
        ];

        foreach ($treatments as $treatment) {
            Treatment::updateOrCreate(['name' => $treatment['name']], $treatment);
        }

        // 4. Seed extra Services (Only run this if you have a 'services' table!)
        // If your table is actually called 'treatments', you can skip this part.
        if (\Schema::hasTable('services')) {
            DB::table('services')->insert([
                ['name' => 'General Consultation', 'price' => 500],
                ['name' => 'X-Ray', 'price' => 800],
            ]);
        }

        // 5. Seed demo appointments
        $patient = User::where('email', 'jane@dentech.test')->first();
        $secondPatient = User::where('email', 'mark@dentech.test')->first();
        
        $cleaning = Treatment::where('name', 'Teeth Cleaning')->first();
        $whitening = Treatment::where('name', 'Tooth Whitening')->first();
        $filling = Treatment::where('name', 'Dental Filling')->first();
        $braces = Treatment::where('name', 'Braces Consultation')->first();

        if ($patient && $cleaning && $whitening && $filling && $braces) {
            $demoAppointments = [
                [
                    'reference_code' => 'DT-DEMO-1001',
                    'user_id' => $patient->id,
                    'treatment' => $cleaning->name,
                    'price' => $cleaning->price,
                    'scheduled_at' => Carbon::now()->addDays(1)->setTime(10, 0),
                    'status' => 'pending',
                    'notes' => 'Prefers morning slots.',
                ],
                [
                    'reference_code' => 'DT-DEMO-1002',
                    'user_id' => $patient->id,
                    'treatment' => $whitening->name,
                    'price' => $whitening->price,
                    'scheduled_at' => Carbon::now()->addDays(3)->setTime(14, 0),
                    'status' => 'confirmed',
                    'notes' => 'First whitening session.',
                ],
                [
                    'reference_code' => 'DT-DEMO-1004',
                    'user_id' => $secondPatient->id,
                    'treatment' => $braces->name,
                    'price' => $braces->price,
                    'scheduled_at' => Carbon::now()->subDays(2)->setTime(9, 15),
                    'status' => 'cancelled',
                    'notes' => 'Cancelled by patient request.',
                ],
            ];

            foreach ($demoAppointments as $appointment) {
                Appointment::updateOrCreate(
                    ['reference_code' => $appointment['reference_code']],
                    $appointment
                );
            }
        }
    }
}