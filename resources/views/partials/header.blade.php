<header 
    x-data="{ scrolled: false, menuOpen: false }" 
    x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 50 })"
    :class="scrolled ? 'bg-white/95 backdrop-blur-md py-2 shadow-sm border-b border-border' : 'bg-white/95 py-2'"
    class="fixed top-0 left-0 w-full z-[100] transition-all duration-500"
>
    <div class="max-w-[1400px] mx-auto px-6 flex items-center justify-between">
        <!-- Logo -->
        <a href="{{ url('/homepage') }}" class="flex items-center gap-3 group">
            <img src="{{ asset('assets/images/app_logo-1777360285462.png') }}" alt="Logo" class="flex-shrink-0" style="width: 120px;">
        </a>

        <!-- Desktop Nav -->
        <nav class="hidden md:flex items-center gap-10">
            @php
                $navLinks = [
                    ['label' => 'Home', 'href' => '/homepage'],
                    ['label' => 'About Us', 'href' => '/about-us'],
                    ['label' => 'Products', 'href' => '/products'],
                    ['label' => 'Capabilities', 'href' => '/manufacturing-capabilities'],
                    ['label' => 'Contact', 'href' => '/contact'],
                ];
                $currentPath = Request::getPathInfo();
            @endphp

            @foreach($navLinks as $link)
                <a 
                    href="{{ url($link['href']) }}" 
                    class="nav-underline text-[14px] font-sans font-600 tracking-[0.15em] uppercase transition-colors duration-200 {{ $currentPath == $link['href'] ? 'text-foreground active_url' : 'text-foreground hover:text-foreground' }}"
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <!-- CTA -->
        <!-- <div class="hidden md:flex items-center gap-4">
            <a href="{{ url('/contact') }}" class="btn-gold text-[11px]">
                Get a Quote
            </a>
        </div> -->

        <!-- Mobile Hamburger -->
        <button 
            class="md:hidden flex flex-col gap-[5px] p-2 z-[110]" 
            @click="menuOpen = !menuOpen"
            aria-label="Toggle menu"
        >
            <span 
                class="block h-[2px] bg-foreground transition-all duration-300"
                :class="menuOpen ? 'w-6 rotate-45 translate-y-[7px]' : 'w-6'"
            ></span>
            <span 
                class="block h-[2px] bg-foreground transition-all duration-300"
                :class="menuOpen ? 'w-0 opacity-0' : 'w-4'"
            ></span>
            <span 
                class="block h-[2px] bg-foreground transition-all duration-300"
                :class="menuOpen ? 'w-6 -rotate-45 -translate-y-[7px]' : 'w-6'"
            ></span>
        </button>
    </div>

    <!-- Mobile Menu Overlay -->
    <div 
        x-show="menuOpen"
        x-transition:enter="transition ease-out duration-500"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-500"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[99] bg-black/95 backdrop-blur-md flex flex-col justify-center items-center md:hidden"
        style="display: none;"
    >
        <nav class="flex flex-col items-center gap-8">
            @foreach($navLinks as $link)
                <a 
                    href="{{ url($link['href']) }}" 
                    class="font-display text-3xl font-light tracking-tight transition-colors duration-200 {{ $currentPath == $link['href'] ? 'text-accent' : 'text-white hover:text-accent' }}"
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
            <!-- <a href="{{ url('/contact') }}" class="btn-gold mt-4">
                Get a Quote
            </a> -->
        </nav>
        <p class="absolute bottom-8 text-white/30 text-[11px] tracking-[0.3em] uppercase font-sans">
            Cinai Autotech Pvt. Ltd.
        </p>
    </div>
</header>

<!-- Include Alpine.js if not already in layout -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
