@extends('layout')

@section('title', 'Payment Status')

@section('content')
    <div class="max-w-5xl mx-auto space-y-4">
        <div class="admin-hero p-5 md:p-6 fade-up-fast">
            <h2 class="text-4xl font-bold text-emerald-900">Payment Status</h2>
            <p class="text-slate-600 text-sm mt-1">See unpaid and paid records. Online and cashier payments are both supported.</p>
            <div class="mt-3 flex flex-wrap gap-2">
                <a href="/appointments" class="btn btn-secondary">Upcoming Appointments</a>
                <a href="/treatments" class="btn btn-primary btn-cta">Book Appointment</a>
            </div>
        </div>

        @if(session('success'))
            <div class="flash-success p-4 rounded-xl fade-up-fast">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash-error p-4 rounded-xl fade-up-fast">{{ session('error') }}</div>
        @endif
        @if(session('info'))
            <div class="flash-warning p-4 rounded-xl fade-up-fast">{{ session('info') }}</div>
        @endif

        <div class="grid gap-4 md:grid-cols-2">
            <div class="admin-card p-4 fade-up-fast">
                <h3 class="text-lg font-semibold text-slate-800 mb-3">Need Payment</h3>
                @if($pendingPayments->count() === 0)
                    <p class="text-sm text-slate-500">No pending payments right now.</p>
                @else
                    <div class="space-y-3">
                        @foreach($pendingPayments as $appointment)
                            <div class="border border-amber-200 bg-amber-50 rounded-lg p-3">
                                <p class="text-sm text-slate-500">Ref: {{ $appointment->reference_code }}</p>
                                <p class="font-semibold text-slate-900">{{ $appointment->treatment }}</p>
                                <p class="text-sm text-slate-700">{{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('M d, Y h:i A') }}</p>
                                <p class="text-sm font-semibold text-amber-800 mt-1">PHP {{ number_format($appointment->price, 2) }}</p>
                                @php
                                    $method = $appointment->payment?->payment_method ?? $appointment->payment_method;
                                @endphp
                                @if($method === 'paymongo' && $appointment->status === 'confirmed')
                                    <a href="/payments/{{ $appointment->id }}" class="btn btn-primary text-xs mt-2">Pay Online Now</a>
                                @else
                                    <p class="text-xs text-slate-600 mt-2">Please pay at clinic cashier after your appointment. Staff will mark this as paid.</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="admin-card p-4 fade-up-fast">
                <h3 class="text-lg font-semibold text-slate-800 mb-3">Paid Appointments</h3>
                @if($paidPayments->count() === 0)
                    <p class="text-sm text-slate-500">No paid records yet.</p>
                @else
                    <div class="space-y-3">
                        @foreach($paidPayments as $appointment)
                            <div class="border border-emerald-200 bg-emerald-50 rounded-lg p-3">
                                <p class="text-sm text-slate-500">Ref: {{ $appointment->reference_code }}</p>
                                <p class="font-semibold text-slate-900">{{ $appointment->treatment }}</p>
                                <p class="text-sm text-slate-700">{{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('M d, Y h:i A') }}</p>
                                <p class="text-sm text-emerald-800 mt-1">Paid {{ optional($appointment->payment->paid_at)->format('M d, Y h:i A') ?? '-' }}</p>
                                <p class="text-xs text-slate-600">Method: {{ strtoupper($appointment->payment->payment_method ?? '-') }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@stop
