<?php
/**
 * Template Name: Clickt — Pricing
 *
 * Standalone full-page template for the Clickt Studio child theme.
 * Bypasses the Bricks builder and renders the hand-built markup directly.
 * Assets (fonts, CSS, GSAP, page JS) are enqueued from functions.php,
 * conditionally per template, and output via wp_head()/wp_footer().
 *
 * @package ClicktStudioChild
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- NAV -->
  <header>
    <div class="nav-inner">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
        <span class="logo-word">
          <span class="pink">clic</span>
          <span class="logo-dot"><span class="ring"></span><span class="center"></span></span>
          <span class="pink">t</span>
        </span>
        <span class="logo-sub">studio</span>
      </a>
      <button class="nav-mobile-toggle" onclick="document.querySelector('nav').classList.toggle('open')">
        <span></span><span></span><span></span>
      </button>
      <nav>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>#services">What we do</a>
        <a href="#pricing" style="color:var(--pink)">Pricing</a>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>#process">Process</a>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>#faq">FAQ</a>
        <a href="#quote" class="nav-cta">Get a quote</a>
      </nav>
    </div>
  </header>

  <!-- PAGE HERO -->
  <section class="page-hero">
    <svg class="page-hero-deco1" width="54" height="54" viewBox="-50 -50 100 100">
      <path d="M0 -48 C7 -16 16 -7 48 0 C16 7 7 16 0 48 C-7 16 -16 7 -48 0 C-16 -7 -7 -16 0 -48 Z" fill="#FFC23C"/>
    </svg>
    <svg class="page-hero-deco2" width="40" height="40" viewBox="-50 -50 100 100">
      <g fill="#ED3F8C">
        <ellipse rx="16" ry="27" cy="-22"/><ellipse rx="16" ry="27" cy="-22" transform="rotate(72)"/>
        <ellipse rx="16" ry="27" cy="-22" transform="rotate(144)"/><ellipse rx="16" ry="27" cy="-22" transform="rotate(216)"/>
        <ellipse rx="16" ry="27" cy="-22" transform="rotate(288)"/>
      </g>
      <circle r="13" fill="#F26321"/>
    </svg>
    <p class="hero-eyebrow">Pricing</p>
    <h1>Simple, per-page, <em>no guesswork.</em></h1>
    <p class="hero-sub">You know exactly what you're getting and exactly what it costs — before we start anything.</p>
  </section>

  <!-- MARQUEE -->
  <div class="marquee-band">
    <div class="marquee-track">
      <span>$250 / page</span><span class="star">✦</span>
      <span>Fixed price</span><span class="star">✦</span>
      <span>No retainer</span><span class="star">✦</span>
      <span>1 revision included</span><span class="star">✦</span>
      <span>$250 / page</span><span class="star">✦</span>
      <span>Fixed price</span><span class="star">✦</span>
      <span>No retainer</span><span class="star">✦</span>
      <span>1 revision included</span><span class="star">✦</span>
    </div>
  </div>

  <!-- PRICE CALCULATOR -->
  <section class="calc-section">
    <p class="section-eyebrow">Estimate</p>
    <h2 class="section-h2" style="color:var(--cream)">Build your <em>quote.</em></h2>
    <div class="calc-grid">
      <div class="calc-controls">
        <div class="calc-row">
          <div class="calc-label">Standard pages<small>Home, About, Services, Contact, etc.</small></div>
          <div class="calc-stepper">
            <button onclick="updateCalc('standard', -1)">−</button>
            <span class="count" id="standardCount">3</span>
            <button onclick="updateCalc('standard', 1)">+</button>
          </div>
        </div>
        <div class="calc-row">
          <div class="calc-label">Product pages<small>E-commerce PDPs</small></div>
          <div class="calc-stepper">
            <button onclick="updateCalc('product', -1)">−</button>
            <span class="count" id="productCount">0</span>
            <button onclick="updateCalc('product', 1)">+</button>
          </div>
        </div>
        <div class="calc-row">
          <div class="calc-label">Platform<small>Shopify or WooCommerce system pages</small></div>
          <select class="calc-select" id="platformSelect" onchange="renderCalc()">
            <option value="0">None</option>
            <option value="0">Shopify (included)</option>
            <option value="1000">WooCommerce (+$1,000)</option>
          </select>
        </div>
        <div class="calc-row">
          <div class="calc-label">SEO setup<small>Technical + on-page, per page</small></div>
          <div class="calc-stepper">
            <button onclick="updateCalc('seo', -1)">−</button>
            <span class="count" id="seoCount">0</span>
            <button onclick="updateCalc('seo', 1)">+</button>
          </div>
        </div>
      </div>

      <div class="calc-result" id="calcResult">
        <p class="calc-result-label">Estimated total</p>
        <div class="calc-total" id="calcTotal">$750</div>
        <p class="calc-breakdown" id="calcBreakdown">3 pages × $250</p>
        <div id="calcLines"></div>
        <a href="mailto:hello@clicktstudio.com?subject=Website%20Quote%20Request" class="calc-cta">Get your exact quote →</a>
        <p class="calc-note">This is an estimate. We'll confirm the final scope and price before anything begins.</p>
      </div>
    </div>
  </section>

  <!-- FULL PRICING TABLE -->
  <section class="pricing-section" id="pricing">
    <p class="section-eyebrow">All rates</p>
    <h2 class="section-h2" style="color:var(--cream)">Everything, <em>laid out.</em></h2>
    <div class="pricing-cards">
      <div class="price-card">
        <div class="price-card-top" style="background:var(--pink)"></div>
        <p class="price-card-type" style="color:var(--pink)">Standard pages</p>
        <div class="price-amount"><span class="price-big">$250</span><span class="price-per">/ page</span></div>
        <p class="price-desc">Design and development included — everything needed to ship a polished page.</p>
        <ul class="price-includes">
          <li><span class="check" style="background:rgba(237,63,140,0.1)"><svg width="11" height="11" viewBox="0 0 12 12"><polyline points="2,6 5,9 10,3" stroke="#ED3F8C" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Custom design, built to your brand</li>
          <li><span class="check" style="background:rgba(237,63,140,0.1)"><svg width="11" height="11" viewBox="0 0 12 12"><polyline points="2,6 5,9 10,3" stroke="#ED3F8C" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Fully responsive — mobile & desktop</li>
          <li><span class="check" style="background:rgba(237,63,140,0.1)"><svg width="11" height="11" viewBox="0 0 12 12"><polyline points="2,6 5,9 10,3" stroke="#ED3F8C" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg></span>One revision round included</li>
          <li><span class="check" style="background:rgba(237,63,140,0.1)"><svg width="11" height="11" viewBox="0 0 12 12"><polyline points="2,6 5,9 10,3" stroke="#ED3F8C" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Performance optimized</li>
        </ul>
      </div>
      <div class="price-card">
        <div class="price-card-top" style="background:var(--orange)"></div>
        <p class="price-card-type" style="color:var(--orange)">E-commerce product pages</p>
        <div class="price-amount"><span class="price-big">$350</span><span class="price-per">/ page</span></div>
        <p class="price-desc">Everything in a standard page, plus updating your product images for a clean, consistent PDP.</p>
        <ul class="price-includes">
          <li><span class="check" style="background:rgba(242,99,33,0.1)"><svg width="11" height="11" viewBox="0 0 12 12"><polyline points="2,6 5,9 10,3" stroke="#F26321" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Everything in standard pages</li>
          <li><span class="check" style="background:rgba(242,99,33,0.1)"><svg width="11" height="11" viewBox="0 0 12 12"><polyline points="2,6 5,9 10,3" stroke="#F26321" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Product image refresh & styling</li>
          <li><span class="check" style="background:rgba(242,99,33,0.1)"><svg width="11" height="11" viewBox="0 0 12 12"><polyline points="2,6 5,9 10,3" stroke="#F26321" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Cart & checkout flow optimized</li>
          <li><span class="check" style="background:rgba(242,99,33,0.1)"><svg width="11" height="11" viewBox="0 0 12 12"><polyline points="2,6 5,9 10,3" stroke="#F26321" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Consistent PDP template</li>
        </ul>
      </div>
    </div>
    <div class="extras-grid">
      <div class="extra-card">
        <h3>Platform pages</h3>
        <p>Thank-you, out-of-stock, and other system pages.</p>
        <div class="extra-row"><span class="extra-name">Shopify</span><span class="badge-included">Included</span></div>
        <div class="extra-row"><span class="extra-name">WooCommerce</span><span class="extra-price">$1,000</span></div>
        <p class="extra-note">WooCommerce platform pages take more work to rebuild.</p>
      </div>
      <div class="extra-card">
        <h3>Revisions</h3>
        <p>We refine until it's right.</p>
        <div class="extra-row"><span class="extra-name">First revision, every page</span><span class="badge-included">Included</span></div>
        <div class="extra-row"><span class="extra-name">Additional changes</span><span><span class="extra-price">$150</span><span class="extra-rate"> / hr</span></span></div>
        <p class="extra-note">No meter running in the background — extra work is only ever by your go-ahead.</p>
      </div>
      <div class="extra-card">
        <h3>SEO setup</h3>
        <p>Technical and on-page foundations, per page.</p>
        <div class="extra-row"><span class="extra-name">On-page SEO</span><span class="badge-included">Included</span></div>
        <div class="extra-row"><span class="extra-name">Technical SEO audit</span><span class="extra-price">Custom</span></div>
        <p class="extra-note">We handle metadata, structure, and crawlability — not blog content or copywriting.</p>
      </div>
    </div>
  </section>

  <!-- WHAT'S INCLUDED -->
  <section class="included-section">
    <div class="included-box">
      <p class="included-eyebrow">What's always included</p>
      <h2 class="section-h2" style="color:var(--cream);margin-bottom:clamp(32px,4vw,48px);">Every page. <em style="color:var(--lime)">No exceptions.</em></h2>
      <div class="included-grid">
        <div class="included-item">
          <div class="included-icon" style="background:rgba(255,194,60,0.2)">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#FFC23C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
          </div>
          <h4>Custom layout</h4>
          <p>Designed specifically for your brand — not a template.</p>
        </div>
        <div class="included-item">
          <div class="included-icon" style="background:rgba(188,224,90,0.2)">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#BCE05A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/></svg>
          </div>
          <h4>Mobile responsive</h4>
          <p>Looks sharp on every screen size, every device.</p>
        </div>
        <div class="included-item">
          <div class="included-icon" style="background:rgba(237,63,140,0.2)">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ED3F8C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 4 14h6l-1 8 9-12h-6l1-8z"/></svg>
          </div>
          <h4>Fast load</h4>
          <p>Clean code and optimised assets — average 1.2s load.</p>
        </div>
        <div class="included-item">
          <div class="included-icon" style="background:rgba(242,99,33,0.2)">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#F26321" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
          </div>
          <h4>On-page SEO</h4>
          <p>Titles, meta, headings, and internal links — set up right.</p>
        </div>
        <div class="included-item">
          <div class="included-icon" style="background:rgba(31,169,140,0.2)">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#1FA98C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          </div>
          <h4>One revision</h4>
          <p>Included with every page. We refine until it's right.</p>
        </div>
        <div class="included-item">
          <div class="included-icon" style="background:rgba(107,79,176,0.2)">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#6B4FB0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          </div>
          <h4>Clear communication</h4>
          <p>Updates at every step. No radio silence, no guessing.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- COMPARISON TABLE -->
  <section class="compare-section">
    <p class="section-eyebrow">Why Clickt</p>
    <h2 class="section-h2" style="color:var(--cream)">How we stack <em>up.</em></h2>
    <div style="overflow-x:auto">
      <table class="compare-table">
        <thead>
          <tr>
            <th style="width:40%"></th>
            <th class="col-us">Clickt Studio</th>
            <th>Agency</th>
            <th>Freelancer</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="feature-name">Fixed per-page pricing</td>
            <td class="col-us"><span class="yes">✓</span></td>
            <td><span class="no">✗</span></td>
            <td><span class="sometimes">Sometimes</span></td>
          </tr>
          <tr>
            <td class="feature-name">Design + dev in one</td>
            <td class="col-us"><span class="yes">✓</span></td>
            <td><span class="yes">✓</span></td>
            <td><span class="sometimes">Varies</span></td>
          </tr>
          <tr>
            <td class="feature-name">No retainer required</td>
            <td class="col-us"><span class="yes">✓</span></td>
            <td><span class="no">✗</span></td>
            <td><span class="yes">✓</span></td>
          </tr>
          <tr>
            <td class="feature-name">4-week turnaround</td>
            <td class="col-us"><span class="yes">✓</span></td>
            <td><span class="no">✗</span></td>
            <td><span class="sometimes">Varies</span></td>
          </tr>
          <tr>
            <td class="feature-name">Revision included</td>
            <td class="col-us"><span class="yes">✓</span></td>
            <td><span class="sometimes">Sometimes</span></td>
            <td><span class="sometimes">Sometimes</span></td>
          </tr>
          <tr>
            <td class="feature-name">SEO foundations</td>
            <td class="col-us"><span class="yes">✓</span></td>
            <td><span class="yes">✓</span></td>
            <td><span class="sometimes">Varies</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>

  <!-- CTA -->
  <section id="quote">
    <div class="cta-box">
      <svg width="50" height="50" viewBox="-50 -50 100 100" style="position:absolute;top:40px;left:8%;animation:bob 6s ease-in-out infinite;--r:-10deg;">
        <g fill="#FFC23C"><ellipse rx="16" ry="27" cy="-22"/><ellipse rx="16" ry="27" cy="-22" transform="rotate(72)"/><ellipse rx="16" ry="27" cy="-22" transform="rotate(144)"/><ellipse rx="16" ry="27" cy="-22" transform="rotate(216)"/><ellipse rx="16" ry="27" cy="-22" transform="rotate(288)"/></g>
        <circle r="13" fill="#ED3F8C"/>
      </svg>
      <svg width="38" height="38" viewBox="-50 -50 100 100" style="position:absolute;bottom:46px;right:10%;animation:bob 5s ease-in-out infinite .5s;--r:12deg;">
        <path d="M0 -48 C7 -16 16 -7 48 0 C16 7 7 16 0 48 C-7 16 -16 7 -48 0 C-16 -7 -7 -16 0 -48 Z" fill="#BCE05A"/>
      </svg>
      <p class="cta-eyebrow">Ready to redesign?</p>
      <h2>Send your site, get a <em>fixed quote.</em></h2>
      <p class="cta-sub">Send us your current site and we'll come back with a clear page count and a fixed price — no pressure, no jargon.</p>
      <form class="contact-form" action="https://formspree.io/f/YOUR_FORM_ID" method="POST" onsubmit="return submitForm(event)">
        <div class="form-row">
          <div class="form-field">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" placeholder="Your name" required>
          </div>
          <div class="form-field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="you@company.com" required>
          </div>
        </div>
        <div class="form-field">
          <label for="website">Current website</label>
          <input type="url" id="website" name="website" placeholder="https://yoursite.com">
        </div>
        <div class="form-field">
          <label for="message">What would you like to improve?</label>
          <textarea id="message" name="message" placeholder="Tell us what's not working, roughly how many pages you have, and where you'd like it to go." required></textarea>
        </div>
        <button type="submit" class="form-submit" id="submitBtn">Send &amp; get a fixed quote →</button>
        <div class="form-status" id="formStatus"></div>
        <p class="form-alt">Prefer email? Reach us at <a href="mailto:hello@clicktstudio.com">hello@clicktstudio.com</a></p>
      </form>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <div class="footer-inner">
      <div class="footer-top">
        <div class="footer-brand">
          <div class="footer-logo">
            <span style="color:#FF8FA3">clic</span>
            <span class="logo-dot"><span class="ring"></span><span class="center"></span></span>
            <span style="color:#FF8FA3">t</span>
            <span style="font-size:0.3em;font-weight:500;letter-spacing:0.5em;text-transform:uppercase;color:rgba(252,238,218,0.5);margin-left:0.7em;padding-bottom:0.2em;font-family:'Fredoka',sans-serif;">studio</span>
          </div>
          <p class="footer-tagline">A design &amp; build studio for companies who are done apologizing for their website.</p>
        </div>
        <div class="footer-links">
          <div class="footer-col">
            <span class="footer-col-title">Studio</span>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>#services">What we do</a>
            <a href="#pricing">Pricing</a>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>#process">Process</a>
          </div>
          <div class="footer-col">
            <span class="footer-col-title">Elsewhere</span>
            <a href="#">Instagram</a>
            <a href="#">LinkedIn</a>
            <a href="mailto:hello@clicktstudio.com">Email</a>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <span>© 2026 Clickt Studio. All rights reserved.</span>
        <span class="footer-tagline-end">Your first draft was fine. This one's better.</span>
      </div>
    </div>
  </footer>

<?php wp_footer(); ?>
</body>
</html>
