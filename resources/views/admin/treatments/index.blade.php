@extends('layout')

@section('title', 'Manage Treatments')

@section('content')
    <div class="w-full max-w-6xl mx-auto space-y-5">
        <div class="admin-hero p-5 md:p-7 fade-up-fast">
            <div class="flex flex-wrap justify-between items-center gap-3">
                <div>
                    <p class="uppercase tracking-[0.18em] text-xs font-bold text-emerald-700">Catalog</p>
                    <h2 class="text-4xl font-bold text-emerald-900">Manage Treatments</h2>
                </div>
                <div class="space-x-2">
                    <a href="/admin/dashboard" class="btn btn-secondary">Back to Dashboard</a>
                    <a href="/admin/treatments/create" class="btn btn-primary btn-cta">Add New Treatment</a>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="flash-success p-4 rounded-xl fade-up-fast">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash-error p-4 rounded-xl fade-up-fast">{{ session('error') }}</div>
        @endif

        @if(count($treatments) === 0)
            <div class="empty-state fade-up-fast">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v2a2 2 0 002 2m14 0v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6m6 4h6"></path>
                </svg>
                <p class="font-semibold">No treatments configured</p>
                <p class="text-sm mt-1">Create your first treatment to start accepting appointment requests.</p>
                <a href="/admin/treatments/create" class="btn btn-primary btn-cta mt-3">Create your first treatment</a>
            </div>
        @else
            <div class="admin-card admin-table-container fade-up stagger-1">
                <div class="overflow-x-auto desktop-table">
                    <table class="min-w-full text-left">
                        <thead class="bg-slate-50">
                            <tr>
                            <th class="px-4 py-3 border-b sticky top-0 bg-slate-50">Name</th>
                            <th class="px-4 py-3 border-b sticky top-0 bg-slate-50">Description</th>
                            <th class="px-4 py-3 border-b sticky top-0 bg-slate-50">Price</th>
                            <th class="px-4 py-3 border-b sticky top-0 bg-slate-50">Duration</th>
                            <th class="px-4 py-3 border-b sticky top-0 bg-slate-50">Status</th>
                            <th class="px-4 py-3 border-b sticky top-0 bg-slate-50">Appointments</th>
                            <th class="px-4 py-3 border-b sticky top-0 bg-slate-50">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-scroll-body treatments-scroll">
                        @foreach($treatments as $treatment)
                            <tr class="border-b hover:bg-slate-50 fade-up">
                                <td class="px-4 py-3 font-semibold">{{ $treatment->name }}</td>
                                <td class="px-4 py-3">{{ Str::limit($treatment->description, 50) }}</td>
                                <td class="px-4 py-3">PHP {{ number_format($treatment->price, 2) }}</td>
                                <td class="px-4 py-3">{{ $treatment->duration }} mins</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full text-xs {{ $treatment->status == 'available' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                        {{ ucfirst($treatment->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">{{ $treatment->appointments()->count() }}</td>
                                <td class="px-4 py-3">
                                    <details class="inline-block relative">
                                        <summary class="btn btn-secondary cursor-pointer">Manage</summary>
                                        <div class="absolute right-0 mt-1 w-32 bg-white border border-slate-200 shadow-lg rounded z-10">
                                            <a href="/admin/treatments/{{ $treatment->id }}/edit" class="block px-3 py-1 text-sm text-slate-600 hover:bg-slate-100">Edit</a>
                                            @if($treatment->appointments()->count() === 0)
                                                <form action="/admin/treatments/{{ $treatment->id }}" method="POST" data-confirm="Are you sure you want to delete this treatment?" data-confirm-title="Delete Treatment" data-confirm-ok="Delete">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="w-full text-left px-3 py-1 text-sm text-red-600 hover:bg-slate-100">Delete</button>
                                                </form>
                                            @endif
                                        </div>
                                    </details>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mobile-cards p-3">
                @foreach($treatments as $treatment)
                    <div class="border border-emerald-100 rounded-xl p-4 bg-white fade-up">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="font-bold text-slate-800">{{ $treatment->name }}</p>
                                <p class="text-sm text-slate-600 mt-1">{{ Str::limit($treatment->description, 70) }}</p>
                            </div>
                            <span class="px-2 py-1 rounded-full text-xs {{ $treatment->status == 'available' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">{{ ucfirst($treatment->status) }}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 mt-3 text-sm text-slate-700">
                            <p>PHP {{ number_format($treatment->price, 2) }}</p>
                            <p>{{ $treatment->duration }} mins</p>
                            <p>Appointments: {{ $treatment->appointments()->count() }}</p>
                        </div>
                        <div class="mt-3 grid grid-cols-2 gap-2">
                            <a href="/admin/treatments/{{ $treatment->id }}/edit" class="btn btn-secondary text-xs">Edit</a>
                            @if($treatment->appointments()->count() === 0)
                                <form action="/admin/treatments/{{ $treatment->id }}" method="POST" data-confirm="Are you sure you want to delete this treatment?" data-confirm-title="Delete Treatment" data-confirm-ok="Delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger text-xs w-full">Delete</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        </div>
    </div>
@stop