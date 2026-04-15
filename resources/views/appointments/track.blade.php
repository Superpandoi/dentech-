@extends('layout')

@section('title', 'Track Appointment')

@section('content')
    <div class="max-w-3xl mx-auto space-y-4">
        <div class="admin-hero p-5 md:p-6 fade-up-soft">
            <h2 class="text-4xl font-bold text-emerald-900">Track Appointment</h2>
            <p class="text-slate-600 text-sm mt-1">Enter your reference code and email to check the latest booking status.</p>
        </div>

        <div class="admin-card p-6 fade-up-soft stagger-1">
            <form method="GET" action="/appointments/track" class="grid gap-3 md:grid-cols-2">
                <div>
                    <label for="reference_code" class="block text-sm font-medium text-slate-700">Reference Code</label>
                    <input type="text" id="reference_code" name="reference_code" value="{{ old('reference_code', $referenceCode ?? '') }}" class="mt-1 block w-full input-polished" placeholder="DT-1234-ABCD" required>
                    @error('reference_code')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $email ?? '') }}" class="mt-1 block w-full input-polished" placeholder="you@example.com" required>
                    @error('email')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <button type="submit" class="btn btn-primary btn-cta">Check Status</button>
                </div>
            </form>
        </div>

        @if($searched && !$appointment)
            <div class="flash-error p-4 rounded-xl">No appointment found with that reference code and email combination.</div>
        @endif

        @if($appointment)
            <div class="admin-card p-6 fade-up-fast break-anywhere">
                <h3 class="text-2xl font-bold text-emerald-900 mb-3">Appointment Status</h3>
                <div class="grid gap-3 md:grid-cols-2 text-sm">
                    <div>
                        <p class="text-slate-500">Reference Code</p>
                        <p class="font-semibold text-slate-800">{{ $appointment->reference_code }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Status</p>
                        <p>
                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $appointment->status == 'confirmed' ? 'bg-emerald-100 text-emerald-700' : ($appointment->status == 'pending' ? 'bg-amber-100 text-amber-700' : ($appointment->status == 'reschedule_required' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700')) }}">
                                {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-slate-500">Treatment</p>
                        <p class="font-semibold text-slate-800">{{ $appointment->treatment }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Schedule</p>
                        <p class="font-semibold text-slate-800">{{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('M d, Y h:i A') }}</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
@stop
