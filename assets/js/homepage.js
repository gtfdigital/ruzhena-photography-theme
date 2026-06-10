/* ===================================================================
   Ruzhena Photography — Homepage Script
   - Full-page custom cursor (gold dot, on-light detection)
   - Parallax hero (mouse + device orientation + scroll fade)
   - IntersectionObserver scroll reveals
   - Steps accordion (mobile)
   =================================================================== */

(function () {
  'use strict';

  // ------------------------------------------------------------------
  // Custom cursor — full page
  // ------------------------------------------------------------------
  const dot = document.getElementById('dot');
  if (dot) {
    let cursorRAF = null;
    let mx = 0, my = 0;

    function moveCursor(e) {
      mx = e.clientX;
      my = e.clientY;
      if (!cursorRAF) {
        cursorRAF = requestAnimationFrame(function () {
          dot.style.left    = mx + 'px';
          dot.style.top     = my + 'px';
          dot.style.opacity = '1';

          // Detect cream/light section under the cursor and recolor
          const under = document.elementFromPoint(mx, my);
          if (under) {
            const lightHost = under.closest('.section--cream');
            dot.classList.toggle('on-light', !!lightHost);
          }
          cursorRAF = null;
        });
      }
    }

    document.addEventListener('mousemove', moveCursor);
    document.addEventListener('mouseleave', function () {
      dot.style.opacity = '0';
    });

    // Hover state on all interactive elements
    const hoverSel = 'a, button, summary, .price, .g, .review, .step';
    document.querySelectorAll(hoverSel).forEach(function (el) {
      el.addEventListener('mouseenter', function () { dot.classList.add('is-hover'); });
      el.addEventListener('mouseleave', function () { dot.classList.remove('is-hover'); });
    });
  }


  // ------------------------------------------------------------------
  // Parallax hero
  // ------------------------------------------------------------------
  const hero = document.getElementById('hero');
  if (hero) {
    const layers = Array.from(hero.querySelectorAll('.layer'));
    const cards  = Array.from(hero.querySelectorAll('.card')).map(function (el) {
      const cs = getComputedStyle(el).transform;
      return { el: el, base: cs === 'none' ? '' : cs };
    });

    let targetX = 0, targetY = 0;
    let currX   = 0, currY   = 0;
    let rafId   = null;

    function onMove(e) {
      const rect = hero.getBoundingClientRect();
      targetX = (e.clientX - rect.left) / rect.width  - 0.5;
      targetY = (e.clientY - rect.top)  / rect.height - 0.5;
      if (!rafId) rafId = requestAnimationFrame(tick);
    }

    function tick() {
      currX += (targetX - currX) * 0.08;
      currY += (targetY - currY) * 0.08;

      layers.forEach(function (l) {
        var d  = parseFloat(l.dataset.depth || '1');
        var tx = -currX * 40 * d;
        var ty = -currY * 30 * d;
        var rx =  currY * 3 * Math.min(1, d * 0.6);
        var ry = -currX * 4 * Math.min(1, d * 0.6);
        l.style.transform = 'translate3d(' + tx + 'px, ' + ty + 'px, 0) rotateX(' + rx + 'deg) rotateY(' + ry + 'deg)';
      });

      cards.forEach(function (card, i) {
        var seed  = (i % 3) - 1;
        var extra = 'translateZ(0) rotateZ(' + (currX * seed * 1.2) + 'deg)';
        card.el.style.transform = card.base + ' ' + extra;
      });

      if (Math.abs(targetX - currX) > 0.001 || Math.abs(targetY - currY) > 0.001) {
        rafId = requestAnimationFrame(tick);
      } else {
        rafId = null;
      }
    }

    hero.addEventListener('mousemove', onMove);
    hero.addEventListener('mouseleave', function () {
      targetX = 0;
      targetY = 0;
      if (!rafId) rafId = requestAnimationFrame(tick);
    });

    window.addEventListener('deviceorientation', function (e) {
      if (e.beta == null || e.gamma == null) return;
      targetX = Math.max(-0.5, Math.min(0.5, (e.gamma || 0) / 60));
      targetY = Math.max(-0.5, Math.min(0.5, (e.beta  || 0) / 60));
      if (!rafId) rafId = requestAnimationFrame(tick);
    });

    // Scroll-fade: hero title fades and rises as user scrolls past the hero
    window.addEventListener('scroll', function () {
      var y = window.scrollY;
      var h = hero.offsetHeight;
      var p = Math.min(1, y / h);
      var titleWrap = hero.querySelector('.title-wrap');
      if (titleWrap) {
        titleWrap.style.opacity   = String(1 - p * 1.2);
        titleWrap.style.transform = 'translateY(' + (-p * 80) + 'px)';
      }
    }, { passive: true });
  }


  // ------------------------------------------------------------------
  // Scroll reveals — IntersectionObserver
  // ------------------------------------------------------------------
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        var delay = parseInt(entry.target.dataset.delay || '0', 10);
        setTimeout(function () {
          entry.target.classList.add('in');
        }, delay);
        io.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

  document.querySelectorAll('.reveal').forEach(function (el) {
    io.observe(el);
  });


  // ------------------------------------------------------------------
  // Steps accordion (mobile) — always bind, CSS controls visibility
  // ------------------------------------------------------------------
  var steps = document.querySelectorAll('.step');
  steps.forEach(function (step, i) {
    if (i === 0) step.classList.add('is-open');
    step.addEventListener('click', function () {
      step.classList.toggle('is-open');
    });
  });

})();
