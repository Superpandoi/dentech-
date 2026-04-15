<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Appointment;
use App\Models\Treatment;
use Carbon\Carbon;

$date = '2026-04-02';
$cleaning = Treatment::where('name', 'Teeth Cleaning')->first();
$filling = Treatment::where('name', 'Dental Filling')->first();

Appointment::whereDate('scheduled_at', $date)->delete();
Appointment::create(['user_id' => 1, 'treatment' => 'Teeth Cleaning', 'price' => $cleaning->price, 'scheduled_at' => "$date 08:00:00", 'status' => 'confirmed', 'reference_code' => 'DTTEST01']);
Appointment::create(['user_id' => 1, 'treatment' => 'Dental Filling', 'price' => $filling->price, 'scheduled_at' => "$date 09:30:00", 'status' => 'confirmed', 'reference_code' => 'DTTEST02']);

$selectedDuration = $cleaning->duration;
$buffer = 15;
$confirmedAppointments = Appointment::where('status', 'confirmed')->whereDate('scheduled_at', $date)->get();

$unavailable = [];
$start = Carbon::parse("$date 08:00");
$end = Carbon::parse("$date 20:00");

while ($start <= $end) {
    $slotStart = $start->copy();
    $slotEnd = $slotStart->copy()->addMinutes($selectedDuration + $buffer);

    $conflict = false;
    foreach ($confirmedAppointments as $confirmed) {
        $confirmedTreatment = Treatment::where('name', $confirmed->treatment)->first();
        $confirmedDuration = $confirmedTreatment ? $confirmedTreatment->duration : 30;
        $confirmedStart = Carbon::parse($confirmed->scheduled_at);
        $confirmedEnd = $confirmedStart->copy()->addMinutes($confirmedDuration + $buffer);

        if ($slotStart < $confirmedEnd && $slotEnd > $confirmedStart) {
            $conflict = true;
            break;
        }
    }

    if ($slotEnd > $end->copy()->addMinutes($buffer) || $conflict) {
        $unavailable[] = $slotStart->format('H:i');
    }

    $start->addMinutes(15);
}

echo "Unavailable: " . implode(', ', $unavailable) . "\n";
