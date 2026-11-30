{{-- Profil. Hanya menyusun section di profile/sections/. --}}
@extends('layouts.app')
@section('title', 'Profil')
@section('content')
    <x-ui.breadcrumb :items="['Beranda' => route('home'), 'Profil']" />
    @include('profile.sections.header')
    @include('profile.sections.library')
    @include('profile.sections.orders')
@endsection
