{{-- Logo gambar saja (tanpa teks). <x-ui.brand /> --}}
<a href="{{ route('home') }}" aria-label="Home" {{ $attributes->merge(['class' => 'inline-flex items-center']) }}>
    <img src="{{ asset('images/brand/logo.png') }}" alt="Game store logo" class="h-10 w-auto select-none" draggable="false">
</a>
