@extends('layouts.auth')
@section('title', 'Forgot password')
@section('content')
    <x-ui.panel>
        <h1 class="mb-2 text-xl font-black">Forgot your password?</h1>
        <p class="mb-4 text-sm text-muted">Enter the email you registered with and we will send you a link to choose a new password.</p>
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <x-form.input name="email" label="Email" type="email" autocomplete="email" autofocus />
            <x-ui.button type="submit" block>Send reset link</x-ui.button>
        </form>
        <p class="mt-4 text-center text-sm text-muted"><a href="{{ route('login') }}" class="text-fg hover:underline">Back to log in</a></p>
    </x-ui.panel>
@endsection
