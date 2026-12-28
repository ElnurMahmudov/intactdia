jQuery(window).on('elementor/frontend/init', () => {
    // Load ScrollTrigger once, including when a stacked layout becomes wide.
    const wide = matchMedia('(min-width: 1281px)');
    const media = gsap.matchMedia();
    let loading;
    function loadTrigger() {
        if (window.ScrollTrigger) return Promise.resolve();
        if (!loading) {
            loading = new Promise((resolve, reject) => {
                const script = document.createElement('script');
                script.src = window.intactdiaTriggerSrc;
                script.onload = resolve;
                script.onerror = reject;
                document.head.append(script);
            });
        }
        return loading;
    }
    elementorFrontend.hooks.addAction('frontend/element_ready/wdt-horizontal-scroll.default', scope => {
        const holder = scope.find('.wdt-horizontal-scroll-holder')[0];
        if (!holder) return;
        const panels = holder.querySelectorAll('.wdt-panel-' + holder.dataset.id);
        if (panels.length < 2) return;
        function initialize() {
            if (!wide.matches) return;
            wide.removeEventListener('change', initialize);
            loadTrigger().then(() => {
                media.add(wide.media, () => {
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
            }).catch(() => { loading = null; });
        }
        if (wide.matches) initialize();
        else wide.addEventListener('change', initialize);
    });
});
