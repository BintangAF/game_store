{{-- Daftar bertab. Data: $tabs = ['kunci' => ['label' => '...', 'games' => koleksi]]. JS: tabs. --}}
<div data-js="tabs" class="mt-10">
    <div class="flex gap-1 overflow-x-auto pb-1" role="tablist">
        @foreach ($tabs as $key => $tab)
            <button type="button" role="tab" data-tab="{{ $key }}"
                    class="relative inline-flex items-center whitespace-nowrap rounded-md px-3.5 py-2 font-display text-base font-medium transition duration-150 ease-out hover:scale-95 active:scale-90 motion-reduce:transition-none after:absolute after:inset-x-3.5 after:bottom-0 after:h-0.5 after:origin-center after:rounded-full after:bg-accent after:transition-transform after:duration-200 motion-reduce:after:transition-none">{{ $tab['label'] }}</button>
        @endforeach
    </div>
    @foreach ($tabs as $key => $tab)
        <div data-panel="{{ $key }}" class="mt-4 space-y-3 {{ $loop->first ? '' : 'hidden' }}">
            @foreach ($tab['games'] as $game)
                <x-game.list-row :game="$game" />
            @endforeach
        </div>
    @endforeach
</div>
