{{-- Data: $user (username, email, created_at). --}}
<x-ui.panel class="flex flex-wrap items-center gap-5">
    <x-ui.avatar :user="$user" class="size-20 text-3xl shadow-glow-pink" />
    <div class="min-w-0 flex-1">
        <h1 class="text-xl font-black">{{ $user->username ?? $user->name }}</h1>
        <p class="text-sm text-soft">{{ $user->email }} &middot; Bergabung {{ $user->created_at?->format('d/m/Y') }}</p>
    </div>
    <x-ui.button :href="route('profile.edit')" variant="outline">Ubah profil</x-ui.button>
</x-ui.panel>
