@extends('layouts.app')

@section('title', 'About — Cinai Autotech Pvt. Ltd.')
@section('description', 'Get in touch with Cinai Autotech for product inquiries, custom specifications, and partnership
opportunities. Email: info@cinaiautotech.com | +91 777-000-6878')

@section('content')
<main class="bg-white overflow-x-hidden">
    @include('partials.about.hero')
    @include('partials.about.about')
    @include('partials.about.history')
    @include('partials.products.grid')
</main>
@endsection
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Simple intersection observer for reveals
        const observerOptions = {
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const reveals = entry.target.querySelectorAll('.reveal-hidden');
                    reveals.forEach((el, i) => {
                        setTimeout(() => {
                            el.classList.add('reveal-visible');
                        }, i * 100);
                    });
                }
            });
        }, observerOptions);

        document.querySelectorAll('section').forEach(section => {
            observer.observe(section);
        });
    });
</script>
@endpush