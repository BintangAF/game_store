@props(['name' => 'star', 'selected' => null, 'idPrefix' => null])
@php $prefix = $idPrefix ?? $name; @endphp
<div class="mb-3 flex flex-row-reverse justify-end gap-1" role="radiogroup" aria-label="Star rating">
    @foreach ([5, 4, 3, 2, 1] as $value)
        <input type="radio" id="{{ $prefix }}-{{ $value }}" name="{{ $name }}" value="{{ $value }}" class="peer sr-only" @checked((string) $selected === (string) $value) required>
        <label for="{{ $prefix }}-{{ $value }}" title="{{ $value }} {{ Str::plural('star', $value) }}"
               class="cursor-pointer text-3xl leading-none text-fg/25 transition-colors hover:text-star peer-checked:text-star peer-focus-visible:text-star [&:hover~label]:text-star">&#9733;<span class="sr-only"> {{ $value }} {{ Str::plural('star', $value) }}</span></label>
    @endforeach
</div>
