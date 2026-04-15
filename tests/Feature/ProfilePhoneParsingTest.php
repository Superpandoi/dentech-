<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('parses stored phone number into country and local values on profile edit', function () {
    $patient = User::factory()->create([
        'role' => 'patient',
        'phone' => '+63 9171234567',
        'password' => Hash::make('password'),
    ]);

    $this->withSession([
        'user_id' => $patient->id,
        'role' => 'patient',
    ])->get('/patient/profile')
        ->assertOk()
        ->assertViewHas('phoneCountry', '+63')
        ->assertViewHas('phoneLocal', '9171234567');
});

it('stores phone with selected country code on profile update', function () {
    $patient = User::factory()->create([
        'role' => 'patient',
        'phone' => '+1 5550000000',
        'password' => Hash::make('password'),
    ]);

    $this->withSession([
        'user_id' => $patient->id,
        'role' => 'patient',
    ])->post('/patient/profile', [
        'name' => 'Updated Name',
        'email' => $patient->email,
        'phone_country' => '+44',
        'phone' => '7700123123',
        'medical_alerts' => 'Updated medical note',
    ])
        ->assertRedirect('/patient/profile')
        ->assertSessionHas('success');

    $patient->refresh();

    expect($patient->phone)->toBe('+44 7700123123');
    expect($patient->medical_alerts)->toBe('Updated medical note');
});

it('rejects non numeric phone value on profile update', function () {
    $patient = User::factory()->create([
        'role' => 'patient',
        'phone' => '+1 5550000000',
        'password' => Hash::make('password'),
    ]);

    $this->withSession([
        'user_id' => $patient->id,
        'role' => 'patient',
    ])->post('/patient/profile', [
        'name' => 'Updated Name',
        'email' => $patient->email,
        'phone_country' => '+44',
        'phone' => '7700-ABC-123',
        'medical_alerts' => 'Updated medical note',
    ])->assertSessionHasErrors(['phone']);

    expect($patient->fresh()->phone)->toBe('+1 5550000000');
});
