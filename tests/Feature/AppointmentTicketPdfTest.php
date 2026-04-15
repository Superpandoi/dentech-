<?php

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns appointment ticket pdf when reference and email match', function () {
    $patient = User::factory()->create([
        'role' => 'patient',
        'email' => 'pdf-owner@example.com',
    ]);

    $appointment = Appointment::create([
        'user_id' => $patient->id,
        'guest_email' => 'notify-pdf@example.com',
        'treatment' => 'Teeth Cleaning',
        'price' => 50,
        'scheduled_at' => now()->addDay(),
        'status' => 'pending',
        'reference_code' => 'DT-PDF-1001',
    ]);

    $response = $this->get('/appointments/ticket/' . urlencode($appointment->reference_code) . '?email=notify-pdf@example.com');

    $response->assertOk();
    $response->assertHeader('content-type');
    expect(strtolower((string) $response->headers->get('content-type')))->toContain('application/pdf');
});

it('returns not found when email does not match ticket owner', function () {
    $patient = User::factory()->create([
        'role' => 'patient',
        'email' => 'pdf-owner2@example.com',
    ]);

    Appointment::create([
        'user_id' => $patient->id,
        'guest_email' => 'correct@example.com',
        'treatment' => 'Dental Filling',
        'price' => 80,
        'scheduled_at' => now()->addDays(2),
        'status' => 'pending',
        'reference_code' => 'DT-PDF-1002',
    ]);

    $this->get('/appointments/ticket/DT-PDF-1002?email=wrong@example.com')->assertNotFound();
});
