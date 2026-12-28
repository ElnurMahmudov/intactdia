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
})();
