{{-- Menu samping mobile ala Steam: kartu profil + Cart, bagian buka-tutup, lalu tautan akun. Dibuka checkbox #drawer-toggle (tanpa JS). --}}
<label for="drawer-toggle" class="fixed inset-0 z-40 hidden bg-deep/70 backdrop-blur-sm peer-checked:block md:hidden" aria-hidden="true"></label>

<aside class="fixed inset-y-0 left-0 z-50 flex w-64 max-w-[80vw] -translate-x-full flex-col overflow-y-auto overflow-x-hidden border-r border-line-accent bg-deep/95 backdrop-blur-lg transition-transform peer-checked:translate-x-0 md:hidden">
    {{-- Kartu profil --}}
    <div class="relative border-b border-line bg-linear-to-br from-accent-2/25 to-transparent p-3">
        <label for="drawer-toggle" class="absolute right-3 top-3 cursor-pointer text-soft" aria-label="Close menu"><x-ui.icon name="close" class="size-6" /></label>
        @auth
            <div class="flex items-center gap-3 pr-6">
                <x-ui.avatar :user="auth()->user()" class="size-12 text-lg" />
                <div class="min-w-0">
                    <p class="truncate text-base font-black text-fg">{{ auth()->user()->username ?? auth()->user()->name }}</p>
                    <a href="{{ route('profile') }}" class="mt-1 inline-block bg-fg/10 px-2.5 py-1 text-xs font-bold text-fg">View your profile</a>
                </div>
            </div>
            <a href="{{ route('cart') }}" class="mt-3 block text-sm text-muted">Cart (<span class="font-bold text-fg">{{ $cartCount ?? 0 }}</span>)</a>
        @else
            <p class="mb-2 text-base font-black text-fg">Welcome</p>
            <div class="flex gap-2">
                <x-ui.button :href="route('login')" variant="outline" size="sm">Log in</x-ui.button>
                <x-ui.button :href="route('register')" size="sm">Sign up</x-ui.button>
            </div>
        @endauth
    </div>

    @php
        $drawerRow = 'flex items-center justify-between border-b border-line px-4 py-3 text-base font-bold text-muted hover:text-fg';
        $drawerSub = 'border-b border-line bg-fg/5 py-1 [&>a]:block [&>a]:px-7 [&>a]:py-2 [&>a]:text-sm [&>a]:text-muted [&>a:hover]:text-fg';
    @endphp
    <nav class="flex-1">
        <details name="drawer" class="group">
            <summary class="{{ $drawerRow }} cursor-pointer list-none [&::-webkit-details-marker]:hidden"><span class="nav-underline">Store</span> <x-ui.icon name="keyboard_arrow_down" class="size-4 transition-transform group-open:rotate-180" /></summary>
            <div class="{{ $drawerSub }}">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('search') }}">All games</a>
                <a href="{{ route('search', ['sort' => 'newest']) }}">New releases</a>
                <a href="{{ route('search', ['sort' => 'bestseller']) }}">Best sellers</a>
                <a href="{{ route('wishlist') }}">Wishlist</a>
            </div>
        </details>

        <a href="{{ route('collection') }}" class="{{ $drawerRow }}"><span class="nav-underline">Collection</span></a>
        <a href="{{ route('cart') }}" class="{{ $drawerRow }}"><span class="nav-underline">Cart</span></a>

        <details name="drawer" class="group">
            <summary class="{{ $drawerRow }} cursor-pointer list-none [&::-webkit-details-marker]:hidden"><span class="nav-underline">Categories</span> <x-ui.icon name="keyboard_arrow_down" class="size-4 transition-transform group-open:rotate-180" /></summary>
            <div class="{{ $drawerSub }}">
                @foreach ($navCategories ?? [] as $category)
                    <a href="{{ route('search', ['category' => $category->category_id]) }}">{{ $category->category_name }}</a>
                @endforeach
            </div>
        </details>

        <a href="{{ route('about') }}" class="{{ $drawerRow }}"><span class="nav-underline">About</span></a>
    </nav>

    {{-- Tautan kecil di bawah, seperti "Account details / Change user" di Steam --}}
    <div class="py-2 text-sm text-muted [&>a]:block [&>a]:px-4 [&>a]:py-2 [&>a:hover]:text-fg">
        @auth
            <a href="{{ route('account') }}">Account details</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="block w-full px-4 py-2 text-left hover:text-fg">Log out</button>
            </form>
        @endauth
    </div>
</aside>
