<x-ui.panel class="flex flex-wrap items-center gap-5 max-md:flex-col max-md:gap-3 max-md:text-center">
    <x-ui.avatar :user="$user" class="size-20 text-3xl shadow-glow-pink max-md:size-28 max-md:text-4xl" />
    <div class="min-w-0 flex-1 max-md:w-full max-md:flex-none">
        <h1 class="break-words text-xl font-black">{{ $user->username ?? $user->name }}</h1>
        <p class="text-sm text-soft"><span class="max-md:block max-md:break-all">{{ $user->email }}</span> <span class="max-md:hidden">&middot;</span> Joined {{ $user->created_at?->format('d M Y') }}</p>
    </div>
    <x-ui.button :href="route('profile.edit')" variant="outline" class="max-md:w-full">Edit profile</x-ui.button>
</x-ui.panel>