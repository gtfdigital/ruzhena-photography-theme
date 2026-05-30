(function () {
  'use strict';

  const hero   = document.getElementById('hero');
  const dot    = document.getElementById('dot');
  const layers = [...document.querySelectorAll('.layer')];

  if (!hero) return;

  // Cache each card's baseline CSS transform (preserves the rotation set in CSS)
  const cards = [...document.querySelectorAll('.card')].map((el) => {
    const cs = getComputedStyle(el).transform;
    return { el, base: cs === 'none' ? '' : cs };
  });

  let targetX = 0, targetY = 0;
  let currX   = 0, currY   = 0;
  let rafId   = null;

  function onMove(e) {
    const rect = hero.getBoundingClientRect();
    targetX = (e.clientX - rect.left)  / rect.width  - 0.5;
    targetY = (e.clientY - rect.top)   / rect.height - 0.5;

    if (dot) {
      dot.style.left = e.clientX + 'px';
      dot.style.top  = e.clientY + 'px';
    }

    if (!rafId) rafId = requestAnimationFrame(tick);
  }

  function tick() {
    currX += (targetX - currX) * 0.08;
    currY += (targetY - currY) * 0.08;

    layers.forEach((l) => {
      const d  = parseFloat(l.dataset.depth || '1');
      const tx = -currX * 40 * d;
      const ty = -currY * 30 * d;
      const rx =  currY * 3 * Math.min(1, d * 0.6);
      const ry = -currX * 4 * Math.min(1, d * 0.6);
      l.style.transform = `translate3d(${tx}px, ${ty}px, 0) rotateX(${rx}deg) rotateY(${ry}deg)`;
    });

    // Give each card a subtle counter-tilt so they feel like physical prints
    cards.forEach(({ el, base }, i) => {
      const seed  = (i % 3) - 1; // -1, 0, 1
      const extra = `translateZ(0) rotateZ(${currX * seed * 1.2}deg)`;
      el.style.transform = `${base} ${extra}`;
    });

    if (Math.abs(targetX - currX) > 0.001 || Math.abs(targetY - currY) > 0.001) {
      rafId = requestAnimationFrame(tick);
    } else {
      rafId = null;
    }
  }

  hero.addEventListener('mousemove', onMove);
  hero.addEventListener('mouseleave', () => {
    targetX = 0;
    targetY = 0;
    if (!rafId) rafId = requestAnimationFrame(tick);
  });

  // Cursor hover state — brighten dot + expand ring over interactive elements
  document.querySelectorAll('.nav .links a, .nav .cta').forEach((el) => {
    el.addEventListener('mouseenter', () => dot && dot.classList.add('is-hover'));
    el.addEventListener('mouseleave', () => dot && dot.classList.remove('is-hover'));
  });

  // Device-orientation fallback for touch/mobile
  window.addEventListener('deviceorientation', (e) => {
    if (e.beta == null || e.gamma == null) return;
    targetX = Math.max(-0.5, Math.min(0.5, (e.gamma || 0) / 60));
    targetY = Math.max(-0.5, Math.min(0.5, (e.beta  || 0) / 60));
    if (!rafId) rafId = requestAnimationFrame(tick);
  });
})();
