@extends('layouts.app')

@section('title', 'Contact — Cinai Autotech Pvt. Ltd.')
@section('description', 'Get in touch with Cinai Autotech for product inquiries, custom specifications, and partnership opportunities. Email: info@cinaiautotech.com | +91 777-000-6878')

@section('content')
    <main class="bg-white overflow-x-hidden">
        @include('partials.contact.hero')
        @include('partials.contact.form')
        @include('partials.contact.info')
    </main>
@endsection
