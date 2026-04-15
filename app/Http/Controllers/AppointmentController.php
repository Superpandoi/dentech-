<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Treatment;
use App\Models\User;
use App\Services\AppointmentNotificationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function __construct(private AppointmentNotificationService $notificationService)
    {
    }

    public function treatments()
    {
        $treatments = Treatment::all();
        $bookingEmail = null;

        if (session('user_id')) {
            $bookingEmail = User::find(session('user_id'))?->email;
        }

        return view('appointments.treatments', compact('treatments', 'bookingEmail'));
    }

    public function unavailableSlots(Request $request)
    {
        $request->validate([
            'treatment' => 'required|string',
            'date' => 'nullable|date',
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $treatment = $request->input('treatment');
        $date = $request->input('date');
        $month = $request->input('month');
        $year = $request->input('year');

        $treatmentInfo = Treatment::where('name', $treatment)->first();
        $selectedDuration = $treatmentInfo ? $treatmentInfo->duration : 30;
        $bufferMinutes = 15;

        if ($month && $year) {
            $monthStart = \Carbon\Carbon::createFromDate((int) $year, (int) $month, 1)->startOfMonth();
            $monthEnd = $monthStart->copy()->endOfMonth();

            $statusByDate = [];
            $bookedSlotsByDate = [];
            $nextAvailableDate = null;

            for ($day = $monthStart->copy(); $day <= $monthEnd; $day->addDay()) {
                $dateKey = $day->toDateString();

                if ($day->isPast() && !$day->isToday()) {
                    $statusByDate[$dateKey] = 'past';
                    continue;
                }

                $bookableSlots = $this->buildBookableSlots($dateKey, $selectedDuration, $bufferMinutes);
                $conflictingSlots = $this->buildUnavailableSlots($dateKey, $selectedDuration, $bufferMinutes, false);
                $blockedCount = count(array_intersect($conflictingSlots, $bookableSlots));
                $bookableCount = count($bookableSlots);

                if ($bookableCount === 0) {
                    $statusByDate[$dateKey] = 'unavailable';
                } elseif ($blockedCount === 0) {
                    $statusByDate[$dateKey] = 'available';
                } elseif ($blockedCount >= $bookableCount) {
                    $statusByDate[$dateKey] = 'unavailable';
                } else {
                    $statusByDate[$dateKey] = 'partially_booked';
                }

                $bookedSlotsByDate[$dateKey] = $blockedCount;

                $isBookableDate = $statusByDate[$dateKey] !== 'unavailable';
                if ($isBookableDate && $nextAvailableDate === null && ($day->isToday() || $day->isFuture())) {
                    $nextAvailableDate = $dateKey;
                }
            }

            return response()->json([
                'dates' => $statusByDate,
                'booked_slots' => $bookedSlotsByDate,
                'next_available_date' => $nextAvailableDate,
            ]);
        }

        if (!$date) {
            return response()->json(['unavailable' => []]);
        }

        $unavailable = $this->buildUnavailableSlots($date, $selectedDuration, $bufferMinutes, true);

        return response()->json(['unavailable' => array_values($unavailable)]);
    }

    private function buildAllSlots(): array
    {
        $slots = [];
        $start = \Carbon\Carbon::parse('08:00');
        $end = \Carbon\Carbon::parse('20:00');

        while ($start <= $end) {
            $slots[] = $start->format('H:i');
            $start->addMinutes(15);
        }

        return $slots;
    }

    private function buildBookableSlots(string $date, int $selectedDuration, int $bufferMinutes): array
    {
        $slots = [];
        $selectedDate = \Carbon\Carbon::parse($date);
        $now = now();
        $start = \Carbon\Carbon::parse($date . ' 08:00');
        $end = \Carbon\Carbon::parse($date . ' 20:00');

        while ($start <= $end) {
            $slotStart = $start->copy();
            $slotEnd = $slotStart->copy()->addMinutes($selectedDuration + $bufferMinutes);

            if ($selectedDate->isToday() && $slotStart->lte($now)) {
                $start->addMinutes(15);
                continue;
            }

            if ($slotEnd <= $end->copy()->addMinutes($bufferMinutes)) {
                $slots[] = $slotStart->format('H:i');
            }

            $start->addMinutes(15);
        }

        return $slots;
    }

    private function buildUnavailableSlots(string $date, int $selectedDuration, int $bufferMinutes, bool $includeWindowConstraints = true): array
    {
        $selectedDate = \Carbon\Carbon::parse($date);
        if ($selectedDate->isPast() && !$selectedDate->isToday()) {
            return $this->buildAllSlots();
        }

        $blockingAppointments = Appointment::where('status', 'confirmed')
            ->whereDate('scheduled_at', $date)
            ->get();

        $unavailable = [];
        $now = now();

        $start = \Carbon\Carbon::parse($date . ' 08:00');
        $end = \Carbon\Carbon::parse($date . ' 20:00');

        while ($start <= $end) {
            $slotStart = $start->copy();
            $slotEnd = $slotStart->copy()->addMinutes($selectedDuration + $bufferMinutes);

            $conflict = false;
            foreach ($blockingAppointments as $blockedAppointment) {
                $blockedTreatment = Treatment::where('name', $blockedAppointment->treatment)->first();
                $blockedDuration = $blockedTreatment ? $blockedTreatment->duration : 30;
                $blockedStart = \Carbon\Carbon::parse($blockedAppointment->scheduled_at);
                $blockedEnd = $blockedStart->copy()->addMinutes($blockedDuration + $bufferMinutes);

                if ($slotStart < $blockedEnd && $slotEnd > $blockedStart) {
                    $conflict = true;
                    break;
                }
            }

            if ($selectedDate->isToday() && $slotStart->lte($now)) {
                $conflict = true;
            }

            if (($includeWindowConstraints && $slotEnd > $end->copy()->addMinutes($bufferMinutes)) || $conflict) {
                $unavailable[] = $slotStart->format('H:i');
            }

            $start->addMinutes(15);
        }

        return array_values(array_unique($unavailable));
    }

    public function book(Request $request)
    {
        $data = $request->validate([
            'treatment' => 'required|string',
            'scheduled_date' => 'nullable|date',
            'scheduled_time' => 'nullable|string',
            'scheduled_at' => 'nullable|date',
            'booking_email' => 'required|email|max:255',
            'payment_method' => 'nullable|in:paymongo,cod',
            'guest_name' => 'nullable|string|max:100',
            'guest_email' => 'nullable|email|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $userId = session('user_id');
        $role = session('role', 'guest');

        // Build scheduled_at from date+time if available
        if (!empty($data['scheduled_date']) && !empty($data['scheduled_time'])) {
            $data['scheduled_at'] = $data['scheduled_date'] . ' ' . $data['scheduled_time'];
        }

        if (empty($data['scheduled_at'])) {
            return back()->with('error', 'Please select date and time for your appointment.')->withInput();
        }

        // Validate future datetime
        $scheduledTime = \Carbon\Carbon::parse($data['scheduled_at']);
        if ($scheduledTime->isPast()) {
            return back()->with('error', 'Cannot book in the past. Please select a future date and time.')->withInput();
        }

        if (!$userId && !$data['guest_name']) {
            return back()->with('error', 'Please provide guest name when not logged in.')->withInput();
        }

        $treatmentCatalog = Treatment::available()->get();
        $treatmentInfo = $treatmentCatalog->firstWhere('name', $data['treatment']);

        if (!$treatmentInfo) {
            return back()->with('error', 'Selected treatment is invalid.')->withInput();
        }

        $bufferMinutes = 15;

        // Check for confirmed-slot conflict using treatment duration + buffer window (strict one dentist at a time)
        $confirmedAppointments = Appointment::where('status', 'confirmed')
            ->whereDate('scheduled_at', $scheduledTime->toDateString())
            ->get();

        $requestedEnd = $scheduledTime->copy()->addMinutes($treatmentInfo->duration + $bufferMinutes);

        foreach ($confirmedAppointments as $confirmed) {
            $confirmedTreatment = Treatment::where('name', $confirmed->treatment)->first();
            $confirmedDuration = $confirmedTreatment ? $confirmedTreatment->duration : 30;
            $confirmedStart = \Carbon\Carbon::parse($confirmed->scheduled_at);
            $confirmedEnd = $confirmedStart->copy()->addMinutes($confirmedDuration + $bufferMinutes);

            if ($scheduledTime < $confirmedEnd && $requestedEnd > $confirmedStart) {
                return back()->with('error', 'This time slot conflicts with a confirmed appointment that needs buffer time. Please choose another time.')->withInput();
            }
        }

        $appointment = Appointment::create([
            'user_id' => $userId,
            'guest_name' => $userId ? null : $data['guest_name'],
            // Always store the booking email as the primary notification destination.
            'guest_email' => $data['booking_email'],
            'treatment' => $treatmentInfo['name'],
            'price' => $treatmentInfo['price'],
            'scheduled_at' => $data['scheduled_at'],
            'status' => 'pending',
            'reference_code' => 'DT-' . mt_rand(1000, 9999) . '-' . strtoupper(substr(sha1(uniqid('', true)), 0, 4)),
            'notes' => $data['notes'] ?? null,
            'payment_method' => $data['payment_method'] ?? 'cod',
        ]);

        $appointment->load('user');
        $emailSent = $this->notificationService->sendBookingSubmitted($appointment);

        $redirectUrl = $role === 'patient' ? '/patient/dashboard' : '/appointments';
        $message = 'Appointment request submitted. Your reference code is: ' . $appointment->reference_code . '.';

        if ($emailSent) {
            $message .= ' We also sent a status email to you.';
        } else {
            $message .= ' Email notification is currently not configured. Please use Track as Guest with your reference code.';
        }

        return redirect($redirectUrl)->with('success', $message);
    }

    public function myAppointments()
    {
        $userId = session('user_id');
        $role = session('role', 'guest');

        if ($role === 'admin') {
            return redirect('/admin/dashboard');
        }

        if ($userId) {
            $appointments = Appointment::where('user_id', $userId)
                ->where('scheduled_at', '>=', now())
                ->orderBy('scheduled_at')
                ->get();
        } else {
            $appointments = []; // no guest-only tracking without ref search
        }

        return view('appointments.index', compact('appointments', 'role'));
    }

    public function paymentOverview()
    {
        $role = session('role');
        $userId = session('user_id');

        if ($role === 'admin') {
            return redirect('/admin/dashboard');
        }

        if (!$userId) {
            return redirect('/auth/login')->with('error', 'Please log in to view your payment status.');
        }

        $appointments = Appointment::with('payment')
            ->where('user_id', $userId)
            ->orderByDesc('scheduled_at')
            ->get();

        $pendingPayments = $appointments->filter(function ($appointment) {
            if ($appointment->status !== 'confirmed') {
                return false;
            }

            return !$appointment->payment || $appointment->payment->status !== 'paid';
        });

        $paidPayments = $appointments->filter(function ($appointment) {
            return $appointment->payment && $appointment->payment->status === 'paid';
        });

        return view('appointments.payments', compact('appointments', 'pendingPayments', 'paidPayments'));
    }

    public function track(Request $request)
    {
        $referenceCode = trim((string) $request->query('reference_code', ''));
        $email = trim((string) $request->query('email', ''));
        $searched = $referenceCode !== '' || $email !== '';
        $appointment = null;

        if ($searched) {
            $request->validate([
                'reference_code' => 'required|string|max:50',
                'email' => 'required|email|max:255',
            ]);

            $appointment = Appointment::with('user')
                ->where('reference_code', $referenceCode)
                ->where(function ($q) use ($email) {
                    $q->where('guest_email', $email)
                      ->orWhereHas('user', function ($q2) use ($email) {
                          $q2->where('email', $email);
                      });
                })
                ->first();
        }

        return view('appointments.track', compact('appointment', 'searched', 'referenceCode', 'email'));
    }

    public function ticketPdf(Request $request, string $referenceCode)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'download' => 'nullable|boolean',
        ]);

        $email = trim((string) $request->query('email'));

        $appointment = Appointment::with('user')
            ->where('reference_code', $referenceCode)
            ->where(function ($q) use ($email) {
                $q->where('guest_email', $email)
                    ->orWhereHas('user', function ($q2) use ($email) {
                        $q2->where('email', $email);
                    });
            })
            ->first();

        if (!$appointment) {
            abort(404);
        }

        $pdf = Pdf::loadView('appointments.ticket-pdf', [
            'appointment' => $appointment,
            'email' => $email,
        ])->setPaper('a4');

        $fileName = 'appointment-ticket-' . $appointment->reference_code . '.pdf';

        if ($request->boolean('download')) {
            return $pdf->download($fileName);
        }

        return $pdf->stream($fileName);
    }

    public function show($id)
    {
        $appointment = Appointment::findOrFail($id);
        $userId = session('user_id');
        $role = session('role');

        if ($role !== 'admin' && $appointment->user_id !== $userId) {
            abort(403);
        }

        return view('appointments.show', compact('appointment'));
    }

    public function downloadCalendarEvent($id)
    {
        $appointment = Appointment::findOrFail($id);
        $userId = session('user_id');
        $role = session('role');

        if ($role !== 'admin' && $appointment->user_id !== $userId) {
            abort(403);
        }

        $bufferMinutes = 15;
        $treatment = Treatment::where('name', $appointment->treatment)->first();
        $duration = $treatment ? (int) $treatment->duration : 30;

        $start = \Carbon\Carbon::parse($appointment->scheduled_at);
        $end = $start->copy()->addMinutes($duration + $bufferMinutes);

        $uid = $appointment->reference_code . '@dentech.local';
        $summary = $this->escapeIcsText('Dentech Appointment - ' . $appointment->treatment);
        $description = $this->escapeIcsText('Reference: ' . $appointment->reference_code . "\nStatus: " . ucfirst(str_replace('_', ' ', $appointment->status)));
        $location = $this->escapeIcsText('Dentech Clinic');

        $ics = implode("\r\n", [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Dentech//Appointment Calendar//EN',
            'CALSCALE:GREGORIAN',
            'BEGIN:VEVENT',
            'UID:' . $uid,
            'DTSTAMP:' . now()->utc()->format('Ymd\\THis\\Z'),
            'DTSTART:' . $start->utc()->format('Ymd\\THis\\Z'),
            'DTEND:' . $end->utc()->format('Ymd\\THis\\Z'),
            'SUMMARY:' . $summary,
            'DESCRIPTION:' . $description,
            'LOCATION:' . $location,
            'END:VEVENT',
            'END:VCALENDAR',
            '',
        ]);

        return response($ics, 200, [
            'Content-Type' => 'text/calendar; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="appointment-' . $appointment->reference_code . '.ics"',
        ]);
    }

    private function escapeIcsText(string $value): string
    {
        return str_replace(
            ["\\", ';', ',', "\n", "\r"],
            ['\\\\', '\\;', '\\,', '\\n', ''],
            $value
        );
    }

    public function cancelAppointment($id)
    {
        $appointment = Appointment::findOrFail($id);
        $userId = session('user_id');
        $role = session('role');

        if ($role !== 'patient' || $appointment->user_id !== $userId) {
            return redirect('/appointments')->with('error', 'You cannot cancel this appointment.');
        }

        if ($appointment->status === 'cancelled') {
            return redirect('/appointments')->with('error', 'This appointment is already cancelled.');
        }

        if (!in_array($appointment->status, ['pending', 'reschedule_required'])) {
            return redirect('/appointments')->with('error', 'Only pending or reschedule-required appointments can be cancelled.');
        }

        $appointment->status = 'cancelled';
        $appointment->save();

        return redirect('/appointments')->with('success', 'Appointment cancelled successfully.');
    }
}
