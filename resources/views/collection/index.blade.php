{{-- Koleksi = isi library user (game yang dibeli dan sudah dibayar, atau game gratis yang di-claim). Data: $library. --}}
@extends('layouts.app')
@section('title', 'Collection')
@section('content')
    <x-ui.breadcrumb :items="['Home' => route('home'), 'Collection']" />
    <h1 class="mb-1 text-2xl font-black">My collection</h1>
    <p class="mb-4 text-sm text-muted">Games you own: purchased or claimed. Newest first.</p>

    @if (count($library))
        <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
            @foreach ($library as $game)
                <x-game.card :game="$game" :owned="true" />
            @endforeach
        </div>
    @else
        <x-ui.empty-state title="Your collection is empty" message="Games you buy or claim will appear here." :href="route('search')" action="Browse games" />
    @endif
@endsection
