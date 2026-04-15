@extends('layout')

@section('title', 'Register')

@section('content')
    <div class="max-w-lg mx-auto space-y-4">
        <div class="admin-hero p-6 text-center fade-up-soft">
            <p class="uppercase tracking-[0.18em] text-xs font-bold text-emerald-700">Get Started</p>
            <h2 class="text-4xl font-bold text-emerald-900">Patient Registration</h2>
        </div>

        @if(session('error'))
            <div class="flash-error p-4 rounded-xl fade-up-soft">{{ session('error') }}</div>
        @endif

        <div class="admin-card p-6 fade-up-soft stagger-1">
            <form action="/auth/register" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Full Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="mt-1 block w-full input-polished" required>
                    @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="mt-1 block w-full input-polished" required>
                    @error('email')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-slate-700">Phone Number</label>
                    <div class="grid grid-cols-3 gap-2 mt-1">
                        <select name="phone_country" id="phone_country" class="input-polished">
                            <option value="+1" {{ old('phone_country', '+63') === '+1' ? 'selected' : '' }}>US +1</option>
                            <option value="+44" {{ old('phone_country', '+63') === '+44' ? 'selected' : '' }}>GB +44</option>
                            <option value="+61" {{ old('phone_country', '+63') === '+61' ? 'selected' : '' }}>AU +61</option>
                            <option value="+81" {{ old('phone_country', '+63') === '+81' ? 'selected' : '' }}>JP +81</option>
                            <option value="+86" {{ old('phone_country', '+63') === '+86' ? 'selected' : '' }}>CN +86</option>
                            <option value="+33" {{ old('phone_country', '+63') === '+33' ? 'selected' : '' }}>FR +33</option>
                            <option value="+49" {{ old('phone_country', '+63') === '+49' ? 'selected' : '' }}>DE +49</option>
                            <option value="+91" {{ old('phone_country', '+63') === '+91' ? 'selected' : '' }}>IN +91</option>
                            <option value="+55" {{ old('phone_country', '+63') === '+55' ? 'selected' : '' }}>BR +55</option>
                            <option value="+63" {{ old('phone_country', '+63') === '+63' ? 'selected' : '' }}>PH +63</option>
                        </select>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="input-polished col-span-2" placeholder="9085861831" inputmode="numeric" autocomplete="tel-national" maxlength="15" required>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">Numbers only. Do not include spaces or symbols.</p>
                    @error('phone_country')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                    @error('phone')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                    <input type="password" name="password" id="password" class="mt-1 block w-full input-polished" required>
                    @error('password')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="mt-1 block w-full input-polished" required>
                </div>
                <button type="submit" class="w-full btn btn-primary btn-cta">Create Account</button>
            </form>
        </div>

        <p class="mt-4 text-sm text-slate-600">Already registered? <a href="/auth/login" class="text-emerald-700 underline">Login here</a>.</p>
    </div>

    <script>
        (() => {
            const phoneInput = document.getElementById('phone');
            const countrySelect = document.getElementById('phone_country');

            if (!phoneInput || !countrySelect) return;

            const maxByCountry = {
                '+1': 10,
                '+44': 10,
                '+61': 9,
                '+81': 10,
                '+86': 11,
                '+33': 9,
                '+49': 11,
                '+91': 10,
                '+55': 11,
                '+63': 10,
            };

            const applyMaxLength = () => {
                const selected = countrySelect.value;
                phoneInput.maxLength = maxByCountry[selected] || 15;
                phoneInput.value = phoneInput.value.replace(/\D+/g, '').slice(0, phoneInput.maxLength);
            };

            phoneInput.addEventListener('input', () => {
                phoneInput.value = phoneInput.value.replace(/\D+/g, '').slice(0, phoneInput.maxLength);
            });

            countrySelect.addEventListener('change', applyMaxLength);
            applyMaxLength();
        })();
    </script>
@stop