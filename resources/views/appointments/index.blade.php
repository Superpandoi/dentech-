@extends('layout')

@section('title', 'My Appointments')

@section('content')
    <div class="max-w-4xl mx-auto space-y-4">
        <div class="admin-hero p-5 md:p-6 fade-up-fast">
            <h2 class="text-4xl font-bold text-emerald-900">My Appointment Requests</h2>
            <p class="text-slate-600 text-sm mt-1">Track your upcoming requests and view the latest status updates in one place.</p>
            <div class="mt-3">
                <a href="/appointments/payments" class="btn btn-secondary">View Payment Status</a>
            </div>
        </div>

        @if(session('success'))
            <div class="flash-success p-4 rounded-xl fade-up-fast">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="flash-error p-4 rounded-xl fade-up-fast">{{ session('error') }}</div>
        @endif

        @if(!$appointments || count($appointments) === 0)
            <div class="empty-state fade-up-fast">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <p class="font-semibold">No upcoming appointments</p>
                <p class="text-sm mt-1">Past appointments are hidden here. Book a new one to see it in your active list.</p>
                <a href="/treatments" class="btn btn-primary btn-cta mt-3">Book one now</a>
                @if(($role ?? 'guest') === 'guest')
                    <a href="/appointments/track" class="btn btn-secondary mt-2">Track as Guest</a>
                @endif
            </div>
        @else
            <div class="space-y-4">
                @foreach($appointments as $appointment)
                    <div class="admin-card p-4 fade-up-fast">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-sm text-slate-500">Reference: <span class="font-semibold">{{ $appointment->reference_code }}</span></p>
                                <h3 class="text-xl font-semibold">{{ $appointment->treatment }}</h3>
                                <p class="text-slate-600">Scheduled: {{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('M d, Y h:i A') }}</p>
                                <p class="text-slate-600">Price: PHP {{ number_format($appointment->price, 2) }}</p>
                                <p class="text-sm text-slate-600 mt-1">
                                    Payment:
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ ($appointment->payment_method ?? 'cod') === 'paymongo' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ ($appointment->payment_method ?? 'cod') === 'paymongo' ? 'Online' : 'Cashier (COD)' }}
                                    </span>
                                </p>
                            </div>
                            <span class="px-3 py-1 text-sm font-medium rounded-full {{ $appointment->status == 'confirmed' ? 'bg-emerald-100 text-emerald-700' : ($appointment->status == 'pending' ? 'bg-orange-100 text-orange-700' : ($appointment->status == 'reschedule_required' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700')) }}">{{ ucfirst(str_replace('_', ' ', $appointment->status)) }}</span>
                        </div>
                        <a href="/appointments/{{ $appointment->id }}" class="mt-3 inline-flex btn btn-secondary text-xs">View Details</a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@stop