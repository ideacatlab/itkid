/**
 * Page-view tracker:
 * - Sends { url, referrer } to the API.
 * - Prevents duplicates by:
 *   1) client debounce (same URL within 1s)
 *   2) cross-page coordination: when you click a same-origin link,
 *      we record the TARGET page right away and set a short-lived
 *      "skip on load" flag so the next page doesn't send again.
 */

const ENDPOINT = '/api/visitor/page-view';

// ---- small utils -----------------------------------------------------------

const SKIP_KEY = 'pv_skip';
const DEBOUNCE_MS = 1000;
const SKIP_WINDOW_MS = 2000;

const now = () => Date.now();

function readSkip() {
  try {
    const raw = sessionStorage.getItem(SKIP_KEY);
    return raw ? JSON.parse(raw) : null;
  } catch {
    return null;
  }
}

function writeSkip(url) {
  try {
    sessionStorage.setItem(SKIP_KEY, JSON.stringify({ url, ts: now() }));
  } catch {}
}

function clearSkip() {
  try {
    sessionStorage.removeItem(SKIP_KEY);
  } catch {}
}

let lastSent = { url: null, ts: 0 };
function shouldSend(url) {
  const t = now();
  if (lastSent.url === url && (t - lastSent.ts) < DEBOUNCE_MS) return false;
  lastSent = { url, ts: t };
  return true;
}


function sendWithBeaconOrFetch(url, referrerOverride = null) {
  if (!shouldSend(url)) return Promise.resolve(true);

  const payload = JSON.stringify({
    url,
    referrer: referrerOverride ?? (document.referrer || null),
  });

  if (navigator.sendBeacon) {
    const blob = new Blob([payload], { type: 'application/json' });
    const ok = navigator.sendBeacon(ENDPOINT, blob);
    if (ok) return Promise.resolve(true);
  }

  return fetch(ENDPOINT, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: payload,
    credentials: 'same-origin',
    keepalive: true,
  }).then(() => true).catch(() => false);
}


function sameOrigin(href) {
  try {
    const u = new URL(href, window.location.href);
    return u.origin === window.location.origin;
  } catch {
    return false;
  }
}

function bindClickNavigation() {
  document.addEventListener('click', (e) => {
    const a = e.target?.closest?.('a[href]');
    if (!a) return;

    if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

    const href = a.getAttribute('href');
    if (!href || !sameOrigin(href)) return;

    const targetUrl = new URL(href, location.href).href;

    writeSkip(targetUrl);
    sendWithBeaconOrFetch(targetUrl, location.href);
  });
}

function bindPopstate() {
  window.addEventListener('popstate', () => {
    sendWithBeaconOrFetch(window.location.href);
  });
}


export function initPageViews() {
  const here = window.location.href;
  const skip = readSkip();

  if (skip && skip.url === here && (now() - skip.ts) < SKIP_WINDOW_MS) {
    clearSkip();
  } else {
    sendWithBeaconOrFetch(here);
  }

  bindClickNavigation();
  bindPopstate();
}
