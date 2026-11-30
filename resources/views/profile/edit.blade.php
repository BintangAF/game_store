{{-- Ubah profil gaya Steam: banner, menu samping, bagian Umum & Foto profil. Sandi ada di halaman Detail akun (/akun). --}}
@extends('layouts.app')
@section('title', 'Ubah Profil')
@php
    $side = 'block px-3 py-2 text-sm text-muted transition hover:bg-fg/6 hover:text-fg';
    $input = 'w-full border border-line bg-deep px-3 py-2.5 text-sm text-fg outline-none focus:border-accent-2';
@endphp
@section('content')
    <div class="mx-auto max-w-4xl">
        <x-ui.breadcrumb :items="['Beranda' => route('home'), 'Profil' => route('profile'), 'Ubah profil']" />
        {{-- Banner --}}
        <div class="mb-6 flex items-center gap-4 bg-header-nav/60 p-5">
            <x-ui.avatar :user="$user" class="size-16 text-2xl" />
            <h1 class="min-w-0 truncate text-2xl font-black">{{ $user->username ?? $user->name }}
                <span class="text-sm font-bold text-soft">&raquo; Ubah profil</span>
            </h1>
        </div>

        <div class="grid items-start gap-8 md:grid-cols-[13rem_1fr]">
            {{-- Menu samping --}}
            <nav class="md:sticky md:top-24">
                <a href="{{ route('profile') }}" class="block px-3 py-2 text-sm text-muted underline hover:text-fg">Kembali ke profil</a>
                <div class="my-2 border-t border-line"></div>
                <a href="#umum" class="{{ $side }} bg-fg/8 font-bold text-fg">Umum</a>
                <a href="#foto" class="{{ $side }}">Foto profil</a>
                <div class="my-2 border-t border-line"></div>
                <a href="{{ route('account') }}" class="{{ $side }}">Detail akun &amp; sandi</a>
            </nav>

            {{-- Isi --}}
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <h2 class="text-2xl font-black">Tentang</h2>
                <p class="mb-8 mt-1 text-sm text-muted">Atur nama dan foto profilmu. Keduanya tampil di seluruh situs, jadi pastikan sesuai untuk semua kalangan.</p>

                {{-- Umum --}}
                <section id="umum" class="mb-10 scroll-mt-24">
                    <h3 class="border-b border-line pb-2 text-sm font-bold uppercase tracking-wide">Umum</h3>
                    <div class="px-2 pt-5">
                        <label for="username" class="mb-1.5 block text-xs font-bold uppercase text-soft">Nama profil</label>
                        <input id="username" name="username" type="text" value="{{ old('username', $user->username ?? $user->name) }}" class="{{ $input }}">
                        <x-form.field-error name="username" />
                    </div>
                </section>

                {{-- Foto profil --}}
                <section id="foto" class="mb-10 scroll-mt-24">
                    <h3 class="border-b border-line pb-2 text-sm font-bold uppercase tracking-wide">Foto profil</h3>
                    <div class="flex flex-wrap items-center gap-5 px-2 pt-5">
                        <x-ui.avatar :user="$user" class="size-28 text-5xl" />
                        <div class="min-w-0 flex-1">
                            <label for="avatar" class="mb-1.5 block text-xs font-bold uppercase text-soft">Unggah foto baru</label>
                            <input id="avatar" name="avatar" type="file" accept="image/png,image/jpeg,image/webp"
                                   class="block w-full text-xs text-muted file:mr-3 file:border-0 file:bg-fg/10 file:px-3 file:py-2 file:text-xs file:font-bold file:text-fg hover:file:bg-fg/20">
                            <x-form.field-error name="avatar" />
                            <p class="mt-1.5 text-xs text-soft">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                            @if ($user->avatar_path)
                                <div class="mt-3"><x-form.checkbox name="remove_avatar" label="Hapus foto profil" /></div>
                            @endif
                        </div>
                    </div>
                </section>

                <div class="flex justify-end gap-2 border-t border-line pt-5">
                    <x-ui.button :href="route('profile')" variant="ghost">Batal</x-ui.button>
                    <x-ui.button type="submit">Simpan</x-ui.button>
                </div>
            </form>
        </div>
    </div>
@endsection
