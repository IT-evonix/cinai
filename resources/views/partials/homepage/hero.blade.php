<!-- <section class="relative min-h-screen bg-black overflow-hidden flex items-center" id="hero"> -->
<section class="relative min-h-screen overflow-hidden flex items-center" id="hero">
    <!-- Background Image with overlay -->
    <div class="absolute inset-0 z-0">
        <img 
            src="https://images.unsplash.com/photo-1673807457059-09d5654d0169" 
            alt="Industrial precision machinery" 
            class="object-cover opacity-30 w-full h-full hero-parallax"
        >
        <!-- Dark scrim from left -->
        <div class="absolute inset-0 bg-gradient-to-r from-black via-black/80 to-black/20"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/20"></div>
    </div>

    <!-- Gold accent line top -->
    <div class="absolute top-0 left-0 w-full h-[3px] bg-accent z-10"></div>

    <!-- Content -->
    <div class="relative z-10 max-w-[1400px] mx-auto px-6 pt-32 pb-20 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Content -->
            <div class="lg:col-span-7">
                <!-- Eyebrow -->
                <!-- <div class="mb-6 reveal-hidden">
                    <span class="inline-flex items-center gap-3 text-[11px] font-sans font-700 tracking-[0.4em] uppercase text-accent">
                        <span class="w-8 h-[2px] bg-accent inline-block"></span>
                        Est. 2024 · Automotive Components
                    </span>
                </div> -->

                <!-- Massive Headline -->
                <div class="reveal-hidden">
                    <h1 class="font-display font-light leading-[0.88] tracking-[2px] mb-6 italic">
                        <span class="block text-[clamp(2.5rem,6vw,6rem)] text-white leading-normal">
                            PRECISION
                        </span>
                        <span class="block text-[clamp(2.5rem,6vw,6rem)] text-outline-gold">
                            IN MOTION
                        </span>
                    </h1>
                </div>

                <!-- Tags -->
                <div class="flex flex-wrap items-center gap-3 mb-6 reveal-hidden">
                    @foreach(['PRECISION', 'POWER', 'QUALITY'] as $tag)
                        <span class="text-[10px] font-sans font-700 tracking-[0.3em] uppercase px-4 py-2 border border-accent/40 text-accent">
                            {{ $tag }}
                        </span>
                    @endforeach
                </div>

                <!-- Subheading -->
                <div class="reveal-hidden">
                    <p class="text-white/70 text-base font-sans font-light leading-relaxed max-w-xl mb-4">
                        Cinai Autotech Private Limited is a specialized manufacturer of automotive components, stainless steel (SS) pipes, bent tubes, and chassis-mounted SS hollow hangers & forming hangers.
                    </p>
                    <p class="text-white/50 text-sm font-sans font-light leading-relaxed max-w-xl mb-6">
                        Backed by advanced CNC bending and forming technologies, we deliver high-precision, custom-engineered solutions for both OEMs and Tier 1 & Tier 2 suppliers.
                    </p>

                    <div class="flex flex-wrap gap-4">
                        <a href="{{ url('/products') }}" class="btn-gold">
                            Explore Products
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M3 8H13M9 4L13 8L9 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                        <!-- <a href="{{ url('/contact') }}" class="btn-outline-gold">
                            Get a Quote
                        </a> -->
                    </div>
                </div>
            </div>

            <!-- Right: Stats Card -->
            <div class="lg:col-span-5 hidden lg:block reveal-hidden">
                <div class="relative">
                    <!-- Main image card -->
                    <div class="relative overflow-hidden" style="border-radius: 0;">
                        <img 
                            src="https://img.rocket.new/generatedImages/rocket_gen_img_11c317c39-1777294953557.png" 
                            alt="CNC precision bending machine" 
                            class="w-full object-cover"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                    </div>

                    <!-- Floating stats -->
                    <div class="absolute -bottom-6 -left-6 bg-accent p-6 w-40 tracking-[2px]">
                        <p class="font-display text-4xl font-semibold text-black leading-none mb-1">
                            <span class="counter" data-target="30">0</span><span>+</span>
                        </p>
                        <p class="text-[10px] font-sans font-700 tracking-[0.2em] uppercase text-black/70">Years Combined Experience</p>
                    </div>
                    <div class="absolute -top-6 -right-6 bg-black border border-white/10 p-6 w-40 tracking-[2px]">
                        <p class="font-display text-4xl font-semibold text-accent leading-none mb-1">
                           <span class="counter" data-target="100">0</span><span>+</span>
                        </p>
                        <p class="text-[10px] font-sans font-700 tracking-[0.2em] uppercase text-white/50">Skilled Employees</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom scroll indicator -->
        <!-- <div class="absolute bottom-10 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2">
            <span class="text-[9px] font-sans font-700 tracking-[0.4em] uppercase text-white/30">Scroll</span>
            <div class="w-[1px] h-12 bg-gradient-to-b from-accent to-transparent"></div>
        </div> -->
    </div>
</section>
