@extends('layouts.auth')
@section('title', 'Log in')
@section('content')
    <x-ui.panel>
        <h1 class="mb-4 text-xl font-black">Log in</h1>
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <x-form.input name="login" label="Email or username" autocomplete="username" autofocus />
            <x-form.input name="password" label="Password" type="password" autocomplete="current-password" />
            <x-form.checkbox name="remember" label="Remember me" />
            <p class="mb-4 text-right text-xs"><a href="{{ route('password.request') }}" class="text-muted hover:text-fg hover:underline">Forgot password?</a></p>
            <x-ui.button type="submit" block>Log in</x-ui.button>
        </form>
        <p class="mt-4 text-center text-sm text-muted">Don't have an account? <a href="{{ route('register') }}" class="text-fg hover:underline">Sign up</a></p>
    </x-ui.panel>
@endsection
