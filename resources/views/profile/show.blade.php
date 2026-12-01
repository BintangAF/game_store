{{-- Profil. Hanya menyusun section di profile/sections/. --}}
@extends('layouts.app')
@section('title', 'Profile')
@section('content')
    <x-ui.breadcrumb :items="['Home' => route('home'), 'Profile']" />
    @include('profile.sections.header')
    @include('profile.sections.library')
    @include('profile.sections.orders')
@endsection
