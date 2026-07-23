const CACHE_NAME = "elyapluggames-v1";

const urlsToCache = [
    "/",
    "/index.html",
    "/about.html",
    "/prices.html",
    "/gallery.html",
    "/contacts.html",
    "/todo.html",

    "/css/style.css",

    "/images/logo.png"
];

self.addEventListener("install", event => {

    event.waitUntil(

        caches.open(CACHE_NAME)

        .then(cache => {

            return cache.addAll(urlsToCache);

        })

    );

});

self.addEventListener("fetch", event => {

    event.respondWith(

        caches.match(event.request)

        .then(response => {

            return response || fetch(event.request);

        })

    );

});

self.addEventListener("activate", event => {

    event.waitUntil(

        caches.keys().then(keys => {

            return Promise.all(

                keys.map(key => {

                    if (key !== CACHE_NAME) {

                        return caches.delete(key);

                    }

                })

            );

        })

    );

});