@props(['items' => []])
@php
    $labels = collect($items)->unique('label')->values();
@endphp
@if (count($items))
    <div data-js="ticker" data-speed="45" role="region" aria-label="Notifications"
         {{ $attributes->merge(['class' => 'ticker flex h-9 items-center overflow-hidden rounded-full border border-line-accent bg-accent-2/10']) }}>
        <div class="grid shrink-0 items-center pl-3 pr-3">
            @foreach ($labels as $notice)
                <x-ui.badge :tone="$notice['tone'] ?? 'green'" data-ticker-badge="{{ $notice['label'] ?? '' }}"
                            class="col-start-1 row-start-1 justify-self-start {{ $loop->first ? '' : 'invisible' }}">{{ $notice['label'] ?? '' }}</x-ui.badge>
            @endforeach
        </div>

        <div class="ticker-viewport relative h-full min-w-0 flex-1 overflow-hidden">
            <div class="ticker-track flex h-full w-max items-center">
                @foreach ([false, true] as $isCopy)
                    <div data-ticker-group class="flex shrink-0 items-center" @if ($isCopy) aria-hidden="true" @endif>
                        @foreach ($items as $item)
                            <a href="{{ $item['href'] ?? '#' }}" data-ticker-item data-label="{{ $item['label'] ?? '' }}" @if ($isCopy) tabindex="-1" @endif
                               class="shrink-0 whitespace-nowrap text-sm transition hover:text-accent-2">{{ $item['text'] ?? '' }}</a>
                            <span class="mx-8 text-soft" aria-hidden="true">&bull;</span>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
