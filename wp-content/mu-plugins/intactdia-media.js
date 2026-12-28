(() => {
    'use strict';

    function nearViewport(elements, callback) {
        if (!elements.length) return;
        if (!window.IntersectionObserver) {
            callback();
            return;
        }
        const observer = new IntersectionObserver(entries => {
            if (!entries.some(entry => entry.isIntersecting)) return;
            observer.disconnect();
            callback();
        }, { rootMargin: '600px' });
        elements.forEach(element => observer.observe(element));
    }

    nearViewport(document.querySelectorAll('.clutch-widget'), () => {
        const script = document.createElement('script');
        script.src = 'https://widget.clutch.co/static/js/widget.js';
        script.async = true;
        script.onload = () => {
            if (window.CLUTCHCO && typeof window.CLUTCHCO.Init === 'function') {
                window.CLUTCHCO.Init();
            }
        };
        document.head.append(script);
    });

    // Only the two audited sections use background YouTube. The other videos
    // have Elementor's click-to-play overlays and can request the API directly.
    jQuery(window).on('elementor/frontend/init', () => queueMicrotask(() => {
        const section = document.querySelector('.elementor-element-cc4726d, .elementor-element-c3de7d8');
        const youtube = window.elementorFrontend?.utils?.youtube;
        if (!section || !youtube || !window.IntersectionObserver) return;
        const settings = jQuery(section).data('settings');
        if (!settings?.background_video_link || settings.background_background !== 'video') return;
        const original = youtube.onApiReady;
        const pending = [];
        let started = false;
        function activate() {
            if (started) return;
            started = true;
            youtube.onApiReady = original;
            pending.splice(0).forEach(callback => original.call(youtube, callback));
        }
        youtube.onApiReady = callback => pending.push(callback);
        nearViewport([section], activate);
        document.addEventListener('click', event => {
            if (event.target.closest('.elementor-widget-video')) activate();
        }, true);
        document.addEventListener('keydown', event => {
            if (event.target.closest('.elementor-widget-video')) activate();
        }, true);
    }));

    const file = document.querySelector('.custom-file-upload input[type="file"]');
    if (file) {
        const wrapper = file.closest('.custom-file-upload');
        file.addEventListener('change', () => {
            const name = wrapper.querySelector('.file-name');
            const icon = wrapper.querySelector('.icon');
            if (name) name.textContent = file.files[0]?.name || 'Attach PDF';
            if (icon) {
                const image = file.files.length ? 'pdf-icon.webp' : 'attachment-icon-2.webp';
                icon.style.backgroundImage = 'url("/wp-content/uploads/2025/04/' + image + '")';
            }
        });
    }

    // Fix WDT accordion ARIA structure (tablist/tab without valid parent/child roles).
    function fixAccordionAria() {
        document.querySelectorAll('.wdt-accordion-toggle-holder[role="tablist"]').forEach(holder => {
            holder.removeAttribute('role');
        });
        document.querySelectorAll('#wdt-accordion-and-toggle-25d0e77 .wdt-accordion-toggle-title-holder').forEach(trigger => {
            if (trigger.getAttribute('role') === 'tab') {
                trigger.setAttribute('role', 'button');
            }
            if (!trigger.hasAttribute('tabindex')) trigger.setAttribute('tabindex', '0');
        });
        document.querySelectorAll('#wdt-accordion-and-toggle-25d0e77 [role="tabpanel"]').forEach(panel => {
            panel.removeAttribute('role');
        });
    }
    fixAccordionAria();
    const acc = document.getElementById('wdt-accordion-and-toggle-25d0e77');
    if (acc && window.MutationObserver) {
        new MutationObserver(fixAccordionAria).observe(acc, { attributes: true, subtree: true, attributeFilter: ['role'] });
    }

    // Wire accessible button replacements for javascript:void(0) mobile menu close.
    document.addEventListener('click', event => {
        const btn = event.target.closest('button.wdt-close-nav-btn');
        if (!btn) return;
        const menu = btn.closest('.mobile-menu');
        if (menu) menu.classList.remove('nav-is-visible');
        const overlay = document.querySelector('.mobile-nav-container .overlay, .wdt-hamburger-menu-overlay');
        if (overlay) overlay.click();
        document.querySelectorAll('#menuToggle-37ed179 input[type="checkbox"]').forEach(cb => {
            if (cb.checked) {
                cb.checked = false;
                cb.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    });

    // Defer Google reCAPTCHA + CF7 reCAPTCHA until user interacts with a form.
    const recaptchaCfg = window.intactdiaRecaptcha;
    if (recaptchaCfg && recaptchaCfg.apiSrc && recaptchaCfg.cf7Src) {
        let loaded = false;
        const loadRecaptcha = () => {
            if (loaded) return;
            loaded = true;
            const s1 = document.createElement('script');
            s1.src = recaptchaCfg.apiSrc;
            s1.async = true;
            s1.onload = () => {
                const s2 = document.createElement('script');
                s2.src = recaptchaCfg.cf7Src;
                s2.async = true;
                document.head.appendChild(s2);
            };
            document.head.appendChild(s1);
        };
        ['focusin', 'pointerdown', 'touchstart'].forEach(evt => {
            document.addEventListener(evt, e => {
                if (e.target.closest('.wpcf7')) loadRecaptcha();
            }, { passive: true, capture: true });
        });
    }
})();
