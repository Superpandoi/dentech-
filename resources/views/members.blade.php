@extends('layout')

@section('title', 'Dentech - Members')

@section('content')
    <div class="max-w-6xl mx-auto space-y-5">
        <div class="admin-hero p-6 md:p-8 fade-up-soft">
            <p class="uppercase tracking-[0.16em] text-xs font-bold text-emerald-700">Our Members</p>
            <h2 class="text-4xl md:text-5xl font-bold text-emerald-900">Meet the Dentech Dental Team</h2>
            <p class="text-slate-600 mt-2 max-w-3xl">A dedicated team committed to safe, modern, and patient-centered care in Davao City.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($team as $member)
                <div class="admin-card p-4 fade-up-fast">
                    <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center">
                        {{ strtoupper(substr($member['name'], 0, 1)) }}
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 mt-3 break-anywhere">{{ $member['name'] }}</h3>
                    <p class="text-sm text-emerald-700 font-medium">{{ $member['role'] }}</p>
                    <p class="text-sm text-slate-600 mt-2">{{ $member['focus'] }}</p>
                    <p class="text-xs text-slate-500 mt-2">{{ $member['experience'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="admin-card p-4 fade-up-fast">
            <div class="flex flex-wrap gap-2 items-center justify-between">
                <p class="text-sm text-slate-600">Want to schedule with our team? Start your booking now.</p>
                <a href="/treatments" class="btn btn-primary btn-cta">Book Appointment</a>
            </div>
        </div>
    </div>
@stop
