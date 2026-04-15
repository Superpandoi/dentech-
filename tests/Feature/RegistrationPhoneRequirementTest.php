<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('requires phone number when registering', function () {
    $response = $this->post('/auth/register', [
        'name' => 'Sample Patient',
        'email' => 'sample@example.com',
        'phone_country' => '+63',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertSessionHasErrors(['phone']);
    expect(User::where('email', 'sample@example.com')->exists())->toBeFalse();
});

it('stores phone number when registration succeeds', function () {
    $response = $this->post('/auth/register', [
        'name' => 'Sample Patient',
        'email' => 'sample@example.com',
        'phone_country' => '+63',
        'phone' => '9171234567',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect('/patient/dashboard');

    $user = User::where('email', 'sample@example.com')->first();

    expect($user)->not->toBeNull();
    expect($user->phone)->toBe('+63 9171234567');
    expect($user->role)->toBe('patient');
});

it('rejects non numeric phone value when registering', function () {
    $response = $this->post('/auth/register', [
        'name' => 'Sample Patient',
        'email' => 'sample2@example.com',
        'phone_country' => '+63',
        'phone' => '91A71-23B567',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertSessionHasErrors(['phone']);
    expect(User::where('email', 'sample2@example.com')->exists())->toBeFalse();
});
