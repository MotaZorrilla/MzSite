/* Full-Page 3-Layer Scroll-Parallax Constellation + Theme/Color-Scheme Sync + Copy Email (v5.1) */
(function () {
  const root = document.documentElement;
  const safeGet = (k, d) => { try { return localStorage.getItem(k) || d; } catch (e) { return d; } };
  const safeSet = (k, v) => { try { localStorage.setItem(k, v); } catch (e) {} };

  const syncColorSchemeMeta = (dark) => {
    let meta = document.querySelector('meta[name="color-scheme"]');
    if (!meta) {
      meta = document.createElement('meta');
      meta.name = 'color-scheme';
      document.head.appendChild(meta);
    }
    meta.content = dark ? 'dark' : 'light';
  };

  let isDarkTheme = root.getAttribute('data-theme') === 'dark';
  syncColorSchemeMeta(isDarkTheme);

  // Ensure dual cross-fade hero layers exist even if a host serves a stale Blade component cache
  const ensureHeroLayers = () => {
    const heroEl = document.getElementById('hero');
    if (heroEl && !heroEl.querySelector('.mz-hero-bg-layer')) {
      const lightLayer = document.createElement('div');
      lightLayer.className = 'mz-hero-bg-layer mz-hero-bg-light';
      lightLayer.setAttribute('aria-hidden', 'true');
      const darkLayer = document.createElement('div');
      darkLayer.className = 'mz-hero-bg-layer mz-hero-bg-dark';
      darkLayer.setAttribute('aria-hidden', 'true');
      heroEl.insertBefore(darkLayer, heroEl.firstChild);
      heroEl.insertBefore(lightLayer, heroEl.firstChild);
    }
  };
  ensureHeroLayers();

  window.mzUpdateThemeLabel = function () {
    isDarkTheme = root.getAttribute('data-theme') === 'dark';
    const lang = safeGet('mz_lang', 'es');
    const labelText = lang === 'es'
      ? (isDarkTheme ? 'Modo Claro' : 'Modo Oscuro')
      : (isDarkTheme ? 'Light Mode' : 'Dark Mode');
    const iconClass = isDarkTheme ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';

    const label = document.getElementById('mzThemeLabel');
    const topLabel = document.getElementById('mzTopThemeLabel');
    const icon = document.getElementById('mzThemeIcon');
    const mobIcon = document.getElementById('mzMobileThemeIcon');
    if (label) label.textContent = labelText;
    if (topLabel) topLabel.textContent = labelText;
    if (icon) icon.className = iconClass;
    if (mobIcon) mobIcon.className = iconClass;
    syncColorSchemeMeta(isDarkTheme);
  };

  window.mzToggleTheme = function () {
    isDarkTheme = root.getAttribute('data-theme') === 'dark';
    if (isDarkTheme) {
      root.removeAttribute('data-theme');
      safeSet('mz_theme', 'light');
      isDarkTheme = false;
    } else {
      root.setAttribute('data-theme', 'dark');
      safeSet('mz_theme', 'dark');
      isDarkTheme = true;
    }
    window.mzUpdateThemeLabel();
  };

  window.mzCopyEmail = function () {
    const email = 'hector@motazorrilla.com';
    const lang = safeGet('mz_lang', 'es');
    const btn = document.getElementById('mzCopyEmailBtn');
    const status = document.getElementById('mzCopyStatus');
    const doneText = lang === 'en' ? 'Copied' : 'Copiado';
    const baseText = lang === 'en' ? 'Copy' : 'Copiar';

    const announce = () => {
      if (btn) btn.textContent = doneText;
      if (status) status.textContent = lang === 'en' ? 'Email copied to clipboard.' : 'Correo copiado al portapapeles.';
      setTimeout(() => {
        if (btn) btn.textContent = baseText;
      }, 2200);
    };

    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(email).then(announce).catch(() => {});
    }
  };

  document.addEventListener('DOMContentLoaded', window.mzUpdateThemeLabel);

  // Full-Page 3-Layer Parallax + Scroll-Inertia Constellation (HiDPI, pause-aware & reduced-motion safe)
  const startGlobalParticles = function () {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const canvas = document.getElementById('mz-global-particles');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let w = 0, h = 0;
    const isMobile = window.innerWidth < 768;
    const count = isMobile ? 20 : 54;
    const maxDist = isMobile ? 110 : 148;
    const maxDistSq = maxDist * maxDist;
    const mouseDistSq = 155 * 155;
    const mouse = { x: -9999, y: -9999 };
    const nodes = [];
    const depths = [0.35, 0.68, 1.05];

    let lastScrollY = window.scrollY;
    let inHero = lastScrollY < window.innerHeight * 0.65;
    let scrollVelocity = 0;
    let rafId = null;
    let paused = false;
    let tick = 0;

    function resize() {
      const dpr = Math.min(window.devicePixelRatio || 1, 2);
      w = window.innerWidth;
      h = window.innerHeight;
      canvas.width = Math.round(w * dpr);
      canvas.height = Math.round(h * dpr);
      canvas.style.width = w + 'px';
      canvas.style.height = h + 'px';
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      inHero = window.scrollY < h * 0.65;
    }

    resize();
    window.addEventListener('resize', resize, { passive: true });
    window.addEventListener('scroll', function () {
      const nowY = window.scrollY;
      const dy = nowY - lastScrollY;
      lastScrollY = nowY;
      inHero = nowY < h * 0.65;
      scrollVelocity += Math.max(-45, Math.min(45, dy)) * 0.42;
    }, { passive: true });

    if (!isMobile) {
      window.addEventListener('mousemove', function (e) {
        mouse.x = e.clientX;
        mouse.y = e.clientY;
      }, { passive: true });
      window.addEventListener('mouseout', function () {
        mouse.x = -9999; mouse.y = -9999;
      }, { passive: true });
    }

    for (let i = 0; i < count; i++) {
      const depth = depths[i % depths.length];
      nodes.push({
        x: Math.random() * w,
        y: Math.random() * h,
        vx: (Math.random() - 0.5) * 0.40 * depth,
        vy: (Math.random() - 0.5) * 0.40 * depth,
        depth: depth,
        r: (Math.random() * 1.25 + 0.85) * depth
      });
    }

    function frame() {
      if (paused) return;
      rafId = requestAnimationFrame(frame);

      if (isMobile && (++tick & 1)) return;

      ctx.clearRect(0, 0, w, h);

      const stepScroll = scrollVelocity * 0.16;
      scrollVelocity *= 0.86;
      if (Math.abs(scrollVelocity) < 0.04) scrollVelocity = 0;

      // Dual Palette Particles: Dark = Original Blue/Cyan/Mint; Light = Copper/Bronze/Charcoal
      const dotRgb = isDarkTheme ? '125, 211, 252' : '166, 60, 14';
      const lineBase = isDarkTheme ? '56, 189, 248' : '111, 90, 60';
      const lineAlpha = isDarkTheme ? (inHero ? 0.24 : 0.16) : (inHero ? 0.12 : 0.09);
      const dotBaseAlpha = isDarkTheme ? (inHero ? 0.36 : 0.25) : (inHero ? 0.20 : 0.15);
      const mouseBase = isDarkTheme ? '0, 240, 188' : '232, 105, 44';

      for (let i = 0; i < nodes.length; i++) {
        const a = nodes[i];
        a.x += a.vx;
        a.y += a.vy - stepScroll * a.depth;

        if (a.x < -10) a.x = w + 10;
        else if (a.x > w + 10) a.x = -10;
        if (a.y < -12) a.y = h + 12;
        else if (a.y > h + 12) a.y = -12;

        const alpha = dotBaseAlpha + a.depth * (inHero ? 0.30 : 0.18);
        ctx.beginPath();
        ctx.arc(a.x, a.y, a.r, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(' + dotRgb + ', ' + alpha.toFixed(2) + ')';
        ctx.fill();

        for (let j = i + 1; j < nodes.length; j++) {
          const b = nodes[j];
          const dx = a.x - b.x;
          const dy = a.y - b.y;
          const dSq = dx * dx + dy * dy;
          if (dSq < maxDistSq) {
            const ratio = 1 - Math.sqrt(dSq) / maxDist;
            ctx.beginPath();
            ctx.moveTo(a.x, a.y);
            ctx.lineTo(b.x, b.y);
            ctx.strokeStyle = 'rgba(' + lineBase + ', ' + (lineAlpha * ratio).toFixed(3) + ')';
            ctx.lineWidth = 0.85;
            ctx.stroke();
          }
        }

        if (!isMobile) {
          const mdx = a.x - mouse.x;
          const mdy = a.y - mouse.y;
          const mdSq = mdx * mdx + mdy * mdy;
          if (mdSq < mouseDistSq) {
            const mRatio = 1 - Math.sqrt(mdSq) / 155;
            ctx.beginPath();
            ctx.moveTo(a.x, a.y);
            ctx.lineTo(mouse.x, mouse.y);
            ctx.strokeStyle = 'rgba(' + mouseBase + ', ' + (0.28 * mRatio).toFixed(3) + ')';
            ctx.lineWidth = 1.0;
            ctx.stroke();
          }
        }
      }
    }

    function updatePauseState() {
      const shouldPause = document.hidden || Boolean(window.__mzModalOpen);
      if (shouldPause && !paused) {
        paused = true;
        if (rafId) { cancelAnimationFrame(rafId); rafId = null; }
      } else if (!shouldPause && paused) {
        paused = false;
        rafId = requestAnimationFrame(frame);
      }
    }

    document.addEventListener('visibilitychange', updatePauseState);
    window.addEventListener('mz-modal-toggle', updatePauseState);

    rafId = requestAnimationFrame(frame);
  };

  if ('requestIdleCallback' in window) {
    requestIdleCallback(startGlobalParticles, { timeout: 600 });
  } else {
    window.addEventListener('load', startGlobalParticles);
  }
})();
