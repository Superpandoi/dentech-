@extends('layout')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="w-full max-w-7xl mx-auto space-y-5">
        <div class="admin-hero p-5 md:p-7 fade-up-fast">
            <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
                <div>
                    <p class="uppercase tracking-[0.18em] text-xs font-bold text-emerald-700">Clinic Operations</p>
                    <h2 class="text-4xl font-bold text-emerald-900">Admin Dashboard</h2>
                </div>
                <div class="flex items-center justify-center gap-2 flex-wrap">
                    <a href="/admin/reviews" class="btn btn-secondary">Manage Reviews</a>
                    <a href="/admin/treatments" class="btn btn-secondary">Manage Treatments</a>
                    <a href="/admin/patients" class="btn btn-secondary">Patient Records</a>
                    <form action="/admin/logout" method="POST" class="inline" data-confirm="Log out of the admin account now?" data-confirm-title="Logout" data-confirm-ok="Logout">
                        @csrf
                        <button type="submit" class="btn btn-danger">Logout</button>
                    </form>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" class="flex items-center gap-2 flex-wrap w-full sm:w-auto">
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search appointments" class="input-polished text-sm w-full sm:min-w-[220px]" />
                    <button type="submit" class="btn btn-primary btn-cta text-sm">Go</button>
                    <a href="/admin/appointments/export?{{ http_build_query(request()->query()) }}" class="btn btn-secondary text-sm">Export CSV</a>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="flash-success p-4 rounded-xl fade-up-fast">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash-error p-4 rounded-xl fade-up-fast">{{ session('error') }}</div>
        @endif
        @if(session('warning'))
            <div class="flash-warning p-4 rounded-xl fade-up-fast">{{ session('warning') }}</div>
        @endif

        @php
            $baseFilters = [
                'payment_filter' => $paymentFilter,
                'date_filter' => $dateFilter,
                'treatment' => $treatment,
                'specific_date' => $specificDate,
                'search' => $search,
            ];
            $tabItems = [
                'all' => 'All',
                'pending' => 'Pending',
                'confirmed' => 'Confirmed',
                'cancelled' => 'Cancelled',
                'reschedule_required' => 'Reschedule',
            ];
        @endphp

        <div class="admin-card p-3 fade-up-fast">
            <div class="flex flex-wrap gap-2">
                @foreach($tabItems as $tabKey => $tabLabel)
                    <a
                        href="/admin/dashboard?{{ http_build_query(array_merge($baseFilters, ['status' => $tabKey])) }}"
                        class="btn {{ $status === $tabKey ? 'btn-primary' : 'btn-secondary' }}"
                    >
                        {{ $tabLabel }} ({{ $tabCounts[$tabKey] ?? 0 }})
                    </a>
                @endforeach
                <a
                    href="/admin/dashboard?{{ http_build_query(array_merge($baseFilters, ['status' => 'all', 'date_filter' => 'today'])) }}"
                    class="btn {{ $dateFilter === 'today' ? 'btn-primary' : 'btn-secondary' }}"
                >
                    Today ({{ $tabCounts['today'] ?? 0 }})
                </a>
                <a
                    href="/admin/dashboard?{{ http_build_query(array_merge($baseFilters, ['status' => 'confirmed', 'payment_filter' => 'unpaid'])) }}"
                    class="btn {{ $status === 'confirmed' && $paymentFilter === 'unpaid' ? 'btn-primary' : 'btn-secondary' }}"
                >
                    Need Payment ({{ $unpaidConfirmedCount ?? 0 }})
                </a>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="space-y-4">
                <div class="space-y-2">
                    <div class="admin-card p-5 fade-up-fast stagger-1">
                        <h3 class="text-lg font-semibold text-slate-800">Total Appointments Today</h3>
                        <p class="text-4xl font-bold text-emerald-600">{{ $totalToday }}</p>
                    </div>
                    <div class="admin-card p-5 fade-up-fast stagger-2">
                        <h3 class="text-lg font-semibold text-slate-800">Pending Requests</h3>
                        <p class="text-4xl font-bold text-orange-600">{{ $pendingCount }}</p>
                    </div>
                    <div class="admin-card p-5 fade-up-fast stagger-3">
                        <h3 class="text-lg font-semibold text-slate-800">Most Popular Service</h3>
                        <p class="text-lg font-bold text-slate-800">{{ $popularService ? $popularService->treatment : 'None' }}</p>
                        @if($popularService)
                            <p class="text-sm text-slate-500">{{ $popularService->count }} appointments</p>
                        @endif
                    </div>
                    <div class="admin-card p-5 fade-up-fast stagger-4">
                        <h3 class="text-lg font-semibold text-slate-800">Confirmed Awaiting Payment</h3>
                        <p class="text-4xl font-bold text-amber-600">{{ $unpaidConfirmedCount ?? 0 }}</p>
                    </div>
                </div>

                <div class="admin-card p-4 fade-up-fast stagger-4">
                    <form method="GET" class="space-y-4">
                        <div>
                            <label for="status" class="block text-sm font-medium text-slate-700">Filter by Status</label>
                            <select name="status" id="status" class="mt-1 block w-full input-polished">
                                <option value="all" {{ $status == 'all' ? 'selected' : '' }}>All Statuses</option>
                                <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ $status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="reschedule_required" {{ $status == 'reschedule_required' ? 'selected' : '' }}>Reschedule Required</option>
                                <option value="cancelled" {{ $status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div>
                            <label for="date_filter" class="block text-sm font-medium text-slate-700">Date Range</label>
                            <select name="date_filter" id="date_filter" class="mt-1 block w-full input-polished">
                                <option value="today" {{ $dateFilter == 'today' ? 'selected' : '' }}>Today</option>
                                <option value="this_week" {{ $dateFilter == 'this_week' ? 'selected' : '' }}>This Week</option>
                                <option value="all_time" {{ $dateFilter == 'all_time' ? 'selected' : '' }}>All Time</option>
                                <option value="specific" {{ $dateFilter == 'specific' ? 'selected' : '' }}>Specific Date</option>
                            </select>
                        </div>
                        <div>
                            <label for="payment_filter" class="block text-sm font-medium text-slate-700">Payment Status</label>
                            <select name="payment_filter" id="payment_filter" class="mt-1 block w-full input-polished">
                                <option value="all" {{ $paymentFilter == 'all' ? 'selected' : '' }}>All Payments</option>
                                <option value="unpaid" {{ $paymentFilter == 'unpaid' ? 'selected' : '' }}>Need Payment</option>
                                <option value="paid" {{ $paymentFilter == 'paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                        </div>
                        <div>
                            <label for="specific_date" class="block text-sm font-medium text-slate-700">Choose Date</label>
                            <input type="date" name="specific_date" id="specific_date" value="{{ $specificDate }}" class="mt-1 block w-full input-polished">
                        </div>
                        <div>
                            <label for="treatment" class="block text-sm font-medium text-slate-700">Filter by Treatment</label>
                            <select name="treatment" id="treatment" class="mt-1 block w-full input-polished">
                                <option value="all" {{ $treatment == 'all' ? 'selected' : '' }}>All Treatments</option>
                                @foreach($treatments as $t)
                                    <option value="{{ $t->name }}" {{ $treatment == $t->name ? 'selected' : '' }}>{{ $t->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="w-full btn btn-primary btn-cta">Apply Filters</button>
                    </form>
                </div>
            </div>

            <div class="md:col-span-2">
                @if(count($appointments) === 0)
                    <div class="empty-state fade-up-fast">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V9m-6 6l-2-2m0 0l2-2m-2 2h8"></path>
                        </svg>
                        <p class="font-semibold">No appointments for current filters</p>
                        <p class="text-sm mt-1">Try changing status, date, or treatment filters to see more results.</p>
                    </div>
                @else
                    <div class="appointment-history-compact space-y-3">
                        @foreach($appointments as $appointment)
                            <div class="admin-card p-4 fade-up-fast {{ $appointment->status === 'confirmed' ? 'border-emerald-300 bg-emerald-50/80' : '' }}">
                                <div class="flex justify-between items-start mb-3">
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-slate-800 text-base break-anywhere">{{ $appointment->treatment }}</h4>
                                        <p class="text-slate-600 text-sm">{{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('M d, Y h:i A') }}</p>
                                        <p class="text-slate-500 text-xs">Latest update: {{ $appointment->updated_at?->diffForHumans() }}</p>
                                        <p class="text-slate-600 text-sm mt-1 break-anywhere">
                                            @if($appointment->user)
                                                {{ $appointment->user->name }}<br><small>{{ $appointment->user->email }}</small>
                                            @else
                                                {{ $appointment->guest_name }}<br><small>{{ $appointment->guest_email }}</small>
                                            @endif
                                        </p>
                                    </div>
                                    <span class="px-2 py-1 text-xs font-medium rounded-full ml-2 {{ $appointment->status == 'confirmed' ? 'bg-emerald-100 text-emerald-800' : ($appointment->status == 'pending' ? 'bg-orange-100 text-orange-800' : ($appointment->status == 'reschedule_required' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')) }}">
                                        {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                                    </span>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="text-sm text-slate-500 break-anywhere">Ref: {{ $appointment->reference_code }}</p>
                                        <p class="text-sm text-slate-600">PHP {{ number_format($appointment->price, 2) }}</p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <a href="/admin/appointments/{{ $appointment->id }}" class="btn btn-secondary">Details</a>
                                        @if(in_array($appointment->status, ['confirmed', 'cancelled']))
                                            <form action="/admin/appointments/{{ $appointment->id }}" method="POST" data-confirm="Delete this appointment permanently?" data-confirm-title="Delete Appointment" data-confirm-ok="Delete">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="admin-card p-4 mt-4 fade-up-fast">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-base font-semibold text-slate-800">Latest Status Updates</h3>
                        <span class="text-xs text-slate-500">Newest first</span>
                    </div>
                    @if(($latestStatusUpdates ?? collect())->isEmpty())
                        <p class="text-sm text-slate-500">No recent confirmed, cancelled, or rescheduled updates yet.</p>
                    @else
                        <div class="space-y-2">
                            @foreach($latestStatusUpdates as $latest)
                                <a href="/admin/appointments/{{ $latest->id }}" class="block border border-slate-200 rounded-lg p-3 hover:border-emerald-300 transition">
                                    <div class="flex items-center justify-between gap-3">
                                        <p class="font-medium text-slate-800 text-sm break-anywhere">{{ $latest->treatment }}</p>
                                        <span class="px-2 py-0.5 text-xs font-medium rounded-full {{ $latest->status == 'confirmed' ? 'bg-emerald-100 text-emerald-800' : ($latest->status == 'reschedule_required' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                            {{ ucfirst(str_replace('_', ' ', $latest->status)) }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-600 mt-1 break-anywhere">
                                        @if($latest->user)
                                            {{ $latest->user->name }}
                                        @else
                                            {{ $latest->guest_name }}
                                        @endif
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">Updated {{ $latest->updated_at?->diffForHumans() }}</p>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="admin-card p-4 mt-4 fade-up-fast">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-base font-semibold text-slate-800">Confirmed Bookings Awaiting Payment</h3>
                        <span class="text-xs text-slate-500">Ready for payment confirmation</span>
                    </div>
                    @if(($unpaidConfirmedAppointments ?? collect())->isEmpty())
                        <p class="text-sm text-slate-500">No confirmed bookings are waiting for payment right now.</p>
                    @else
                        <div class="space-y-2">
                            @foreach($unpaidConfirmedAppointments as $awaiting)
                                <a href="/admin/appointments/{{ $awaiting->id }}" class="block border border-amber-200 rounded-lg p-3 bg-amber-50/50 hover:border-amber-300 transition">
                                    <div class="flex items-center justify-between gap-3">
                                        <p class="font-medium text-slate-800 text-sm break-anywhere">{{ $awaiting->treatment }}</p>
                                        <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-amber-100 text-amber-800">
                                            Need Payment
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-600 mt-1 break-anywhere">
                                        @if($awaiting->user)
                                            {{ $awaiting->user->name }}
                                        @else
                                            {{ $awaiting->guest_name }}
                                        @endif
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">{{ \Carbon\Carbon::parse($awaiting->scheduled_at)->format('M d, Y h:i A') }}</p>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@stop