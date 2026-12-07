@auth
    {{-- Menu akun gaya Steam: terbuka saat hover/fokus (tanpa JS) --}}
    @php $onProfile = request()->routeIs('profile*', 'account*'); @endphp
    <div class="group relative flex items-center">
        <a href="{{ route('profile') }}" @class([
            'relative inline-flex items-center gap-1.5 rounded-md px-3.5 py-2 font-display text-base font-medium transition duration-150 ease-out hover:scale-95 active:scale-90 motion-reduce:transition-none after:absolute after:inset-x-3.5 after:bottom-0 after:h-0.5 after:origin-center after:rounded-full after:bg-accent after:transition-transform after:duration-200 motion-reduce:after:transition-none',
            'text-fg after:scale-x-100' => $onProfile,
            'text-muted after:scale-x-0 hover:text-fg group-hover:text-fg group-hover:after:scale-x-100 group-focus-within:after:scale-x-100' => ! $onProfile,
        ])>
            <span class="max-w-40 truncate">{{ auth()->user()->username ?? auth()->user()->name }}</span>
            <x-ui.icon name="keyboard_arrow_down" class="size-4 transition-transform duration-200 motion-reduce:transition-none group-hover:rotate-180 group-focus-within:rotate-180" />
        </a>

        <div class="absolute right-0 top-full z-40 hidden pt-2 group-focus-within:block group-hover:block">
            <div class="menu-fill w-72 overflow-hidden rounded-md border border-line-accent bg-deep py-1 shadow-elev [&_a]:flex [&_a]:items-center [&_a]:gap-3 [&_a]:px-4 [&_a]:py-2.5 [&_a]:text-sm [&_a]:text-muted [&_a:hover]:text-fg">
                <a href="{{ route('profile') }}"><x-ui.icon name="person" class="size-5" /> View my profile</a>
                <a href="{{ route('account') }}"><x-ui.icon name="verified_user" class="size-5" /> <span class="min-w-0 truncate">Account details: <span class="font-bold text-buy">{{ auth()->user()->username ?? auth()->user()->name }}</span></span></a>
                <form method="POST" action="{{ route('logout') }}" class="border-t border-line">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 px-4 py-2.5 text-left text-sm text-muted hover:text-fg"><x-ui.icon name="logout" class="size-5" /> Log out from account</button>
                </form>
            </div>
        </div>
    </div>
@else
    <x-ui.button :href="route('login')" variant="outline" size="sm">Log in</x-ui.button>
    <x-ui.button :href="route('register')" size="sm">Sign up</x-ui.button>
@endauth