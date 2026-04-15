@extends('layout')

@section('title', 'Treatments')

@section('content')
    <style>
        .calendar-day {
            height: 2.5rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 700;
            transition: all 150ms ease;
        }

        .calendar-day-available {
            background: #bbf7d0;
            color: #065f46;
        }

        .calendar-day-available:hover {
            background: #86efac;
        }

        .calendar-day-partial {
            background: #fde68a;
            color: #92400e;
        }

        .calendar-day-partial:hover {
            background: #fcd34d;
        }

        .calendar-day-unavailable {
            background: #fca5a5;
            color: #7f1d1d;
            cursor: not-allowed;
        }

        .calendar-day-past {
            background: #cbd5e1;
            color: #475569;
            cursor: not-allowed;
        }

        html.dark-theme .calendar-day-available {
            background: #16a34a;
            color: #ecfdf5;
        }

        html.dark-theme .calendar-day-available:hover {
            background: #15803d;
        }

        html.dark-theme .calendar-day-partial {
            background: #d97706;
            color: #fffbeb;
        }

        html.dark-theme .calendar-day-partial:hover {
            background: #b45309;
        }

        html.dark-theme .calendar-day-unavailable {
            background: #dc2626;
            color: #fff1f2;
        }

        html.dark-theme .calendar-day-past {
            background: #475569;
            color: #e2e8f0;
        }

        html.dark-theme .calendar-legend-available {
            background-color: #22c55e !important;
        }

        html.dark-theme .calendar-legend-partial {
            background-color: #f59e0b !important;
        }

        html.dark-theme .calendar-legend-unavailable {
            background-color: #ef4444 !important;
        }

        html.dark-theme .calendar-legend-past {
            background-color: #94a3b8 !important;
        }

        /* Disabled time slots in dark mode */
        html.dark-theme select option:disabled {
            color: #6b7280;
            background-color: #374151;
        }

        html.dark-theme select option {
            background-color: #1f2937;
            color: #f3f4f6;
        }
    </style>
    <div class="max-w-7xl mx-auto">
        <div class="relative overflow-hidden rounded-3xl border border-emerald-100 bg-gradient-to-br from-white via-emerald-50/60 to-amber-50/70 px-6 py-8 md:px-10 md:py-10 mb-8">
            <div class="absolute -top-20 -right-20 h-56 w-56 rounded-full bg-emerald-200/40 blur-3xl"></div>
            <div class="absolute -bottom-20 -left-12 h-52 w-52 rounded-full bg-amber-200/30 blur-3xl"></div>
            <div class="relative">
                <p class="uppercase tracking-[0.2em] text-xs font-bold text-emerald-700 mb-2">Digital Booking</p>
                <h2 class="text-4xl md:text-5xl font-bold text-emerald-900 mb-3">Plan Your Visit With Confidence</h2>
                <p class="text-slate-600 max-w-3xl">Choose a treatment, view live date availability, and reserve a fitting slot in a few clicks. Green calendar dates have available time windows, while red dates are currently full.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="flash-success p-4 rounded-xl mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash-error p-4 rounded-xl mb-4">{{ session('error') }}</div>
        @endif

        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3 mb-8">
            @foreach($treatments as $treatment)
                <div class="rounded-2xl border p-5 transition duration-300 {{ $treatment->status === 'available' ? 'border-emerald-100 bg-white hover:-translate-y-1 hover:shadow-xl cursor-pointer' : 'border-slate-200 bg-slate-50 opacity-70 cursor-not-allowed' }}"
                    @if($treatment->status === 'available') onclick='openBookingModal(@json($treatment->name), {{ $treatment->price }}, {{ $treatment->duration }})' @endif>
                    <div class="flex justify-between items-start gap-3 mb-3">
                        <h3 class="text-2xl font-bold text-slate-800 leading-tight">{{ $treatment->name }}</h3>
                        @if($treatment->status === 'available')
                            <span class="text-[11px] uppercase tracking-wider font-bold rounded-full px-2 py-1 bg-emerald-100 text-emerald-700">Open</span>
                        @else
                            <span class="text-[11px] uppercase tracking-wider font-bold rounded-full px-2 py-1 bg-red-100 text-red-700">Unavailable</span>
                        @endif
                    </div>

                    <p class="text-slate-600 text-sm leading-relaxed min-h-[54px]">{{ $treatment->description }}</p>

                    <div class="mt-4 flex items-end justify-between">
                        <div>
                            <p class="text-emerald-800 text-xl font-extrabold">PHP {{ number_format($treatment->price, 2) }}</p>
                            <p class="text-xs text-slate-500 mt-1">Duration: {{ $treatment->duration }} mins</p>
                        </div>
                        <span class="text-xs text-slate-500">Tap to book</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="rounded-2xl border border-emerald-100 bg-white p-5 md:p-6">
            <h3 class="text-2xl font-bold text-emerald-900 mb-3">Helpful Booking Features</h3>
            <div class="grid md:grid-cols-3 gap-4 text-sm text-slate-600">
                <div class="rounded-xl bg-emerald-50 border border-emerald-100 p-4">Live calendar: dates are marked green when available and red when full.</div>
                <div class="rounded-xl bg-emerald-50 border border-emerald-100 p-4">Earliest slot helper: jump to the next available date automatically.</div>
                <div class="rounded-xl bg-emerald-50 border border-emerald-100 p-4">Smart schedule preview: instantly shows your estimated end time.</div>
            </div>
        </div>

        <div id="bookingModal" class="fixed inset-0 bg-slate-900/60 hidden z-50">
            <div class="flex items-center justify-center min-h-screen p-3 md:p-5">
                <div class="w-full max-w-5xl max-h-[92vh] overflow-y-auto rounded-2xl border border-emerald-100 bg-white shadow-2xl">
                    <div class="grid lg:grid-cols-5">
                        <div class="lg:col-span-2 bg-gradient-to-br from-emerald-900 to-emerald-700 text-white p-6 md:p-8">
                            <p class="text-[11px] uppercase tracking-[0.2em] text-emerald-100">Appointment Summary</p>
                            <h3 id="selectedTreatment" class="mt-2 text-3xl md:text-4xl font-bold">Selected Treatment</h3>

                            <div class="mt-6 space-y-3 text-sm">
                                <div class="flex justify-between border-b border-white/20 pb-2">
                                    <span class="text-emerald-100">Price</span>
                                    <span id="selectedPrice" class="font-bold">PHP 0.00</span>
                                </div>
                                <div class="flex justify-between border-b border-white/20 pb-2">
                                    <span class="text-emerald-100">Duration</span>
                                    <span><span id="selectedDuration" class="font-bold">0</span> mins</span>
                                </div>
                                <div class="flex justify-between border-b border-white/20 pb-2">
                                    <span class="text-emerald-100">Date</span>
                                    <span id="summaryDate" class="font-semibold">Not selected</span>
                                </div>
                                <div class="flex justify-between border-b border-white/20 pb-2">
                                    <span class="text-emerald-100">Time</span>
                                    <span id="summaryTime" class="font-semibold">Not selected</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-emerald-100">Estimated End</span>
                                    <span id="estimatedEnd" class="font-semibold">--</span>
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-3 p-5 md:p-7">
                            <form action="/treatments/book" method="POST" class="space-y-4" data-confirm="Submit this booking request?" data-confirm-title="Submit Booking Request" data-confirm-ok="Submit Request">
                                @csrf
                                <input type="hidden" name="treatment" id="treatment" value="{{ old('treatment') }}">
                                <input type="hidden" name="scheduled_date" id="scheduled_date" value="{{ old('scheduled_date') }}">

                                <div class="grid md:grid-cols-2 gap-4">
                                    <div class="rounded-xl border border-emerald-100 p-4">
                                        <div class="flex items-center justify-between mb-3">
                                            <button type="button" id="calendarPrev" class="h-9 w-9 rounded-lg border border-emerald-200 text-emerald-700 hover:bg-emerald-50">&lt;</button>
                                            <p id="calendarMonthLabel" class="font-bold text-emerald-900"></p>
                                            <button type="button" id="calendarNext" class="h-9 w-9 rounded-lg border border-emerald-200 text-emerald-700 hover:bg-emerald-50">&gt;</button>
                                        </div>

                                        <div class="grid grid-cols-7 gap-1 text-[11px] font-semibold uppercase text-slate-500 mb-2">
                                            <span class="text-center">Sun</span>
                                            <span class="text-center">Mon</span>
                                            <span class="text-center">Tue</span>
                                            <span class="text-center">Wed</span>
                                            <span class="text-center">Thu</span>
                                            <span class="text-center">Fri</span>
                                            <span class="text-center">Sat</span>
                                        </div>

                                        <div id="calendarGrid" class="grid grid-cols-7 gap-1"></div>

                                        <div class="flex flex-wrap gap-3 text-xs mt-3">
                                            <span class="inline-flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-emerald-500 calendar-legend-available"></span>Available</span>
                                            <span class="inline-flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-amber-500 calendar-legend-partial"></span>Already booked slots</span>
                                            <span class="inline-flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-red-500 calendar-legend-unavailable"></span>Unavailable</span>
                                            <span class="inline-flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-slate-400 calendar-legend-past"></span>Past</span>
                                        </div>

                                        <p id="calendarStatus" class="text-xs text-slate-500 mt-2">Select a treatment to load date availability.</p>
                                        @error('scheduled_date')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                                    </div>

                                    <div class="space-y-3">
                                        <div>
                                            <label for="scheduled_time" class="block text-sm font-semibold text-slate-700">Appointment Time</label>
                                            <select name="scheduled_time" id="scheduled_time" class="mt-1 block w-full border border-slate-300 rounded-lg p-2.5" required>
                                                <option value="">Select time</option>
                                            </select>
                                            <p id="slotStatus" class="text-xs text-slate-500 mt-1">Select a green date to see available times.</p>
                                            @error('scheduled_time')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                                        </div>

                                        <button type="button" id="pickEarliest" class="w-full rounded-lg border border-emerald-200 bg-emerald-50 py-2.5 text-sm font-semibold text-emerald-800 hover:bg-emerald-100">Pick Earliest Available Slot</button>

                                        <div>
                                            <label for="booking_email" class="block text-sm font-semibold text-slate-700">Email for Booking Updates</label>
                                            <input type="email" name="booking_email" id="booking_email" value="{{ old('booking_email', $bookingEmail ?? '') }}" class="mt-1 block w-full border border-slate-300 rounded-lg p-2.5" placeholder="you@example.com" required>
                                            <p class="text-xs text-slate-500 mt-1">This email receives your booking confirmation right away and another email when admin updates your status.</p>
                                            @error('booking_email')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                                        </div>

                                        <div>
                                            <label for="payment_method" class="block text-sm font-semibold text-slate-700">Preferred Payment Method</label>
                                            <select name="payment_method" id="payment_method" class="mt-1 block w-full border border-slate-300 rounded-lg p-2.5" required>
                                                <option value="cod" {{ old('payment_method', 'cod') === 'cod' ? 'selected' : '' }}>Pay at Clinic Cashier (COD)</option>
                                                <option value="paymongo" {{ old('payment_method') === 'paymongo' ? 'selected' : '' }}>Online Payment (PayMongo)</option>
                                            </select>
                                            <p class="text-xs text-slate-500 mt-1">You can pay at cashier after treatment, or choose online payment when available.</p>
                                            @error('payment_method')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                                        </div>

                                        @if(!session('user_id'))
                                            <div>
                                                <label for="guest_name" class="block text-sm font-semibold text-slate-700">Your Name</label>
                                                <input type="text" name="guest_name" id="guest_name" value="{{ old('guest_name') }}" class="mt-1 block w-full border border-slate-300 rounded-lg p-2.5" required>
                                                @error('guest_name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                                            </div>
                                        @endif

                                        <div>
                                            <label for="notes" class="block text-sm font-semibold text-slate-700">Notes (optional)</label>
                                            <textarea name="notes" id="notes" class="mt-1 block w-full border border-slate-300 rounded-lg p-2.5" rows="3" placeholder="Anything the clinic should know before your visit?">{{ old('notes') }}</textarea>
                                            <p class="text-xs text-slate-500 mt-1">Staff will follow your selected payment method once your booking is confirmed.</p>
                                            @error('notes')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col-reverse sm:flex-row gap-2 pt-1">
                                    <button type="button" onclick="closeBookingModal()" class="sm:flex-1 rounded-lg bg-slate-200 text-slate-800 py-2.5 hover:bg-slate-300 transition">Cancel</button>
                                    <button type="submit" class="sm:flex-1 rounded-lg bg-emerald-600 text-white py-2.5 font-semibold hover:bg-emerald-700 transition">Submit Booking Request</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('bookingModal');
        const timeSelect = document.getElementById('scheduled_time');
        const dateInput = document.getElementById('scheduled_date');
        const treatmentInput = document.getElementById('treatment');
        const slotStatus = document.getElementById('slotStatus');
        const calendarGrid = document.getElementById('calendarGrid');
        const calendarMonthLabel = document.getElementById('calendarMonthLabel');
        const calendarStatus = document.getElementById('calendarStatus');
        const summaryDate = document.getElementById('summaryDate');
        const summaryTime = document.getElementById('summaryTime');
        const estimatedEnd = document.getElementById('estimatedEnd');
        const pickEarliestBtn = document.getElementById('pickEarliest');
        const bookingForm = modal.querySelector('form[action="/treatments/book"]');

        const treatmentCatalog = @json($treatments->mapWithKeys(fn ($t) => [$t->name => ['price' => (float) $t->price, 'duration' => (int) $t->duration]])->toArray());
        const oldTreatment = @json(old('treatment'));
        const oldDate = @json(old('scheduled_date'));
        const oldTime = @json(old('scheduled_time'));
        const today = new Date();
        const state = {
            selectedDuration: 0,
            selectedDate: dateInput.value || '',
            selectedTime: oldTime || '',
            dateStatuses: {},
            bookedSlotsByDate: {},
            nextAvailableDate: null,
            monthView: new Date(today.getFullYear(), today.getMonth(), 1),
        };

        function toYmd(dateObj) {
            const year = dateObj.getFullYear();
            const month = String(dateObj.getMonth() + 1).padStart(2, '0');
            const day = String(dateObj.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        function humanDate(ymd) {
            if (!ymd) return 'Not selected';
            const dateObj = new Date(`${ymd}T00:00:00`);
            return new Intl.DateTimeFormat('en-US', {
                year: 'numeric', month: 'short', day: 'numeric', weekday: 'short'
            }).format(dateObj);
        }

        function format12Hour(value) {
            const [hourString, minute] = value.split(':');
            let hour = parseInt(hourString, 10);
            const suffix = hour >= 12 ? 'PM' : 'AM';
            hour = hour % 12;
            if (hour === 0) hour = 12;
            return `${hour}:${minute} ${suffix}`;
        }

        function isPastDateTime(dateValue, timeValue) {
            if (!dateValue || !timeValue) return false;
            const [h, m] = timeValue.split(':').map(Number);
            const chosen = new Date(`${dateValue}T00:00:00`);
            chosen.setHours(h, m, 0, 0);
            return chosen <= new Date();
        }

        function updateSummary() {
            summaryDate.textContent = humanDate(state.selectedDate);
            summaryTime.textContent = state.selectedTime ? format12Hour(state.selectedTime) : 'Not selected';

            if (state.selectedDate && state.selectedTime && state.selectedDuration > 0) {
                const [h, m] = state.selectedTime.split(':').map(Number);
                const end = new Date(`${state.selectedDate}T00:00:00`);
                end.setHours(h, m + state.selectedDuration + 15, 0, 0);
                estimatedEnd.textContent = new Intl.DateTimeFormat('en-US', {
                    hour: 'numeric', minute: '2-digit', hour12: true
                }).format(end);
            } else {
                estimatedEnd.textContent = '--';
            }
        }

        function generateTimeOptions() {
            timeSelect.innerHTML = '<option value="">Select time</option>';

            for (let h = 8; h <= 20; h++) {
                ['00', '15', '30', '45'].forEach((min) => {
                    if (h === 20 && min !== '00') return;
                    const value = `${String(h).padStart(2, '0')}:${min}`;
                    const option = document.createElement('option');
                    option.value = value;
                    option.textContent = format12Hour(value);
                    timeSelect.appendChild(option);
                });
            }
        }

        async function fetchMonthAvailability() {
            const treatment = treatmentInput.value;
            if (!treatment) return;

            const month = state.monthView.getMonth() + 1;
            const year = state.monthView.getFullYear();

            try {
                const response = await fetch(`/appointments/unavailable-slots?treatment=${encodeURIComponent(treatment)}&month=${month}&year=${year}`);
                const data = await response.json();

                state.dateStatuses = data.dates || {};
                state.bookedSlotsByDate = data.booked_slots || {};
                state.nextAvailableDate = data.next_available_date || null;
                renderCalendar();

                if (!state.selectedDate) {
                    calendarStatus.textContent = 'Pick a green date to continue with time selection.';
                }
            } catch (error) {
                calendarStatus.textContent = 'Could not load calendar availability.';
            }
        }

        function renderCalendar() {
            const monthName = state.monthView.toLocaleString('en-US', { month: 'long', year: 'numeric' });
            calendarMonthLabel.textContent = monthName;
            calendarGrid.innerHTML = '';

            const firstDay = new Date(state.monthView.getFullYear(), state.monthView.getMonth(), 1);
            const lastDay = new Date(state.monthView.getFullYear(), state.monthView.getMonth() + 1, 0);
            const pad = firstDay.getDay();

            for (let i = 0; i < pad; i++) {
                const padCell = document.createElement('div');
                padCell.className = 'h-10';
                calendarGrid.appendChild(padCell);
            }

            for (let day = 1; day <= lastDay.getDate(); day++) {
                const dateObj = new Date(state.monthView.getFullYear(), state.monthView.getMonth(), day);
                const key = toYmd(dateObj);
                const status = state.dateStatuses[key] || 'unavailable';
                const blockedCount = state.bookedSlotsByDate[key] || 0;
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = String(day);
                btn.className = 'calendar-day';

                if (status === 'available') {
                    btn.classList.add('calendar-day-available');
                    btn.addEventListener('click', () => selectDate(key));
                    btn.title = 'Available';
                } else if (status === 'partially_booked') {
                    btn.classList.add('calendar-day-partial');
                    btn.addEventListener('click', () => selectDate(key));
                    btn.title = `Already booked slots: ${blockedCount}.`;
                } else if (status === 'past') {
                    btn.classList.add('calendar-day-past');
                    btn.addEventListener('click', () => {
                        calendarStatus.textContent = 'Past dates are not bookable.';
                        window.AppPrompt?.alert('You cannot book a past date. Please choose an available future date.', { title: 'Past Date Not Allowed' });
                    });
                    btn.title = 'Past date';
                } else {
                    btn.classList.add('calendar-day-unavailable');
                    btn.addEventListener('click', () => {
                        calendarStatus.textContent = 'Unavailable: fully booked for this date.';
                    });
                    btn.title = 'Unavailable / already fully booked';
                }

                if (state.selectedDate === key) {
                    btn.classList.add('ring-2', 'ring-emerald-700', 'ring-offset-2');
                }

                calendarGrid.appendChild(btn);
            }
        }

        async function selectDate(ymd, options = {}) {
            const status = state.dateStatuses[ymd];
            if (status === 'past') {
                calendarStatus.textContent = 'Past dates are not bookable.';
                return;
            }

            if (status === 'unavailable') {
                calendarStatus.textContent = 'Unavailable: fully booked for this date.';
                return;
            }

            state.selectedDate = ymd;
            dateInput.value = ymd;
            renderCalendar();
            updateSummary();
            await fetchUnavailableTimes(options.autoPickTime === true);

            if (status === 'partially_booked') {
                const blockedCount = state.bookedSlotsByDate[ymd] || 0;
                calendarStatus.textContent = `Already booked slots: ${blockedCount}. Select an available time below.`;
            }
        }

        async function fetchUnavailableTimes(autoPickTime = false) {
            const treatment = treatmentInput.value;
            const date = dateInput.value;

            if (!treatment || !date) {
                slotStatus.textContent = 'Select a green date to see available times.';
                return;
            }

            try {
                const response = await fetch(`/appointments/unavailable-slots?treatment=${encodeURIComponent(treatment)}&date=${encodeURIComponent(date)}`);
                const data = await response.json();
                const blocked = data.unavailable || [];
                let blockedCount = 0;

                for (const option of timeSelect.options) {
                    if (!option.value) continue;
                    const blockedByServer = blocked.includes(option.value);
                    const blockedByPast = isPastDateTime(date, option.value);

                    if (blockedByServer || blockedByPast) {
                        option.disabled = true;
                        option.classList.add('text-slate-400');
                        blockedCount++;
                    } else {
                        option.disabled = false;
                        option.classList.remove('text-slate-400');
                    }
                }

                if (state.selectedTime && blocked.includes(state.selectedTime)) {
                    state.selectedTime = '';
                    timeSelect.value = '';
                }

                if (autoPickTime) {
                    const firstAvailable = Array.from(timeSelect.options).find((option) => option.value && !option.disabled);
                    if (firstAvailable) {
                        timeSelect.value = firstAvailable.value;
                        state.selectedTime = firstAvailable.value;
                    }
                }

                const availableCount = Math.max(0, (timeSelect.options.length - 1) - blockedCount);
                slotStatus.textContent = availableCount > 0
                    ? `${availableCount} time slots available for ${humanDate(date)}.`
                    : `No time slots available for ${humanDate(date)}.`;

                updateSummary();
            } catch (error) {
                slotStatus.textContent = 'Could not load time slots. Please try again.';
            }
        }

        function openBookingModal(treatmentName, price, duration) {
            document.getElementById('selectedTreatment').textContent = treatmentName;
            document.getElementById('selectedPrice').textContent = `PHP ${parseFloat(price).toFixed(2)}`;
            document.getElementById('selectedDuration').textContent = duration;

            treatmentInput.value = treatmentName;
            state.selectedDuration = Number(duration);
            state.monthView = state.selectedDate
                ? new Date(`${state.selectedDate}T00:00:00`)
                : new Date(today.getFullYear(), today.getMonth(), 1);

            generateTimeOptions();
            modal.classList.remove('hidden');

            if (state.selectedDate) {
                dateInput.value = state.selectedDate;
            }
            if (state.selectedTime) {
                timeSelect.value = state.selectedTime;
            }

            updateSummary();
            fetchMonthAvailability().then(() => {
                if (state.selectedDate) fetchUnavailableTimes();
            });
        }

        function closeBookingModal() {
            modal.classList.add('hidden');
        }

        function selectEarliestSlot() {
            if (!state.nextAvailableDate) {
                calendarStatus.textContent = 'No available dates in this month.';
                return;
            }

            const nextDateObj = new Date(`${state.nextAvailableDate}T00:00:00`);
            state.monthView = new Date(nextDateObj.getFullYear(), nextDateObj.getMonth(), 1);
            fetchMonthAvailability().then(() => {
                selectDate(state.nextAvailableDate, { autoPickTime: true });
            });
        }

        document.getElementById('calendarPrev').addEventListener('click', () => {
            state.monthView = new Date(state.monthView.getFullYear(), state.monthView.getMonth() - 1, 1);
            fetchMonthAvailability();
        });

        document.getElementById('calendarNext').addEventListener('click', () => {
            state.monthView = new Date(state.monthView.getFullYear(), state.monthView.getMonth() + 1, 1);
            fetchMonthAvailability();
        });

        pickEarliestBtn.addEventListener('click', selectEarliestSlot);

        timeSelect.addEventListener('change', () => {
            if (isPastDateTime(state.selectedDate, timeSelect.value)) {
                timeSelect.value = '';
                state.selectedTime = '';
                slotStatus.textContent = 'Past time slots are not bookable. Please choose an available future time.';
                window.AppPrompt?.alert('You cannot book a past time. Please select an available future slot.', { title: 'Past Time Not Allowed' });
                updateSummary();
                return;
            }

            state.selectedTime = timeSelect.value;
            updateSummary();
        });

        bookingForm.addEventListener('submit', (event) => {
            const chosenDate = dateInput.value;
            const chosenTime = timeSelect.value;

            if (!chosenDate || !chosenTime) {
                return;
            }

            if (isPastDateTime(chosenDate, chosenTime)) {
                event.preventDefault();
                slotStatus.textContent = 'Past time slots are not bookable. Please choose an available future time.';
                calendarStatus.textContent = 'Please choose a valid future date and time.';
                window.AppPrompt?.alert('Cannot book in the past. Please choose an available future date and time.', { title: 'Invalid Schedule' });
            }
        });

        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeBookingModal();
            }
        });

        if (oldTreatment && treatmentCatalog[oldTreatment]) {
            const oldMeta = treatmentCatalog[oldTreatment];
            state.selectedDate = oldDate || '';
            state.selectedTime = oldTime || '';
            openBookingModal(oldTreatment, oldMeta.price, oldMeta.duration);
        }
    </script>
@stop