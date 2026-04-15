<?php

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('allows owner to download appointment calendar invite', function () {
    $patient = User::factory()->create(['role' => 'patient']);

    $appointment = Appointment::create([
        'user_id' => $patient->id,
        'guest_email' => 'owner@example.com',
        'treatment' => 'Teeth Cleaning',
        'price' => 50,
        'scheduled_at' => now()->addDay(),
        'status' => 'pending',
        'reference_code' => 'DT-ICS-1001',
    ]);

    $response = $this->withSession([
        'user_id' => $patient->id,
        'role' => 'patient',
    ])->get('/appointments/' . $appointment->id . '/calendar');

    $response->assertOk();
    expect(strtolower((string) $response->headers->get('content-type')))->toContain('text/calendar');
    expect((string) $response->getContent())->toContain('BEGIN:VCALENDAR');
    expect((string) $response->getContent())->toContain('SUMMARY:Dentech Appointment - Teeth Cleaning');
});

it('blocks non owner patient from downloading another appointments calendar invite', function () {
    $owner = User::factory()->create(['role' => 'patient']);
    $other = User::factory()->create(['role' => 'patient']);

    $appointment = Appointment::create([
        'user_id' => $owner->id,
        'guest_email' => 'owner2@example.com',
        'treatment' => 'Dental Filling',
        'price' => 80,
        'scheduled_at' => now()->addDays(2),
        'status' => 'pending',
        'reference_code' => 'DT-ICS-1002',
    ]);

    $this->withSession([
        'user_id' => $other->id,
        'role' => 'patient',
    ])->get('/appointments/' . $appointment->id . '/calendar')->assertForbidden();
});
