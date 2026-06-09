@extends('layouts.app')

@section('title', 'Cinai Autotech — Precision Automotive Components Manufacturer')
@section('description', 'Cinai Autotech Pvt. Ltd. manufactures SS pipes, hangers, and CNC-formed automotive components
for OEMs and Tier 1 & 2 suppliers.')

@section('content')
<main class="bg-white overflow-x-hidden">
    @include('partials.homepage.hero')
    @include('partials.homepage.about')
    @include('partials.homepage.usp')
    @include('partials.homepage.products')
    @include('partials.homepage.industries')
    @include('partials.homepage.future')
    @include('partials.homepage.trusted')
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Simple intersection observer for reveals
    const observerOptions = {
        threshold: 0.15
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const reveals = entry.target.querySelectorAll('.reveal-hidden');
                reveals.forEach((el, i) => {
                    setTimeout(() => {
                        el.classList.add('reveal-visible');
                    }, i * 120);
                });
            }
        });
    }, observerOptions);

    document.querySelectorAll('section').forEach(section => {
        observer.observe(section);
    });

    // Parallax effect for hero
    window.addEventListener('scroll', () => {
        const parallax = document.querySelector('.hero-parallax');
        if (parallax) {
            const scrolled = window.pageYOffset;
            parallax.style.transform = `translateY(${scrolled * 0.25}px)`;
        }
    });
});
</script>
@endpush