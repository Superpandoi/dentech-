@extends('layout')

@section('title', 'Appointment Details')

@section('content')
    <div class="max-w-3xl mx-auto space-y-4">
        @if($appointment->status === 'confirmed')
            <div class="admin-card bg-emerald-50 border-emerald-200 rounded-lg p-6 fade-up">
                <p class="text-xs text-emerald-600 font-semibold uppercase tracking-widest">Your Digital Ticket</p>
                <p class="text-4xl font-bold text-emerald-800 mt-2 break-anywhere">{{ $appointment->reference_code }}</p>
                <p class="text-sm text-emerald-700 mt-2">Show this code to the receptionist upon arrival for a paperless check-in.</p>
            </div>
        @endif

        <div class="admin-card p-6 fade-up stagger-1">
            <h2 class="text-2xl font-bold text-emerald-800 mb-4">Appointment Details</h2>

            <div class="space-y-3">
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider">Status</p>
                    <p class="text-lg font-semibold">
                        <span class="px-3 py-1 rounded-full {{ $appointment->status == 'confirmed' ? 'bg-emerald-100 text-emerald-700' : ($appointment->status == 'pending' ? 'bg-orange-100 text-orange-700' : 'bg-red-100 text-red-700') }}">
                            {{ ucfirst($appointment->status) }}
                        </span>
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider">Treatment</p>
                    <p class="text-lg font-semibold text-slate-800 break-anywhere">{{ $appointment->treatment }}</p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider">Scheduled Date & Time</p>
                    <p class="text-lg font-semibold text-slate-800">{{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('M d, Y \a\t h:i A') }}</p>
                </div>

                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider">Price</p>
                    <p class="text-lg font-semibold text-emerald-700">PHP {{ number_format($appointment->price, 2) }}</p>
                </div>

                <!-- Payment Status -->
                @if($appointment->payment)
                    <div class="bg-slate-50 rounded-lg p-4 mt-4">
                        <p class="text-xs text-slate-500 uppercase tracking-wider mb-2">Payment Status</p>
                        <div class="flex items-center justify-between">
                            <p class="text-lg font-semibold">
                                @if($appointment->payment->status === 'pending')
                                    <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-800 text-sm font-bold">Awaiting Payment</span>
                                @elseif($appointment->payment->status === 'paid')
                                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-sm font-bold">✓ Payment Received</span>
                                @elseif($appointment->payment->status === 'failed')
                                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-800 text-sm font-bold">Payment Failed</span>
                                @endif
                            </p>
                        </div>
                        
                        <div class="mt-3 text-sm text-slate-600 space-y-1">
                            <p><strong>Method:</strong> {{ ucfirst($appointment->payment->payment_method) }}</p>
                            @if($appointment->payment->paid_at)
                                <p><strong>Paid:</strong> {{ $appointment->payment->paid_at->format('M d, Y h:i A') }}</p>
                            @endif
                        </div>

                        @if($appointment->payment->status === 'pending' && $appointment->status === 'confirmed')
                            @if(($appointment->payment->payment_method ?? $appointment->payment_method) === 'paymongo')
                                <div class="mt-4">
                                    <a href="/payments/{{ $appointment->id }}" class="btn btn-primary block text-center">Pay Online Now</a>
                                </div>
                            @else
                                <p class="text-xs text-slate-600 mt-3">Payment will be collected at the clinic cashier after your appointment.</p>
                            @endif
                        @endif
                    </div>
                @elseif($appointment->status === 'confirmed')
                    <div class="bg-blue-50 rounded-lg p-4 mt-4 border border-blue-200">
                        @if($appointment->payment_method === 'paymongo')
                            <p class="text-xs text-blue-600 uppercase tracking-wider mb-2 font-semibold">Online Payment Selected</p>
                            <p class="text-blue-900 text-sm mb-3">Your appointment is confirmed. Complete your online payment now to avoid delays.</p>
                            <a href="/payments/{{ $appointment->id }}" class="btn btn-primary block text-center">Pay Online Now</a>
                        @else
                            <p class="text-xs text-blue-600 uppercase tracking-wider mb-2 font-semibold">Payment at Clinic</p>
                            <p class="text-blue-900 text-sm">Your appointment is confirmed. Please pay at the clinic cashier after your visit; staff will update your payment status.</p>
                        @endif
                    </div>
                @endif

                @if($appointment->user)
                    <div>
                        <p class="text-xs text-slate-500 uppercase tracking-wider">Patient</p>
                        <p class="text-slate-800">{{ $appointment->user->name }}</p>
                        <p class="text-xs text-slate-600">{{ $appointment->user->email }}</p>
                    </div>
                @else
                    <div>
                        <p class="text-xs text-slate-500 uppercase tracking-wider">Guest Name</p>
                        <p class="text-slate-800">{{ $appointment->guest_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 uppercase tracking-wider">Guest Email</p>
                        <p class="text-slate-800 break-anywhere">{{ $appointment->guest_email }}</p>
                    </div>
                @endif
            </div>

            <div class="mt-6 border-t pt-4 flex gap-2">
                <a href="/appointments" class="btn btn-secondary">Back to appointments</a>
                <a href="/appointments/payments" class="btn btn-secondary">Payment Status</a>
                <a href="/appointments/{{ $appointment->id }}/calendar" class="btn btn-secondary">Add to Calendar</a>
                @if(in_array($appointment->status, ['pending', 'reschedule_required']))
                    <form action="/appointments/{{ $appointment->id }}/cancel" method="POST" class="inline" data-confirm="Are you sure you want to cancel this appointment?" data-confirm-title="Cancel Appointment" data-confirm-ok="Yes, cancel">
                        @csrf
                        <button type="submit" class="btn btn-danger">Cancel appointment</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@stop