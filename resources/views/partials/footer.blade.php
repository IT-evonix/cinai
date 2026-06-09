<footer class="bg-[#1A1A1D] border-t border-white/10 pt-16 pb-8">
    <div class="max-w-[1400px] mx-auto px-6">
        <!-- Main Footer Row -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 mb-12">
            <!-- Left: Brand + Mission/Vision -->
            <div class="lg:col-span-5">
                <a href="{{ url('/homepage') }}">
                    <img src="{{ asset('assets/images/app_logo_white.png') }}" alt="Logo" style="width: 150px;">
                </a>
                <div class="space-y-4 mt-6">
                    <div>
                        <p class="text-white/60 text-sm font-sans font-light leading-relaxed">
                            To design, manufacture, and supply high-quality automotive components through cutting-edge
                            technology, skilled craftsmanship, and customer-focused solutions.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right: Links + Contact -->
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-8">
                <div>
                    <p class="text-[10px] font-700 tracking-[0.3em] uppercase text-white/40 mb-5">Navigation</p>
                    <nav class="flex flex-col gap-3">
                        @php
                        $footerLinks = [
                        ['label' => 'Home', 'href' => '/homepage'],
                        ['label' => 'Products', 'href' => '/products'],
                        ['label' => 'Contact', 'href' => '/contact'],
                        ];
                        @endphp
                        @foreach($footerLinks as $link)
                        <a href="{{ url($link['href']) }}"
                            class="text-white/60 text-sm font-sans hover:text-accent transition-colors duration-200">
                            {{ $link['label'] }}
                        </a>
                        @endforeach
                    </nav>
                </div>

                <div>
                    <p class="text-[10px] font-700 tracking-[0.3em] uppercase text-white/40 mb-5">Products</p>
                    <nav class="flex flex-col gap-3">
                        @foreach(['SS Pipes & Tubes', 'Solid Hangers', 'Hollow Hangers', 'Body & Chassis', 'CNC
                        Bending'] as $p)
                        <a href="{{ url('/products') }}"
                            class="text-white/60 text-sm font-sans hover:text-accent transition-colors duration-200">
                            {{ $p }}
                        </a>
                        @endforeach
                    </nav>
                </div>

                <div>
                    <p class="text-[10px] font-700 tracking-[0.3em] uppercase text-white/40 mb-5">Contact</p>
                    <div class="flex flex-col gap-3">
                        <a href="mailto:info@cinaiautotech.com"
                            class="text-white/60 text-sm font-sans hover:text-accent transition-colors duration-200 break-all">
                            info@cinaiautotech.com
                        </a>
                        <a href="tel:+917770006878"
                            class="text-white/60 text-sm font-sans hover:text-accent transition-colors duration-200">
                            +91 777-000-6878
                        </a>
                        <a href="https://www.cinaiautotech.com" target="_blank" rel="noopener noreferrer"
                            class="text-white/60 text-sm font-sans hover:text-accent transition-colors duration-200">
                            www.cinaiautotech.com
                        </a>
                    </div>
                    <div class="social_media_icon_box">
                        <a href="https://www.linkedin.com/company/cinai-autotech-private-limited/" class="social_media_icon_listing" target="_blank">
                            <svg height="22" viewBox="0 0 176 176" width="22">
                                <g id="Layer_2" data-name="Layer 2">
                                    <g id="linkedin">
                                        <rect id="background" fill="#ffffff99" height="176" rx="24" width="176" />
                                        <g id="icon" fill="#fff">
                                            <path d="m63.4 48a15 15 0 1 1 -15-15 15 15 0 0 1 15 15z" />
                                            <path
                                                d="m60 73v66.27a3.71 3.71 0 0 1 -3.71 3.73h-15.81a3.71 3.71 0 0 1 -3.72-3.72v-66.28a3.72 3.72 0 0 1 3.72-3.72h15.81a3.72 3.72 0 0 1 3.71 3.72z" />
                                            <path
                                                d="m142.64 107.5v32.08a3.41 3.41 0 0 1 -3.42 3.42h-17a3.41 3.41 0 0 1 -3.42-3.42v-31.09c0-4.64 1.36-20.32-12.13-20.32-10.45 0-12.58 10.73-13 15.55v35.86a3.42 3.42 0 0 1 -3.37 3.42h-16.42a3.41 3.41 0 0 1 -3.41-3.42v-66.87a3.41 3.41 0 0 1 3.41-3.42h16.42a3.42 3.42 0 0 1 3.42 3.42v5.78c3.88-5.82 9.63-10.31 21.9-10.31 27.18 0 27.02 25.38 27.02 39.32z" />
                                        </g>
                                    </g>
                                </g>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="border-t border-white/10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-white/30 text-[11px] font-sans tracking-[0.2em] uppercase">
                © 2026 Cinai Autotech Pvt. Ltd. All rights reserved.
            </p>
            <div class="flex items-center gap-6">
                <a href="{{ url('/contact') }}"
                    class="text-white/30 text-[11px] font-sans tracking-[0.15em] uppercase hover:text-white/60 transition-colors">
                    Privacy Policy
                </a>
                <a href="{{ url('/contact') }}"
                    class="text-white/30 text-[11px] font-sans tracking-[0.15em] uppercase hover:text-white/60 transition-colors">
                    Terms
                </a>
            </div>
        </div>
    </div>
</footer>
<!-- Number animation script stats -->
<script>
const counters = document.querySelectorAll('.counter');

const startCounter = (counter) => {
    const target = +counter.dataset.target;
    let count = 0;

    const update = () => {
        const increment = target / 100;

        if (count < target) {
            count += increment;
            counter.innerText = Math.floor(count);
            requestAnimationFrame(update);
        } else {
            counter.innerText = target;
        }
    };

    update();
};

const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            startCounter(entry.target);
            observer.unobserve(entry.target);
        }
    });
}, {
    threshold: 0.5
});

counters.forEach(counter => observer.observe(counter));
</script>