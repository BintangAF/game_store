@auth
    {{-- Menu akun gaya Steam: terbuka saat hover/fokus (tanpa JS) --}}
    @php $onProfile = request()->routeIs('profile*', 'account*'); @endphp
    <div class="group relative flex items-center">
        <a href="{{ route('profile') }}" @class([
            'inline-flex items-center gap-2 rounded-full border py-1 pl-1.5 pr-3 text-sm font-bold transition-colors',
            'border-accent-2 bg-accent-2 text-white' => $onProfile,
            'border-line-accent bg-fg/7 hover:bg-accent-2/20 focus-visible:border-accent-2 focus-visible:bg-accent-2 focus-visible:text-white active:bg-accent-2 active:text-white' => ! $onProfile,
        ])>
            <x-ui.avatar :user="auth()->user()" class="size-6 text-xs" />
            {{ auth()->user()->username ?? auth()->user()->name }}
            <x-ui.icon name="keyboard_arrow_down" class="size-4" />
        </a>

        <div class="absolute right-0 top-full z-40 hidden pt-2 group-focus-within:block group-hover:block">
            <div class="w-60 overflow-hidden rounded-md border border-line-accent bg-deep py-1 shadow-elev [&_a]:block [&_a]:px-4 [&_a]:py-2.5 [&_a]:text-sm [&_a]:text-muted [&_a:hover]:bg-accent-2/15 [&_a:hover]:text-fg">
                <a href="{{ route('profile') }}">Lihat profil saya</a>
                <a href="{{ route('account') }}">Detail akun: <span class="font-bold text-accent-2">{{ auth()->user()->username ?? auth()->user()->name }}</span></a>
                <form method="POST" action="{{ route('logout') }}" class="border-t border-line">
                    @csrf
                    <button type="submit" class="block w-full px-4 py-2.5 text-left text-sm text-muted hover:bg-accent-2/15 hover:text-fg">Keluar dari akun...</button>
                </form>
            </div>
        </div>
    </div>
@else
    <x-ui.button :href="route('login')" variant="outline" size="sm">Masuk</x-ui.button>
    <x-ui.button :href="route('register')" size="sm">Daftar</x-ui.button>
@endauth