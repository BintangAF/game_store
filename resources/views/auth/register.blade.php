{{-- Form daftar. POST ke route register.store. --}}
@extends('layouts.auth')
@section('title', 'Sign up')
@section('content')
    <x-ui.panel>
        <h1 class="mb-4 text-xl font-black">Create an account</h1>
        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <x-form.input name="username" label="Username" autocomplete="username" />
            <x-form.input name="email" label="Email" type="email" autocomplete="email" />
            <x-form.input name="password" label="Password" type="password" autocomplete="new-password" />
            <x-form.input name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" />
            <x-ui.button type="submit" block>Create account</x-ui.button>
        </form>
        <p class="mt-4 text-center text-sm text-muted">Already have an account? <a href="{{ route('login') }}" class="text-accent-2 hover:underline">Log in</a></p>
    </x-ui.panel>
@endsection
