// Contact form (Formspree AJAX submit — stays on page)
    async function submitForm(e) {
      e.preventDefault();
      const form = e.target;
      const btn = document.getElementById('submitBtn');
      const status = document.getElementById('formStatus');
      status.className = 'form-status';
      status.textContent = '';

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

    const state = { standard: 3, product: 0, seo: 0 };

    function updateCalc(key, delta) {
      state[key] = Math.max(0, state[key] + delta);
      document.getElementById(key + 'Count').textContent = state[key];
      renderCalc();
    }

    function renderCalc() {
      const platformVal = parseInt(document.getElementById('platformSelect').value) || 0;
      const stdTotal = state.standard * 250;
      const prodTotal = state.product * 350;
      const seoTotal = state.seo * 75;
      const total = stdTotal + prodTotal + platformVal + seoTotal;

      document.getElementById('calcTotal').textContent = '$' + total.toLocaleString();

      const parts = [];
      if (state.standard) parts.push(state.standard + ' standard × $250');
      if (state.product) parts.push(state.product + ' product × $350');
      document.getElementById('calcBreakdown').textContent = parts.join(', ') || 'Add pages above';

      const lines = [];
      if (state.standard) lines.push([state.standard + ' standard page' + (state.standard > 1 ? 's' : ''), '$' + stdTotal.toLocaleString()]);
      if (state.product) lines.push([state.product + ' product page' + (state.product > 1 ? 's' : ''), '$' + prodTotal.toLocaleString()]);
      if (platformVal) lines.push(['WooCommerce platform', '$' + platformVal.toLocaleString()]);
      if (state.seo) lines.push([state.seo + ' page SEO setup', '$' + seoTotal.toLocaleString()]);
      lines.push(['__total', '$' + total.toLocaleString()]);

      document.getElementById('calcLines').innerHTML = lines.map(([n, v]) =>
        n === '__total'
          ? `<div class="calc-line total-line"><span class="lname">Estimated total</span><span class="lval">${v}</span></div>`
          : `<div class="calc-line"><span class="lname">${n}</span><span class="lval">${v}</span></div>`
      ).join('');
    }

    renderCalc();

// ===================== GSAP ANIMATIONS =====================
    if (window.gsap) {
      const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (gsap.registerPlugin) gsap.registerPlugin(
        ...[window.ScrollTrigger, window.SplitText].filter(Boolean)
      );

      if (!reduceMotion) {
        // ---- Hero entrance (playful pop) ----
        const tl = gsap.timeline({ defaults: { ease: 'back.out(1.6)' } });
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
        tl.from('.hero-sub', { y: 40, opacity: 0, duration: 0.7 }, '-=0.3');

        // Failsafe: snap hero to final visible state if the entrance never starts.
        setTimeout(() => { if (tl.progress() === 0) tl.progress(1); }, 2500);

        // ---- Scroll reveals ----
        ['.eyebrow', 'h2', '.calc-row', '.price-card', '.extra-card', '.included-item']
          .forEach(sel => {
            gsap.utils.toArray(sel).forEach(el => {
              gsap.from(el, {
                scrollTrigger: { trigger: el, start: 'top 86%', once: true },
                y: 46, opacity: 0, duration: 0.65, ease: 'back.out(1.4)'
              });
            });
          });

        // ---- Springy button hovers ----
        document.querySelectorAll('.nav-cta, .calc-cta, .form-submit, .btn-primary')
          .forEach(btn => {
            btn.addEventListener('mouseenter', () =>
              gsap.to(btn, { scale: 1.06, duration: 0.3, ease: 'back.out(3)' }));
            btn.addEventListener('mouseleave', () =>
              gsap.to(btn, { scale: 1, duration: 0.3, ease: 'power2.out' }));
          });

        window.addEventListener('load', () => ScrollTrigger && ScrollTrigger.refresh());
      }
    }