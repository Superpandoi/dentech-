<?php

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('allows patient to cancel pending appointment', function () {
    $patient = User::factory()->create(['role' => 'patient']);

    $appointment = Appointment::create([
        'user_id' => $patient->id,
        'treatment' => 'Teeth Cleaning',
        'price' => 50,
        'scheduled_at' => now()->addDay(),
        'status' => 'pending',
        'reference_code' => 'DT-T-PENDING-1',
    ]);

    $this->withSession([
        'user_id' => $patient->id,
        'role' => 'patient',
    ])->post("/appointments/{$appointment->id}/cancel")
        ->assertRedirect('/appointments')
        ->assertSessionHas('success');

    expect($appointment->fresh()->status)->toBe('cancelled');
});

it('allows patient to cancel reschedule required appointment', function () {
    $patient = User::factory()->create(['role' => 'patient']);

    $appointment = Appointment::create([
        'user_id' => $patient->id,
        'treatment' => 'Dental Filling',
        'price' => 80,
        'scheduled_at' => now()->addDays(2),
        'status' => 'reschedule_required',
        'reference_code' => 'DT-T-RESCH-1',
    ]);

    $this->withSession([
        'user_id' => $patient->id,
        'role' => 'patient',
    ])->post("/appointments/{$appointment->id}/cancel")
        ->assertRedirect('/appointments')
        ->assertSessionHas('success');

    expect($appointment->fresh()->status)->toBe('cancelled');
});

it('blocks patient from cancelling confirmed appointment', function () {
    $patient = User::factory()->create(['role' => 'patient']);

    $appointment = Appointment::create([
        'user_id' => $patient->id,
        'treatment' => 'Tooth Whitening',
        'price' => 120,
        'scheduled_at' => now()->addDays(3),
        'status' => 'confirmed',
        'reference_code' => 'DT-T-CONF-1',
    ]);

    $this->withSession([
        'user_id' => $patient->id,
        'role' => 'patient',
    ])->post("/appointments/{$appointment->id}/cancel")
        ->assertRedirect('/appointments')
        ->assertSessionHas('error', 'Only pending or reschedule-required appointments can be cancelled.');

    expect($appointment->fresh()->status)->toBe('confirmed');
});
