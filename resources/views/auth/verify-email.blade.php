@extends('layouts.auth')
@section('title', 'Verify your email')
@section('content')
    <x-ui.panel>
        <h1 class="mb-2 text-xl font-black">Verify your email</h1>
        <p class="mb-4 text-sm text-muted">We sent a verification link to <span class="text-fg">{{ auth()->user()->email }}</span>. Open it to unlock claiming free games and writing reviews.</p>
        <form method="POST" action="{{ route('verification.send') }}"
              data-js="resend-cooldown" data-cooldown="{{ $cooldown }}" data-seconds="{{ \App\Http\Controllers\EmailVerificationController::COOLDOWN }}">
            @csrf
            <p data-resend-message role="status" aria-live="polite" class="mb-3 hidden text-center text-sm"></p>
            <x-ui.button type="submit" block data-resend-button :disabled="$cooldown > 0">Resend verification email</x-ui.button>
        </form>
        <form method="POST" action="{{ route('logout') }}" class="mt-3 text-center">
            @csrf
            <button type="submit" class="text-sm text-muted underline hover:text-fg">Log out</button>
        </form>
        <p class="mt-4 text-center text-sm text-muted"><a href="{{ route('home') }}" class="text-fg hover:underline">Continue browsing</a></p>
    </x-ui.panel>
@endsection
