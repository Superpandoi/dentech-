@extends('layout')

@section('title', 'Payment Confirmed - COD')

@section('content')
    <div class="max-w-2xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl border border-emerald-100 shadow-lg p-8 text-center">
            <!-- Success Icon -->
            <div class="flex justify-center mb-6">
                <div class="flex items-center justify-center w-20 h-20 rounded-full bg-emerald-100">
                    <svg class="h-12 w-12 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>

            <h1 class="text-3xl font-bold text-emerald-900 mb-2">Payment Method Selected</h1>
            <p class="text-slate-600 mb-8">You've selected to pay at the clinic (Cash on Delivery)</p>

            <!-- Payment Details -->
            <div class="bg-slate-50 rounded-xl p-6 mb-8 text-left">
                <h2 class="font-bold text-slate-900 mb-4">Payment Details</h2>
                
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-slate-600">Amount Due:</span>
                        <span class="font-bold text-slate-900">PHP {{ number_format($payment->amount, 2) }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-slate-600">Payment Method:</span>
                        <span class="font-bold text-slate-900">💵 Cash at Clinic</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-slate-600">Status:</span>
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-yellow-100 text-yellow-800 font-semibold text-sm">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 102 0V6z" clip-rule="evenodd"></path>
                            </svg>
                            Awaiting Payment
                        </span>
                    </div>
                </div>
            </div>

            <!-- Appointment Info -->
            <div class="bg-blue-50 rounded-xl p-6 mb-8 text-left border border-blue-100">
                <h2 class="font-bold text-blue-900 mb-4">Your Appointment</h2>
                
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-blue-700">Treatment</p>
                        <p class="font-bold text-blue-900">{{ $payment->appointment->treatment }}</p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-blue-700">Scheduled Date & Time</p>
                        <p class="font-bold text-blue-900">{{ $payment->appointment->scheduled_at->format('M d, Y • h:i A') }}</p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-blue-700">Reference Code</p>
                        <p class="font-mono font-bold text-blue-900 text-lg">{{ $payment->appointment->reference_code }}</p>
                    </div>
                </div>
            </div>

            <!-- Instructions -->
            <div class="bg-amber-50 rounded-xl p-6 mb-8 text-left border border-amber-100">
                <h2 class="font-bold text-amber-900 mb-4 flex items-center gap-2">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                    What to Do Next
                </h2>
                
                <ol class="space-y-3">
                    <li class="flex gap-3">
                        <span class="flex-shrink-0 flex items-center justify-center h-6 w-6 rounded-full bg-amber-700 text-white text-sm font-bold">1</span>
                        <span class="text-amber-900">Your appointment is <strong>provisionally confirmed</strong></span>
                    </li>
                    
                    <li class="flex gap-3">
                        <span class="flex-shrink-0 flex items-center justify-center h-6 w-6 rounded-full bg-amber-700 text-white text-sm font-bold">2</span>
                        <span class="text-amber-900">You'll receive a <strong>confirmation email</strong> shortly</span>
                    </li>
                    
                    <li class="flex gap-3">
                        <span class="flex-shrink-0 flex items-center justify-center h-6 w-6 rounded-full bg-amber-700 text-white text-sm font-bold">3</span>
                        <span class="text-amber-900"><strong>Arrive 15 minutes early</strong> on the appointment day</span>
                    </li>
                    
                    <li class="flex gap-3">
                        <span class="flex-shrink-0 flex items-center justify-center h-6 w-6 rounded-full bg-amber-700 text-white text-sm font-bold">4</span>
                        <span class="text-amber-900">Pay the amount in <strong>cash or card at the clinic</strong></span>
                    </li>
                </ol>
            </div>

            <!-- Bring With You -->
            <div class="bg-emerald-50 rounded-xl p-6 mb-8 text-left border border-emerald-100">
                <h3 class="font-bold text-emerald-900 mb-3">📋 Please Bring</h3>
                <ul class="space-y-2 text-emerald-900 text-sm">
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <strong>Reference Code:</strong> {{ $payment->appointment->reference_code }}
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <strong>Valid ID</strong> for verification
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <strong>Payment amount</strong> in cash or debit/credit card
                    </li>
                </ul>
            </div>

            <!-- Actions -->
            <div class="flex flex-col gap-3">
                <a href="/appointments/{{ $payment->appointment->id }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-6 rounded-xl transition duration-200">
                    View Appointment Details
                </a>
                
                <a href="/appointments" class="bg-slate-200 hover:bg-slate-300 text-slate-900 font-bold py-3 px-6 rounded-xl transition duration-200">
                    Back to Appointments
                </a>
            </div>

            <!-- Support -->
            <div class="mt-8 pt-6 border-t border-slate-200">
                <p class="text-sm text-slate-600">
                    Questions? <a href="mailto:support@dentech.com" class="text-emerald-600 hover:underline font-semibold">Contact us</a>
                </p>
            </div>
        </div>
    </div>
@endsection
