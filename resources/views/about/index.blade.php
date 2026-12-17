@extends('layouts.app')
@section('title', 'About')
@section('content')
    <x-ui.breadcrumb :items="['Home' => route('home'), 'About']" />
    <x-ui.panel>
        <h1 class="mb-3 flex items-center gap-2 text-3xl font-black"><svg aria-hidden="true" class="size-8 text-accent shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>About VIRRATE</h1>
        <p class="text-base leading-relaxed">VIRRATE is a web-based digital game store that sells copies of video games across a wide range of categories for computer operating systems such as Windows, macOS, and Linux. It brings discovering, buying, and downloading games together in one place.</p>
    </x-ui.panel>

    <x-ui.section-title title="What you can do" />
    <div class="grid gap-3 md:grid-cols-2">
        <x-ui.panel>
            <div class="mb-2 flex items-center gap-2">
                <svg aria-hidden="true" class="size-6 shrink-0 text-accent" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
                <h3 class="font-sansation text-base font-bold text-accent">Discover games</h3>
            </div>
            <p class="text-sm leading-relaxed text-muted">Advanced search lets you find games by title, category, tag, operating system, minimum rating, and maximum price, then sort the results. Each game has its own page with videos, screenshots, a description, system requirements, and ratings and reviews from players, so you can check whether it suits your taste and your computer.</p>
        </x-ui.panel>
        <x-ui.panel>
            <div class="mb-2 flex items-center gap-2">
                <svg aria-hidden="true" class="size-6 shrink-0 text-accent" viewBox="0 0 24 24" fill="currentColor"><path d="m21.58 16.09-1.09-7.66A3.996 3.996 0 0 0 16.53 5H7.47C5.48 5 3.79 6.46 3.51 8.43l-1.09 7.66a2.545 2.545 0 0 0 4.32 2.16L9 16h6l2.25 2.25c.48.48 1.13.75 1.8.75 1.56 0 2.75-1.37 2.53-2.91zM11 11H9v2H8v-2H6v-1h2V8h1v2h2v1zm4-1c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm2 3c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1z"/></svg>
                <h3 class="font-sansation text-base font-bold text-accent">Buy and play</h3>
            </div>
            <p class="text-sm leading-relaxed text-muted">Save the games you like to your wishlist or add them to your cart. Payments are processed through Midtrans, with methods such as QRIS, e-wallets, and virtual accounts, and free games can be claimed directly. Every game you buy or claim is kept in your collection, ready to download, and your past purchases are listed in your transaction history.</p>
        </x-ui.panel>
        <x-ui.panel>
            <div class="mb-2 flex items-center gap-2">
                <svg aria-hidden="true" class="size-6 shrink-0 text-accent" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                <h3 class="font-sansation text-base font-bold text-accent">Your account</h3>
            </div>
            <p class="text-sm leading-relaxed text-muted">Register to get your own account, change your username, profile picture, and password, and reset a forgotten password through a link sent to your email. Players who own a game can rate and review it to help others decide.</p>
        </x-ui.panel>
        <x-ui.panel>
            <div class="mb-2 flex items-center gap-2">
                <svg aria-hidden="true" class="size-6 shrink-0 text-accent" viewBox="0 0 24 24" fill="currentColor"><path d="M9 15c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4zm13.1-8.16c.01-.11.02-.22.02-.34 0-.12-.01-.23-.03-.34l.74-.58c.07-.05.08-.15.04-.22l-.7-1.21c-.04-.08-.14-.1-.21-.08l-.86.35c-.18-.14-.38-.25-.59-.34l-.13-.93A.182.182 0 0 0 20.2 3h-1.4c-.09 0-.16.06-.17.15l-.13.93c-.21.09-.41.21-.59.34l-.87-.35c-.08-.03-.17 0-.21.08l-.7 1.21c-.04.08-.03.17.04.22l.74.58a1.953 1.953 0 0 0 0 .68l-.74.58c-.07.05-.08.15-.04.22l.7 1.21c.04.08.14.1.21.08l.87-.35c.18.14.38.25.59.34l.13.93c.01.09.08.15.17.15h1.4c.09 0 .16-.06.17-.15l.13-.93c.21-.09.41-.21.59-.34l.87.35c.08.03.17 0 .21-.08l.7-1.21c.04-.08.03-.17-.04-.22l-.73-.58zm-2.6.91a1.25 1.25 0 1 1 0-2.5 1.25 1.25 0 0 1 0 2.5zm.42 3.93-.5-.87c-.03-.06-.1-.08-.15-.06l-.62.25c-.13-.1-.27-.18-.42-.24l-.09-.66A.15.15 0 0 0 18 10h-1c-.06 0-.11.04-.12.11l-.09.66c-.15.06-.29.15-.42.24l-.62-.25c-.06-.02-.12 0-.15.06l-.5.87c-.03.06-.02.12.03.16l.53.41c-.01.08-.02.16-.02.24 0 .08.01.17.02.24l-.53.41c-.05.04-.06.11-.03.16l.5.87c.03.06.1.08.15.06l.62-.25c.13.1.27.18.42.24l.09.66c.01.07.06.11.12.11h1c.06 0 .12-.04.12-.11l.09-.66c.15-.06.29-.15.42-.24l.62.25c.06.02.12 0 .15-.06l.5-.87c.03-.06.02-.12-.03-.16l-.52-.41c.01-.08.02-.16.02-.24 0-.08-.01-.17-.02-.24l.53-.41c.05-.04.06-.11.04-.17zm-2.42 1.65c-.46 0-.83-.38-.83-.83 0-.46.38-.83.83-.83s.83.38.83.83c0 .46-.37.83-.83.83zM4.74 9h8.53c.27 0 .49-.22.49-.49v-.02a.49.49 0 0 0-.49-.49H13c0-1.48-.81-2.75-2-3.45v.95c0 .28-.22.5-.5.5s-.5-.22-.5-.5V4.14C9.68 4.06 9.35 4 9 4s-.68.06-1 .14V5.5c0 .28-.22.5-.5.5S7 5.78 7 5.5v-.95C5.81 5.25 5 6.52 5 8h-.26a.49.49 0 0 0-.49.49v.03c0 .26.22.48.49.48zM9 13c1.86 0 3.41-1.28 3.86-3H5.14c.45 1.72 2 3 3.86 3z"/></svg>
                <h3 class="font-sansation text-base font-bold text-accent">Store management</h3>
            </div>
            <p class="text-sm leading-relaxed text-muted">Administrators have a dashboard showing revenue, new users, and recent orders, including charts for the last 12 months. They can also manage games, categories, tags, operating systems, users, roles, libraries, orders, and reviews.</p>
        </x-ui.panel>
    </div>

    <x-ui.section-title title="About the project" />
    <x-ui.panel>
        <svg aria-hidden="true" class="mb-3 size-8 shrink-0 text-accent" viewBox="0 0 24 24" fill="currentColor"><path d="M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82zM12 3 1 9l11 6 9-4.91V17h2V9L12 3z"/></svg>
        <div class="space-y-3 text-sm leading-relaxed">
            <p>Our team built VIRRATE as the final project for the Platform-Based Programming course at Universitas Negeri Surabaya. The goal was to apply what we learned in a complete web application, from the database and backend to the interface, payments, and deployment. It is built with Laravel, Blade, Tailwind CSS, Alpine.js, MySQL, and Filament.</p>
            <p>
                <svg aria-hidden="true" class="mr-1 inline size-5 align-text-bottom text-accent shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M9.4 16.6 4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0 4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
                Source code:
                <a href="https://github.com/BintangAF/game_store.git" target="_blank" rel="noopener noreferrer" class="break-all font-semibold underline">https://github.com/BintangAF/game_store.git</a>
            </p>
        </div>
    </x-ui.panel>

    <x-ui.section-title title="Development team" />
    <div class="grid auto-rows-fr gap-3 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['icon' => '<path d="M20 13H4c-.55 0-1 .45-1 1v6c0 .55.45 1 1 1h16c.55 0 1-.45 1-1v-6c0-.55-.45-1-1-1zM7 19c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zM20 3H4c-.55 0-1 .45-1 1v6c0 .55.45 1 1 1h16c.55 0 1-.45 1-1V4c0-.55-.45-1-1-1zM7 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2z"/>', 'name' => 'BINTANG ATSAL FAROS', 'id' => '25051204139', 'role' => 'Backend', 'color' => 'bg-blue'],
            ['icon' => '<path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm-5 14H4v-4h11v4zm0-5H4V9h11v4zm5 5h-4V9h4v9z"/>', 'name' => 'LINTAR HANDY WIBOWO', 'id' => '25051204045', 'role' => 'Frontend', 'color' => 'bg-pink'],
            ['icon' => '<path d="M2 20h20v-4H2v4zm2-3h2v2H4v-2zM2 4v4h20V4H2zm4 3H4V5h2v2zm-4 7h20v-4H2v4zm2-3h2v2H4v-2z"/>', 'name' => 'M. NEO ENHA FINARDI', 'id' => '25051204144', 'role' => 'Data', 'color' => 'bg-teal'],
            ['icon' => '<path d="M19 14V6c0-1.1-.9-2-2-2H3c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zm-9-1c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3zm13-6v11c0 1.1-.9 2-2 2H4v-2h17V7h2z"/>', 'name' => 'MAULANA DWI FEBRIAN ARAJAK', 'id' => '25051204186', 'role' => 'Payment, Hosting, Security', 'color' => 'bg-purple'],
        ] as $member)
            <x-ui.panel class="flex h-full flex-col items-center text-center transition hover:-translate-y-1 hover:border-accent motion-reduce:transform-none motion-reduce:transition-none">
                <div aria-hidden="true" class="{{ $member['color'] }} mb-4 flex size-16 items-center justify-center font-display text-2xl font-bold text-semidark">
                    <svg class="size-9" viewBox="0 0 24 24" fill="currentColor">{!! $member['icon'] !!}</svg>
                </div>
                <p class="flex min-h-12 items-center justify-center font-semibold leading-6">{{ $member['name'] }}</p>
                <p class="mt-1 text-sm text-soft">{{ $member['id'] }}</p>
                <div class="mt-auto w-full pt-4">
                    <p class="border-t border-line pt-3 text-sm text-muted">{{ $member['role'] }}</p>
                </div>
            </x-ui.panel>
        @endforeach
    </div>
@endsection