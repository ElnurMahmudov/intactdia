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

    document.querySelectorAll('.elementor-widget-google_maps iframe[data-intactdia-src]').forEach(frame => {
        nearViewport([frame], () => {
            frame.src = frame.dataset.intactdiaSrc;
            delete frame.dataset.intactdiaSrc;
        });
    });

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

    // Elementor has already read the breakpoint from its CSS pseudo-element.
    // Reuse it during initial widget setup to avoid repeated forced layouts.
    jQuery(window).one('elementor/frontend/init', () => {
        const frontend = window.elementorFrontend;
        const mode = document.body.dataset.elementorDeviceMode;
        if (mode && frontend?.getCurrentDeviceMode) {
            const readMode = frontend.getCurrentDeviceMode;
            frontend.getCurrentDeviceMode = () => mode;
            window.addEventListener('resize', () => {
                frontend.getCurrentDeviceMode = readMode;
                // jQuery may have dispatched Elementor's resize listener first.
                frontend.setDeviceModeData?.();
            }, {once: true, capture: true});
        }
        if (window.intactdiaParallaxSrc) {
            const effects = document.querySelectorAll('.elementor-element[data-settings*=\'"wdt_animation_effect":"scroll"\']');
            nearViewport(effects, () => {
                const script = document.createElement('script');
                script.src = window.intactdiaParallaxSrc;
                document.head.append(script);
            });
        }
    });

    // The mobile titles are disclosure controls interleaved with panels.
    // The separate desktop tablist keeps Elementor's normal tab semantics.
    document.querySelectorAll('.elementor-tabs-content-wrapper[role="tablist"]').forEach(wrapper => {
        wrapper.removeAttribute('role');
        wrapper.removeAttribute('aria-orientation');
        // Elementor's vertical arrow navigation expects a tablist ancestor.
        const titles = [...wrapper.querySelectorAll('.elementor-tab-mobile-title')];
        wrapper.addEventListener('keydown', event => {
            const index = titles.indexOf(event.target);
            if (index === -1) return;
            const next = {ArrowUp: index - 1, ArrowDown: index + 1, Home: 0, End: titles.length - 1}[event.key];
            if (next === undefined) return;
            event.preventDefault();
            titles[(next + titles.length) % titles.length].focus();
        });
        const sync = title => {
            title.removeAttribute('aria-selected');
            if (title.tabIndex !== 0) title.tabIndex = 0;
        };
        const observer = new MutationObserver(changes => changes.forEach(({target}) => sync(target)));
        titles.forEach(title => {
            title.setAttribute('role', 'button');
            sync(title);
            observer.observe(title, {attributes: true, attributeFilter: ['aria-selected', 'tabindex']});
        });
    });

    // Swiper preloads even native lazy images. Start distant project galleries
    // shortly before they enter the viewport, keeping the hero carousel eager.
    jQuery(window).on('elementor/frontend/init', () => queueMicrotask(() => {
        const handlers = window.elementorFrontend?.elementsHandler;
        if (!handlers?.runReadyTrigger || !window.IntersectionObserver) return;
        const ready = handlers.runReadyTrigger;
        handlers.runReadyTrigger = function (element) {
            const gallery = element.matches?.('.elementor-widget-image-carousel.custom-arrows');
            const mobileCarousel = element.matches?.(':is(.elementor-widget-wdt-image-box, .elementor-widget-wdt-icon-box)[data-settings*="slides_to_show_opts"]')
                && matchMedia('(max-width: 767px)').matches;
            if (!gallery && !mobileCarousel) {
                return ready.call(this, element);
            }
            nearViewport([element], () => ready.call(this, element));
        };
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

    // Fix WDT accordion ARIA ownership after wdtAccordionToggleWidgetHandler calls .accordion().
    jQuery(window).on('elementor/frontend/init', () => {
        elementorFrontend.hooks.addAction('frontend/element_ready/wdt-accordion-and-toggle.default', scope => {
            setTimeout(() => {
                const holder = scope.find('#wdt-accordion-and-toggle-25d0e77')[0];
                if (!holder) return;
                holder.removeAttribute('role');
                // jQuery UI writes aria-selected again on every change. Buttons
                // expose the current state through aria-expanded instead.
                const observer = new MutationObserver(records => {
                    records.forEach(({ target }) => target.removeAttribute('aria-selected'));
                });
                holder.querySelectorAll('.wdt-accordion-toggle-title-holder[role="tab"]').forEach(el => {
                    el.setAttribute('role', 'button');
                    el.removeAttribute('aria-selected');
                    observer.observe(el, { attributes: true, attributeFilter: ['aria-selected'] });
                });
                holder.querySelectorAll('[role="tabpanel"]').forEach(el => {
                    el.removeAttribute('role');
                });
            }, 0);
        });
    });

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
