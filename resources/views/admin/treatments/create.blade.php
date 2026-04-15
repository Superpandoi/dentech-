@extends('layout')

@section('title', 'Create Treatment')

@section('content')
    <div class="max-w-3xl mx-auto space-y-4">
        <div class="admin-hero p-5 md:p-6 flex justify-between items-center gap-3">
            <h2 class="text-4xl font-bold text-emerald-900">Create New Treatment</h2>
            <a href="/admin/treatments" class="btn btn-secondary">Back to Treatments</a>
        </div>

        @if(session('error'))
            <div class="flash-error p-4 rounded-xl">{{ session('error') }}</div>
        @endif

        <div class="admin-card p-6">
            <form action="/admin/treatments" method="POST" class="space-y-4" data-confirm="Create this treatment now?" data-confirm-title="Create Treatment" data-confirm-ok="Create Treatment">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Treatment Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="mt-1 block w-full input-polished" required>
                    @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
                    <textarea name="description" id="description" rows="4" class="mt-1 block w-full input-polished" required>{{ old('description') }}</textarea>
                    @error('description')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label for="price" class="block text-sm font-medium text-slate-700">Price (PHP)</label>
                        <input type="number" name="price" id="price" value="{{ old('price') }}" step="0.01" min="0" class="mt-1 block w-full input-polished" required>
                        @error('price')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="duration" class="block text-sm font-medium text-slate-700">Duration (minutes)</label>
                        <input type="number" name="duration" id="duration" value="{{ old('duration') }}" min="15" max="480" class="mt-1 block w-full input-polished" required>
                        @error('duration')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700">Status</label>
                    <select name="status" id="status" class="mt-1 block w-full input-polished">
                        <option value="available" {{ old('status', 'available') == 'available' ? 'selected' : '' }}>Available</option>
                        <option value="unavailable" {{ old('status') == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                    </select>
                    @error('status')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary">Create Treatment</button>
                    <a href="/admin/treatments" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@stop