@extends('layouts.app')
@section('title', 'Edit Profile')
@php
    $side = 'block shrink-0 whitespace-nowrap rounded-sm px-3 py-2 text-sm text-muted transition hover:bg-fg/6 hover:text-fg md:rounded-none';
    $divider = 'max-md:mx-1 max-md:h-5 max-md:w-px max-md:shrink-0 max-md:bg-line md:my-2 md:border-t md:border-line';
    $input = 'w-full border border-line bg-deep px-3 py-2.5 text-sm text-fg outline-none focus:border-accent-2';
@endphp
@section('content')
    <div class="mx-auto max-w-4xl">
        <x-ui.breadcrumb :items="['Home' => route('home'), 'Profile' => route('profile'), 'Edit profile']" />
        <div class="mb-4 flex items-center gap-4 bg-header-nav/60 p-4 md:mb-6 md:p-5">
            <x-ui.avatar :user="$user" class="size-16 text-2xl" />
            <h1 class="min-w-0 truncate text-2xl font-black">{{ $user->username ?? $user->name }}
                <span class="text-sm font-bold text-soft">&raquo; Edit profile</span>
            </h1>
        </div>

        <div class="grid items-start gap-8 md:grid-cols-[13rem_1fr]" data-js="side-tabs" data-initial="{{ $errors->has('avatar') ? 'photo' : 'general' }}">
            <nav class="flex items-center gap-1 overflow-x-auto border-b border-line pb-2 [scrollbar-width:none] md:sticky md:top-24 md:block md:overflow-visible md:border-b-0 md:pb-0 [&::-webkit-scrollbar]:hidden">
                <a href="{{ route('profile') }}" class="block shrink-0 whitespace-nowrap px-3 py-2 text-sm text-muted underline hover:text-fg">Back to profile</a>
                <div class="{{ $divider }}"></div>
                <a href="#general" data-side-tab="general" class="{{ $side }}">General</a>
                <a href="#photo" data-side-tab="photo" class="{{ $side }}">Profile photo</a>
                <div class="{{ $divider }}"></div>
                <a href="{{ route('account') }}" class="{{ $side }}">Account details &amp; password</a>
            </nav>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <h2 class="text-2xl font-black">About</h2>
                <p class="mb-8 mt-1 text-sm text-muted">Set your name and profile photo. Both appear across the site, so make sure they are appropriate for everyone.</p>

                <section id="general" data-side-panel="general" class="mb-10">
                    <h3 class="border-b border-line pb-2 text-sm font-bold uppercase tracking-wide">General</h3>
                    <div class="px-2 pt-5">
                        <label for="username" class="mb-1.5 block text-xs font-bold uppercase text-soft">Profile name</label>
                        <input id="username" name="username" type="text" value="{{ old('username', $user->username ?? $user->name) }}" class="{{ $input }}">
                        <x-form.field-error name="username" />
                    </div>
                </section>

                <section id="photo" data-side-panel="photo" class="mb-10">
                    <h3 class="border-b border-line pb-2 text-sm font-bold uppercase tracking-wide">Profile photo</h3>
                    <div class="flex flex-wrap items-center gap-5 px-2 pt-5">
                        <x-ui.avatar :user="$user" class="size-28 text-5xl" />
                        <div class="min-w-0 flex-1">
                            <label for="avatar" class="mb-1.5 block text-xs font-bold uppercase text-soft">Upload a new photo</label>
                            <input id="avatar" name="avatar" type="file" accept="image/png,image/jpeg,image/webp"
                                   class="block w-full text-xs text-muted file:mr-3 file:border-0 file:bg-fg/10 file:px-3 file:py-2 file:text-xs file:font-bold file:text-fg hover:file:bg-fg/20">
                            <x-form.field-error name="avatar" />
                            <p class="mt-1.5 text-xs text-soft">JPG, PNG, or WEBP. Max 2 MB.</p>
                            @if ($user->avatar_path)
                                <div class="mt-3"><x-form.checkbox name="remove_avatar" label="Remove profile photo" /></div>
                            @endif
                        </div>
                    </div>
                </section>

                <div class="flex justify-end gap-2 border-t border-line pt-5">
                    <x-ui.button :href="route('profile')" variant="ghost">Cancel</x-ui.button>
                    <x-ui.button type="submit">Save</x-ui.button>
                </div>
            </form>
        </div>
    </div>
@endsection
