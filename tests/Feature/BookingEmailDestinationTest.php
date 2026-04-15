<?php

use App\Models\Treatment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('stores entered booking email even for logged in patient bookings', function () {
    $patient = User::factory()->create([
        'role' => 'patient',
        'email' => 'account-owner@example.com',
    ]);

    Treatment::create([
        'name' => 'Teeth Cleaning',
        'description' => 'Routine hygiene session',
        'price' => 50,
        'duration' => 45,
        'status' => 'available',
    ]);

    $this->withSession([
        'user_id' => $patient->id,
        'role' => 'patient',
    ])->post('/treatments/book', [
        'treatment' => 'Teeth Cleaning',
        'scheduled_date' => now()->addDays(2)->format('Y-m-d'),
        'scheduled_time' => '10:00',
        'booking_email' => 'preferred-notify@example.com',
        'notes' => 'Testing booking email destination',
    ])->assertRedirect('/patient/dashboard');

    $appointment = $patient->appointments()->latest('id')->first();

    expect($appointment)->not->toBeNull();
    expect($appointment->guest_email)->toBe('preferred-notify@example.com');
    expect($appointment->user_id)->toBe($patient->id);
    expect($appointment->status)->toBe('pending');
});
