@extends('layouts.app')

@section('title', 'Manufacturing Capabilities — Cinai Autotech Pvt. Ltd.')
@section('description', 'Get in touch with Cinai Autotech for product inquiries, custom specifications, and partnership
opportunities. Email: info@cinaiautotech.com | +91 777-000-6878')

@section('content')
<main class="bg-white overflow-x-hidden">
    @include('partials.capabilities.hero')
    @include('partials.capabilities.about')
    @include('partials.capabilities.capabilities-listing')
</main>
@endsection