@extends('layouts.app')

@section('title', 'Products — Cinai Autotech Precision Automotive Components')
@section('description', 'Explore Cinai Autotech\'s full range of precision automotive components: SS pipes, hangers, CNC-bent tubular parts, and custom solutions for OEMs.')

@section('content')
    <main class="bg-white overflow-x-hidden">
        @include('partials.products.hero')
        @include('partials.about.product')
        <!-- old code@include('partials.products.capabilities') -->
        <!-- @include('partials.products.cta') -->
    </main>
@endsection
