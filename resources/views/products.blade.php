@extends('layouts.app')

@section('title', 'Products — Cinai Autotech Precision Automotive Components')
@section('description', 'Explore Cinai Autotech\'s full range of precision automotive components: SS pipes, hangers, CNC-bent tubular parts, and custom solutions for OEMs.')

@section('content')
    <main class="bg-white overflow-x-hidden">
        @include('partials.products.hero')
        @include('partials.products.grid')
        @include('partials.products.capabilities')
        <!-- @include('partials.products.cta') -->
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
