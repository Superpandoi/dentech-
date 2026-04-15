@extends('layout')

@section('title', 'Patient Records')

@section('content')
    <div class="w-full max-w-6xl mx-auto space-y-5">
        <div class="admin-hero p-5 md:p-7 flex justify-between items-center gap-3 fade-up-fast">
            <h2 class="text-4xl font-bold text-emerald-900">Patient Records</h2>
            <a href="/admin/dashboard" class="btn btn-secondary">Back to Dashboard</a>
        </div>

        @if(session('success'))
            <div class="flash-success p-4 rounded-xl fade-up-fast">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash-error p-4 rounded-xl fade-up-fast">{{ session('error') }}</div>
        @endif

        @if(count($patients) === 0)
            <div class="empty-state fade-up-fast">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5V9H2v11h5m10 0v-2a4 4 0 00-4-4H9a4 4 0 00-4 4v2m12 0H7m5-12a3 3 0 110 6 3 3 0 010-6z"></path>
                </svg>
                <p class="font-semibold">No registered patients yet</p>
                <p class="text-sm mt-1">Patient records will appear here after account registration and booking activity.</p>
            </div>
        @else
            <div class="admin-card admin-table-container fade-up stagger-1">
                <div class="overflow-x-auto desktop-table">
                    <table class="min-w-full text-left">
                        <thead class="bg-slate-50">
                            <tr>
                            <th class="px-4 py-3 border-b sticky top-0 bg-slate-50">Name</th>
                            <th class="px-4 py-3 border-b sticky top-0 bg-slate-50">Email</th>
                            <th class="px-4 py-3 border-b sticky top-0 bg-slate-50">Phone</th>
                            <th class="px-4 py-3 border-b sticky top-0 bg-slate-50">Total Appointments</th>
                            <th class="px-4 py-3 border-b sticky top-0 bg-slate-50">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-scroll-body patients-scroll">
                        @foreach($patients as $patient)
                            <tr class="border-b hover:bg-slate-50 fade-up">
                                <td class="px-4 py-3 font-semibold">{{ $patient->name }}</td>
                                <td class="px-4 py-3">{{ $patient->email }}</td>
                                <td class="px-4 py-3">{{ $patient->phone ?: 'Not provided' }}</td>
                                <td class="px-4 py-3">{{ $patient->appointments_count }}</td>
                                <td class="px-4 py-3">
                                    <a href="/admin/patients/{{ $patient->id }}" class="btn btn-secondary text-xs">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                        View History
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mobile-cards p-3">
                @foreach($patients as $patient)
                    <div class="border border-emerald-100 rounded-xl p-4 bg-white fade-up">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="font-bold text-slate-800">{{ $patient->name }}</p>
                                <p class="text-sm text-slate-600">{{ $patient->email }}</p>
                            </div>
                            <span class="text-xs bg-emerald-50 text-emerald-700 rounded-full px-2 py-1">{{ $patient->appointments_count }} visits</span>
                        </div>
                        <p class="text-sm text-slate-600 mt-2">Phone: {{ $patient->phone ?: 'Not provided' }}</p>
                        <a href="/admin/patients/{{ $patient->id }}" class="btn btn-secondary text-xs mt-3 w-full">View History</a>
                    </div>
                @endforeach
            </div>
        @endif
        </div>
    </div>
@stop