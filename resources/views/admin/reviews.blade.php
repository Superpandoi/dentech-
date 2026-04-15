@extends('layout')

@section('title', 'Admin - Review Moderation')

@section('content')
    <div class="w-full max-w-7xl mx-auto space-y-5">
        <div class="admin-hero p-5 md:p-7 fade-up-fast">
            <div class="flex flex-wrap justify-between items-center gap-3">
                <div>
                    <p class="uppercase tracking-[0.18em] text-xs font-bold text-emerald-700">Clinic Feedback</p>
                    <h2 class="text-4xl font-bold text-emerald-900">Review Moderation</h2>
                    <p class="text-sm text-slate-600 mt-1">Show, hide, or delete reviews displayed on the landing page.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="/admin/dashboard" class="btn btn-secondary">Back to Dashboard</a>
                    <a href="/home#reviews" class="btn btn-secondary" target="_blank" rel="noopener noreferrer">View Public Reviews</a>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="flash-success p-4 rounded-xl fade-up-fast">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash-error p-4 rounded-xl fade-up-fast">{{ session('error') }}</div>
        @endif

        <div class="admin-card p-4 fade-up-fast">
            <div class="flex flex-wrap gap-2">
                <a href="/admin/reviews?visibility=all" class="btn {{ $visibility === 'all' ? 'btn-primary' : 'btn-secondary' }}">All ({{ $counts['all'] }})</a>
                <a href="/admin/reviews?visibility=visible" class="btn {{ $visibility === 'visible' ? 'btn-primary' : 'btn-secondary' }}">Visible ({{ $counts['visible'] }})</a>
                <a href="/admin/reviews?visibility=hidden" class="btn {{ $visibility === 'hidden' ? 'btn-primary' : 'btn-secondary' }}">Hidden ({{ $counts['hidden'] }})</a>
            </div>
        </div>

        @if($reviews->count() === 0)
            <div class="empty-state fade-up-fast">
                <p class="font-semibold">No reviews found</p>
                <p class="text-sm mt-1">Reviews submitted by patients or guests will appear here.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($reviews as $review)
                    <article class="admin-card p-4 fade-up-fast">
                        <div class="flex flex-wrap justify-between gap-2 items-start">
                            <div>
                                <p class="font-semibold text-slate-800 break-anywhere">{{ $review->reviewer_name }}</p>
                                <p class="text-xs text-slate-500">Submitted {{ $review->created_at->format('M d, Y h:i A') }}</p>
                                <p class="text-amber-500 text-sm mt-1">{{ str_repeat('★', (int) $review->rating) }}<span class="text-slate-300">{{ str_repeat('★', 5 - (int) $review->rating) }}</span></p>
                            </div>
                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $review->is_visible ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700' }}">
                                {{ $review->is_visible ? 'Visible on Home' : 'Hidden from Home' }}
                            </span>
                        </div>

                        <p class="text-sm text-slate-700 mt-2 break-anywhere">{{ $review->comment }}</p>

                        <div class="mt-3 flex flex-wrap gap-2">
                            <form action="/admin/reviews/{{ $review->id }}/visibility" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-secondary text-xs">
                                    {{ $review->is_visible ? 'Hide Review' : 'Show Review' }}
                                </button>
                            </form>

                            <form action="/admin/reviews/{{ $review->id }}" method="POST" data-confirm="Delete this review permanently?" data-confirm-title="Delete Review" data-confirm-ok="Delete">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger text-xs">Delete</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="admin-card p-3 fade-up-fast">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
@stop
