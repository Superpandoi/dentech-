@extends('layout')

@section('title', 'My Profile')

@section('content')
    <div class="max-w-3xl mx-auto space-y-4">
        <div class="admin-hero p-5 md:p-6 fade-up">
            <h2 class="text-4xl font-bold text-emerald-900">My Profile</h2>
            <p class="text-slate-600 text-sm mt-1">Keep your details updated so the clinic can serve you better.</p>
        </div>

        @if(session('success'))
            <div class="flash-success p-4 rounded-xl fade-up">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash-error p-4 rounded-xl fade-up">{{ session('error') }}</div>
        @endif

        <div class="admin-card p-6 fade-up stagger-1">
            <form action="/patient/profile" method="POST" class="space-y-4" data-confirm="Save these profile changes?" data-confirm-title="Save Profile Changes" data-confirm-ok="Save Changes">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Full Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="mt-1 block w-full input-polished">
                    @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="mt-1 block w-full input-polished">
                    @error('email')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-slate-700">Phone Number</label>
                    <div class="grid grid-cols-3 gap-2 mt-1">
                        <select name="phone_country" id="phone_country" class="input-polished">
                            <option value="+1" {{ old('phone_country', $phoneCountry ?? '+1') === '+1' ? 'selected' : '' }}>🇺🇸 +1</option>
                            <option value="+44" {{ old('phone_country', $phoneCountry ?? '+1') === '+44' ? 'selected' : '' }}>🇬🇧 +44</option>
                            <option value="+61" {{ old('phone_country', $phoneCountry ?? '+1') === '+61' ? 'selected' : '' }}>🇦🇺 +61</option>
                            <option value="+81" {{ old('phone_country', $phoneCountry ?? '+1') === '+81' ? 'selected' : '' }}>🇯🇵 +81</option>
                            <option value="+86" {{ old('phone_country', $phoneCountry ?? '+1') === '+86' ? 'selected' : '' }}>🇨🇳 +86</option>
                            <option value="+33" {{ old('phone_country', $phoneCountry ?? '+1') === '+33' ? 'selected' : '' }}>🇫🇷 +33</option>
                            <option value="+49" {{ old('phone_country', $phoneCountry ?? '+1') === '+49' ? 'selected' : '' }}>🇩🇪 +49</option>
                            <option value="+91" {{ old('phone_country', $phoneCountry ?? '+1') === '+91' ? 'selected' : '' }}>🇮🇳 +91</option>
                            <option value="+55" {{ old('phone_country', $phoneCountry ?? '+1') === '+55' ? 'selected' : '' }}>🇧🇷 +55</option>
                            <option value="+63" {{ old('phone_country', $phoneCountry ?? '+1') === '+63' ? 'selected' : '' }}>🇵🇭 +63</option>
                        </select>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $phoneLocal ?? '') }}" placeholder="9085861831" class="input-polished col-span-2" inputmode="numeric" autocomplete="tel-national" maxlength="15">
                    </div>
                    <p class="text-xs text-slate-500 mt-1">Numbers only. Do not include spaces or symbols.</p>
                    @error('phone')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="medical_alerts" class="block text-sm font-medium text-slate-700">Medical Alerts / Allergies</label>
                    <textarea name="medical_alerts" id="medical_alerts" rows="4" placeholder="e.g., Allergic to penicillin, has gag reflex..." class="mt-1 block w-full input-polished">{{ old('medical_alerts', $user->medical_alerts) }}</textarea>
                    <p class="text-xs text-slate-500 mt-1">This helps our clinic staff provide you with the best care.</p>
                    @error('medical_alerts')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="/patient/dashboard" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>

        <div class="admin-card p-6 fade-up stagger-2">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-slate-800">Account Security</h3>
                    <p class="text-slate-600 text-sm mt-1">Manage your password and security settings.</p>
                </div>
                <button type="button" onclick="openPasswordModal()" class="btn btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                    Change Password
                </button>
            </div>
        </div>
    </div>

    <div id="passwordModal" class="fixed inset-0 bg-slate-900/60 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-3 md:p-5">
            <div class="w-full max-w-md rounded-2xl border border-emerald-100 bg-white shadow-2xl">
                <div class="border-b border-emerald-100 bg-gradient-to-r from-emerald-900 to-emerald-700 text-white p-6">
                    <h3 class="text-2xl font-bold">Change Password</h3>
                    <p class="text-emerald-100 text-sm mt-1">Update your password to keep your account secure.</p>
                </div>

                <form action="/patient/profile" method="POST" class="space-y-4 p-6" data-confirm="Update your password now?" data-confirm-title="Change Password" data-confirm-ok="Update Password">
                    @csrf
                    <input type="hidden" name="action" value="change_password">

                    <div>
                        <label for="modal_current_password" class="block text-sm font-semibold text-slate-700">Current Password</label>
                        <input type="password" name="current_password" id="modal_current_password" placeholder="Enter your current password" class="mt-2 block w-full input-polished" required>
                        @error('current_password')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="modal_new_password" class="block text-sm font-semibold text-slate-700">New Password</label>
                        <input type="password" name="new_password" id="modal_new_password" placeholder="Enter a strong new password" class="mt-2 block w-full input-polished" required>
                        <p class="text-xs text-slate-500 mt-1">Must be at least 8 characters long.</p>
                        @error('new_password')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="modal_new_password_confirmation" class="block text-sm font-semibold text-slate-700">Confirm New Password</label>
                        <input type="password" name="new_password_confirmation" id="modal_new_password_confirmation" placeholder="Re-enter your new password" class="mt-2 block w-full input-polished" required>
                        @error('new_password_confirmation')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex gap-2 pt-2">
                        <button type="button" onclick="closePasswordModal()" class="flex-1 rounded-lg bg-slate-200 text-slate-800 py-2.5 hover:bg-slate-300 transition font-semibold">Cancel</button>
                        <button type="submit" class="flex-1 rounded-lg bg-emerald-600 text-white py-2.5 hover:bg-emerald-700 transition font-semibold">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const passwordModal = document.getElementById('passwordModal');
        const profilePhoneInput = document.getElementById('phone');
        const profilePhoneCountry = document.getElementById('phone_country');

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

        function applyProfilePhoneMaxLength() {
            if (!profilePhoneInput || !profilePhoneCountry) return;
            profilePhoneInput.maxLength = maxByCountry[profilePhoneCountry.value] || 15;
            profilePhoneInput.value = profilePhoneInput.value.replace(/\D+/g, '').slice(0, profilePhoneInput.maxLength);
        }

        function openPasswordModal() {
            passwordModal.classList.remove('hidden');
        }

        function closePasswordModal() {
            passwordModal.classList.add('hidden');
        }

        passwordModal.addEventListener('click', (event) => {
            if (event.target === passwordModal) {
                closePasswordModal();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !passwordModal.classList.contains('hidden')) {
                closePasswordModal();
            }
        });

        if (profilePhoneInput && profilePhoneCountry) {
            profilePhoneInput.addEventListener('input', () => {
                profilePhoneInput.value = profilePhoneInput.value.replace(/\D+/g, '').slice(0, profilePhoneInput.maxLength);
            });
            profilePhoneCountry.addEventListener('change', applyProfilePhoneMaxLength);
            applyProfilePhoneMaxLength();
        }
    </script>
@stop