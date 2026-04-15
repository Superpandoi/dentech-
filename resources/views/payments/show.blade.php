@extends('layout')

@section('title', 'Payment - ' . $appointment->treatment)

@section('content')
    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-slate-900 mb-2">Appointment Payment</h1>
            <p class="text-slate-600">Select your preferred payment method</p>
        </div>

        @if (session('error'))
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                <p class="text-red-700">{{ session('error') }}</p>
            </div>
        @endif

        @if(!$paymongoAvailable)
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6">
                <p class="text-amber-800 font-semibold">Online payment is currently unavailable.</p>
                <p class="text-amber-700 text-sm mt-1">PayMongo credentials are not configured yet, so please use Cash on Delivery for now.</p>
            </div>
        @endif

        <!-- Appointment Summary -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 mb-8 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900 mb-6">Appointment Details</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-slate-600 font-semibold mb-1">Treatment</p>
                    <p class="text-lg text-slate-900 font-bold">{{ $appointment->treatment }}</p>
                </div>
                
                <div>
                    <p class="text-sm text-slate-600 font-semibold mb-1">Reference Code</p>
                    <p class="text-lg text-slate-900 font-mono">{{ $appointment->reference_code }}</p>
                </div>
                
                <div>
                    <p class="text-sm text-slate-600 font-semibold mb-1">Scheduled Date & Time</p>
                    <p class="text-lg text-slate-900 font-bold">{{ $appointment->scheduled_at->format('M d, Y • h:i A') }}</p>
                </div>
                
                <div class="bg-emerald-50 rounded-xl p-4 border border-emerald-100">
                    <p class="text-sm text-emerald-700 font-semibold mb-1">Total Amount Due</p>
                    <p class="text-3xl text-emerald-900 font-bold">PHP {{ number_format($appointment->price, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Payment Method Selection -->
        <form action="{{ url("/payments/{$appointment->id}") }}" method="POST" data-confirm="true" data-confirm-title="Confirm Payment Method" data-confirm-ok="Proceed">
            @csrf
            
            <div class="grid md:grid-cols-2 gap-6 mb-8">
                <!-- PayMongo Option -->
                <label class="cursor-pointer {{ !$paymongoAvailable ? 'opacity-50 pointer-events-none' : '' }}">
                    <div class="border-2 rounded-2xl p-6 transition duration-300 {{ old('payment_method') === 'paymongo' ? 'border-emerald-500 bg-emerald-50' : 'border-slate-200 bg-white hover:border-emerald-200' }}">
                        <input type="radio" name="payment_method" value="paymongo" class="sr-only" {{ old('payment_method') === 'paymongo' ? 'checked' : '' }} {{ !$paymongoAvailable ? 'disabled' : '' }}>
                        
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-xl bg-emerald-100">
                                    <svg class="h-6 w-6 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h10m4 0a1 1 0 11-2 0 1 1 0 012 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            
                            <div class="flex-grow">
                                <h3 class="text-lg font-bold text-slate-900 mb-2">Online Payment</h3>
                                <p class="text-sm text-slate-600 mb-3">Secure payment via PayMongo</p>
                                
                                <div class="flex flex-wrap gap-2">
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
                                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M0 11a2 2 0 012-2h3.29a2 2 0 011.804 1.018l2.087 3.71a2 2 0 001.804 1.018H20v-8a2 2 0 00-2-2h-2.5a2 2 0 00-1 3.723V8.5a2 2 0 00-2-2h-2.5a2 2 0 00-1 3.723v2.054a2 2 0 00-2 2v4a2 2 0 01-2 2H2a2 2 0 01-2-2v-7z"></path>
                                        </svg>
                                        GCash
                                    </span>
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-purple-100 text-purple-700 text-xs font-semibold">
                                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"></path>
                                        </svg>
                                        Card
                                    </span>
                                </div>
                                
                                <p class="text-xs text-slate-500 mt-3">
                                    {{ $paymongoAvailable ? '⏱️ Instant confirmation' : '⚠️ Currently unavailable' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </label>

                <!-- COD Option -->
                <label class="cursor-pointer">
                    <div class="border-2 rounded-2xl p-6 transition duration-300 {{ old('payment_method') === 'cod' ? 'border-amber-500 bg-amber-50' : 'border-slate-200 bg-white hover:border-amber-200' }}">
                        <input type="radio" name="payment_method" value="cod" class="sr-only" {{ old('payment_method') === 'cod' ? 'checked' : '' }}>
                        
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-xl bg-amber-100">
                                    <svg class="h-6 w-6 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            
                            <div class="flex-grow">
                                <h3 class="text-lg font-bold text-slate-900 mb-2">Pay at Clinic</h3>
                                <p class="text-sm text-slate-600 mb-3">Cash on Delivery (COD)</p>
                                
                                <ul class="space-y-2 text-xs text-slate-600">
                                    <li class="flex items-center gap-2">
                                        <svg class="h-4 w-4 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 10 10.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        Pay on appointment day
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <svg class="h-4 w-4 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 10 10.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        Flexible payment
                                    </li>
                                </ul>
                                
                                <p class="text-xs text-amber-700 mt-3 font-semibold">⚠️ Appointment confirmed after payment</p>
                            </div>
                        </div>
                    </div>
                </label>
            </div>

            @error('payment_method')
                <p class="text-red-600 text-sm mb-4">{{ $message }}</p>
            @enderror

            <div class="flex gap-4">
                <button type="submit" class="flex-grow bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-6 rounded-xl transition duration-200">
                    Proceed with Payment
                </button>
                
                <a href="/appointments/{{ $appointment->id }}" class="px-6 py-3 bg-slate-200 hover:bg-slate-300 text-slate-900 font-bold rounded-xl transition duration-200">
                    Cancel
                </a>
            </div>
        </form>

        <!-- Important Notes -->
        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 mt-8">
            <h3 class="font-bold text-blue-900 mb-3">Important Information</h3>
            <ul class="space-y-2 text-sm text-blue-900">
                <li class="flex gap-2">
                    <span class="text-blue-600 font-bold">•</span>
                    <span>Your appointment will not be confirmed until payment is received.</span>
                </li>
                <li class="flex gap-2">
                    <span class="text-blue-600 font-bold">•</span>
                    <span>Please keep your payment receipt for your records.</span>
                </li>
                <li class="flex gap-2">
                    <span class="text-blue-600 font-bold">•</span>
                    <span>If paying by card or GCash, you'll receive instant confirmation via email.</span>
                </li>
                <li class="flex gap-2">
                    <span class="text-blue-600 font-bold">•</span>
                    <span>For COD, please arrive 15 minutes early with your reference code.</span>
                </li>
            </ul>
        </div>
    </div>
@endsection
