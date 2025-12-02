const COOKIE_NAME_VSID = 'vsid';
const COOKIE_NAME_META = '__vsmx';
const BEAT_URL = '/api/visitor/beat';
const COOKIE_TTL_DAYS = 365;

function getCookie(name) {
  const match = document.cookie.match(new RegExp('(?:^|; )' + name.replace(/([$?*|{}\]\\^])/g, '\\$1') + '=([^;]*)'));
  return match ? decodeURIComponent(match[1]) : null;
}

function setCookie(name, value, days, opts = {}) {
  const d = new Date();
  d.setTime(d.getTime() + days * 24 * 60 * 60 * 1000);
  let cookie = `${name}=${encodeURIComponent(value)}; expires=${d.toUTCString()}; path=/; SameSite=Lax`;
  if (opts.secure) cookie += '; Secure';
  document.cookie = cookie;
}

function b64encodeUtf8(str) {
  return btoa(unescape(encodeURIComponent(str)));
}

function collectVisitorMeta() {
  const screenRes = (typeof screen !== 'undefined' && screen.width && screen.height)
    ? `${screen.width}x${screen.height}`
    : null;

  const ref = (typeof document !== 'undefined' && typeof document.referrer === 'string')
    ? document.referrer.slice(0, 2048)
    : null;

  return {
    screen_resolution: screenRes,
    color_depth: (typeof screen !== 'undefined' && typeof screen.colorDepth === 'number') ? screen.colorDepth : null,
    language: (navigator.language || navigator.userLanguage || null),
    timezone_offset: (new Date()).getTimezoneOffset(),
    platform: navigator.platform || null,
    hardware_concurrency: (typeof navigator.hardwareConcurrency === 'number') ? navigator.hardwareConcurrency : null,
    touch_support: ('ontouchstart' in window) || (navigator.maxTouchPoints > 0),
    referrer: ref,
    cookies_enabled: !!navigator.cookieEnabled,
  };
}

function writeMetaCookie() {
  try {
    const meta = collectVisitorMeta();

    Object.keys(meta).forEach(k => (meta[k] == null) && delete meta[k]);

    const packed = b64encodeUtf8(JSON.stringify(meta));
    setCookie(COOKIE_NAME_META, packed, COOKIE_TTL_DAYS);
  } catch (_) {
  }
}

async function postJSON(url, body) {
  const json = JSON.stringify(body);

  if (navigator.sendBeacon) {
    try {
      const blob = new Blob([json], { type: 'application/json' });
      const ok = navigator.sendBeacon(url, blob);
      if (ok) return;
    } catch (_) {}
  }

  try {
    await fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      body: json,
      keepalive: true,
      credentials: 'same-origin',
    });
  } catch (_) {}
}

async function sendBeat() {
  const vsid = getCookie(COOKIE_NAME_VSID);

  writeMetaCookie();

  const res = await fetch(BEAT_URL, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    body: JSON.stringify({ vsid }),
    credentials: 'same-origin',
  });

  if (!res.ok) return;

  const data = await res.json();
  if (data?.vsid && data.vsid !== vsid) {
    setCookie(COOKIE_NAME_VSID, data.vsid, COOKIE_TTL_DAYS);
  }
}

export function initVisitorSession() {
  sendBeat().catch(() => {});

  const onHide = () => {
    writeMetaCookie();

    const vsid = getCookie(COOKIE_NAME_VSID);
    postJSON(BEAT_URL, { vsid });
  };

  window.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'hidden') onHide();
  });

  window.addEventListener('pagehide', onHide);
  window.addEventListener('beforeunload', onHide);
}
