// Age in Move — service worker: permite abrir a app sem internet depois da primeira visita.
// Os dados clínicos NÃO passam por aqui: ficam no aparelho e, com servidor, na base de dados (via api/).
const VERSION = 'aim-v2.4.0';
const FIXOS = [
  './vendor/react-18.3.1.min.js',
  './vendor/react-dom-18.3.1.min.js',
  './vendor/babel-standalone-7.24.7.min.js',
  './vendor/jspdf-2.5.1.umd.min.js',
  './fonts/fonts.css',
  './fonts/plus-jakarta-sans-latin-400-normal.woff2',
  './fonts/plus-jakarta-sans-latin-500-normal.woff2',
  './fonts/plus-jakarta-sans-latin-600-normal.woff2',
  './fonts/plus-jakarta-sans-latin-700-normal.woff2',
  './fonts/plus-jakarta-sans-latin-800-normal.woff2',
  './fonts/fraunces-latin-400-italic.woff2',
  './fonts/fraunces-latin-500-italic.woff2',
];
const SHELL = ['./', './index.html', './manifest.webmanifest', './icons/icon-180.png', './icons/icon-192.png', './icons/icon-512.png', ...FIXOS];

self.addEventListener('install', e => {
  e.waitUntil(caches.open(VERSION).then(c => c.addAll(SHELL)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', e => {
  e.waitUntil(caches.keys()
    .then(keys => Promise.all(keys.filter(k => k !== VERSION).map(k => caches.delete(k))))
    .then(() => self.clients.claim()));
});

self.addEventListener('fetch', e => {
  const req = e.request;
  if (req.method !== 'GET') return;
  const url = new URL(req.url);
  if (url.origin !== self.location.origin) return;
  // Servidor (contas e sincronização): sempre pela rede, nunca guardado em cache
  if (url.pathname.includes('/api/')) return;

  // Bibliotecas e letras com versão no nome: cache primeiro (nunca mudam)
  if (url.pathname.includes('/vendor/') || url.pathname.includes('/fonts/')) {
    e.respondWith(caches.match(req).then(hit => hit || fetch(req).then(res => {
      if (res.ok) { const copy = res.clone(); caches.open(VERSION).then(c => c.put(req, copy)); }
      return res;
    })));
    return;
  }

  // Ficheiros da própria app: rede primeiro (para receber atualizações), cache se estiver sem internet
  e.respondWith(fetch(req).then(res => {
    if (res.ok) { const copy = res.clone(); caches.open(VERSION).then(c => c.put(req, copy)); }
    return res;
  }).catch(() => caches.match(req).then(hit => hit || (req.mode === 'navigate' ? caches.match('./index.html') : Response.error()))));
});
