@extends('layouts.app')

@section('title', 'About — Cinai Autotech Pvt. Ltd.')
@section('description', 'Get in touch with Cinai Autotech for product inquiries, custom specifications, and partnership
opportunities. Email: info@cinaiautotech.com | +91 777-000-6878')

@section('content')
<main class="bg-white overflow-x-hidden">
    @include('partials.about.hero')
    @include('partials.about.about')
    @include('partials.about.history')
    @include('partials.about.product')
</main>
@endsection