const STATIC_CACHE = 'proyojon-static-v2';
const PAGE_CACHE = 'proyojon-pages-v2';

const PRECACHE_URLS = [
    '/offline.html',
    '/manifest.json',
    '/icons/proyojon-web-logo.png',
    '/icons/icon-192.png',
    '/icons/icon-512.png',
    '/js/turbo-bridge.js'
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(STATIC_CACHE)
            .then((cache) => cache.addAll(PRECACHE_URLS))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => Promise.all(
            keys
                .filter((key) => key.startsWith('proyojon-') && key !== STATIC_CACHE && key !== PAGE_CACHE)
                .map((key) => caches.delete(key))
        )).then(() => self.clients.claim())
    );
});

function isStaticAsset(url) {
    const path = url.pathname;
    if (
        path.startsWith('/uploads/') ||
        path.startsWith('/js/') ||
        path.startsWith('/css/') ||
        path.startsWith('/icons/') ||
        path.startsWith('/system_img/') ||
        path.startsWith('/build/')
    ) {
        return true;
    }

    const cdnHosts = [
        'cdn.jsdelivr.net',
        'unpkg.com',
        'code.jquery.com',
        'cdnjs.cloudflare.com',
        'fonts.googleapis.com',
        'fonts.gstatic.com'
    ];
    return cdnHosts.includes(url.hostname);
}

self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') return;

    const url = new URL(req.url);
    if (!['http:', 'https:'].includes(url.protocol)) return;

    // Never intercept auth, admin, or API endpoints
    if (
        url.origin === self.location.origin &&
        (
            url.pathname.startsWith('/admin') ||
            url.pathname.startsWith('/api') ||
            url.pathname.startsWith('/login') ||
            url.pathname.startsWith('/logout') ||
            url.pathname.startsWith('/register')
        )
    ) {
        return;
    }

    // 1. HTML Navigation: Network-first for fresh Laravel CSRF/auth/data, fallback to cache or /offline.html
    if (req.mode === 'navigate') {
        event.respondWith(
            fetch(req)
                .then((res) => {
                    if (res && res.ok) {
                        const copy = res.clone();
                        caches.open(PAGE_CACHE).then((cache) => cache.put(req, copy));
                    }
                    return res;
                })
                .catch(() => caches.match(req).then((cached) => cached || caches.match('/offline.html')))
        );
        return;
    }

    // 2. Static Assets & CDN vendor files: Stale-While-Revalidate for fast WebView & mobile loads
    if (isStaticAsset(url)) {
        event.respondWith(
            caches.open(STATIC_CACHE).then((cache) =>
                cache.match(req).then((cached) => {
                    const fetchPromise = fetch(req)
                        .then((networkRes) => {
                            if (networkRes && (networkRes.ok || networkRes.type === 'opaque')) {
                                cache.put(req, networkRes.clone());
                            }
                            return networkRes;
                        })
                        .catch(() => cached);
                    return cached || fetchPromise;
                })
            )
        );
    }
});
