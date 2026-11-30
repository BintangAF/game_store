{{-- Foto profil, atau huruf pertama username bila belum ada foto. <x-ui.avatar :user="$user" class="size-20 text-3xl" /> --}}
@props(['user'])
@php $name = $user->username ?? $user->name; @endphp
@if ($user->avatar_path ?? null)
    <img src="{{ Storage::url($user->avatar_path) }}" alt="{{ $name }}" {{ $attributes->merge(['class' => 'shrink-0 rounded-full object-cover']) }}>
@else
    <span {{ $attributes->merge(['class' => 'grid shrink-0 place-items-center rounded-full bg-linear-to-br from-accent to-[#a82838] font-black']) }}>{{ strtoupper(substr($name, 0, 1)) }}</span>
@endif
