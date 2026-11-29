@extends('layouts.super-admin')

@section('title', __('Court Details'))

@section('content')
    <x-super-admin.page-header :title="$court->name" description="{{ __('Review court details and manage its listing status.') }}">
        <x-slot:actions>
            <a href="{{ route('super_admin.courts.index') }}" class="admin-button admin-button-outline">
                <span aria-hidden="true">{{ app()->isLocale('ar') ? '→' : '←' }}</span> {{ __('Back to courts') }}
            </a>
        </x-slot:actions>
    </x-super-admin.page-header>
    <x-super-admin.form-errors />

    <div class="super-admin-records">
        <x-dashboard-court-details :court="$court" :photo="$courtPhoto"
            :owner-url="$court->admin ? route('super_admin.admins.show', $court->admin) : null" />
        <section class="admin-card" aria-labelledby="court-review-decision">
            <div class="admin-card-header"><h2 id="court-review-decision">{{ __('Review decision') }}</h2></div>
            <form class="super-admin-filter-form" method="POST" action="{{ route('super_admin.courts.status', $court) }}">
                @csrf
                @method('PATCH')
                <div class="super-admin-filter-field">
                    <label class="form-label" for="court-status">{{ __('Court status') }}</label>
                    <select class="form-control" id="court-status" name="status">
                        @foreach (['pending', 'approved', 'rejected', 'inactive'] as $status)
                            <option value="{{ $status }}" @selected($court->status === $status)>{{ __(ucfirst($status)) }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="admin-button">{{ __('Save decision') }}</button>
            </form>
        </section>

        <section class="admin-card" aria-labelledby="court-recent-reviews">
            <div class="admin-card-header"><h2 id="court-recent-reviews">{{ __('Recent reviews (') }}{{ $court->reviews_count }})</h2></div>
            <x-super-admin.list-filters :action="route('super_admin.courts.show', $court)"
                placeholder="Reviewer or comment"
                :selects="['rating' => ['Rating', 'All ratings', $ratingOptions]]" />
            @forelse ($reviews as $review)
                <div class="super-admin-record-section">
                    <h3>{{ $review->rating }}/5</h3>
                    <p dir="auto">{{ $review->comment ?: 'No comment provided.' }}</p>
                    <small class="super-admin-muted">{{ $review->created_at?->format('Y-m-d') }}</small>
                </div>
            @empty
                <p class="super-admin-muted">{{ __(\App\Support\DashboardList::hasFilters(request()) ? 'No results match your filters.' : 'No reviews for this court yet.') }}</p>
            @endforelse
            {{ $reviews->links('components.super-admin.pagination') }}
        </section>
    </div>
@endsection
