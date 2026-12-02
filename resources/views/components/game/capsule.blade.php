{{-- Kapsul: sekarang memakai tampilan yang sama dengan kartu standar (game/card). Dipakai di baris rekomendasi & profil. --}}
@props(['game', 'owned' => false])
<x-game.card :game="$game" :wish="false" :owned="$owned" />
