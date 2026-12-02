{{-- Kartu "karena kamu memainkan...": sekarang memakai tampilan yang sama dengan kartu standar (game/card). --}}
@props(['game', 'owned' => false])
<x-game.card :game="$game" :wish="false" :owned="$owned" />
