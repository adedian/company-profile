/*
 * Home opening: Solar PV installation journey (scroll storytelling) - vanilla JS, no dependencies.
 *
 *  Scroll position -> progress p (0..1) along a tall track -> stage position u (0..7).
 *  One big photo stays on screen (position: sticky). Photos crossfade with a very slow push-in, the stage text and the
 *  side sheet change with the stage, and the progress rail 01-07 fills. The script only writes CSS custom properties
 *  (--a, --t on each photo, --sp on each sheet, --i, --dim on the stage) and toggles classes; the motion itself is CSS
 *  (opacity / transform). A light critically damped follower smooths wheel steps; it only runs while the picture still has to move.
 *
 *  Phones and prefers-reduced-motion use a plain vertical list instead (CSS hides the sticky stage); the script then only
 *  keeps the small 01-07 bar in step with the card on screen. Scroll is never locked or hijacked: one passive scroll listener,
 *  attached only while the track is near the viewport.
 */
(function () {
  'use strict';

  var root = document.querySelector('[data-journey]');
  if (!root) return;

  var stage = root.querySelector('[data-stage]');
  var intro = root.querySelector('[data-intro-copy]');
  var chapters = Array.prototype.slice.call(root.querySelectorAll('[data-chapter]'));
  var sheetEls = Array.prototype.slice.call(root.querySelectorAll('[data-sheets] [data-sheet]'));
  var railLis = Array.prototype.slice.call(root.querySelectorAll('[data-rail] li'));
  var gotoBtns = Array.prototype.slice.call(root.querySelectorAll('[data-goto]'));
  var creditEl = root.querySelector('[data-credit]');
  var mrail = Array.prototype.slice.call(root.querySelectorAll('[data-mrail] li'));
  var cards = Array.prototype.slice.call(root.querySelectorAll('[data-card]'));
  var N = chapters.length;
  var P0 = parseFloat(root.getAttribute('data-intro')) || 0.05;      // share of the track used by the headline
  var H = 0.14;                                                       // half width of a photo crossfade, in stage units

  var frames = Array.prototype.slice.call(root.querySelectorAll('[data-frame]')).map(function (el) {
    return { el: el, imgs: Array.prototype.slice.call(el.querySelectorAll('img')), from: parseFloat(el.getAttribute('data-from')), to: parseFloat(el.getAttribute('data-to')),
      credit: el.getAttribute('data-by') || '', a: -1, t: -1, off: false };
  });
  var sheets = sheetEls.map(function (el) {
    return { el: el, v: -1, rows: Array.prototype.slice.call(el.querySelectorAll('[data-checks] li, [data-steps] li')), ok: [], dash: el.querySelector('[data-dash]') };
  });
  var locale = (document.documentElement.lang || 'id').indexOf('en') === 0 ? 'en-US' : 'id-ID';

  function clamp(v, a, b) { return v < a ? a : (v > b ? b : v); }
  function ease(t) { return t * t * (3 - 2 * t); }
  function r3(v) { return Math.round(v * 1000) / 1000; }
  function hydrate(img) {
    if (!img || !img.getAttribute('data-src')) return;
    if (img.getAttribute('data-srcset')) { img.srcset = img.getAttribute('data-srcset'); img.removeAttribute('data-srcset'); }
    img.src = img.getAttribute('data-src'); img.removeAttribute('data-src');
  }

  /* ------------------------------------------------------------------ rendering (scroll mode) ------------------------ */
  var lastI = -1, curStage = -1, finishedState = null, curCredit = -1;

  function renderFrames(u) {
    var i, f, covered;
    for (i = 0; i < frames.length; i++) {
      f = frames[i];
      f.na = i === 0 ? 1 : ease(clamp((u - (f.from - H)) / (2 * H), 0, 1));
      f.nt = clamp((u - (f.from - H)) / (f.to - f.from + 2 * H), 0, 1);
    }
    for (i = 0; i < frames.length; i++) {
      f = frames[i];
      var a = r3(f.na), t = r3(f.nt);
      if (a !== f.a) { f.a = a; f.el.style.setProperty('--a', a); }
      if (t !== f.t) { f.t = t; f.el.style.setProperty('--t', t); }
      // a photo that is invisible, or completely covered by the next one, is not painted at all
      covered = i < frames.length - 1 && frames[i + 1].na >= 0.999;
      var off = f.na < 0.002 || covered;
      if (off !== f.off) { f.off = off; f.el.classList.toggle('is-off', off); }
      if (u > f.from - 1.3 && u < f.to + 0.5) f.imgs.forEach(hydrate);   // load photos just in time, one stage ahead
    }
    // photo credit of the photo that is mostly visible
    var top = 0;
    for (i = 0; i < frames.length; i++) if (frames[i].na > 0.5) top = i;
    if (top !== curCredit && creditEl) {
      curCredit = top;
      creditEl.textContent = (creditEl.getAttribute('data-label') || '') + ': ' + frames[top].credit;
    }
  }

  function fmt(n, dec) { return n.toLocaleString(locale, { minimumFractionDigits: dec, maximumFractionDigits: dec }); }
  // Demo dashboard: SIMULATED day of a fictional plant (same formula as components/journey.php). Not production data.
  function renderDash(el, v) {
    var kwp = +el.getAttribute('data-kwp'), peak = +el.getAttribute('data-peak'), pr = +el.getAttribute('data-pr'), co2 = +el.getAttribute('data-co2');
    var sr = +el.getAttribute('data-sr'), ss = +el.getAttribute('data-ss');
    var h = 7 + v * 8.5;                                       // scrolling runs the simulated day from 07:00 to 15:30
    function bell(x) { return (x <= sr || x >= ss) ? 0 : Math.pow(Math.sin(Math.PI * (x - sr) / (ss - sr)), 1.5); }
    var cum = 0, x;
    for (x = sr; x < h; x += 0.05) cum += bell(Math.min(x + 0.025, h)) * 0.05;
    var kwh = kwp * peak * cum;
    var mm = Math.round((h - Math.floor(h)) * 60), hh = Math.floor(h);
    if (mm === 60) { mm = 0; hh++; }
    var vals = { clock: (hh < 10 ? '0' : '') + hh + ':' + (mm < 10 ? '0' : '') + mm, power: fmt(kwp * peak * bell(h), 0), energy: fmt(kwh, 0), perf: fmt(pr, 1), yield: fmt(kwh / kwp, 2), co2: fmt(kwh * co2, 0) };
    Array.prototype.forEach.call(el.querySelectorAll('[data-k]'), function (n) {
      var k = n.getAttribute('data-k');
      if (vals[k] !== undefined && n.textContent !== vals[k]) n.textContent = vals[k];
    });
    el.style.setProperty('--day', r3((h - sr) / (ss - sr)));
  }

  function renderSheet(s, idx, n, sp) {
    var v = idx < n ? 1 : (idx > n ? 0 : sp);
    if (Math.abs(v - s.v) < 0.004 && !(v === 1 && s.v !== 1) && !(v === 0 && s.v !== 0)) return;
    s.v = v;
    s.el.style.setProperty('--sp', r3(v));
    var m = s.rows.length, k, ok;
    for (k = 0; k < m; k++) {
      ok = m < 2 ? v > 0.1 : v >= 0.1 + 0.82 * k / (m - 1) - 0.0001;
      if (s.ok[k] !== ok) { s.ok[k] = ok; s.rows[k].classList.toggle('is-ok', ok); }
    }
    if (s.dash) renderDash(s.dash, v);
  }

  function render(p) {
    var u = p <= P0 ? 0 : clamp((p - P0) / (1 - P0), 0, 1) * N;
    // headline fades out while the first stage begins
    var iv = ease(clamp((p - P0 * 0.25) / (P0 * 0.75), 0, 1));
    if (iv !== lastI) {
      lastI = iv;
      stage.style.setProperty('--i', r3(iv));
      if (intro) intro.classList.toggle('is-gone', iv > 0.95);
    }
    renderFrames(u);

    var n = clamp(Math.floor(u), 0, N - 1), sp = clamp(u - n, 0, 1);
    var finished = u >= N - 0.01;
    if (n !== curStage || finished !== finishedState) {
      var changed = n !== curStage;
      curStage = n; finishedState = finished;
      if (changed) {
        chapters.forEach(function (c, idx) { var on = idx === n; c.classList.toggle('is-on', on); c.setAttribute('aria-hidden', on ? 'false' : 'true'); });
        sheets.forEach(function (s, idx) { s.el.classList.toggle('is-on', idx === n); });
        gotoBtns.forEach(function (b, idx) { if (idx === n) b.setAttribute('aria-current', 'step'); else b.removeAttribute('aria-current'); });
      }
      railLis.forEach(function (li, idx) { li.classList.toggle('is-done', idx < n || (finished && idx === n)); li.classList.toggle('is-on', idx === n); });
    }
    sheets.forEach(function (s, idx) { renderSheet(s, idx, n, sp); });
    railLis.forEach(function (li, idx) {
      var f = idx < n ? 1 : (idx > n ? 0 : sp);
      if (li._f !== f) { li._f = f; li.querySelector('.bar i').style.setProperty('--f', r3(f)); }
    });
    var dim = n === N - 1 ? ease(clamp(sp * 4, 0, 1)) : 0;
    if (dim !== stage._dim) { stage._dim = dim; stage.style.setProperty('--dim', r3(dim)); }
  }

  /* ------------------------------------------------------------------ progress + smoothing ----------------------------- */
  function progress() {
    var r = root.getBoundingClientRect();
    var span = r.height - stage.offsetHeight;
    return span > 0 ? clamp(-r.top / span, 0, 1) : 0;
  }

  var target = 0, cur = 0, vel = 0, raf = 0, lastTs = 0, SMOOTH = 0.12;
  function loop(ts) {
    raf = 0;
    var rem = lastTs ? Math.min(0.1, (ts - lastTs) / 1000) : 1 / 60;
    lastTs = ts;
    // critically damped follower, stepped in <= 1/120 s slices so the feel does not depend on the refresh rate
    var om = 2 / SMOOTH;
    while (rem > 1e-4) {
      var dt = Math.min(rem, 1 / 120); rem -= dt;
      var x = om * dt, ex = 1 / (1 + x + 0.48 * x * x + 0.235 * x * x * x);
      var ch = cur - target, tmp = (vel + om * ch) * dt;
      vel = (vel - om * tmp) * ex;
      cur = target + (ch + tmp) * ex;
    }
    if (Math.abs(target - cur) < 0.00002 && Math.abs(vel) < 0.0002) { cur = target; vel = 0; }
    render(cur);
    if (cur !== target || vel !== 0) raf = requestAnimationFrame(loop); else lastTs = 0;
  }
  function onScroll() {
    target = progress();
    if (!raf) raf = requestAnimationFrame(loop);
  }

  /* ------------------------------------------------------------------ modes + listeners -------------------------------- */
  var flowMq = window.matchMedia('(max-width: 760px), (prefers-reduced-motion: reduce)');
  var mode = '', near = true, listening = false;

  function sync() {
    var want = mode === 'scroll' && near;
    if (want && !listening) { window.addEventListener('scroll', onScroll, { passive: true }); window.addEventListener('resize', onScroll, { passive: true }); listening = true; onScroll(); }
    else if (!want && listening) { window.removeEventListener('scroll', onScroll); window.removeEventListener('resize', onScroll); listening = false; }
  }
  function setMode() {
    var m = flowMq.matches ? 'flow' : 'scroll';
    if (m === mode) return;
    mode = m;
    if (m === 'scroll') { target = cur = progress(); vel = 0; render(cur); }
    sync();
  }
  if (flowMq.addEventListener) flowMq.addEventListener('change', setMode); else if (flowMq.addListener) flowMq.addListener(setMode);
  setMode();

  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (entries) { near = entries[0].isIntersecting; sync(); }, { rootMargin: '200px 0px' }).observe(root);
  }

  // the other photos are fetched once the first one is on screen and the page is idle (the first stages are close)
  var idle = window.requestIdleCallback || function (f) { setTimeout(f, 800); };
  function afterLoad(fn) { if (document.readyState === 'complete') idle(fn); else window.addEventListener('load', function () { idle(fn); }, { once: true }); }
  afterLoad(function () { if (mode === 'scroll') { if (frames[1]) frames[1].imgs.forEach(hydrate); } });
  ['pointerdown', 'keydown', 'touchstart', 'wheel'].forEach(function (ev) {
    window.addEventListener(ev, function () { if (mode === 'scroll') { if (frames[1]) frames[1].imgs.forEach(hydrate); if (frames[2]) frames[2].imgs.forEach(hydrate); } }, { once: true, passive: true });
  });

  /* ------------------------------------------------------------------ list layout: 01-07 bar follows the card on screen */
  if (cards.length && 'IntersectionObserver' in window) {
    var seen = {}, lastActive = -2;
    var obs = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { seen[e.target.getAttribute('data-card')] = e.isIntersecting; });
      var active = -1, k;
      for (k = 0; k < cards.length; k++) if (seen[k]) active = k;
      if (active < 0 && lastActive >= 0) active = lastActive;   // between two cards: keep the last one
      lastActive = active;
      mrail.forEach(function (li, idx) { li.classList.toggle('is-done', idx < active); li.classList.toggle('is-on', idx === active); });
    }, { rootMargin: '-40% 0px -50% 0px' });
    cards.forEach(function (c) { obs.observe(c); });
  }

  /* ------------------------------------------------------------------ buttons ---------------------------------------- */
  function scrollToTop(y) {
    if (window.hmeScroll) window.hmeScroll.to(y); else window.scrollTo({ top: y, behavior: 'smooth' });
  }
  gotoBtns.forEach(function (b) {
    b.addEventListener('click', function () {
      var k = parseInt(b.getAttribute('data-goto'), 10);
      var p = P0 + ((k + 0.06) / N) * (1 - P0);
      var r = root.getBoundingClientRect();
      scrollToTop(r.top + window.scrollY + p * (r.height - stage.offsetHeight));
    });
  });

  // "scroll to explore": to the start of stage 1 (in the list layout the link simply goes to the list)
  var cue = root.querySelector('[data-cue]');
  if (cue) cue.addEventListener('click', function (e) {
    if (mode !== 'scroll') return;
    e.preventDefault();
    var r = root.getBoundingClientRect();
    scrollToTop(r.top + window.scrollY + (P0 + (0.06 / N) * (1 - P0)) * (r.height - stage.offsetHeight));
  });

  // "Lewati animasi": straight to the next section (instant, so the browser does not scroll through seven screens)
  var skipBtn = root.querySelector('[data-skip]');
  if (skipBtn) skipBtn.addEventListener('click', function (e) {
    e.preventDefault();
    var next = document.getElementById('about');
    var r = root.getBoundingClientRect();
    var top = next ? next.getBoundingClientRect().top + window.scrollY : r.bottom + window.scrollY;
    window.scrollTo({ top: top - (parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--header-h')) || 72) + 1, behavior: 'instant' });
    if (next) { next.setAttribute('tabindex', '-1'); next.focus({ preventScroll: true }); }
  });
})();
