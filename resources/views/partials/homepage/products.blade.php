<section class="bg-white py-16 lg:py-16" id="products">
    <div class="max-w-[1400px] mx-auto px-6">
        <!-- Header -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-16 items-end">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-3 text-[clamp(1.7rem,2.8vw,2.8rem)] font-sans font-700 tracking-[4px] uppercase text-muted-foreground mb-4 leading-none">
                    <span class="w-6 h-[2px] bg-accent inline-block"></span>
                    Products
                </span>
                <h2 class="font-display text-[clamp(1.5rem,2.8vw,2.1rem)] font-light tracking-tight leading-[1.05] text-foreground">
                    Precision Components.
                    <br />
                    <span class="italic text-accent">Built to Perform.</span>
                </h2>
            </div>
            <div class="lg:col-span-5 flex flex-col justify-end gap-4">
                <p class="text-muted-foreground text-base font-sans font-light leading-relaxed">
                    High-precision automotive components designed for durability and performance.
                </p>
                <a href="{{ url('/products') }}" class="btn-gold self-start">
                    View All Products
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M3 8H13M9 4L13 8L9 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            </div>
        </div>

        @php
            $homepageProducts = [
                [
                    'id' => '01',
                    'title' => 'Stainless Steel Pipes & Tubes',
                    'spec' => '8 mm to 55 mm OD, as per customer specification',
                    'image' => 'https://images.unsplash.com/photo-1659309630985-0ada7061689d',
                    'alt' => 'Stainless steel pipes'
                ],
                [
                    'id' => '02',
                    'title' => 'Stainless Steel Solid Hangers',
                    'spec' => 'Custom engineered to OEM specs',
                    'image' => 'https://images.unsplash.com/photo-1645754884804-a65f5550ec1b',
                    'alt' => 'Stainless steel solid components'
                ],
                [
                    'id' => '03',
                    'title' => 'Stainless Steel Hollow Hangers',
                    'spec' => 'Chassis-mounted, high-strength',
                    'image' => 'https://img.rocket.new/generatedImages/rocket_gen_img_103d82c14-1772147158404.png',
                    'alt' => 'Hollow metal tubular components'
                ],
                [
                    'id' => '04',
                    'title' => 'Mild Steel Solid Hangers',
                    'spec' => 'High-durability, precision formed',
                    'image' => 'https://img.rocket.new/generatedImages/rocket_gen_img_1010435e2-1777294952088.png',
                    'alt' => 'Mild steel components'
                ],
                [
                    'id' => '05',
                    'title' => 'Body & Chassis Hangers',
                    'spec' => 'Structural integrity for automotive chassis',
                    'image' => 'https://img.rocket.new/generatedImages/rocket_gen_img_1fae434b6-1777294953894.png',
                    'alt' => 'Automotive chassis components'
                ],
                [
                    'id' => '06',
                    'title' => 'Advanced CNC Bending & Forming',
                    'spec' => 'Seat Frames, Tubular Parts & Custom Solutions',
                    'image' => 'https://img.rocket.new/generatedImages/rocket_gen_img_12b5ea605-1772166326366.png',
                    'alt' => 'CNC bending machine'
                ],
            ];
        @endphp

        <!-- Asymmetric Bento Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Card 1: SS Pipes - col-span-2 -->
            <div class="reveal-hidden lg:col-span-2 group relative overflow-hidden bg-[#F8F8F6] border border-border cursor-pointer">
                <div class="relative h-64 overflow-hidden">
                    <img src="{{ $homepageProducts[0]['image'] }}" alt="{{ $homepageProducts[0]['alt'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-black/10 to-transparent"></div>
                </div>
                <div class="p-6">
                    <!-- <span class="text-[10px] font-sans font-700 tracking-[0.3em] uppercase text-accent block mb-2">01</span> -->
                    <h3 class="text-foreground font-sans font-600 text-lg mb-2">{{ $homepageProducts[0]['title'] }}</h3>
                    <p class="text-muted-foreground text-sm font-sans font-light">{{ $homepageProducts[0]['spec'] }}</p>
                </div>
                <div class="absolute top-4 right-4 w-8 h-8 border border-border flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-white">
                    <svg width="12" height="12" viewBox="0 0 16 16" fill="none">
                        <path d="M3 13L13 3M13 3H5M13 3V11" stroke="#FAC624" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </div>

            <!-- Card 2: SS Solid Hangers - row-span-2 -->
            <div class="reveal-hidden lg:row-span-2 group relative overflow-hidden bg-[#F8F8F6] border border-border cursor-pointer flex flex-col">
                <div class="relative flex-1 min-h-[300px] overflow-hidden">
                    <img src="{{ $homepageProducts[1]['image'] }}" alt="{{ $homepageProducts[1]['alt'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-black/10 to-transparent"></div>
                </div>
                <div class="p-6">
                    <!-- <span class="text-[10px] font-sans font-700 tracking-[0.3em] uppercase text-accent block mb-2">02</span> -->
                    <h3 class="text-foreground font-sans font-600 text-lg mb-2">{{ $homepageProducts[1]['title'] }}</h3>
                    <p class="text-muted-foreground text-sm font-sans font-light">{{ $homepageProducts[1]['spec'] }}</p>
                </div>
            </div>

            @foreach(array_slice($homepageProducts, 2, 3) as $index => $product)
                <!-- Card {{ $index + 3 }} -->
                <div class="reveal-hidden group relative overflow-hidden bg-[#F8F8F6] border border-border cursor-pointer">
                    <div class="relative h-48 overflow-hidden">
                        <img src="{{ $product['image'] }}" alt="{{ $product['alt'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-black/10 to-transparent"></div>
                    </div>
                    <div class="p-5">
                        <!-- <span class="text-[10px] font-sans font-700 tracking-[0.3em] uppercase text-accent block mb-1">0{{ $index + 3 }}</span> -->
                        <h3 class="text-foreground font-sans font-600 text-base mb-1">{{ $product['title'] }}</h3>
                        <p class="text-muted-foreground text-xs font-sans font-light">{{ $product['spec'] }}</p>
                    </div>
                </div>
            @endforeach

            <!-- Card 6: CNC Bending - col-span-2 -->
            <div class="reveal-hidden lg:col-span-2 group relative overflow-hidden bg-[#F8F8F6] border border-border cursor-pointer">
                <div class="relative h-56 overflow-hidden">
                    <img src="{{ $homepageProducts[5]['image'] }}" alt="{{ $homepageProducts[5]['alt'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-black/10 to-transparent"></div>
                </div>
                <div class="p-6">
                    <!-- <span class="text-[10px] font-sans font-700 tracking-[0.3em] uppercase text-accent block mb-2">06</span> -->
                    <h3 class="text-foreground font-sans font-600 text-lg mb-2">{{ $homepageProducts[5]['title'] }}</h3>
                    <p class="text-muted-foreground text-sm font-sans font-light">{{ $homepageProducts[5]['spec'] }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
