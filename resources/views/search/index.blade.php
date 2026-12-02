{{-- Hasil pencarian. Data: $games (paginate), $query, $filters, $categories, $operatingSystems. --}}
@extends('layouts.app')
@section('title', 'Search')
@section('content')
    @php
        $pickedCategory = (count($filters['category']) === 1 && ! count($filters['tag']))
            ? $categories->firstWhere('category_id', (int) $filters['category'][0]) : null;
        $pickedTag = (count($filters['tag']) === 1 && ! count($filters['category']))
            ? $tags->firstWhere('tag_id', (int) $filters['tag'][0]) : null;
        $crumbs = ['Home' => route('home'), 'Search games' => route('search')];
        if ($query ?? null) {
            $crumbs[] = '“'.$query.'”';
        } elseif ($pickedCategory) {
            $crumbs[] = $pickedCategory->category_name;
        } elseif ($pickedTag) {
            $crumbs[] = $pickedTag->tag_name;
        }
    @endphp
    <x-ui.breadcrumb :items="$crumbs" />

    <h1 class="mb-4 text-2xl font-black">
        @if ($query ?? null)
            Search results for “{{ $query }}”
        @else
            All games
        @endif
    </h1>

    <div class="grid gap-6 lg:grid-cols-4">
        <aside>
            @include('search._filters')
        </aside>

        <div class="lg:col-span-3">
            @if (count($games))
                <div class="grid grid-cols-2 gap-3 md:grid-cols-3">
                    @foreach ($games as $game)
                        <x-game.card :game="$game" />
                    @endforeach
                </div>

                @if (method_exists($games, 'hasPages') && $games->hasPages())
                    {{ $games->links('partials.pagination') }}
                @endif
            @else
                <x-ui.empty-state title="No games found" message="Try a different keyword or filter." :href="route('home')" />
            @endif
        </div>
    </div>
@endsection
