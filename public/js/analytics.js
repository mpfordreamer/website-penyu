'use strict';
(() => {
    const context = document.querySelector('meta[name="analytics-context"]')?.content;
    if (!context || !window.crypto?.randomUUID) return;
    const viewId = crypto.randomUUID();
    const send = (action, placement) => {
        fetch('/analytics/events', { method: 'POST', credentials: 'omit', keepalive: true,
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ context, view_id: viewId, event_id: crypto.randomUUID(), action, placement }),
        }).catch(() => {});
    };
    let viewed = false;
    const view = () => { if (!viewed && document.visibilityState === 'visible') { viewed = true; send('page_view', null); } };
    view();
    document.addEventListener('visibilitychange', view);
    document.addEventListener('click', event => {
        if (event.defaultPrevented || !event.isTrusted) return;
        const link = event.target.closest('a[data-analytics-action]');
        if (!link || !link.href.startsWith('https://wa.me/')) return;
        send(link.dataset.analyticsAction, link.dataset.analyticsPlacement);
    });
})();

