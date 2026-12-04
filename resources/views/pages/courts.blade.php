@extends('layouts.demo')

@section('title', __('Explore Courts'))
@section('page', 'courts')

@push('styles')
    <link rel="stylesheet" href="{{ asset('courtbook-assets/courts-list.css') }}?v=1">
@endpush

@section('content')
    <div class="wrap page courts-page">
        @include('pages.heading', [
            'eyebrow' => 'Explore courts',
            'heading' => 'Book a court in Amman',
            'description' => 'Every listing is an approved Gang facility. Prices are per hour in JOD.',
        ])
        @include('pages.courts-section')
    </div>
@endsection

