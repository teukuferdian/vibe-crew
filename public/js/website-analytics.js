
(function () {
    'use strict';

    // Jangan mencatat aktivitas dashboard admin.
    if (
        window.location.pathname.startsWith('/admin') ||
        window.location.pathname.startsWith('/login')
    ) {
        return;
    }

    const endpoint = '/analytics/track';

    // ID anonim untuk mengenali pengunjung yang sama.
    const storageKey = 'website_analytics_visitor';

    function getVisitorId() {
        let visitorId = localStorage.getItem(storageKey);

        if (!visitorId) {
            visitorId = (
                window.crypto &&
                typeof window.crypto.randomUUID === 'function'
            )
                ? window.crypto.randomUUID()
                : 'visitor-' + Date.now() + '-' +
                  Math.random().toString(36).substring(2);

            localStorage.setItem(storageKey, visitorId);
        }

        return visitorId;
    }

    function sendTracking(eventType, element = null) {
        const payload = {
            event_type: eventType,
            visitor_id: getVisitorId(),
            page_path: window.location.pathname,
            page_url: window.location.href,
            referrer: document.referrer || null,
            element: element
        };

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        )?.getAttribute('content');

        fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                ...(csrfToken ? {
                    'X-CSRF-TOKEN': csrfToken
                } : {})
            },
            credentials: 'same-origin',
            keepalive: true,
            body: JSON.stringify(payload)
        }).catch(function (error) {
            console.warn('Analytics tracking gagal:', error);
        });
    }

    // Catat kunjungan halaman.
    sendTracking('page_view', 'page');

    // Catat klik WhatsApp dan Instagram.
    document.addEventListener('click', function (event) {
        const link = event.target.closest('a');

        if (!link || !link.href) {
            return;
        }

        const href = link.href.toLowerCase();

        if (
            href.includes('wa.me/') ||
            href.includes('api.whatsapp.com/') ||
            href.includes('whatsapp.com/send')
        ) {
            sendTracking('whatsapp_click', 'whatsapp');
            return;
        }

        if (href.includes('instagram.com/')) {
            sendTracking('instagram_click', 'instagram');
        }
    });

})();
