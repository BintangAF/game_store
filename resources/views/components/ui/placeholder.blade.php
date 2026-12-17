@props(['hue' => 220, 'label' => null])
<div {{ $attributes->merge(['class' => 'ph flex items-end p-2 text-sm font-semibold']) }} style="--ph-h: {{ $hue }}">{{ $label }}</div>
