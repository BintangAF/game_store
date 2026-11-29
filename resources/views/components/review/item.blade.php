{{-- Satu ulasan. $review: star, body, user->username, created_at.
     Pemilik ulasan bisa Ubah & Hapus; admin (role_id 1) bisa Hapus. --}}
@props(['review'])
@php
    $me = auth()->user();
    $isOwner = $me && $me->user_id === $review->user_id;
    $canDelete = $isOwner || ($me && $me->role_id === 1);
    $editing = (string) old('editing') === (string) $review->review_id; // buka form ubah bila validasinya gagal
    $edited = $review->updated_at && $review->created_at && $review->updated_at->gt($review->created_at);
@endphp
<article class="mb-2.5 rounded-sm border border-line bg-deep p-3.5">
    <div class="flex items-center justify-between text-sm">
        <span class="font-bold">{{ $review->user->username ?? $review->user->name }}</span>
        <span class="text-soft">{{ $review->created_at?->format('d/m/Y') }}@if ($edited) &middot; diedit @endif</span>
    </div>
    <p class="text-sm text-star">{{ str_repeat('★', $review->star) }}{{ str_repeat('☆', 5 - $review->star) }}</p>
    <p class="mt-1 text-sm text-muted">{{ $review->body }}</p>

    @if ($isOwner || $canDelete)
        <div class="mt-3 flex flex-wrap items-start gap-2">
            @if ($isOwner)
                <details class="w-full" @if ($editing) open @endif>
                    <summary class="inline-flex cursor-pointer list-none items-center rounded-sm bg-fg/8 px-3 py-1.5 text-xs font-bold text-fg transition hover:bg-fg/16 [&::-webkit-details-marker]:hidden">Ubah</summary>
                    <form method="POST" action="{{ route('reviews.update', $review->review_id) }}" class="mt-3">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="editing" value="{{ $review->review_id }}">

                        <p class="mb-1 text-xs font-bold text-accent-2">Nilai kamu</p>
                        <x-review.star-input name="star" :idPrefix="'edit-'.$review->review_id" :selected="$editing ? old('star') : $review->star" />
                        @if ($editing)<x-form.field-error name="star" />@endif

                        <div class="mb-3">
                            <label for="edit-body-{{ $review->review_id }}" class="mb-1 block text-xs font-bold text-accent-2">Ulasan (opsional)</label>
                            <textarea id="edit-body-{{ $review->review_id }}" name="body" rows="4"
                                      class="min-h-24 w-full resize-y rounded-sm border border-line bg-panel px-3 py-2.5 text-sm text-fg outline-none placeholder:text-soft focus:border-accent-2">{{ $editing ? old('body') : $review->body }}</textarea>
                            @if ($editing)<x-form.field-error name="body" />@endif
                        </div>
                        <x-ui.button type="submit" size="sm">Simpan perubahan</x-ui.button>
                    </form>
                </details>
            @endif

            @if ($canDelete)
                <form method="POST" action="{{ route('reviews.destroy', $review->review_id) }}" onsubmit="return confirm('Hapus ulasan ini?')">
                    @csrf
                    @method('DELETE')
                    <x-ui.button type="submit" variant="danger" size="sm">Hapus</x-ui.button>
                </form>
            @endif
        </div>
    @endif
</article>