// Global animations and interactions
document.addEventListener('DOMContentLoaded', () => {
    console.log('Cinai Autotech Laravel Module Initialized');
    
    // Global Header Scroll Logic (redundant with Alpine.js but good for other JS hooks)
    const header = document.querySelector('header');
    if (header) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('header-scrolled');
            } else {
                header.classList.remove('header-scrolled');
            }
        });
    }

    // Initialize GSAP if needed for complex animations
    if (window.gsap && window.ScrollTrigger) {
        gsap.registerPlugin(ScrollTrigger);
        
        // Example: Subtle float animation for images
        gsap.to('.animate-float', {
            y: -15,
            duration: 2,
            repeat: -1,
            yoyo: true,
            ease: "power1.inOut"
        });
    }
});
