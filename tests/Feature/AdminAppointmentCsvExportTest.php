<?php

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('allows admin to export appointments as csv', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $patient = User::factory()->create(['role' => 'patient', 'email' => 'patient-csv@example.com']);

    Appointment::create([
        'user_id' => $patient->id,
        'guest_email' => 'notify-csv@example.com',
        'treatment' => 'Teeth Cleaning',
        'price' => 50,
        'scheduled_at' => now()->addDay(),
        'status' => 'pending',
        'reference_code' => 'DT-CSV-1001',
        'notes' => 'CSV export test',
    ]);

    $response = $this->withSession([
        'user_id' => $admin->id,
        'role' => 'admin',
    ])->get('/admin/appointments/export?status=all');

    $response->assertOk();
    $csvContent = $response->streamedContent();
    expect(strtolower((string) $response->headers->get('content-type')))->toContain('text/csv');
    expect($csvContent)->toContain('Reference Code');
    expect($csvContent)->toContain('DT-CSV-1001');
});

it('redirects non admin users from appointments csv export', function () {
    $patient = User::factory()->create(['role' => 'patient']);

    $this->withSession([
        'user_id' => $patient->id,
        'role' => 'patient',
    ])->get('/admin/appointments/export')->assertRedirect('/admin/login');
});
