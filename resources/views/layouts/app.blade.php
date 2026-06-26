<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cinai Autotech — Precision Automotive Components')</title>
    <meta name="description"
        content="@yield('description', 'Cinai Autotech Pvt. Ltd. manufactures high-precision SS pipes, hangers, and CNC-formed automotive components.')">

    <!-- Fonts -->
    <!-- Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Anton Display -->
    <link href="https://fonts.googleapis.com/css2?family=Anton&display=swap" rel="stylesheet">
    <!-- <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet"> -->
    <!-- <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">  -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Add in <head> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    accent: '#FAC624',
                    foreground: '#000000',
                    muted: {
                        DEFAULT: '#F8F8F6',
                        foreground: '#6C757D'
                    },
                    border: '#E5E5E0'
                },
                fontFamily: {
                    sans: ['Inter', 'sans-serif'],
                    display: ['Anton', 'sans-serif'],
                    // display: ['Sora', 'sans-serif'],
                }
            }
        }
    }
    </script>

    <style>
    :root {
        --background: #ffffff;
        --foreground: #000000;
        --primary: #000000;
        --primary-foreground: #FAC624;
        --secondary: #0A0A0A;
        --secondary-foreground: #ffffff;
        --accent: #FAC624;
        --accent-foreground: #000000;
        --muted: #F8F8F6;
        --muted-foreground: #6C757D;
        --card: #ffffff;
        --card-foreground: #000000;
        --border: #E5E5E0;
        --input: #F0F0EC;
        --ring: #FAC624;
        --radius: 0px;
        --font-sans: 'Inter', sans-serif;
        --font-display: 'Clash Display', sans-serif;
    }

    body {
        background-color: var(--background);
        color: var(--foreground);
        font-family: var(--font-sans);
        -webkit-font-smoothing: antialiased;
    }

    .font-display {
        font-family: var(--font-display);
    }

    .text-outline-gold {
        -webkit-text-stroke: 2px #FAC624;
        color: transparent;
    }

    .text-outline-black {
        -webkit-text-stroke: 2px #000000;
        color: transparent;
    }

    .noise-texture {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
        opacity: 0.025;
        pointer-events: none;
        z-index: 9999;
    }

    .nav-underline {
        position: relative;
    }

    .nav-underline::after {
        content: '';
        position: absolute;
        bottom: -4px;
        left: 0;
        width: 0;
        height: 2px;
        background-color: #FAC624;
        transition: width 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .nav-underline.active_url::after {
        width: 100%;
    }

    .nav-underline:hover::after {
        width: 100%;
    }

    .btn-gold {
        background: #FAC624;
        color: #000;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        font-size: 12px;
        padding: 16px 36px;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        position: relative;
        overflow: hidden;
        isolation: isolate;

        transition:
            transform .4s cubic-bezier(.16, 1, .3, 1),
            background-color .4s ease,
            color .4s ease,
            box-shadow .4s ease;

        box-shadow:
            0 10px 30px rgba(250, 198, 36, 0.18),
            inset 0 0 0 1px rgba(255, 255, 255, 0.15);
    }

    /* Shine Layer */
    .btn-gold::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg,
                transparent 20%,
                rgba(255, 255, 255, 0.55) 45%,
                transparent 70%);

        transform: translateX(-120%);
        transition: transform .8s cubic-bezier(.16, 1, .3, 1);
        z-index: -1;
    }

    /* Soft Glow Layer */
    .btn-gold::after {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at center,
                rgba(255, 255, 255, 0.35),
                transparent 70%);

        opacity: 0;
        transition: opacity .4s ease;
        z-index: -1;
    }

    .btn-gold:hover {
        transform: translateY(-3px);
        background: #ffd54a;

        box-shadow:
            0 18px 45px rgba(250, 198, 36, 0.28),
            inset 0 0 0 1px rgba(255, 255, 255, 0.2);
    }

    .btn-gold:hover::before {
        transform: translateX(120%);
    }

    .btn-gold:hover::after {
        opacity: 1;
    }

    .btn-gold:active {
        transform: translateY(0);
    }

    /* .btn-gold:hover {
            background-color: #000000;
            color: #FAC624;
        } */

    .btn-outline-gold {
        border: 2px solid #FAC624;
        color: #FAC624;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        font-size: 12px;
        padding: 14px 34px;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background-color: transparent;
    }

    .btn-outline-gold:hover {
        background-color: #FAC624;
        color: #000000;
    }

    @keyframes pulse-gold {

        0%,
        100% {
            box-shadow: 0 0 0 0 rgba(250, 198, 36, 0.4);
        }

        50% {
            box-shadow: 0 0 0 12px rgba(250, 198, 36, 0);
        }
    }

    .animate-pulse-gold {
        animation: pulse-gold 2.5s ease-in-out infinite;
    }

    .reveal-hidden {
        opacity: 0;
        transform: translateY(40px);
        transition: opacity 0.9s cubic-bezier(0.16, 1, 0.3, 1), transform 0.9s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .reveal-visible {
        opacity: 1 !important;
        transform: translateY(0) !important;
    }
    </style>

    @stack('styles')
</head>

<body class="font-sans antialiased">
    <div class="noise-texture"></div>

    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    

    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script>
    // Initialize Swiper
    const productSwiper01 = new Swiper('.product-swiper-01', {
        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        effect: 'fade', // smooth fade between images
        fadeEffect: {
            crossFade: true
        },
        pagination: {
            el: '.product-swiper-01-pagination',
            clickable: true,
        },
        navigation: {
            prevEl: '.product-swiper-01-prev',
            nextEl: '.product-swiper-01-next',
        },
        speed: 700,
    });
    </script>
    @stack('scripts')
</body>

</html>