@extends('layout')

@section('title', 'Patient Dashboard')

@section('content')
    <div class="w-full max-w-7xl mx-auto space-y-5">
        <div class="admin-hero p-5 md:p-7 fade-up-fast">
            <div class="mb-3">
                <div>
                    <p class="uppercase tracking-[0.18em] text-xs font-bold text-emerald-700">Patient Portal</p>
                    <h2 class="text-4xl font-bold text-emerald-900 break-anywhere">Hi, {{ $patient->name }}</h2>
                    <p class="text-slate-600 text-sm mt-0.5">Manage your bookings and view your status</p>
                </div>
                <div class="flex items-center justify-center flex-wrap gap-2 mt-3">
                    <a href="/patient/profile" class="btn btn-secondary">Edit Profile</a>
                    <a href="/treatments" class="btn btn-primary btn-cta">Book Appointment</a>
                    <form action="/auth/logout" method="POST" class="inline" data-confirm="Log out of your account now?" data-confirm-title="Logout" data-confirm-ok="Logout">
                        @csrf
                        <button type="submit" class="btn btn-danger">Logout</button>
                    </form>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="flash-success p-3 rounded-xl text-sm fade-up-fast">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash-error p-3 rounded-xl text-sm fade-up-fast">{{ session('error') }}</div>
        @endif

        <div class="grid gap-3 lg:grid-cols-3">
            <div class="admin-card p-4 fade-up-fast lg:col-span-2">
                <p class="text-xs uppercase tracking-[0.14em] font-bold text-emerald-700">Care Plan</p>
                <h3 class="text-2xl font-bold text-slate-900 mt-1">{{ $careHeadline }}</h3>

                @if($nextAppointment)
                    <div class="mt-3 rounded-xl border border-emerald-100 bg-emerald-50/60 p-3">
                        <p class="text-xs uppercase tracking-wider text-slate-500">Next Appointment</p>
                        <p class="text-base font-semibold text-emerald-900 mt-1 break-anywhere">{{ $nextAppointment->treatment }}</p>
                        <p class="text-sm text-slate-700">{{ \Carbon\Carbon::parse($nextAppointment->scheduled_at)->format('M d, Y h:i A') }}</p>
                        <p class="text-xs text-slate-500 mt-1">Reference: {{ $nextAppointment->reference_code }}</p>
                    </div>
                @else
                    <p class="text-sm text-slate-600 mt-3">You have no upcoming schedules right now. Book a treatment to get a personalized visit timeline.</p>
                @endif

                <div class="mt-3 flex flex-wrap gap-2">
                    <a href="/treatments" class="btn btn-primary btn-cta">Book Another Visit</a>
                    <a href="/appointments" class="btn btn-secondary">Open Appointment List</a>
                    <a href="/appointments/payments" class="btn btn-secondary">Payment Status</a>
                </div>
            </div>

            <div class="admin-card p-4 fade-up-fast">
                <p class="text-xs uppercase tracking-[0.14em] font-bold text-slate-600">Booking Health</p>
                <div class="space-y-3 mt-3">
                    <div>
                        <div class="flex justify-between text-xs text-slate-600"><span>Confirmed</span><span>{{ $statusHealth['confirmed'] }}%</span></div>
                        <div class="h-2 rounded-full bg-slate-100 mt-1"><div class="h-2 rounded-full bg-emerald-500" style="width: {{ $statusHealth['confirmed'] }}%"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs text-slate-600"><span>Pending</span><span>{{ $statusHealth['pending'] }}%</span></div>
                        <div class="h-2 rounded-full bg-slate-100 mt-1"><div class="h-2 rounded-full bg-amber-500" style="width: {{ $statusHealth['pending'] }}%"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs text-slate-600"><span>Reschedule</span><span>{{ $statusHealth['reschedule_required'] }}%</span></div>
                        <div class="h-2 rounded-full bg-slate-100 mt-1"><div class="h-2 rounded-full bg-rose-500" style="width: {{ $statusHealth['reschedule_required'] }}%"></div></div>
                    </div>
                </div>
                <div class="mt-4 text-sm text-slate-600 space-y-1">
                    <p>Upcoming this week: <span class="font-semibold text-slate-800">{{ $upcomingThisWeek }}</span></p>
                    <p>Needs reschedule: <span class="font-semibold text-rose-700">{{ $rescheduleCount }}</span></p>
                    <p>Last confirmed visit:
                        <span class="font-semibold text-slate-800">
                            {{ $lastConfirmedVisit ? \Carbon\Carbon::parse($lastConfirmedVisit->scheduled_at)->format('M d, Y') : 'No completed visit yet' }}
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <div class="grid gap-3 md:grid-cols-3">
            <div class="md:col-span-2">
                <h3 class="text-lg font-semibold text-slate-800 mb-2">Your Upcoming Appointments</h3>
                @if(count($appointments) === 0)
                    <div class="empty-state fade-up-fast">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p class="font-semibold">No appointments yet</p>
                        <p class="text-sm mt-1">Book your first visit to see status updates here.</p>
                        <a href="/treatments" class="btn btn-primary btn-cta mt-3">Book now</a>
                    </div>
                @else
                    <div class="appointment-history-compact space-y-2">
                        @foreach($appointments as $appointment)
                            <div class="admin-card fade-up-fast {{ $appointment->status === 'confirmed' ? 'border-emerald-300 bg-emerald-50' : '' }} p-3">
                                <div class="flex justify-between items-start mb-2">
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-slate-800 text-sm break-anywhere">{{ $appointment->treatment }}</h4>
                                        <p class="text-slate-600 text-sm">{{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('M d, Y h:i A') }}</p>
                                    </div>
                                    <span class="px-2 py-1 text-xs font-medium rounded-full ml-2 {{ $appointment->status == 'confirmed' ? 'bg-emerald-100 text-emerald-700' : ($appointment->status == 'pending' ? 'bg-orange-100 text-orange-700' : ($appointment->status == 'reschedule_required' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700')) }}">{{ ucfirst(str_replace('_', ' ', $appointment->status)) }}</span>
                                </div>
                                
                                @if($appointment->status === 'confirmed')
                                    <p class="text-sm text-emerald-700 font-semibold break-anywhere">{{ $appointment->reference_code }}</p>
                                @else
                                    <p class="text-sm text-slate-500 break-anywhere">Ref: {{ $appointment->reference_code }}</p>
                                @endif

                                <p class="text-xs mt-1">
                                    <span class="px-2 py-0.5 rounded-full font-semibold {{ ($appointment->payment_method ?? 'cod') === 'paymongo' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ ($appointment->payment_method ?? 'cod') === 'paymongo' ? 'Online Payment' : 'Cashier (COD)' }}
                                    </span>
                                </p>

                                <div class="flex justify-between items-center mt-2">
                                    <p class="text-sm text-slate-600">PHP {{ number_format($appointment->price, 2) }}</p>
                                    <a href="/appointments/{{ $appointment->id }}" class="btn btn-secondary text-xs">Details</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>

            <div class="space-y-2">
                <div class="space-y-1.5 mt-9">
                    <div class="admin-card p-2 fade-up-fast stagger-1">
                        <p class="text-xs text-slate-600 uppercase font-medium">Total</p>
                        <p class="text-2xl font-bold text-emerald-600 mt-0.5">{{ $totalAppointments }}</p>
                    </div>
                    <div class="admin-card p-2 fade-up-fast stagger-2">
                        <p class="text-xs text-slate-600 uppercase font-medium">Today</p>
                        <p class="text-2xl font-bold text-blue-600 mt-0.5">{{ $totalToday }}</p>
                    </div>
                    <div class="admin-card p-2 fade-up-fast stagger-3">
                        <p class="text-xs text-slate-600 uppercase font-medium">Pending</p>
                        <p class="text-2xl font-bold text-orange-600 mt-0.5">{{ $pendingCount }}</p>
                    </div>
                    <div class="admin-card p-2 fade-up-fast stagger-4">
                        <p class="text-xs text-slate-600 uppercase font-medium">Confirmed</p>
                        <p class="text-2xl font-bold text-emerald-600 mt-0.5">{{ $confirmedCount }}</p>
                    </div>
                    <div class="admin-card p-2 fade-up-fast stagger-4">
                        <p class="text-xs text-slate-600 uppercase font-medium">Unpaid Confirmed</p>
                        <p class="text-2xl font-bold text-amber-600 mt-0.5">{{ $unpaidConfirmedCount }}</p>
                    </div>
                </div>

                <div class="admin-card p-2 overflow-visible fade-up-fast stagger-2">
                    <h4 class="text-sm font-semibold text-slate-800 mb-2">Filters</h4>
                    <form method="GET" class="space-y-2">
                        <div>
                            <label for="status" class="block text-sm font-medium text-slate-700">Status</label>
                            <select name="status" id="status" class="mt-1 block w-full input-polished text-sm">
                                <option value="all" {{ $status == 'all' ? 'selected' : '' }}>All</option>
                                <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ $status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="reschedule_required" {{ $status == 'reschedule_required' ? 'selected' : '' }}>Reschedule</option>
                                <option value="cancelled" {{ $status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div>
                            <label for="date_filter" class="block text-sm font-medium text-slate-700">Date</label>
                            <select name="date_filter" id="date_filter" class="mt-1 block w-full input-polished text-sm">
                                <option value="all_time" {{ $dateFilter == 'all_time' ? 'selected' : '' }}>All Time</option>
                                <option value="today" {{ $dateFilter == 'today' ? 'selected' : '' }}>Today</option>
                                <option value="this_week" {{ $dateFilter == 'this_week' ? 'selected' : '' }}>This Week</option>
                                <option value="upcoming" {{ $dateFilter == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full btn btn-primary text-sm">Apply</button>
                    </form>
                </div>

                <div class="admin-card p-3 fade-up-fast">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm font-semibold text-slate-800">Latest Activity</h3>
                        <span class="text-xs text-slate-500">Recent</span>
                    </div>
                    @php
                        $activityBaseFilters = [
                            'status' => $status ?? 'all',
                            'date_filter' => $dateFilter ?? 'all_time',
                        ];
                    @endphp
                    <div class="flex gap-1 mb-2 overflow-x-auto whitespace-nowrap pb-1">
                        <a href="/patient/dashboard?{{ http_build_query(array_merge($activityBaseFilters, ['activity_filter' => 'all'])) }}" class="px-2 py-1 rounded-md text-xs font-semibold {{ ($activityFilter ?? 'all') === 'all' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">All ({{ $activityCounts['all'] ?? 0 }})</a>
                        <a href="/patient/dashboard?{{ http_build_query(array_merge($activityBaseFilters, ['activity_filter' => 'booking'])) }}" class="px-2 py-1 rounded-md text-xs font-semibold {{ ($activityFilter ?? 'all') === 'booking' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">Booking ({{ $activityCounts['booking'] ?? 0 }})</a>
                        <a href="/patient/dashboard?{{ http_build_query(array_merge($activityBaseFilters, ['activity_filter' => 'approved'])) }}" class="px-2 py-1 rounded-md text-xs font-semibold {{ ($activityFilter ?? 'all') === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">Approved ({{ $activityCounts['approved'] ?? 0 }})</a>
                        <a href="/patient/dashboard?{{ http_build_query(array_merge($activityBaseFilters, ['activity_filter' => 'paid'])) }}" class="px-2 py-1 rounded-md text-xs font-semibold {{ ($activityFilter ?? 'all') === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">Paid ({{ $activityCounts['paid'] ?? 0 }})</a>
                        <a href="/patient/dashboard?{{ http_build_query(array_merge($activityBaseFilters, ['activity_filter' => 'unpaid'])) }}" class="px-2 py-1 rounded-md text-xs font-semibold {{ ($activityFilter ?? 'all') === 'unpaid' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700' }}">Unpaid ({{ $activityCounts['unpaid'] ?? 0 }})</a>
                    </div>
                    @if(($latestBookings ?? collect())->count() === 0)
                        <p class="text-sm text-slate-500">No booking activity yet.</p>
                    @else
                        <div class="space-y-2">
                            @foreach($latestBookings as $log)
                                <a href="/appointments/{{ $log->id }}" class="block border border-slate-200 rounded-lg p-2.5 hover:border-emerald-300 transition">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-medium text-slate-800 text-sm break-anywhere">{{ $log->treatment }}</p>
                                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $log->status == 'confirmed' ? 'bg-emerald-100 text-emerald-700' : ($log->status == 'pending' ? 'bg-orange-100 text-orange-700' : ($log->status == 'reschedule_required' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700')) }}">
                                            {{ ucfirst(str_replace('_', ' ', $log->status)) }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-600 mt-1">Booked {{ $log->created_at->format('M d, Y h:i A') }}</p>
                                    <p class="text-xs text-slate-600">Schedule {{ \Carbon\Carbon::parse($log->scheduled_at)->format('M d, Y h:i A') }}</p>
                                    <p class="text-xs text-slate-600 mt-0.5">
                                        @if(($log->latest_event_type ?? 'booked') === 'paid')
                                            Latest transaction: Paid
                                        @elseif(($log->latest_event_type ?? 'booked') === 'approved')
                                            Latest transaction: Approved by clinic
                                        @elseif(($log->latest_event_type ?? 'booked') === 'reschedule_required')
                                            Latest transaction: Marked for reschedule
                                        @elseif(($log->latest_event_type ?? 'booked') === 'cancelled')
                                            Latest transaction: Cancelled
                                        @else
                                            Latest transaction: Booking submitted
                                        @endif
                                        @if(!empty($log->latest_event_at))
                                            • {{ \Carbon\Carbon::parse($log->latest_event_at)->format('M d, Y h:i A') }}
                                        @endif
                                    </p>
                                    <p class="text-xs mt-1">
                                        <span class="px-2 py-0.5 rounded-full font-semibold {{ ($log->payment_method ?? 'cod') === 'paymongo' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700' }}">
                                            {{ ($log->payment_method ?? 'cod') === 'paymongo' ? 'Online Payment' : 'Cashier (COD)' }}
                                        </span>
                                    </p>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop