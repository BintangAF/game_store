{{-- Detail akun / Keamanan (gaya Steam): informasi akun + ganti sandi. Data: $user. --}}
@extends('layouts.app')
@section('title', 'Detail Akun')
@php
    // Email disensor: huruf pertama & terakhir sebelum @ tetap terlihat. lintar@gmail.com -> l****r@gmail.com
    [$local, $domain] = explode('@', $user->email) + [1 => ''];
    $maskedEmail = strlen($local) <= 2 ? str_repeat('*', strlen($local)) : $local[0].str_repeat('*', strlen($local) - 2).substr($local, -1);
    $maskedEmail .= '@'.$domain;
    $passBag = $errors->getBag('password');
    $btn = 'inline-flex cursor-pointer list-none items-center rounded-sm bg-fg/8 px-3 py-1.5 text-xs font-bold text-fg transition hover:bg-fg/16 [&::-webkit-details-marker]:hidden';
    $input = 'w-full rounded-sm border border-line bg-deep px-3 py-2.5 text-sm text-fg outline-none focus:border-accent-2';
@endphp
@section('content')
    <div class="mx-auto max-w-3xl">
        <p class="text-xs text-soft">Home &gt; Akun</p>
        <h1 class="mb-5 text-3xl font-black">Akun {{ $user->username ?? $user->name }}</h1>

        <section class="overflow-hidden border border-line bg-panel shadow-elev">
            <header class="flex items-center gap-2 bg-header-nav px-4 py-2.5 text-sm font-bold">
                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-current"><path d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3Zm-1 14-4-4 1.4-1.4L11 13.2l5.6-5.6L18 9l-7 7Z"/></svg>
                Keamanan akun
            </header>

            <div class="space-y-6 p-5">
                <div>
                    <p class="text-xs text-soft">Username</p>
                    <p class="text-sm font-bold">{{ $user->username ?? $user->name }}</p>
                </div>

                <div>
                    <p class="text-xs text-soft">Alamat email</p>
                    <p class="text-sm font-bold">{{ $maskedEmail }}</p>
                </div>

                <div>
                    <p class="text-xs text-soft">Sandi</p>
                    <p class="text-sm font-bold tracking-widest">&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;</p>

                    <details class="mt-3" @if ($passBag->any()) open @endif>
                        <summary class="{{ $btn }}">Ganti sandi</summary>
                        <form method="POST" action="{{ route('account.password') }}" class="mt-3 max-w-sm">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="current_password" class="mb-1 block text-xs font-bold text-accent-2">Sandi saat ini</label>
                                <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="{{ $input }}">
                                @if ($passBag->has('current_password'))<p class="mt-1 text-xs text-accent-soft">{{ $passBag->first('current_password') }}</p>@endif
                            </div>
                            <div class="mb-3">
                                <label for="password" class="mb-1 block text-xs font-bold text-accent-2">Sandi baru</label>
                                <input id="password" name="password" type="password" autocomplete="new-password" class="{{ $input }}">
                                @if ($passBag->has('password'))<p class="mt-1 text-xs text-accent-soft">{{ $passBag->first('password') }}</p>@endif
                            </div>
                            <div class="mb-3">
                                <label for="password_confirmation" class="mb-1 block text-xs font-bold text-accent-2">Konfirmasi sandi baru</label>
                                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="{{ $input }}">
                            </div>
                            <x-ui.button type="submit" variant="purple" size="sm">Simpan sandi</x-ui.button>
                        </form>
                    </details>
                </div>
            </div>
        </section>
    </div>
@endsection