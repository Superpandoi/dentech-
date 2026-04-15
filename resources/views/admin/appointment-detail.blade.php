@extends('layout')

@section('title', 'Appointment Details')

@section('content')
    <div class="max-w-4xl mx-auto space-y-4">
        <div class="admin-hero p-5 md:p-6">
            <div class="flex justify-between items-center gap-3 flex-wrap">
                <div class="flex items-center gap-2 flex-wrap">
                    <h2 class="text-4xl font-bold text-emerald-900">Appointment Details</h2>
                    @if($appointment->payment && $appointment->payment->status === 'paid')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-emerald-100 text-emerald-800">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Paid
                        </span>
                    @endif
                </div>
            <div class="flex flex-wrap gap-2">
                <a href="/admin/dashboard" class="btn btn-secondary">Back to Dashboard</a>
                <form action="/admin/logout" method="POST" class="inline" data-confirm="Log out of the admin account now?" data-confirm-title="Logout" data-confirm-ok="Logout">
                    @csrf
                    <button type="submit" class="btn btn-danger">Logout</button>
                </form>
            </div>
            </div>
        </div>

        @if(session('success'))
            <div class="flash-success p-4 rounded-xl">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash-error p-4 rounded-xl">{{ session('error') }}</div>
        @endif
        @if(session('warning'))
            <div class="flash-warning p-4 rounded-xl">{{ session('warning') }}</div>
        @endif

        <div class="admin-card p-6">
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <h3 class="text-xl font-semibold text-slate-800 mb-4">Appointment Information</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-slate-600">Reference Code</label>
                            <p class="text-lg font-mono bg-slate-100 p-2 rounded break-anywhere">{{ $appointment->reference_code }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-600">Treatment</label>
                            <p class="text-lg">{{ $appointment->treatment }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-600">Price</label>
                            <p class="text-lg font-bold text-emerald-600">PHP {{ number_format($appointment->price, 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-600">Scheduled Date & Time</label>
                            <p class="text-lg">{{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('l, F d, Y \a\t h:i A') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-600">Status</label>
                            <span class="px-3 py-1 rounded-full text-sm font-medium
                                @if($appointment->status === 'pending') bg-orange-100 text-orange-800
                                @elseif($appointment->status === 'confirmed') bg-emerald-100 text-emerald-800
                                @elseif($appointment->status === 'reschedule_required') bg-yellow-100 text-yellow-800
                                @elseif($appointment->status === 'cancelled') bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-600">Created At</label>
                            <p class="text-sm text-slate-500">{{ $appointment->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-600">Admin Notes</label>
                            <p class="text-sm text-slate-500">{{ $appointment->notes ? $appointment->notes : 'No notes' }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-xl font-semibold text-slate-800 mb-4">Patient Information</h3>
                    <div class="space-y-3">
                        @if($appointment->user)
                            <div>
                                <label class="block text-sm font-medium text-slate-600">Patient Name</label>
                                <p class="text-lg">{{ $appointment->user->name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-600">Email</label>
                                <p class="text-lg break-anywhere">{{ $appointment->user->email }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-600">Phone</label>
                                <p class="text-lg">{{ $appointment->user->phone ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-600">Medical Alerts</label>
                                <p class="text-lg">{{ $appointment->user->medical_alerts ?? 'None' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-600">Account Type</label>
                                <p class="text-lg">Registered Patient</p>
                            </div>
                        @else
                            <div>
                                <label class="block text-sm font-medium text-slate-600">Guest Name</label>
                                <p class="text-lg">{{ $appointment->guest_name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-600">Email</label>
                                <p class="text-lg break-anywhere">{{ $appointment->guest_email }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-600">Account Type</label>
                                <p class="text-lg">Guest Booking</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Payment Information -->
            <div class="mt-8 pt-6 border-t border-slate-200">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Payment Information</h3>
                @if($appointment->payment)
                    <div class="bg-slate-50 rounded-lg p-4 space-y-3">
                        <div class="flex justify-between">
                            <span class="text-slate-600 font-medium">Amount:</span>
                            <span class="font-bold text-slate-900">PHP {{ number_format($appointment->payment->amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-600 font-medium">Payment Method:</span>
                            <span class="font-bold text-slate-900">{{ ucfirst($appointment->payment->payment_method) }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 font-medium">Payment Status:</span>
                            <span class="px-3 py-1 rounded-full text-sm font-medium
                                @if($appointment->payment->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($appointment->payment->status === 'paid') bg-emerald-100 text-emerald-800
                                @elseif($appointment->payment->status === 'failed') bg-red-100 text-red-800
                                @elseif($appointment->payment->status === 'refunded') bg-blue-100 text-blue-800
                                @endif">
                                {{ ucfirst($appointment->payment->status) }}
                            </span>
                        </div>
                        @if($appointment->payment->paid_at)
                            <div class="flex justify-between">
                                <span class="text-slate-600 font-medium">Paid Date:</span>
                                <span class="font-bold text-slate-900">{{ $appointment->payment->paid_at->format('M d, Y h:i A') }}</span>
                            </div>
                            <p class="text-xs text-slate-500">Payment marked as paid on {{ $appointment->payment->paid_at->format('M d, Y h:i A') }}.</p>
                        @endif
                        @if($appointment->payment->transaction_id)
                            <div class="flex justify-between">
                                <span class="text-slate-600 font-medium">Transaction ID:</span>
                                <span class="font-mono text-sm text-slate-600">{{ $appointment->payment->transaction_id }}</span>
                            </div>
                        @endif
                        
                        @if($appointment->payment->status === 'pending' && $appointment->payment->payment_method === 'cod')
                            <div class="mt-4 pt-4 border-t border-slate-200">
                                <form action="/payments/{{ $appointment->payment->id }}/confirm-cod" method="POST" class="inline" data-confirm="Mark this payment as received?" data-confirm-title="Confirm COD Payment" data-confirm-ok="Confirm">
                                    @csrf
                                    <input type="hidden" name="payment_date" value="{{ date('Y-m-d') }}">
                                    <button type="submit" class="btn btn-primary">Mark as Paid</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-yellow-800">
                        <p>No payment record found. Payment will be created after appointment confirmation.</p>
                    </div>
                @endif

            </div>

            <div class="mt-8 pt-6 border-t border-slate-200">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Actions</h3>
                <div class="flex flex-wrap gap-3">
                    @if($appointment->status === 'pending')
                        <form action="/admin/appointments/{{ $appointment->id }}/confirm" method="POST" class="inline" data-confirm="Approve this booking request?" data-confirm-title="Approve Booking Request" data-confirm-ok="Approve">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-cta">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Approve Booking Request
                            </button>
                        </form>
                    @endif

                    @if(in_array($appointment->status, ['pending', 'confirmed', 'reschedule_required']))
                        <form action="/admin/appointments/{{ $appointment->id }}/cancel" method="POST" class="inline" data-confirm="Cancel this appointment?" data-confirm-title="Cancel Appointment" data-confirm-ok="Yes, cancel">
                            @csrf
                            <button type="submit" class="btn btn-danger">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Cancel Appointment
                            </button>
                        </form>
                    @endif

                    @if(in_array($appointment->status, ['confirmed', 'cancelled']))
                        <form action="/admin/appointments/{{ $appointment->id }}" method="POST" class="inline" data-confirm="Delete this appointment permanently?" data-confirm-title="Delete Appointment" data-confirm-ok="Delete">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete Appointment</button>
                        </form>
                    @endif

                    <button onclick="openRescheduleModal()" class="btn btn-secondary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Reschedule Appointment
                    </button>
                </div>
            </div>
        </div>

        <div id="rescheduleModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-xl border border-emerald-100 p-6 w-full max-w-md shadow-2xl">
                    <h3 class="text-lg font-semibold mb-4">Reschedule Appointment</h3>
                    <form action="/admin/appointments/{{ $appointment->id }}/reschedule" method="POST" class="space-y-4" data-confirm="Reschedule this appointment and notify the patient?" data-confirm-title="Reschedule Appointment" data-confirm-ok="Reschedule">
                        @csrf
                        <div>
                            <label for="scheduled_date" class="block text-sm font-medium text-slate-700">New Appointment Date</label>
                            <input type="date" name="scheduled_date" id="scheduled_date" value="{{ old('scheduled_date', \Carbon\Carbon::parse($appointment->scheduled_at)->format('Y-m-d')) }}" class="mt-1 block w-full input-polished" required>
                        </div>
                        <div>
                            <label for="scheduled_time" class="block text-sm font-medium text-slate-700">New Appointment Time</label>
                            <select name="scheduled_time" id="scheduled_time" class="mt-1 block w-full input-polished" required>
                                <option value="">Select time</option>
                            </select>
                        </div>
                        <div>
                            <label for="notes" class="block text-sm font-medium text-slate-700">Notes (optional)</label>
                            <textarea name="notes" id="notes" class="mt-1 block w-full input-polished" rows="3" placeholder="e.g., patient needs extra time for consent">{{ old('notes', $appointment->notes) }}</textarea>
                            <p class="text-xs text-slate-500 mt-1">Optional: add a reason for the adjustment (helps staff and patient communication).</p>
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 btn btn-primary">Reschedule</button>
                            <button type="button" onclick="closeRescheduleModal()" class="flex-1 btn btn-secondary">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
            const scheduleDate = document.getElementById('scheduled_date');
            const scheduleTime = document.getElementById('scheduled_time');
            const appointmentTreatment = '{{ $appointment->treatment }}';
            const appointmentInitialTime = '{{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('H:i') }}';

            function format12Hour(value) {
                const [hourString, minute] = value.split(':');
                let hour = parseInt(hourString, 10);
                const suffix = hour >= 12 ? 'PM' : 'AM';
                hour = hour % 12;
                if (hour === 0) hour = 12;
                return `${hour}:${minute} ${suffix}`;
            }

            function generateTimeOptions() {
                const start = 8;
                const end = 20;
                const existing = scheduleTime.value;

                scheduleTime.innerHTML = '<option value="">Select time</option>';
                for (let h = start; h <= end; h++) {
                    ['00', '15', '30', '45'].forEach(min => {
                        if (h === end && min !== '00') return;
                        const value = `${String(h).padStart(2, '0')}:${min}`;
                        const option = document.createElement('option');
                        option.value = value;
                        option.textContent = format12Hour(value);
                        if (value === existing || value === appointmentInitialTime) {
                            option.selected = true;
                        }
                        scheduleTime.appendChild(option);
                    });
                }
            }

            function fetchUnavailableSlots() {
                const date = scheduleDate.value;
                if (!date) return;

                fetch(`/appointments/unavailable-slots?treatment=${encodeURIComponent(appointmentTreatment)}&date=${encodeURIComponent(date)}`)
                    .then(response => response.json())
                    .then(data => {
                        const blocked = data.unavailable || [];
                        for (const option of scheduleTime.options) {
                            if (!option.value) continue;
                            if (blocked.includes(option.value)) {
                                option.disabled = true;
                                option.classList.add('bg-gray-100', 'text-gray-400');
                            } else {
                                option.disabled = false;
                                option.classList.remove('bg-gray-100', 'text-gray-400');
                            }
                        }
                    });
            }

            function openRescheduleModal() {
                document.getElementById('rescheduleModal').classList.remove('hidden');
                generateTimeOptions();
                fetchUnavailableSlots();
            }

            function closeRescheduleModal() {
                document.getElementById('rescheduleModal').classList.add('hidden');
            }

            scheduleDate.addEventListener('change', fetchUnavailableSlots);
            scheduleTime.addEventListener('change', () => {});
        </script>
    </div>
@stop