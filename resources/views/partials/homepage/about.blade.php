<section class="bg-white py-16 lg:py-16" id="about">
    <div class="max-w-[1400px] mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
            <!-- Left: Image with rotated accent -->
            <div class="lg:col-span-6 relative">
                <div class="reveal-hidden relative">
                    <div class="relative overflow-hidden">
                        <img 
                            src="{{ asset('assets/images/home/home-about-image.webp') }}" 
                            alt="Stainless steel pipes" 
                            class="w-full object-cover"
                        >
                    </div>
                    <!-- <div class="absolute -bottom-8 -right-8 bg-accent p-6 w-48" style="transform: rotate(1.5deg);">
                        <p class="text-[10px] font-sans font-700 tracking-[0.3em] uppercase text-black/70 leading-loose text-center">
                            Precision Engineering Since 2024
                        </p>
                    </div> -->
                </div>
                <!-- <div class="new_about_image_grid_mainbox">
                    <div class="new_about_image_grid_leftbox">
                        <div class="new_about_image_small_img">
                            <img src="{{ asset('assets/images/home/about-1.webp') }}" alt="Cinai">
                        </div>
                        <div class="new_about_image_big_img">
                            <img src="{{ asset('assets/images/home/about-2.webp') }}" alt="Cinai">
                        </div>
                    </div>
                    <div class="new_about_image_grid_rightbox">
                        <div class="new_about_image_big_img">
                            <img src="{{ asset('assets/images/home/about-3.webp') }}" alt="Cinai">
                        </div>
                        <div class="new_about_image_small_img">
                            <img src="{{ asset('assets/images/home/about-4.webp') }}" alt="Cinai">
                        </div>
                    </div>
                </div> -->
            </div>

            <!-- Right: Content -->
            <div class="lg:col-span-6 lg:pl-8">
                <div class="reveal-hidden">
                    <span class="font-display inline-flex items-center gap-3 text-[clamp(1.7rem,2.8vw,2.8rem)] tracking-[2px] uppercase text-foreground mb-4 leading-none">
                        <span class="w-6 h-[4px] bg-accent inline-block"></span>
                        About Us
                    </span>
                </div>

                <div class="reveal-hidden">
                    <h2 class="font-sans text-[clamp(1.35rem,2.5vw,1.9rem)] font-light tracking-[2px] leading-[1.2] mb-8 text-foreground">
                        Built for <span class="italic text-accent">Engineering</span> Excellence.
                    </h2>
                </div>

                <div class="reveal-hidden">
                    <p class="text-muted-foreground text-base font-sans font-light leading-relaxed mb-6">
                        Cinai Autotech Pvt. Ltd. specializes in precision-manufactured automotive components like SS pipes, hangers, and CNC-formed tubular parts, using fully automated technologies to meet global industry standards.
                    </p>
                    <p class="text-muted-foreground text-base font-sans font-light leading-relaxed mb-10">
                        A dedicated team of nearly 100 employees works across our manufacturing units, driving commitment to quality and excellence.
                    </p>
                </div>

                <!-- Stats Grid -->
                <div class="reveal-hidden grid grid-cols-2 sm:grid-cols-4 gap-0 border border-border mb-10">
                    <!-- @php
                        $stats = [
                            ['value' => '2024', 'label' => 'Year Founded'],
                            ['value' => '100+', 'label' => 'Employees'],
                            ['value' => '6+', 'label' => 'Product Categories'],
                            ['value' => '4', 'label' => 'Global Markets'],
                        ];
                    @endphp

                    @foreach($stats as $index => $stat)
                        <div class="p-6 text-center {{ $index < count($stats) - 1 ? 'border-r border-border' : '' }}">
                            <p class="font-display text-3xl font-semibold text-foreground mb-1">{{ $stat['value'] }}</p>
                            <p class="text-[10px] font-sans font-600 tracking-[0.2em] uppercase text-muted-foreground">{{ $stat['label'] }}</p>
                        </div>
                    @endforeach -->
                    <div class="p-6 text-center border-r border-border">
                        <p class="font-display text-3xl font-semibold text-foreground mb-1 tracking-[2px]">
                            <span class="counter" data-target="30">0</span><span>+</span>
                        </p>
                        <p class="text-[10px] font-sans font-600 tracking-[0.2em] uppercase text-muted-foreground">
                            Years Experience
                        </p>
                    </div>

                    <div class="p-6 text-center border-r border-border">
                        <p class="font-display text-3xl font-semibold text-foreground mb-1 tracking-[2px]">
                            <span class="counter" data-target="100">0</span><span>+</span>
                        </p>
                        <p class="text-[10px] font-sans font-600 tracking-[0.2em] uppercase text-muted-foreground">
                            Employees
                        </p>
                    </div>

                    <div class="p-6 text-center border-r border-border">
                        <p class="font-display text-3xl font-semibold text-foreground mb-1 tracking-[2px]">
                            <span class="counter" data-target="6">0</span><span>+</span>
                        </p>
                        <p class="text-[10px] font-sans font-600 tracking-[0.2em] uppercase text-muted-foreground">
                            Product Categories
                        </p>
                    </div>

                    <div class="p-6 text-center">
                        <p class="font-display text-3xl font-semibold text-foreground mb-1 counter tracking-[2px]" data-target="4">0</p>
                        <p class="text-[10px] font-sans font-600 tracking-[0.2em] uppercase text-muted-foreground">
                            Global Markets
                        </p>
                    </div>
                </div>

                <div class="reveal-hidden">
                    <a href="{{ url('/contact') }}" class="btn-gold">
                        Know More
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M3 8H13M9 4L13 8L9 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>