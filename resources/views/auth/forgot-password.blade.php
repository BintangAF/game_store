@extends('layouts.auth')
@section('title', 'Forgot password')
@section('content')
    <x-ui.panel>
        <h1 class="mb-2 text-xl font-black">Forgot your password?</h1>
        <p class="mb-4 text-sm text-muted">Enter the email you registered with and we will send you a link to choose a new password.</p>
        <form method="POST" action="{{ route('password.email') }}"
              data-js="resend-cooldown" data-cooldown="0" data-seconds="{{ \App\Http\Controllers\PasswordResetController::COOLDOWN }}" data-wait-prefix="Send again in">
            @csrf
            <x-form.input name="email" label="Email" type="email" autocomplete="email" autofocus />
            <p data-resend-message role="status" aria-live="polite" class="mb-3 hidden text-center text-sm"></p>
            <x-ui.button type="submit" block data-resend-button>Send reset link</x-ui.button>
        </form>
        <p class="mt-4 text-center text-sm text-muted"><a href="{{ route('login') }}" class="text-fg hover:underline">Back to log in</a></p>
    </x-ui.panel>
@endsection
