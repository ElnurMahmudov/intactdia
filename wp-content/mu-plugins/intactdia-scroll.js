jQuery(window).on('elementor/frontend/init', () => {
    const media = gsap.matchMedia();
    elementorFrontend.hooks.addAction('frontend/element_ready/wdt-horizontal-scroll.default', scope => {
        const holder = scope.find('.wdt-horizontal-scroll-holder')[0];
        if (!holder) return;
        const panels = holder.querySelectorAll('.wdt-panel-' + holder.dataset.id);
        if (panels.length < 2) return;
        media.add('(min-width: 1281px)', () => {
            gsap.to(panels, {
                xPercent: -100 * (panels.length - 1),
                ease: 'none',
                scrollTrigger: {
                    trigger: holder,
                    pin: true,
                    scrub: 1.5,
                    start: 'top top',
                    end: () => '+=' + holder.offsetWidth
                }
            });
        });
    });
});
