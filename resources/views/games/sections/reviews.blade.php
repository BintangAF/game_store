@php
    $access = $reviewAccess ?? 'guest';
    $access = !$game->is_active ? 'inactive' : $access;
@endphp
<x-ui.panel id="reviews">
    <h2 class="mb-4 text-lg font-black">Reviews and ratings</h2>

    <x-review.summary :average="$game->reviews_avg_star ?? 0" :count="$game->reviews_count ?? 0" :breakdown="$ratingBreakdown ?? []" />

    <div class="mt-5 border-t border-line pt-4">
        @forelse ($reviews as $review)
            <x-review.item :review="$review" />
        @empty
            <p class="text-sm text-soft">No reviews for this game yet.</p>
        @endforelse

        @if (method_exists($reviews, 'hasPages'))
            {{ $reviews->links('partials.pagination') }}
        @endif
    </div>

    <div class="mt-5 border-t border-line pt-4">
        @if ($access === 'allowed')
            <x-review.form :game="$game" />
        @elseif ($access === 'inactive')
            <p class="text-sm text-soft">This game is currently unavailable for reviews.</p>
        @elseif ($access === 'reviewed')
            <p class="text-sm text-soft">You have already reviewed this game.</p>
        @elseif ($access === 'must_buy')
            <p class="text-sm text-soft">Buy this game to write a review and rate it.</p>        
        @else
            <p class="text-sm text-soft">Log in and buy this game to write a review. <a href="{{ route('login') }}" class="text-fg hover:underline">Log in</a></p>
        @endif
    </div>
</x-ui.panel>
