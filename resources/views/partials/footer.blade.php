<footer class="mt-8 border-t border-line bg-deep text-sm text-soft">
    <div class="mx-auto grid max-w-[1240px] gap-8 px-5 py-8 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <x-ui.brand class="[&>img]:h-20" />
            <p class="mt-3">&copy; {{ date('Y') }} Final project for the PBP course.</p>
        </div>
        <div>
            <h3 class="mb-2 text-xs font-extrabold uppercase tracking-[2px] text-accent-2-light">Store</h3>
            <ul class="space-y-1">
                <li><a href="{{ route('home') }}" class="hover:text-fg">Home</a></li>
                <li><a href="{{ route('search') }}" class="hover:text-fg">All games</a></li>
                <li><a href="{{ route('cart') }}" class="hover:text-fg">Cart</a></li>
            </ul>
        </div>
        <div>
            <h3 class="mb-2 text-xs font-extrabold uppercase tracking-[2px] text-accent-2-light">Account</h3>
                <ul class="space-y-1">
                    @auth
                        <li><a href="{{ route('profile') }}" class="hover:text-fg">My profile</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="hover:text-fg">Log in</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-fg">Sign up</a></li>
                        <li><a href="{{ route('profile') }}" class="hover:text-fg">Profile</a></li>
                    @endauth
                </ul>
        </div>
        <div>
            <h3 class="mb-2 text-xs font-extrabold uppercase tracking-[2px] text-accent-2-light">Info</h3>
            <ul class="space-y-1">
                <li><a href="{{ route('about') }}" class="hover:text-fg">About</a></li>
            </ul>
        </div>
    </div>
</footer>
