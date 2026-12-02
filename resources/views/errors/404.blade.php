@extends('layouts.app')
@section('title', 'Page not found')
@section('content')
    <x-ui.empty-state title="Page not found" message="The address you opened does not exist or has been moved." :href="route('home')" action="Go to home" />
@endsection
