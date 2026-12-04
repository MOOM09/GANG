@extends('admins.layout.app')

@section('title', __('Add Court'))
@section('page-title', 'Add New Court')

@section('content')
<div class="dashboard-wrapper">

    {{-- Page Header --}}
    <x-super-admin.page-header title="{{ __('Add Court') }}" description="{{ __('Set the court details, working hours, and prices.') }}">
        <x-slot:actions>
            <a class="admin-button admin-button-outline" href="{{ route('admin.courts.index') }}">{{ __('Back to my courts') }}</a>
        </x-slot:actions>
    </x-super-admin.page-header>

    {{-- Form --}}
    <div class="admin-card">

        <form action="{{ route('admin.courts.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label class="form-label" for="sport_id">{{ __('Sport') }}</label>

                <select name="sport_id" id="sport_id" class="form-control">
                    <option value="">{{ __('Select Sport') }}</option>

                    @foreach ($sports as $sport)
                    <option value="{{ $sport->id }}"
                        {{ old('sport_id') == $sport->id ? 'selected' : '' }}>
                        {{ __($sport->name) }}
                    </option>
                    @endforeach
                </select>

                @error('sport_id')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="name">{{ __('Court Name') }}</label>

                <input type="text"
                    name="name"
                    id="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    placeholder="{{ __('Enter court name') }}">

                @error('name')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="address">{{ __('Address') }}</label>

                <input type="text"
                    name="address"
                    id="address"
                    class="form-control"
                    value="{{ old('address') }}"
                    placeholder="{{ __('Enter court address') }}">

                @error('address')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="image">{{ __('Court Image') }}</label>

                <input type="file"
                    name="image"
                    id="image"
                    class="form-control"
                    accept="image/*">

                @error('image')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Working Hours --}}
            <div class="section-header">
                <h3>{{ __('Working Hours') }}</h3>
            </div>

            <div class="form-group">
                <label class="form-label" for="opening_time">{{ __('Opening Time') }}</label>

                <input type="time"
                    name="opening_time"
                    id="opening_time"
                    class="form-control"
                    value="{{ old('opening_time') }}">

                @error('opening_time')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="closing_time">{{ __('Closing Time') }}</label>

                <input type="time"
                    name="closing_time"
                    id="closing_time"
                    class="form-control"
                    value="{{ old('closing_time') }}">

                @error('closing_time')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="min_booking_minutes">
                    {{ __('Minimum Booking Duration (Minutes)') }}
                </label>

                <input type="number"
                    name="min_booking_minutes"
                    id="min_booking_minutes"
                    class="form-control"
                    value="{{ old('min_booking_minutes', 30) }}"
                    min="30"
                    step="30">

                @error('min_booking_minutes')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Prices --}}
            <div class="section-header">
                <h3>{{ __('Pricing (JOD)') }}</h3>
            </div>

            <div class="form-group">
                <label class="form-label" for="weekday_price">{{ __('Weekday Price') }}</label>

                <input type="number"
                    name="weekday_price"
                    id="weekday_price"
                    class="form-control"
                    value="{{ old('weekday_price') }}"
                    step="0.01"
                    min="0">

                @error('weekday_price')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="weekend_price">{{ __('Weekend Price') }}</label>

                <input type="number"
                    name="weekend_price"
                    id="weekend_price"
                    class="form-control"
                    value="{{ old('weekend_price') }}"
                    step="0.01"
                    min="0">

                @error('weekend_price')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="evening_price">{{ __('Evening Price') }}</label>

                <input type="number"
                    name="evening_price"
                    id="evening_price"
                    class="form-control"
                    value="{{ old('evening_price') }}"
                    step="0.01"
                    min="0">

                @error('evening_price')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="deposit_amount">{{ __('Deposit Amount (JOD)') }}</label>

                <input type="number"
                    name="deposit_amount"
                    id="deposit_amount"
                    class="form-control"
                    value="{{ old('deposit_amount') }}"
                    step="0.01"
                    min="0">

                @error('deposit_amount')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Actions --}}
            <div class="form-actions">
                <button type="submit" class="admin-button">
                    {{ __('Add Court') }}
                </button>

                <a href="{{ route('admin.courts.index') }}"
                    class="admin-button admin-button-outline">
                    {{ __('Cancel') }}
                </a>
            </div>

        </form>

    </div>

</div>

@endsection
