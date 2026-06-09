<section class="bg-white py-20 lg:py-28" id="products-grid">
    <div class="max-w-[1400px] mx-auto px-6">
        <div class="space-y-0 divide-y divide-border">
            @php
                $allProducts = [
                    [
                        'id' => '01',
                        'title' => 'Stainless Steel Pipes & Tubes',
                        'spec' => '8 mm to 55 mm OD, as per customer specification',
                        'description' => 'Precision-engineered stainless steel pipes and tubes manufactured to exact OEM specifications. Available in a wide OD range from 8 mm to 55 mm, with custom lengths and grades.',
                        'features' => ['OD Range: 8 mm – 55 mm', 'Custom specification available', 'SS 304 / SS 316 grades', 'CNC-precision cut & formed'],
                        'image' => 'https://images.unsplash.com/photo-1513828418004-7aa1c7e5c824',
                        'alt' => 'Stainless steel pipes'
                    ],
                    [
                        'id' => '02',
                        'title' => 'Stainless Steel Solid Hangers',
                        'spec' => 'Custom engineered to OEM specifications',
                        'description' => 'Solid stainless steel hangers designed for automotive exhaust and chassis mounting. Built for vibration resistance and long service life.',
                        'features' => ['OEM-grade SS material', 'Vibration resistant design', 'Custom bend & form', 'High-load rated'],
                        'image' => 'https://img.rocket.new/generatedImages/rocket_gen_img_12eeb6c6d-1772055149420.png',
                        'alt' => 'Stainless steel solid components'
                    ],
                    [
                        'id' => '03',
                        'title' => 'Stainless Steel Hollow Hangers',
                        'spec' => 'Chassis-mounted, high-strength hollow design',
                        'description' => 'Chassis-mounted SS hollow hangers providing superior strength-to-weight ratio. Precision CNC-formed for consistent dimensional accuracy.',
                        'features' => ['Hollow-section design', 'Chassis-mount ready', 'CNC-formed accuracy', 'Weight-optimized'],
                        'image' => 'https://img.rocket.new/generatedImages/rocket_gen_img_10b3f5e39-1769344548122.png',
                        'alt' => 'Hollow stainless steel tube components'
                    ],
                    [
                        'id' => '04',
                        'title' => 'Mild Steel Solid Hangers',
                        'spec' => 'High-durability, precision formed mild steel',
                        'description' => 'Cost-effective mild steel solid hangers offering excellent durability for non-corrosive automotive applications. Precision formed to meet strict dimensional tolerances.',
                        'features' => ['MS Grade material', 'Cost-effective solution', 'Precision-formed', 'Surface treatment ready'],
                        'image' => 'https://img.rocket.new/generatedImages/rocket_gen_img_1e33daf8a-1772218830539.png',
                        'alt' => 'Mild steel industrial components'
                    ],
                    [
                        'id' => '05',
                        'title' => 'Body & Chassis Hangers',
                        'spec' => 'Structural integrity for automotive body & chassis',
                        'description' => 'Structurally engineered body and chassis hangers designed for the demanding requirements of automotive assembly. Manufactured to OEM fit and finish standards.',
                        'features' => ['Body & chassis rated', 'OEM dimensional fit', 'High-strength design', 'Multi-vehicle compatible'],
                        'image' => 'https://images.unsplash.com/photo-1677664540213-b46bae078aff',
                        'alt' => 'Automotive chassis components'
                    ],
                    [
                        'id' => '06',
                        'title' => 'Advanced CNC Bending & Forming',
                        'spec' => 'Seat Frames, Tubular Parts & Custom Solutions',
                        'description' => 'Full-service CNC bending and forming solutions for complex automotive tubular components including seat frames, roll cages, and custom tubular assemblies.',
                        'features' => ['Multi-axis CNC bending', 'Seat frame production', 'Custom tubular parts', 'Prototype to production'],
                        'image' => 'https://img.rocket.new/generatedImages/rocket_gen_img_1cd63c188-1772895408017.png',
                        'alt' => 'CNC bending machine'
                    ],
                ];
            @endphp

            @foreach($allProducts as $index => $product)
                <div class="reveal-hidden py-12 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center group">
                    <!-- Image -->
                    <div class="lg:col-span-4 {{ $index % 2 !== 0 ? 'lg:order-2' : '' }}">
                        <div class="relative overflow-hidden aspect-[4/3] bg-black">
                            <img src="{{ $product['image'] }}" alt="{{ $product['alt'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 opacity-90 group-hover:opacity-100">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                            <!-- Product number -->
                            <div class="absolute top-4 left-4 bg-accent px-3 py-1">
                                <span class="text-[10px] font-sans font-700 tracking-[0.3em] uppercase text-black">{{ $product['id'] }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="lg:col-span-8 {{ $index % 2 !== 0 ? 'lg:order-1 lg:pr-8' : 'lg:pl-8' }}">
                        <span class="text-[10px] font-sans font-700 tracking-[0.4em] uppercase text-muted-foreground mb-3 block">
                            Product {{ $product['id'] }}
                        </span>
                        <h2 class="font-display text-[clamp(1.6rem,3vw,2.8rem)] font-light tracking-tight leading-tight text-foreground mb-4">
                            {{ $product['title'] }}
                        </h2>
                        <p class="text-accent text-sm font-sans font-600 mb-4 tracking-wide">{{ $product['spec'] }}</p>
                        <p class="text-muted-foreground text-base font-sans font-light leading-relaxed mb-6">
                            {{ $product['description'] }}
                        </p>

                        <!-- Feature Tags -->
                        <div class="flex flex-wrap gap-2 mb-6">
                            @foreach($product['features'] as $feat)
                                <span class="text-[11px] font-sans font-600 tracking-wide px-3 py-1.5 border border-border text-muted-foreground hover:border-accent/50 hover:text-foreground transition-colors duration-200">
                                    {{ $feat }}
                                </span>
                            @endforeach
                        </div>

                        <a href="{{ url('/contact') }}" class="btn-gold self-start">
                            Request Specification
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M3 8H13M9 4L13 8L9 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
