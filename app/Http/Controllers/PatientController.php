<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function dashboard(Request $request)
    {
        $role = session('role');

        if ($role !== 'patient') {
            if ($role === 'admin') {
                return redirect('/admin/dashboard');
            }
            return redirect('/auth/login')->with('error', 'Please log in as patient.');
        }

        $userId = session('user_id');
        
        // Get patient info
        $patient = \App\Models\User::findOrFail($userId);
        
        // Analytics
        $totalAppointments = Appointment::where('user_id', $userId)->count();
        $totalToday = Appointment::where('user_id', $userId)->whereDate('scheduled_at', today())->count();
        $pendingCount = Appointment::where('user_id', $userId)->where('status', 'pending')->count();
        $confirmedCount = Appointment::where('user_id', $userId)->where('status', 'confirmed')->count();
        $rescheduleCount = Appointment::where('user_id', $userId)->where('status', 'reschedule_required')->count();
        $unpaidConfirmedCount = Appointment::where('user_id', $userId)
            ->where('status', 'confirmed')
            ->where(function ($q) {
                $q->whereDoesntHave('payment')
                  ->orWhereHas('payment', function ($paymentQuery) {
                      $paymentQuery->where('status', '!=', 'paid');
                  });
            })
            ->count();

        $nextAppointment = Appointment::where('user_id', $userId)
            ->whereIn('status', ['pending', 'confirmed', 'reschedule_required'])
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->first();

        $lastConfirmedVisit = Appointment::where('user_id', $userId)
            ->where('status', 'confirmed')
            ->where('scheduled_at', '<', now())
            ->orderByDesc('scheduled_at')
            ->first();

        $upcomingThisWeek = Appointment::where('user_id', $userId)
            ->whereIn('status', ['pending', 'confirmed', 'reschedule_required'])
            ->whereBetween('scheduled_at', [now(), now()->copy()->endOfWeek()])
            ->count();

        $statusHealth = [
            'confirmed' => $totalAppointments > 0 ? (int) round(($confirmedCount / $totalAppointments) * 100) : 0,
            'pending' => $totalAppointments > 0 ? (int) round(($pendingCount / $totalAppointments) * 100) : 0,
            'reschedule_required' => $totalAppointments > 0 ? (int) round(($rescheduleCount / $totalAppointments) * 100) : 0,
        ];

        if ($rescheduleCount > 0) {
            $careHeadline = 'Action needed: one or more visits need a new schedule.';
        } elseif ($nextAppointment) {
            $careHeadline = 'Your next visit is lined up. Review details below.';
        } else {
            $careHeadline = 'No upcoming visits yet. You can reserve a fresh schedule anytime.';
        }

        // Filters
        $status = $request->get('status', 'all');
        $dateFilter = $request->get('date_filter', 'all_time');
        $activityFilter = $request->get('activity_filter', 'all');

        $query = Appointment::where('user_id', $userId);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        // Date filtering
        if ($dateFilter === 'today') {
            $query->whereDate('scheduled_at', today());
        } elseif ($dateFilter === 'this_week') {
            $query->whereBetween('scheduled_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ]);
        } elseif ($dateFilter === 'upcoming') {
            $query->where('scheduled_at', '>=', now());
        }

        $appointments = $query
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->get();

        $activityFeed = Appointment::with('payment')
            ->where('user_id', $userId)
            ->get()
            ->map(function ($appointment) {
                $eventAt = $appointment->created_at;
                $activityType = 'booked';

                if ($appointment->payment_status === 'paid' && $appointment->paid_at) {
                    $eventAt = $appointment->paid_at;
                    $activityType = 'paid';
                }

                if ($appointment->payment && $appointment->payment->status === 'paid' && $appointment->payment->updated_at && $appointment->payment->updated_at->gt($eventAt)) {
                    $eventAt = $appointment->payment->updated_at;
                    $activityType = 'paid';
                }

                if ($appointment->updated_at && $appointment->updated_at->gt($eventAt)) {
                    $eventAt = $appointment->updated_at;

                    if ($appointment->status === 'confirmed') {
                        $activityType = 'approved';
                    } elseif ($appointment->status === 'reschedule_required') {
                        $activityType = 'reschedule_required';
                    } elseif ($appointment->status === 'cancelled') {
                        $activityType = 'cancelled';
                    }
                }

                $appointment->latest_event_at = $eventAt;
                $appointment->latest_event_type = $activityType;

                return $appointment;
            });

        $activityCounts = [
            'all' => $activityFeed->count(),
            'booking' => $activityFeed->where('latest_event_type', 'booked')->count(),
            'approved' => $activityFeed->where('latest_event_type', 'approved')->count(),
            'paid' => $activityFeed->where('latest_event_type', 'paid')->count(),
            'unpaid' => $activityFeed->filter(function ($appointment) {
                $paymentStatus = $appointment->payment?->status;
                $appointmentPaymentStatus = $appointment->payment_status;

                if ($paymentStatus === 'paid' || $appointmentPaymentStatus === 'paid') {
                    return false;
                }

                return in_array($appointment->status, ['confirmed', 'pending', 'reschedule_required'], true);
            })->count(),
        ];

        $latestBookings = $activityFeed
            ->filter(function ($appointment) use ($activityFilter) {
                if ($activityFilter === 'all') {
                    return true;
                }

                if ($activityFilter === 'booking') {
                    return ($appointment->latest_event_type ?? 'booked') === 'booked';
                }

                if ($activityFilter === 'approved') {
                    return ($appointment->latest_event_type ?? '') === 'approved';
                }

                if ($activityFilter === 'paid') {
                    return ($appointment->latest_event_type ?? '') === 'paid';
                }

                if ($activityFilter === 'unpaid') {
                    $paymentStatus = $appointment->payment?->status;
                    $appointmentPaymentStatus = $appointment->payment_status;

                    if ($paymentStatus === 'paid' || $appointmentPaymentStatus === 'paid') {
                        return false;
                    }

                    return in_array($appointment->status, ['confirmed', 'pending', 'reschedule_required'], true);
                }

                return true;
            })
            ->sortByDesc(function ($appointment) {
                return optional($appointment->latest_event_at)->timestamp ?? 0;
            })
            ->take(6)
            ->values();

        return view('patient.dashboard', compact(
            'patient',
            'appointments',
            'latestBookings',
            'totalAppointments',
            'totalToday',
            'pendingCount',
            'confirmedCount',
            'rescheduleCount',
            'unpaidConfirmedCount',
            'nextAppointment',
            'lastConfirmedVisit',
            'upcomingThisWeek',
            'statusHealth',
            'careHeadline',
            'status',
            'dateFilter',
            'activityFilter',
            'activityCounts'
        ));
    }
}