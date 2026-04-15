@extends('layout')

@section('title', 'Login')

@section('content')
    <div class="min-h-[calc(100vh-4rem)] flex items-center justify-center p-4">
        <div class="w-full max-w-6xl admin-card p-6 lg:p-8 fade-up-soft">
            <div class="grid gap-8 lg:grid-cols-2 items-center">
        <div class="fade-up-soft stagger-1">
            <h2 class="text-4xl font-bold text-emerald-800 mb-4">Welcome to Dentech</h2>
            <p class="text-slate-600 mb-6 leading-relaxed">Your digital dental front desk is ready. Log in to book treatments, track appointment status, and get your reference code instantly. You can also book as a guest without registering.</p>
            <ul class="space-y-2 text-slate-700">
                <li>• Book hygiene, whitening, extraction, braces consultation</li>
                <li>• Have a reference code for paperless check-in</li>
                <li>• Admin controls appointment status in real time</li>
            </ul>
        </div>

        <div class="admin-card p-6 fade-up-soft stagger-2">
            <h3 class="text-2xl font-semibold text-emerald-800 mb-4">Login</h3>

            @if(session('success'))
                <div class="flash-success p-4 rounded-xl mb-4">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="flash-error p-4 rounded-xl mb-4">{{ session('error') }}</div>
            @endif

            <form action="/auth/login" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="mt-1 block w-full input-polished" required>
                    @error('email')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                    <input type="password" name="password" id="password" class="mt-1 block w-full input-polished" required>
                    @error('password')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="w-full btn btn-primary btn-cta">Login</button>
            </form>

            <form action="/auth/guest-login" method="POST" class="mt-3">
                @csrf
                <button type="submit" class="w-full btn btn-secondary">Continue as Guest</button>
            </form>

            <p class="mt-4 text-sm text-slate-600">No account? <a href="/auth/register" class="text-emerald-700 underline">Register here</a>.</p>
            </div>
        </div>
    </div>
@stop