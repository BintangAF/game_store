{{-- Langkah checkout. <x-checkout.stepper :step="1" /> (1 = metode, 2 = review, 3 = status; 4 = semua selesai) --}}
@props(['step' => 1])
@php $steps = ['Payment method', 'Review & pay', 'Status']; @endphp
<ol aria-label="Checkout progress" class="mb-6 flex items-center gap-2 text-sm">
    @foreach ($steps as $i => $label)
        @php
            $n = $i + 1;
            $state = $n < $step ? 'done' : ($n === $step ? 'now' : 'todo');
        @endphp
        <li @class(['flex items-center gap-2', 'flex-1' => ! $loop->last])>
            <span @class([
                'grid size-7 shrink-0 place-items-center rounded-full text-xs font-extrabold',
                'bg-buy text-deep' => $state === 'done',
                'bg-accent-2 text-white' => $state === 'now',
                'bg-fg/10 text-soft' => $state === 'todo',
            ])>{{ $state === 'done' ? '✓' : $n }}</span>
            <span @class(['hidden sm:inline', 'font-bold text-fg' => $state === 'now', 'text-muted' => $state !== 'now'])>{{ $label }}</span>
            @unless ($loop->last)
                <span class="h-px flex-1 bg-line" aria-hidden="true"></span>
            @endunless
        </li>
    @endforeach
</ol>
