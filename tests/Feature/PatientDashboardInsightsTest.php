<?php

use App\Models\Appointment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

afterEach(function () {
    Carbon::setTestNow();
});

it('computes care plan and booking health metrics on patient dashboard', function () {
    Carbon::setTestNow(Carbon::parse('2026-04-02 09:00:00'));

    $patient = User::factory()->create([
        'role' => 'patient',
    ]);

    Appointment::create([
        'user_id' => $patient->id,
        'treatment' => 'Teeth Cleaning',
        'price' => 50,
        'scheduled_at' => Carbon::now()->addDay()->setTime(10, 0),
        'status' => 'pending',
        'reference_code' => 'DT-METRIC-001',
    ]);

    Appointment::create([
        'user_id' => $patient->id,
        'treatment' => 'Tooth Whitening',
        'price' => 120,
        'scheduled_at' => Carbon::now()->addDays(2)->setTime(11, 0),
        'status' => 'confirmed',
        'reference_code' => 'DT-METRIC-002',
    ]);

    Appointment::create([
        'user_id' => $patient->id,
        'treatment' => 'Dental Filling',
        'price' => 80,
        'scheduled_at' => Carbon::now()->addDays(3)->setTime(13, 30),
        'status' => 'reschedule_required',
        'reference_code' => 'DT-METRIC-003',
    ]);

    Appointment::create([
        'user_id' => $patient->id,
        'treatment' => 'Extraction',
        'price' => 150,
        'scheduled_at' => Carbon::now()->subDays(1)->setTime(9, 30),
        'status' => 'confirmed',
        'reference_code' => 'DT-METRIC-004',
    ]);

    $this->withSession([
        'user_id' => $patient->id,
        'role' => 'patient',
    ])->get('/patient/dashboard')
        ->assertOk()
        ->assertViewHas('rescheduleCount', 1)
        ->assertViewHas('upcomingThisWeek', 3)
        ->assertViewHas('careHeadline', 'Action needed: one or more visits need a new schedule.')
        ->assertViewHas('statusHealth', function (array $statusHealth) {
            return $statusHealth['confirmed'] === 50
                && $statusHealth['pending'] === 25
                && $statusHealth['reschedule_required'] === 25;
        });
});
