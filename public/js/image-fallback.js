'use strict';
document.querySelectorAll('[data-bulih-image]').forEach(photo => {
    const showFallback = () => {
        const frame = photo.closest('[data-image-frame]');
        if (!frame) return;
        photo.hidden = true;
        const fallback = frame.querySelector('[data-image-fallback]');
        if (fallback) fallback.hidden = false;
        frame.dataset.imageUnavailable = 'true';
    };
    photo.addEventListener('error', showFallback);
    if (photo.complete && photo.naturalWidth === 0) showFallback();
});
