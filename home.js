// Before/After Slider
    const slider = document.getElementById('baSlider');
    const before = document.getElementById('baBefore');
    const handle = document.getElementById('baHandle');
    let dragging = false;

    function setSlider(pct) {
      pct = Math.max(3, Math.min(97, pct));
      before.style.clipPath = `inset(0 ${100 - pct}% 0 0)`;
      handle.style.left = pct + '%';
    }
    setSlider(50);

    slider.addEventListener('pointerdown', e => {
      dragging = true;
      slider.setPointerCapture(e.pointerId);
      move(e);
    });
    slider.addEventListener('pointermove', e => { if (dragging) move(e); });
    slider.addEventListener('pointerup', () => { dragging = false; });
    slider.addEventListener('pointerleave', () => { dragging = false; });

    function move(e) {
      const r = slider.getBoundingClientRect();
      setSlider(((e.clientX - r.left) / r.width) * 100);
    }

    // Contact form (Formspree AJAX submit — stays on page)
    async function submitForm(e) {
      e.preventDefault();
      const form = e.target;
      const btn = document.getElementById('submitBtn');
      const status = document.getElementById('formStatus');
      status.className = 'form-status';
      status.textContent = '';

      // Guard against the unconfigured placeholder endpoint
      if (form.action.includes('YOUR_FORM_ID')) {
        status.className = 'form-status error';
        status.textContent = 'Form not configured yet — add your Formspree ID. (See setup notes.)';
        return false;
      }

      btn.disabled = true;
      btn.textContent = 'Sending…';
      try {
        const res = await fetch(form.action, {
          method: 'POST',
          body: new FormData(form),
          headers: { Accept: 'application/json' }
        });
        if (res.ok) {
          form.reset();
          status.className = 'form-status success';
          status.textContent = "Thanks — we've got it. We'll reply within one business day.";
        } else {
          throw new Error('Submission failed');
        }
      } catch (err) {
        status.className = 'form-status error';
        status.textContent = 'Something went wrong. Please email us at hello@clicktstudio.com.';
      } finally {
        btn.disabled = false;
        btn.textContent = 'Send & get a fixed quote →';
      }
      return false;
    }

    // FAQ accordion
    function toggleFaq(btn) {
      const item = btn.closest('.faq-item');
      const wasOpen = item.classList.contains('open');
      document.querySelectorAll('.faq-item').forEach(i => {
        i.classList.remove('open');
        i.querySelector('.faq-toggle').textContent = '+';
      });
      if (!wasOpen) {
        item.classList.add('open');
        item.querySelector('.faq-toggle').textContent = '−';
      }
    }

// ===================== GSAP ANIMATIONS =====================
    // Guard: if the CDN failed to load, leave the page fully visible & static.
    if (window.gsap) {
      const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      if (gsap.registerPlugin) gsap.registerPlugin(
        ...[window.ScrollTrigger, window.SplitText].filter(Boolean)
      );

      if (reduceMotion) {
        // Respect reduced-motion: no movement, everything stays as authored.
      } else {
        // ---- Hero entrance (playful pop) ----
        const tl = gsap.timeline({ defaults: { ease: 'back.out(1.6)' } });

        // Headline splits into characters for a springy per-letter reveal.
        const h1 = document.querySelector('h1');
        if (h1 && window.SplitText) {
          const split = new SplitText(h1, { type: 'words,chars' });
          tl.from('.hero-eyebrow', { y: 30, opacity: 0, duration: 0.6 })
            .from(split.chars, {
              y: 55, opacity: 0, rotation: 8, duration: 0.6,
              stagger: 0.025, ease: 'back.out(2.2)'
            }, '-=0.2');
        } else {
          tl.from(['.hero-eyebrow', 'h1'].filter(s => document.querySelector(s)),
            { y: 40, opacity: 0, duration: 0.7, stagger: 0.12 });
        }

        tl.from(['.hero-sub', '.hero-btns', '.hero-visual'].filter(s => document.querySelector(s)),
            { y: 40, opacity: 0, duration: 0.7, stagger: 0.12 }, '-=0.3')
          .from('.stat-chip', {
            y: 30, opacity: 0, scale: 0.8, duration: 0.55,
            stagger: 0.08, ease: 'back.out(2)'
          }, '-=0.35');

        // Failsafe: if the entrance never starts (e.g. tab loaded in background),
        // snap the hero to its final, fully-visible state so nothing stays hidden.
        setTimeout(() => { if (tl.progress() === 0) tl.progress(1); }, 2500);

        // ---- Scroll reveals ----
        const revealGroups = [
          '.eyebrow', 'h2', '.price-card', '.extra-card',
          '.included-item', '.step', '.faq-item'
        ];
        revealGroups.forEach(sel => {
          gsap.utils.toArray(sel).forEach(el => {
            gsap.from(el, {
              scrollTrigger: { trigger: el, start: 'top 86%', once: true },
              y: 46, opacity: 0, duration: 0.65, ease: 'back.out(1.4)'
            });
          });
        });

        // ---- Playful accents ----
        // Parallax drift on the hero logo circle as you scroll past the hero.
        if (document.querySelector('.hero-visual')) {
          gsap.to('.hero-visual', {
            yPercent: 18, ease: 'none',
            scrollTrigger: { trigger: '#top', start: 'top top', end: 'bottom top', scrub: 1 }
          });
        }

        // Springy button hovers.
        document.querySelectorAll('.btn-primary, .btn-secondary, .nav-cta, .form-submit')
          .forEach(btn => {
            btn.addEventListener('mouseenter', () =>
              gsap.to(btn, { scale: 1.06, duration: 0.3, ease: 'back.out(3)' }));
            btn.addEventListener('mouseleave', () =>
              gsap.to(btn, { scale: 1, duration: 0.3, ease: 'power2.out' }));
          });

        // Recalculate triggers once fonts/images settle.
        window.addEventListener('load', () => ScrollTrigger && ScrollTrigger.refresh());
      }
    }