{{-- Tentang. Teks statis dan daftar tim. --}}
@extends('layouts.app')
@section('title', 'About')
@section('content')
    <x-ui.breadcrumb :items="['Home' => route('home'), 'About']" />
    <x-ui.panel>
        <h1 class="mb-2 text-2xl font-black">About VIRRATE</h1>
        <p class="text-sm leading-relaxed">VIRRATE is a digital game store built by our group for the final project of the Platform-Based Programming course. This text is still a placeholder.</p>
    </x-ui.panel>

    <x-ui.section-title title="Development team" />
    <div class="grid gap-3 sm:grid-cols-3">
        @foreach (['Frontend', 'Backend', 'Database'] as $i => $role)
            <x-ui.panel>
                <p class="font-semibold">Member name {{ $i + 1 }}</p>
                <p class="text-sm text-muted">{{ $role }}</p>
            </x-ui.panel>
        @endforeach
    </div>
@endsection
