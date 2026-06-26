<section class="bg-white py-16 lg:py-16" id="products-grid">
    <div class="max-w-[1400px] mx-auto px-6">
        <div class="space-y-0 divide-y divide-border">

            <!-- Product 01 -->
            <div class="reveal-hidden py-12 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center group">
                <!-- Image Slider -->
                <div class="lg:col-span-4">
                    <div class="relative overflow-hidden aspect-[4/3] bg-black">
                        <!-- Swiper -->
                        <div class="swiper product-swiper-01 w-full h-full">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <img src="{{ asset('assets/images/products/slider-1.jpg') }}"
                                        alt="SS Pipes 1" class="w-full h-full object-cover opacity-90">
                                </div>
                                <div class="swiper-slide">
                                    <img src="{{ asset('assets/images/products/slider-2.jpg') }}"
                                        alt="SS Pipes 2" class="w-full h-full object-cover opacity-90">
                                </div>
                                <div class="swiper-slide">
                                    <img src="{{ asset('assets/images/products/slider-3.jpg') }}"
                                        alt="SS Pipes 3" class="w-full h-full object-cover opacity-90">
                                </div>
                            </div>

                            <!-- Pagination dots -->
                            <!-- <div class="swiper-pagination product-swiper-01-pagination"></div> -->

                            <!-- Prev/Next arrows -->
                            <div class="swiper-button-prev product-swiper-01-prev"></div>
                            <div class="swiper-button-next product-swiper-01-next"></div>
                        </div>

                        <!-- Gradient overlay -->
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent pointer-events-none z-10">
                        </div>

                        <!-- Product number badge -->
                        <!-- <div class="absolute top-4 left-4 bg-accent px-3 py-1 z-20">
                            <span class="text-[10px] font-sans font-700 tracking-[0.3em] uppercase text-black">01</span>
                        </div> -->
                    </div>
                </div>

                <!-- Content -->
                <div class="lg:col-span-8 lg:pl-8">
                    <h2
                        class="font-display text-[clamp(1.35rem,2.5vw,1.9rem)] font-light tracking-tight leading-tight text-foreground mb-4">
                        SS Pipes & Tubes
                    </h2>
                    <p class="text-accent text-base font-sans font-600 mb-4 tracking-wide">High-quality Stainless Steel
                        Pipes & Tubes</p>
                    <p class="text-muted-foreground text-base font-sans font-light leading-relaxed mb-6">
                        Manufactured with precision for automotive, industrial, and engineering applications. Designed
                        for superior strength, corrosion resistance, dimensional accuracy, and long service life,
                        meeting demanding industry standards.
                    </p>
                    <a href="{{ url('/contact') }}" class="btn-gold self-start">
                        Request Specification
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M3 8H13M9 4L13 8L9 12" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Product 02 -->
            <div class="reveal-hidden py-12 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center group">
                <!-- Image (order-2 for odd) -->
                <div class="lg:col-span-4 lg:order-2">
                    <div class="relative overflow-hidden aspect-[4/3] bg-black">
                        <!-- Swiper -->
                        <div class="swiper product-swiper-01 w-full h-full">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <img src="{{ asset('assets/images/products/slider-4.jpg') }}"
                                        alt="SS Pipes 1" class="w-full h-full object-cover opacity-90">
                                </div>
                                <div class="swiper-slide">
                                    <img src="{{ asset('assets/images/products/slider-5.jpg') }}"
                                        alt="SS Pipes 2" class="w-full h-full object-cover opacity-90">
                                </div>
                                <div class="swiper-slide">
                                    <img src="{{ asset('assets/images/products/slider-6.jpg') }}"
                                        alt="SS Pipes 3" class="w-full h-full object-cover opacity-90">
                                </div>
                            </div>

                            <!-- Pagination dots -->
                            <!-- <div class="swiper-pagination product-swiper-01-pagination"></div> -->

                            <!-- Prev/Next arrows -->
                            <div class="swiper-button-prev product-swiper-01-prev"></div>
                            <div class="swiper-button-next product-swiper-01-next"></div>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                        <!-- <div class="absolute top-4 left-4 bg-accent px-3 py-1">
                            <span class="text-[10px] font-sans font-700 tracking-[0.3em] uppercase text-black">02</span>
                        </div> -->
                    </div>
                </div>
                <!-- Content (order-1 for odd) -->
                <div class="lg:col-span-8 lg:order-1 lg:pr-8">
                    <h2
                        class="font-display text-[clamp(1.35rem,2.5vw,1.9rem)] font-light tracking-tight leading-tight text-foreground mb-4">
                        MS Rod Hangers
                    </h2>
                    <p class="text-accent text-base font-sans font-600 mb-4 tracking-wide">Precision-engineered MS Rod
                        Hangers</p>
                    <p class="text-muted-foreground text-base font-sans font-light leading-relaxed mb-6">
                        for automotive exhaust systems, providing reliable support, vibration isolation, and secure
                        mounting. Manufactured to OEM specifications for durability, consistent performance, and
                        long-lasting service in demanding vehicle applications.
                    </p>
                    <!-- <div class="flex flex-wrap gap-2 mb-6">
                        <span class="text-[11px] font-sans font-600 tracking-wide px-3 py-1.5 border border-border text-muted-foreground hover:border-accent/50 hover:text-foreground transition-colors duration-200">OEM-grade SS material</span>
                        <span class="text-[11px] font-sans font-600 tracking-wide px-3 py-1.5 border border-border text-muted-foreground hover:border-accent/50 hover:text-foreground transition-colors duration-200">Vibration resistant design</span>
                        <span class="text-[11px] font-sans font-600 tracking-wide px-3 py-1.5 border border-border text-muted-foreground hover:border-accent/50 hover:text-foreground transition-colors duration-200">Custom bend & form</span>
                        <span class="text-[11px] font-sans font-600 tracking-wide px-3 py-1.5 border border-border text-muted-foreground hover:border-accent/50 hover:text-foreground transition-colors duration-200">High-load rated</span>
                    </div> -->
                    <a href="{{ url('/contact') }}" class="btn-gold self-start">
                        Request Specification
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M3 8H13M9 4L13 8L9 12" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>