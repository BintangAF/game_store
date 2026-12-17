<div class="mt-7 md:mt-10 grid items-start gap-8 md:grid-cols-2">
    @foreach ($tagBlocks as $block)
        <div>
            <p class="text-[0.72rem] font-extrabold uppercase tracking-[2px] text-accent-2-light">You might like</p>
            <h2 class="mb-3 md:mb-4 text-xl md:text-[1.4rem] font-black tracking-tight">{{ $block->name }}</h2>

            <div class="bg-header-nav/40 p-4 shadow-elev">
                <div class="grid grid-cols-2 gap-3">
                    @foreach ($block->games as $game)
                        <x-game.poster :game="$game" />
                    @endforeach
                </div>
            </div>

            <div class="mt-4 text-right">
                <x-ui.button :href="route('search', ['category' => $block->slug])" variant="outline" size="sm">See more <span class="sr-only">{{ $block->name }} games</span></x-ui.button>
            </div>
        </div>
    @endforeach
</div>
