/* Home opening "live factory": weather buttons -> picture mood, power flows, readouts, rain and lightning.
   Flow rules are the ones of the Company Profile simulator (presentation/scene.js): a flow runs only when it carries
   power, its direction and colour say where the energy goes, and its speed grows with the power. */
(function () {
  'use strict';
  var root = document.querySelector('[data-energy]');
  if (!root) return;
  var cfg = JSON.parse(root.querySelector('[data-energy-json]').textContent);
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var COL = { pv: '#ffb703', ac: '#6fe3ff', imp: '#ff5f4d', exp: '#58f08c', chg: '#58f08c', dis: '#b9a7ff' };
  var $ = function (s) { return root.querySelector(s); };
  var $$ = function (s) { return Array.prototype.slice.call(root.querySelectorAll(s)); };
  var locale = document.documentElement.lang === 'en' ? 'en-US' : 'id-ID';
  var fmt = function (v) { return Math.round(Math.abs(v)).toLocaleString(locale); };
  var say = function (key, n) { return cfg.ui[key].replace('{n}', n === undefined ? '' : fmt(n)); };
  var put = function (name, text) { $('[data-v="' + name + '"]').textContent = text; };

  function flow(id, on, dir, kw, color) {
    var g = $('[data-flow="' + id + '"]');
    g.classList.toggle('is-on', on);
    g.classList.toggle('is-back', dir < 0);
    g.style.setProperty('--c', color);
    // dot gap is 30 units; 1.2 + min(5, kW x .06) is the company-profile speed, x 16 to picture units per second
    g.style.setProperty('--dur', (30 / ((1.2 + Math.min(5, kw * 0.06)) * 16)).toFixed(2) + 's');
  }

  function apply(mode) {
    var s = cfg.scenarios[mode];
    var live = !s.outage;
    var grid = live ? s.load - s.pv + s.bat : 0;   // + from PLN, - to PLN
    root.setAttribute('data-mode', mode);

    flow('pv', s.pv > 0.4, 1, s.pv, COL.pv);
    flow('ac', s.load > 0.4, 1, s.load, COL.ac);
    flow('bat', Math.abs(s.bat) > 0.4, s.bat >= 0 ? -1 : 1, Math.abs(s.bat), s.bat >= 0 ? COL.chg : COL.dis);
    flow('grid', live && Math.abs(grid) > 0.4, grid >= 0 ? 1 : -1, Math.abs(grid), grid >= 0 ? COL.imp : COL.exp);

    put('pv', s.pv > 0.4 ? say('pv_on', s.pv) : say('pv_off'));
    put('load', say('load_on', s.load));
    put('soc', s.soc + '%');
    $('[data-socbar]').style.width = s.soc + '%';
    put('inv', s.bat > 0.4 ? say('inv_chg', s.bat) : s.bat < -0.4 ? say('inv_dis', s.bat) : say('inv_run'));
    put('meter', !live ? say('m_out') : grid > 0.4 ? say('m_imp', grid) : grid < -0.4 ? say('m_exp', grid) : say('m_idle'));
    $('.en-tag--meter').style.setProperty('--c', !live ? COL.imp : grid > 0.4 ? COL.imp : grid < -0.4 ? COL.exp : '#8fa3b8');
    $('.en-tag--inv').style.setProperty('--c', s.bat > 0.4 ? COL.chg : s.bat < -0.4 ? COL.dis : COL.ac);
    $('.en-tag--pv').style.setProperty('--c', s.pv > 0.4 ? COL.pv : '#8fa3b8');

    var active = { pv: s.pv > 0.4, ac: s.load > 0.4, dis: s.bat < -0.4, imp: grid > 0.4, exp: s.bat > 0.4 || grid < -0.4 };
    $$('[data-key]').forEach(function (li) { li.hidden = !active[li.getAttribute('data-key')]; });
    $('[data-story]').textContent = cfg.modes[mode].story;
    $$('[data-set]').forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-set') === mode ? 'true' : 'false'); });
    weather(mode === 'rain');
  }

  /* ---------- rain and lightning (canvas drawn only while it rains and the hero is on screen) ---------- */
  var cv = $('[data-rain]'), ctx = cv.getContext('2d'), flash = $('[data-flash]');
  var drops = [], raining = false, visible = true, raf = 0, last = 0, nextBolt = 0;
  for (var i = 0; i < 420; i++) drops.push({ x: Math.random(), y: Math.random(), v: 0.9 + Math.random() * 0.7, l: 10 + Math.random() * 16, a: 0.12 + Math.random() * 0.3 });

  function draw(now) {
    var dt = Math.min(0.05, (now - last) / 1000 || 0); last = now;
    var w = cv.width, h = cv.height;
    ctx.clearRect(0, 0, w, h);
    ctx.lineWidth = 1;
    drops.forEach(function (d) {
      d.y += d.v * dt; d.x -= d.v * dt * 0.07;
      if (d.y > 1) { d.y -= 1.05; d.x = Math.random() * 1.1; }
      ctx.strokeStyle = 'rgba(200,218,238,' + d.a + ')';
      ctx.beginPath(); ctx.moveTo(d.x * w, d.y * h); ctx.lineTo(d.x * w - d.l * 0.12, d.y * h + d.l); ctx.stroke();
    });
    if (now > nextBolt) {
      nextBolt = now + 5000 + Math.random() * 7000;
      flash.classList.remove('is-on'); void flash.offsetWidth; flash.classList.add('is-on');
    }
    raf = window.requestAnimationFrame(draw);
  }
  function weather(on) { raining = on; run(); }
  function run() {
    window.cancelAnimationFrame(raf);
    root.classList.toggle('is-paused', !visible);
    flash.classList.remove('is-on');
    if (!raining || !visible) { ctx.clearRect(0, 0, cv.width, cv.height); return; }
    cv.width = Math.round(cv.clientWidth); cv.height = Math.round(cv.clientHeight);
    if (reduce) { last = 0; nextBolt = Infinity; draw(0); window.cancelAnimationFrame(raf); return; }
    last = window.performance.now(); nextBolt = last + 1800;
    raf = window.requestAnimationFrame(draw);
  }

  $$('[data-set]').forEach(function (b) { b.addEventListener('click', function () { apply(b.getAttribute('data-set')); }); });
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (en) { var v = en[0].isIntersecting; if (v !== visible) { visible = v; run(); } }).observe(root);
  }
  window.addEventListener('resize', function () { if (raining) run(); });
  apply(root.getAttribute('data-mode'));
})();
