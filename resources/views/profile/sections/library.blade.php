<x-ui.section-title eyebrow="Collection" title="Game library" :href="route('collection')" />
<x-ui.horizontal-row cols="lg:grid-cols-4" class="max-md:grid max-md:grid-cols-2 max-md:overflow-visible max-md:[&>*]:w-auto! max-md:[&>*]:min-w-0">
    @foreach ($library as $game)
        <x-game.capsule :game="$game" :owned="true" />
    @endforeach
</x-ui.horizontal-row>