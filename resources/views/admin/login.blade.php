@extends('layout')

@section('title', 'Admin Login')

@section('content')
    <div class="max-w-lg mx-auto space-y-4">
        <div class="admin-hero p-6 text-center">
            <p class="uppercase tracking-[0.18em] text-xs font-bold text-emerald-700">Secure Area</p>
            <h2 class="text-4xl font-bold text-emerald-900">Admin Login</h2>
        </div>

        @if(session('success'))
            <div class="flash-success p-4 rounded-xl">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash-error p-4 rounded-xl">{{ session('error') }}</div>
        @endif

        <div class="admin-card p-6">
            <form action="/admin/login" method="POST" class="space-y-4">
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
                <button type="submit" class="w-full btn btn-primary">Login as Admin</button>
            </form>
        </div>

        <p class="mt-4 text-sm text-slate-600">Back to <a href="/home" class="text-emerald-700 underline">Home</a>.</p>
    </div>
@stop