@extends('layouts.demo')

@section('title', __('Group Games'))
@section('page', 'games')

@section('content')
	<div class="wrap page courts-page games-page">
		@if(session('success'))
			<div class="panel mb-4 games-success">{{ session('success') }}</div>
		@endif
		
		@include('pages.heading', [
			'eyebrow' => 'Group Games',
			'heading' => 'Find your next group game',
			'description' => 'Join a group game and meet players across Amman.',
		])
		
		@include('pages.games-section', ['games' => $games])
	</div>
@endsection
