@extends('layouts.auth')
@section('title', 'Reset password')
@section('content')
    <x-ui.panel>
        <h1 class="mb-4 text-xl font-black">Choose a new password</h1>
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <x-form.input name="email" label="Email" type="email" autocomplete="email" :value="$email" />
            <x-form.input name="password" label="New password" type="password" autocomplete="new-password" autofocus />
            <x-form.input name="password_confirmation" label="Confirm new password" type="password" autocomplete="new-password" />
            <x-ui.button type="submit" block>Reset password</x-ui.button>
        </form>
    </x-ui.panel>
@endsection
