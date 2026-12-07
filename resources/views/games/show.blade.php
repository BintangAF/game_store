{{-- Detail game ala Steam. Data: $game (+relasi), $reviews, $canReview, $owned, $inCart, $similarGames. --}}
@extends('layouts.app')
@section('title', $game->game_title)
@section('content')
    @php $firstCategory = ($game->categories ?? collect())->first(); @endphp

    @php
        $crumbs = ['Home' => route('home'), 'All games' => route('search')];
        if ($firstCategory) {
            $crumbs[$firstCategory->category_name] = route('search', ['category' => $firstCategory->category_id]);
        }
        $crumbs[] = $game->game_title;
    @endphp
    <x-ui.breadcrumb :items="$crumbs" />

    <h1 class="mb-4 break-words text-xl font-black sm:text-2xl md:text-3xl">{{ $game->game_title }}</h1>

    {{-- Mobile: galeri, info, lalu sisanya. Desktop: info menempel di kanan selama konten kiri digulir. --}}
    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_20.25rem]">
        <div class="min-w-0 lg:col-start-1 lg:row-start-1">
            @include('games.sections.gallery')
        </div>

        <div class="lg:sticky lg:top-36 lg:col-start-2 lg:row-span-2 lg:row-start-1 lg:self-start">
            @include('games.sections.summary')
        </div>

        <div class="min-w-0 space-y-6 lg:col-start-1 lg:row-start-2">
            @include('games.sections.buy-box')
            @include('games.sections.about-game')
            @include('games.sections.system-requirements')
            @include('games.sections.reviews')
        </div>
    </div>

    @include('games.sections.similar-games')
@endsection
