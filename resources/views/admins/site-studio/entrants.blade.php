@extends('admins.layout.app')
@section('title', $event->title)
@section('page-title', $event->title)
@section('content')
<div style="padding:24px">
    <a class="admin-button admin-button-outline" href="{{ route('admin.site-studio.business.index') }}">{{ __('Back') }}</a>
    <h1>{{ $event->title }}</h1><p>{{ $event->starts_at }}</p>
    <h2>{{ app()->isLocale('ar') ? 'اللاعبون المسجلون' : 'Registered players' }}</h2>
    @forelse($players as $player)<p>{{ $player->name }} · {{ $player->created_at }}</p>@empty<p>{{ __('No players yet.') }}</p>@endforelse
    {{ $players->links() }}
</div>
@endsection
