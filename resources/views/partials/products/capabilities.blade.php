<section class="bg-[#F8F8F6] py-20 lg:py-28" id="capabilities">
    <div class="max-w-[1400px] mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-end mb-14">
            <div class="lg:col-span-6 reveal-hidden">
                <span class="inline-flex items-center gap-3 text-[11px] font-sans font-700 tracking-[0.4em] uppercase text-muted-foreground mb-6">
                    <span class="w-6 h-[2px] bg-accent inline-block"></span>
                    Manufacturing Capabilities
                </span>
                <h2 class="font-display text-[clamp(2rem,3.5vw,3.2rem)] font-light tracking-tight leading-tight text-foreground">
                    Built With the
                    <br />
                    <span class="italic text-accent">Right Technology.</span>
                </h2>
            </div>
            <div class="lg:col-span-6 reveal-hidden">
                <p class="text-muted-foreground text-base font-sans font-light leading-relaxed">
                    Our in-house facility is equipped with advanced CNC machinery and a dedicated testing lab, ensuring every component meets stringent quality requirements.
                </p>
            </div>
        </div>

        @php
            $capabilities = [
                ['label' => 'CNC Tube Bending', 'icon' => 'cog', 'detail' => 'Multi-axis precision'],
                ['label' => 'CNC Forming', 'icon' => 'wrench', 'detail' => 'Complex geometry'],
                ['label' => 'In-house Testing Lab', 'icon' => 'beaker', 'detail' => 'QC validated'],
                ['label' => 'Custom Prototyping', 'icon' => 'cube', 'detail' => 'Rapid turnaround'],
                ['label' => 'OEM Tooling', 'icon' => 'office', 'detail' => 'Dedicated dies'],
                ['label' => 'Global Export Packaging', 'icon' => 'globe', 'detail' => 'Export-ready'],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-0 border border-border">
            @foreach($capabilities as $cap)
                <div class="reveal-hidden p-8 bg-white border-b border-r border-border hover:bg-accent/[0.03] hover:border-accent/30 transition-all duration-300 group">
                    <div class="w-10 h-10 border border-border flex items-center justify-center mb-5 group-hover:border-accent/40 transition-colors duration-300 text-accent">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            @if($cap['icon'] == 'cog')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            @elseif($cap['icon'] == 'wrench')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            @elseif($cap['icon'] == 'beaker')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                            @elseif($cap['icon'] == 'cube')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            @elseif($cap['icon'] == 'office')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            @elseif($cap['icon'] == 'globe')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9h18" />
                            @endif
                        </svg>
                    </div>
                    <h3 class="text-foreground font-sans font-600 text-sm mb-1">{{ $cap['label'] }}</h3>
                    <p class="text-muted-foreground text-xs font-sans font-light tracking-wide">{{ $cap['detail'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
