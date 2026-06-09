<section class="bg-white py-16 lg:py-16" x-data="{ submitted: false, loading: false }">
    <div class="max-w-[1400px] mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            <!-- Left: Form -->
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-3 text-[11px] font-sans font-700 tracking-[0.4em] uppercase text-muted-foreground mb-6">
                    <span class="w-6 h-[2px] bg-accent inline-block"></span>
                    Send Enquiry
                </span>
                <h2 class="font-display text-[clamp(1.8rem,3vw,2.8rem)] font-light tracking-tight leading-tight text-foreground mb-10">
                    Tell us about your
                    <br />
                    <span class="italic">requirements.</span>
                </h2>

                <div x-show="submitted" style="display: none;" class="border border-accent/40 bg-accent/5 p-10 text-center">
                    <div class="w-14 h-14 border-2 border-accent flex items-center justify-center mx-auto mb-6">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M5 13L9 17L19 7" stroke="#FAC624" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h3 class="font-display text-2xl font-light text-foreground mb-3">Enquiry Received</h3>
                    <p class="text-muted-foreground font-sans text-sm font-light leading-relaxed">
                        Thank you for reaching out. Our team will respond within 24 hours at <strong>info@cinaiautotech.com</strong>.
                    </p>
                </div>

                <form x-show="!submitted" @submit.prevent="loading = true; setTimeout(() => { loading = false; submitted = true }, 1500)" class="space-y-5">
                    @php
                        $inputClass = 'w-full bg-transparent border border-border text-foreground font-sans text-sm placeholder-muted-foreground px-4 py-3.5 focus:outline-none focus:border-accent transition-colors duration-200';
                    @endphp

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="text-[10px] font-sans font-700 tracking-[0.3em] uppercase text-muted-foreground block mb-2">
                                Full Name *
                            </label>
                            <input type="text" name="name" required placeholder="Rajiv Sharma" class="{{ $inputClass }}">
                        </div>
                        <div>
                            <label class="text-[10px] font-sans font-700 tracking-[0.3em] uppercase text-muted-foreground block mb-2">
                                Company Name *
                            </label>
                            <input type="text" name="company" required placeholder="Tata Motors Ltd." class="{{ $inputClass }}">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="text-[10px] font-sans font-700 tracking-[0.3em] uppercase text-muted-foreground block mb-2">
                                Email Address *
                            </label>
                            <input type="email" name="email" required placeholder="rajiv@company.com" class="{{ $inputClass }}">
                        </div>
                        <div>
                            <label class="text-[10px] font-sans font-700 tracking-[0.3em] uppercase text-muted-foreground block mb-2">
                                Phone Number
                            </label>
                            <input type="tel" name="phone" placeholder="+91 98765 43210" class="{{ $inputClass }}">
                        </div>
                    </div>

                    <div>
                        <label class="text-[10px] font-sans font-700 tracking-[0.3em] uppercase text-muted-foreground block mb-2">
                            Product Interest
                        </label>
                        <select name="product" class="{{ $inputClass }} cursor-pointer">
                            <option value="" disabled selected>Select a product category</option>
                            @foreach(['Stainless Steel Pipes & Tubes', 'Stainless Steel Solid Hangers', 'Stainless Steel Hollow Hangers', 'Mild Steel Solid Hangers', 'Body & Chassis Hangers', 'CNC Bending & Forming Solutions', 'Custom / Other'] as $opt)
                                <option value="{{ $opt }}">{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="text-[10px] font-sans font-700 tracking-[0.3em] uppercase text-muted-foreground block mb-2">
                            Message / Requirements *
                        </label>
                        <textarea name="message" required rows="5" placeholder="Please describe your requirements, quantities, specifications, or any questions..." class="{{ $inputClass }} resize-none"></textarea>
                    </div>

                    <button type="submit" :disabled="loading" class="btn-gold w-full sm:w-auto justify-center disabled:opacity-60 disabled:cursor-not-allowed">
                        <template x-if="loading">
                            <span class="flex items-center gap-2">
                                <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                Sending...
                            </span>
                        </template>
                        <template x-if="!loading">
                            <span class="flex items-center gap-2">
                                Send Enquiry
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M3 8H13M9 4L13 8L9 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </template>
                    </button>
                </form>
            </div>

            <!-- Right: Quick Info -->
            <div class="lg:col-span-5">
                <div class="bg-[#1A1A1A] p-8 lg:p-10 h-full flex flex-col justify-between gap-10">
                    <div>
                        <span class="inline-flex items-center gap-3 text-[11px] font-sans font-700 tracking-[0.4em] uppercase text-accent mb-8">
                            <span class="w-6 h-[2px] bg-accent inline-block"></span>
                            Direct Contact
                        </span>

                        <div class="space-y-8">
                            <div>
                                <p class="text-[10px] font-sans font-700 tracking-[0.3em] uppercase text-white/30 mb-2">Email</p>
                                <a href="mailto:info@cinaiautotech.com" class="text-white font-sans text-base hover:text-accent transition-colors duration-200 break-all">
                                    info@cinaiautotech.com
                                </a>
                            </div>
                            <div>
                                <p class="text-[10px] font-sans font-700 tracking-[0.3em] uppercase text-white/30 mb-2">Phone</p>
                                <a href="tel:+917770006878" class="text-white font-sans text-base hover:text-accent transition-colors duration-200">
                                    +91 777-000-6878
                                </a>
                            </div>
                            <div>
                                <p class="text-[10px] font-sans font-700 tracking-[0.3em] uppercase text-white/30 mb-2">Address</p>
                                <span class="text-white font-sans text-base hover:text-accent transition-colors duration-200">Gat No. 1263/05, Choudhari Industrial Park, Markal Road, Khed, Alandi, Solu, Maharashtra – 412105</span>
                            </div>
                        </div>
                    </div>

                    <!-- Response time -->
                    <div class="">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d30239.687690099458!2d73.91776147473331!3d18.66574773594571!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2c5226588dd6d%3A0x41a1d531584c57df!2sCinai%20Autotech%20Private%20Limited!5e0!3m2!1sen!2sin!4v1779775185808!5m2!1sen!2sin" width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>    
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
