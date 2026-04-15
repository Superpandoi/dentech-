@extends('layout')

@section('title', 'Patient Details')

@section('content')
    <div class="max-w-6xl mx-auto space-y-5">
        <div class="admin-hero p-5 md:p-7">
            <div class="flex justify-between items-center gap-3 flex-wrap">
                <h2 class="text-4xl font-bold text-emerald-900">Patient Details</h2>
            <div class="flex gap-3">
                <form action="/admin/patients/{{ $patient->id }}" method="POST" class="inline" data-confirm="Are you sure you want to delete this patient? This action cannot be undone." data-confirm-title="Delete Patient" data-confirm-ok="Delete">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Delete Patient
                    </button>
                </form>
                <a href="/admin/patients" class="btn btn-secondary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Patients
                </a>
            </div>
            </div>
        </div>

        <div class="admin-card p-6">
            <h3 class="text-xl font-semibold text-slate-800 mb-4">Patient Information</h3>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <p class="text-sm text-slate-500 uppercase tracking-wider">Name</p>
                    <p class="text-lg font-semibold">{{ $patient->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500 uppercase tracking-wider">Email</p>
                    <p class="text-lg">{{ $patient->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500 uppercase tracking-wider">Phone</p>
                    <p class="text-lg">{{ $patient->phone ?: 'Not provided' }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500 uppercase tracking-wider">Medical Alerts</p>
                    <p class="text-lg">{{ $patient->medical_alerts ?: 'None specified' }}</p>
                </div>
            </div>
        </div>

        <div class="admin-card p-6">
            <h3 class="text-xl font-semibold text-slate-800 mb-4">Appointment History</h3>

            @if(count($appointments) === 0)
                <p class="text-slate-600">No appointments found for this patient.</p>
            @else
                <div class="appointment-history-scroll space-y-4">
                    @foreach($appointments as $appointment)
                        <div class="border rounded-lg p-4 {{ $appointment->status === 'confirmed' ? 'border-emerald-300 bg-emerald-50' : 'border-slate-200 bg-white' }}">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <h4 class="text-lg font-semibold">{{ $appointment->treatment }}</h4>
                                    <p class="text-sm text-slate-600">{{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('M d, Y \a\t h:i A') }}</p>
                                </div>
                                <span class="px-3 py-1 text-sm font-medium rounded-full {{ $appointment->status == 'confirmed' ? 'bg-emerald-100 text-emerald-700' : ($appointment->status == 'pending' ? 'bg-orange-100 text-orange-700' : ($appointment->status == 'reschedule_required' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700')) }}">
                                    {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                                </span>
                            </div>

                            <div class="grid gap-4 md:grid-cols-3 text-sm">
                                <div>
                                    <p class="text-slate-500">Reference Code</p>
                                    <p class="font-mono font-semibold">{{ $appointment->reference_code }}</p>
                                </div>
                                <div>
                                    <p class="text-slate-500">Price</p>
                                    <p class="font-semibold">PHP {{ number_format($appointment->price, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-slate-500">Created</p>
                                    <p>{{ \Carbon\Carbon::parse($appointment->created_at)->format('M d, Y') }}</p>
                                </div>
                            </div>

                            @if($appointment->status === 'confirmed' || $appointment->status === 'pending')
                                <div class="mt-3">
                                    <form action="/admin/appointments/{{ $appointment->id }}/cancel" method="POST" data-confirm="Cancel this appointment?" data-confirm-title="Cancel Appointment" data-confirm-ok="Yes, cancel">
                                        @csrf
                                        <button type="submit" class="btn btn-danger text-xs">Cancel Booking</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@stop