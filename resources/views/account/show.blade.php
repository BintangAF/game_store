@extends('layouts.app')
@section('title', 'Account details')
@php
    
    $passBag = $errors->getBag('password');
    $btn = 'inline-flex cursor-pointer list-none items-center rounded-sm bg-fg/8 px-3 py-1.5 text-xs font-bold text-fg transition hover:bg-fg/16 [&::-webkit-details-marker]:hidden';
    $input = 'w-full rounded-sm border border-line bg-deep px-3 py-2.5 text-sm text-fg outline-none focus:border-accent-2';
@endphp
@section('content')
    <div class="mx-auto max-w-3xl">
        <x-ui.breadcrumb :items="['Home' => route('home'), 'Account']" />
        <h1 class="mb-5 text-3xl font-black">{{ $user->username ?? $user->name }}'s account</h1>

        <section class="overflow-hidden border border-line bg-panel shadow-elev">
            <header class="flex items-center gap-2 bg-header-nav px-4 py-2.5 text-sm font-bold">
                <x-ui.icon name="verified_user" fill class="size-4.5" />
                Account security
            </header>

            <div class="space-y-6 p-5">
                <div>
                    <p class="text-xs text-soft">Username</p>
                    <p class="text-sm font-bold">{{ $user->username ?? $user->name }}</p>
                </div>

                <div>
                    <p class="text-xs text-soft">Email address</p>
                    <p class="text-sm font-bold">{{ $user->email }}</p>
                </div>

                <div>
                    <p class="text-xs text-soft">Password</p>
                    <p class="text-sm font-bold tracking-widest">&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;</p>

                    <details class="mt-3" @if ($passBag->any()) open @endif>
                        <summary class="{{ $btn }}">Change password</summary>
                        <form method="POST" action="{{ route('account.password') }}" class="mt-3 max-w-sm">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="current_password" class="mb-1 block text-xs font-bold text-fg">Current password</label>
                                <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="{{ $input }}">
                                @if ($passBag->has('current_password'))<p class="mt-1 text-xs text-danger">{{ $passBag->first('current_password') }}</p>@endif
                            </div>
                            <div class="mb-3">
                                <label for="password" class="mb-1 block text-xs font-bold text-fg">New password</label>
                                <input id="password" name="password" type="password" autocomplete="new-password" class="{{ $input }}">
                                @if ($passBag->has('password'))<p class="mt-1 text-xs text-danger">{{ $passBag->first('password') }}</p>@endif
                            </div>
                            <div class="mb-3">
                                <label for="password_confirmation" class="mb-1 block text-xs font-bold text-fg">Confirm new password</label>
                                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="{{ $input }}">
                            </div>
                            <x-ui.button type="submit" variant="purple" size="sm">Save password</x-ui.button>
                        </form>
                    </details>

                    <form method="POST" action="{{ route('account.password.reset-link') }}" class="mt-2"
                          data-js="resend-cooldown" data-cooldown="{{ $resetCooldown }}" data-seconds="{{ \App\Http\Controllers\PasswordResetController::COOLDOWN }}" data-wait-prefix="Send again in">
                        @csrf
                        <p data-resend-message role="status" aria-live="polite" class="mb-1 hidden text-xs"></p>
                        <button type="submit" data-resend-button @disabled($resetCooldown > 0)
                                class="text-xs text-muted underline hover:text-fg disabled:no-underline disabled:opacity-60 disabled:hover:text-muted">Forgot password? Email me a reset link</button>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
