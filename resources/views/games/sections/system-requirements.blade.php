{{--
  Spesifikasi sistem ala Steam. Data: $game->system_requirements (teks, format di App\Support\SystemRequirements),
  $game->operatingSystems. Teks dengan penanda Minimum dan Recommended tampil dua kolom, selain itu satu kolom.
--}}
@php
    $reqs = \App\Support\SystemRequirements::parse($game->system_requirements ?? null);
    $oses = $game->operatingSystems ?? collect();
    $columns = $reqs['split']
        ? ['Minimum' => $reqs['minimum'], 'Direkomendasikan' => $reqs['recommended']]
        : ['' => $reqs['minimum']];
    $hasRows = $reqs['minimum'] !== [] || $reqs['recommended'] !== [];
@endphp
<x-ui.panel>
    <h2 class="mb-3 border-b border-line pb-2 text-lg font-black">Spesifikasi sistem</h2>

    @if ($oses->isNotEmpty())
        <div class="mb-4 flex flex-wrap items-center gap-2">
            <span class="text-sm text-soft">Sistem operasi:</span>
            @foreach ($oses as $os)
                <x-ui.chip tone="os">{{ $os->os_name }}</x-ui.chip>
            @endforeach
        </div>
    @endif

    @if ($hasRows)
        <div class="grid gap-x-8 gap-y-5 {{ $reqs['split'] ? 'sm:grid-cols-2' : '' }}">
            @foreach ($columns as $heading => $rows)
                <div class="min-w-0">
                    @if ($heading !== '')
                        <h3 class="mb-2 text-sm font-bold text-fg">{{ $heading }}:</h3>
                    @endif
                    <ul class="space-y-1.5 text-sm">
                        @foreach ($rows as $row)
                            <li class="break-words text-muted">
                                @if ($row['label'] !== '')<span class="font-bold text-fg">{{ $row['label'] }}:</span>@endif
                                {{ $row['value'] }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    @elseif ($oses->isEmpty())
        <p class="text-sm text-soft">Belum ada info spesifikasi untuk game ini.</p>
    @else
        <p class="text-sm text-soft">Detail spesifikasi belum diisi.</p>
    @endif
</x-ui.panel>
