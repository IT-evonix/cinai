<section class="py-16 lg:py-16">
    <div class="max-w-[1400px] mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-16 items-end">
            <div class="lg:col-span-7">
                <span class="font-display inline-flex items-center gap-3 text-[clamp(1.7rem,2.8vw,2.8rem)] tracking-[2px] uppercase text-foreground mb-4 leading-none">
                    <span class="w-6 h-[4px] bg-accent inline-block"></span>
                    Our Products
                </span>
                <h2 class="text-[clamp(1.35rem,2.5vw,1.9rem)] font-light tracking-[2px] leading-[1.2] text-foreground">
                    Precision Components
                    <span class="italic text-accent">Built to Perform.</span>
                </h2>
            </div>
            <div class="lg:col-span-5 flex flex-col justify-end gap-4">
                <p class="text-muted-foreground text-base font-sans font-light leading-relaxed">
                    High-precision automotive components designed for durability and performance.
                </p>
            </div>
        </div>
        <div x-data="{ active: 'home' }" class="my_tabbing_mainbox">
            <div class="my_tabbing_head_box">
                <button @click="active = 'home'" :class="active === 'home' ? 'active_tab' : 'inactive_tab'"
                    class="my_tab">
                    Seat Frames
                </button>
                <button @click="active = 'notifications'"
                    :class="active === 'notifications' ? 'active_tab' : 'inactive_tab'" class="my_tab">
                    Delta Pressure Pipes
                </button>
                <button @click="active = 'profile'" :class="active === 'profile' ? 'active_tab' : 'inactive_tab'"
                    class="my_tab">
                    Stainless Steel Pipes and Tubes
                </button>
                <button @click="active = 'settings'" :class="active === 'settings' ? 'active_tab' : 'inactive_tab'"
                    class="my_tab">
                    Stainless Steel And Mild Steel Hollow Hangers
                </button>
                <button @click="active = 'fifth'" :class="active === 'fifth' ? 'active_tab' : 'inactive_tab'"
                    class="my_tab">
                    Mild Steel Rod Hangers
                </button>
            </div>

            <!-- contnt  -->
            <div class="my_tab_content_mainbox">
                <div x-show="active === 'home'">
                    <div class="my_tab_content_listing">
                        <div class="my_tab_content_left">
                            <img src="{{ asset('assets/images/about/SS-Seat-Frames.webp') }}" alt="Group Lineage image"
                                class="object-cover w-full h-full">
                        </div>
                        <div class="my_tab_content_right">
                            <h2
                                class="font-display text-[clamp(1.35rem,2.5vw,1.9rem)] font-light tracking-tight leading-tight text-foreground mb-4">
                                SS Pipes & Tubes
                            </h2>
                            <p class="mb-6 leading-relaxed text-muted-foreground text-base font-sans font-light">
                                We design and build rugged automotive seat frames that balance passenger
                                comfort with structural safety. Using advanced multi-axis CNC bending and
                                precise wire forming, these frames are custom-shaped to fit your exact cabin
                                layout and handle daily stress with absolute structural integrity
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
                    <div class="my_tab_specification_box">
                        <div class="my_tab_specification_heading">
                            <!-- <div class="my_tab_specification_heading_icon">
                                <img src="{{ asset('assets/images/about/automation.svg') }}" alt="Group Lineage image"
                                    class="object-cover w-full h-full">
                            </div> -->
                            <div class="new_capability_listing_heading">
                                Features
                            </div>
                        </div>
                        <div class="my_tab_specification_listing_mainbox">
                            <div class="my_tab_specification_listing">
                                <div class="my_tab_specification_listing_heading">
                                    Structural Stress Tolerance
                                </div>
                                <div class="my_tab_specification_listing_para leading-relaxed text-muted-foreground font-sans font-light">
                                    Built to endure years of constant vibration and mechanical stress
                                </div>
                            </div>
                            <div class="my_tab_specification_listing">
                                <div class="my_tab_specification_listing_heading">
                                    Space-Optimized Seating Profile
                                </div>
                                <div class="my_tab_specification_listing_para leading-relaxed text-muted-foreground font-sans font-light">
                                    Custom configurations engineered around specific automotive seating layouts
                                </div>
                            </div>
                            <div class="my_tab_specification_listing">
                                <div class="my_tab_specification_listing_heading">
                                    Precise Geometry
                                </div>
                                <div class="my_tab_specification_listing_para leading-relaxed text-muted-foreground font-sans font-light">
                                    Multi-axis CNC bending ensures perfect consistency across heavy production volumes
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div x-show="active === 'notifications'">
                    <div class="my_tab_content_listing">
                        <div class="my_tab_content_left">
                            <img src="{{ asset('assets/images/about/Delta-Pressure-Pipes.webp') }}" alt="Group Lineage image"
                                class="object-cover w-full h-full">
                        </div>
                        <div class="my_tab_content_right">
                            <h2
                                class="font-display text-[clamp(1.35rem,2.5vw,1.9rem)] font-light tracking-tight leading-tight text-foreground mb-4">
                                Delta Pressure Pipes
                            </h2>
                            <p class="leading-relaxed text-muted-foreground text-base font-sans font-light mb-6">
                                Engineered for critical fluid and gas routing, our Delta Pressure Pipes are built to
                                handle intense pressure spikes without failing. We combine automated head
                                forming with high-accuracy CNC bending to deliver durable,leak-proof lines
                                engineered for maximum durability under intense engine-bay temperatures and
                                vibrations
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
                    <div class="my_tab_specification_box">
                        <div class="my_tab_specification_heading">
                            <!-- <div class="my_tab_specification_heading_icon">
                                <img src="{{ asset('assets/images/about/automation.svg') }}" alt="Group Lineage image"
                                    class="object-cover w-full h-full">
                            </div> -->
                            <div class="new_capability_listing_heading">
                                Features
                            </div>
                        </div>
                        <div class="my_tab_specification_listing_mainbox">
                            <div class="my_tab_specification_listing">
                                <div class="my_tab_specification_listing_heading">
                                    High-Stress Reliability
                                </div>
                                <div class="my_tab_specification_listing_para leading-relaxed text-muted-foreground font-sans font-light">
                                    Specifically engineered to withstand severe, repetitive
                                    pressure fluctuations
                                </div>
                            </div>
                            <div class="my_tab_specification_listing">
                                <div class="my_tab_specification_listing_heading">
                                    Automated Head Forming
                                </div>
                                <div class="my_tab_specification_listing_para leading-relaxed text-muted-foreground font-sans font-light">
                                    Ensures flawless connection points and a secure,
                                    tight seal
                                </div>
                            </div>
                            <div class="my_tab_specification_listing">
                                <div class="my_tab_specification_listing_heading">
                                    Seamless Assembly Integration
                                </div>
                                <div class="my_tab_specification_listing_para leading-relaxed text-muted-foreground font-sans font-light">
                                    Bent to precise tolerances for quick, drop-in
                                    installation on your assembly line
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div x-show="active === 'profile'">
                    <div class="my_tab_content_listing">
                        <div class="my_tab_content_left">
                            <img src="{{ asset('assets/images/about/Stainless-Steel-Pipes.webp') }}" alt="Group Lineage image"
                                class="object-cover w-full h-full">
                        </div>
                        <div class="my_tab_content_right">
                            <h2
                                class="font-display text-[clamp(1.35rem,2.5vw,1.9rem)] font-light tracking-tight leading-tight text-foreground mb-4">
                                Stainless Steel Pipes and Tubes
                            </h2>
                            <p class="leading-relaxed text-muted-foreground text-base font-sans font-light mb-6">
                                Our precision tube production line delivers premium-grade stainless steel pipes
                                and tubes from 8 mm to 55 mm OD, cut and finished to your exact blueprints.
                                With online automated bead removing and bright annealing, we ensure an
                                immaculate, defect-free surface finish across both internal and external walls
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
                    <div class="my_tab_specification_box">
                        <div class="my_tab_specification_heading">
                            <!-- <div class="my_tab_specification_heading_icon">
                                <img src="{{ asset('assets/images/about/automation.svg') }}" alt="Group Lineage image"
                                    class="object-cover w-full h-full">
                            </div> -->
                            <div class="new_capability_listing_heading">
                                Features
                            </div>
                        </div>
                        <div class="my_tab_specification_listing_mainbox">
                            <div class="my_tab_specification_listing">
                                <div class="my_tab_specification_listing_heading">
                                    Precise Manufacturing Tolerances
                                </div>
                                <div class="my_tab_specification_listing_para leading-relaxed text-muted-foreground font-sans font-light">
                                    Exceptional dimensional accuracy locked
                                    in at ±0.3mm
                                </div>
                            </div>
                            <div class="my_tab_specification_listing">
                                <div class="my_tab_specification_listing_heading">
                                    Advanced Quality Testing
                                </div>
                                <div class="my_tab_specification_listing_para leading-relaxed text-muted-foreground font-sans font-light">
                                    Features online Eddy Current defect testing and
                                    infrared welding tracking
                                </div>
                            </div>
                            <div class="my_tab_specification_listing">
                                <div class="my_tab_specification_listing_heading">
                                    100% Traceability
                                </div>
                                <div class="my_tab_specification_listing_para leading-relaxed text-muted-foreground font-sans font-light">
                                    Monitored quality controls right from the raw steel coil to the
                                    finished product
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div x-show="active === 'settings'">
                    <div class="my_tab_content_listing">
                        <div class="my_tab_content_left">
                            <img src="{{ asset('assets/images/about/Stainless-steel-hollo-hanger.webp') }}" alt="Group Lineage image"
                                class="object-cover w-full h-full">
                        </div>
                        <div class="my_tab_content_right">
                            <h2
                                class="font-display text-[clamp(1.35rem,2.5vw,1.9rem)] font-light tracking-tight leading-tight text-foreground mb-4">
                                Stainless Steel And Mild Steel Hollow Hangers
                            </h2>
                            <p class="leading-relaxed text-muted-foreground text-base font-sans font-light mb-6">
                                Engineered heavy-duty chassis or body-mounted support without adding excess
                                weight to the vehicle, our tubular hollow hangers are the ideal solution. Available
                                in sizes from 6 mm to 14 mm, they are shaped using electric servo CNC bending
                                to snake around complex chassis designs perfectly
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
                    <div class="my_tab_specification_box">
                        <div class="my_tab_specification_heading">
                            <!-- <div class="my_tab_specification_heading_icon">
                                <img src="{{ asset('assets/images/about/automation.svg') }}" alt="Group Lineage image"
                                    class="object-cover w-full h-full">
                            </div> -->
                            <div class="new_capability_listing_heading">
                                Features
                            </div>
                        </div>
                        <div class="my_tab_specification_listing_mainbox">
                            <div class="my_tab_specification_listing">
                                <div class="my_tab_specification_listing_heading">
                                    Optimized Weight-to-Strength Ratio
                                </div>
                                <div class="my_tab_specification_listing_para leading-relaxed text-muted-foreground font-sans font-light">
                                    Delivers maximum structural support with
                                    minimal added mass
                                </div>
                            </div>
                            <div class="my_tab_specification_listing">
                                <div class="my_tab_specification_listing_heading">
                                    Complex Profiles
                                </div>
                                <div class="my_tab_specification_listing_para leading-relaxed text-muted-foreground font-sans font-light">
                                    Electric servo bending allows for tight, intricate shapes to
                                    match tight vehicle spacing
                                </div>
                            </div>
                            <div class="my_tab_specification_listing">
                                <div class="my_tab_specification_listing_heading">
                                    Corrosion Resistance
                                </div>
                                <div class="my_tab_specification_listing_para leading-relaxed text-muted-foreground font-sans font-light">
                                    High durability against weather, road salt, and heat,
                                    making them perfect for exhaust mounting
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div x-show="active === 'fifth'">
                    <div class="my_tab_content_listing">
                        <div class="my_tab_content_left">
                            <img src="{{ asset('assets/images/about/Mild-Steel-Rod-Hangers.webp') }}" alt="Group Lineage image"
                                class="object-cover w-full h-full">
                        </div>
                        <div class="my_tab_content_right">
                            <h2
                                class="font-display text-[clamp(1.35rem,2.5vw,1.9rem)] font-light tracking-tight leading-tight text-foreground mb-4">
                                Mild Steel(MS) Rod Hangers
                            </h2>
                            <p class="leading-relaxed text-muted-foreground text-base font-sans font-light mb-6">
                                For heavy-duty anchoring and structural routing, we manufacture solid rod
                                hangers out of robust 6 mm to 14 mm Mild Steel. Formed on fully automated
                                machinery, these solid hangers provide high impact resistance and dependable
                                routing for exhaust and suspension components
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
                    <div class="my_tab_specification_box">
                        <div class="my_tab_specification_heading">
                            <!-- <div class="my_tab_specification_heading_icon">
                                <img src="{{ asset('assets/images/about/automation.svg') }}" alt="Group Lineage image"
                                    class="object-cover w-full h-full">
                            </div> -->
                            <div class="new_capability_listing_heading">
                                Features
                            </div>
                        </div>
                        <div class="my_tab_specification_listing_mainbox">
                            <div class="my_tab_specification_listing">
                                <div class="my_tab_specification_listing_heading">
                                    Heavy-Duty Impact Resistance
                                </div>
                                <div class="my_tab_specification_listing_para leading-relaxed text-muted-foreground font-sans font-light">
                                    Solid rod construction built to take a beating in
                                    demanding commercial or passenger vehicles
                                </div>
                            </div>
                            <div class="my_tab_specification_listing">
                                <div class="my_tab_specification_listing_heading">
                                    High-Volume Uniformity
                                </div>
                                <div class="my_tab_specification_listing_para leading-relaxed text-muted-foreground font-sans font-light">
                                    Automated multi-angle forming ensures every single
                                    hanger matches your exact specs
                                </div>
                            </div>
                            <div class="my_tab_specification_listing">
                                <div class="my_tab_specification_listing_heading">
                                    Excellent Weldability
                                </div>
                                <div class="my_tab_specification_listing_para leading-relaxed text-muted-foreground font-sans font-light">
                                    Clean finishes that make integration into chassis frames
                                    simple and secure
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</section>