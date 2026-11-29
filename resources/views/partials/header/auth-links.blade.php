@auth
    {{-- Menu akun gaya Steam: terbuka saat hover/fokus (tanpa JS) --}}
    <div class="group relative flex items-center">
        <a href="{{ route('profile') }}" class="inline-flex items-center gap-2 rounded-full border border-line-accent bg-fg/7 py-1 pl-1.5 pr-3 text-sm font-bold hover:bg-accent-2/20">
            <x-ui.avatar :user="auth()->user()" class="size-6 text-xs" />
            {{ auth()->user()->username ?? auth()->user()->name }}
            <svg aria-hidden="true" viewBox="0 0 10 6" class="h-1.5 w-2.5 fill-current"><path d="M0 0h10L5 6z"/></svg>
        </a>

        <div class="absolute right-0 top-full z-40 hidden pt-2 group-focus-within:block group-hover:block">
            <div class="w-60 overflow-hidden rounded-md border border-line-accent bg-deep py-1 shadow-elev [&_a]:block [&_a]:px-4 [&_a]:py-2.5 [&_a]:text-sm [&_a]:text-muted [&_a:hover]:bg-accent-2/15 [&_a:hover]:text-fg">
                <a href="{{ route('profile') }}">Lihat profil saya</a>
                <a href="{{ route('account') }}">Detail akun: <span class="font-bold text-accent-2">{{ auth()->user()->username ?? auth()->user()->name }}</span></a>
                <a href="{{ route('collection') }}">Koleksi</a>
                <a href="{{ route('wishlist') }}">Wishlist</a>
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