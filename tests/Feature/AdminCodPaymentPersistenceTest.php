<?php

use App\Models\Appointment;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('persists paid status after admin confirms cod payment and shows it on admin detail', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $patient = User::factory()->create(['role' => 'patient']);

    $appointment = Appointment::create([
        'user_id' => $patient->id,
        'guest_email' => 'notify@example.com',
        'treatment' => 'Teeth Cleaning',
        'price' => 80,
        'scheduled_at' => now()->addDay(),
        'status' => 'confirmed',
        'reference_code' => 'DT-COD-PERSIST',
    ]);

    $payment = Payment::create([
        'appointment_id' => $appointment->id,
        'user_id' => $patient->id,
        'treatment_name' => $appointment->treatment,
        'amount' => $appointment->price,
        'payment_method' => 'cod',
        'status' => 'pending',
    ]);

    $this->withSession([
        'user_id' => $admin->id,
        'role' => 'admin',
    ])->post('/payments/' . $payment->id . '/confirm-cod', [
        'payment_date' => now()->toDateString(),
    ])->assertRedirect('/admin/appointments/' . $appointment->id);

    expect($payment->fresh()->status)->toBe('paid');
    expect($appointment->fresh()->payment_status)->toBe('paid');

    $this->withSession([
        'user_id' => $admin->id,
        'role' => 'admin',
    ])->get('/admin/appointments/' . $appointment->id)
        ->assertOk()
        ->assertSee('Payment Status', false)
        ->assertSee('Paid', false);
});
