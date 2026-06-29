<?php
/**
 * Template Name: Clickt — Home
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
      <a href="#top" class="logo">
        <span class="logo-word">
          <span class="pink">clic</span>
          <span class="logo-dot"><span class="ring"></span><span class="center"></span></span>
          <span class="pink">t</span>
        </span>
        <span class="logo-sub">studio</span>
      </a>
      <button class="nav-mobile-toggle" aria-label="Menu" onclick="document.querySelector('nav').classList.toggle('open')">
        <span></span><span></span><span></span>
      </button>
      <nav>
        <a href="#services">What we do</a>
        <a href="#pricing">Pricing</a>
        <a href="#process">Process</a>
        <a href="#faq">FAQ</a>
        <a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>" class="nav-cta">Get a quote</a>
      </nav>
    </div>
  </header>

  <!-- HERO -->
  <section id="top">
    <svg class="hero-deco" width="58" height="58" viewBox="-50 -50 100 100">
      <path d="M0 -48 C7 -16 16 -7 48 0 C16 7 7 16 0 48 C-7 16 -16 7 -48 0 C-16 -7 -7 -16 0 -48 Z" fill="#FFC23C"/>
    </svg>
    <div class="hero-grid">
      <div>
        <p class="hero-eyebrow">Website redesign &amp; rebuild</p>
        <h1>Your site, rebuilt <em>better.</em></h1>
        <p class="hero-sub">We redesign websites that look dated, convert poorly, or just don't feel like you anymore. Clean design, solid development, transparent pricing.</p>
        <div class="hero-btns">
          <a href="#quote" class="btn-primary">Get a quote →</a>
          <a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>" class="btn-secondary">See pricing</a>
        </div>
      </div>
      <div class="hero-visual">
        <div class="hero-circle-wrap">
          <div class="hero-circle">
            <div class="hero-logo-big">
              <div class="hero-logo-text">
                <span>clic</span>
                <span class="logo-dot" style="font-size:clamp(56px,9vw,104px);">
                  <span class="ring"></span>
                  <span class="center"></span>
                </span>
                <span>t</span>
              </div>
              <span class="hero-logo-studio">studio</span>
            </div>
          </div>
          <div class="spinning-badge">
            <svg class="spin-ring" width="112" height="112" viewBox="0 0 120 120">
              <defs><path id="cir" d="M60,60 m-43,0 a43,43 0 1,1 86,0 a43,43 0 1,1 -86,0"/></defs>
              <text fill="#2B2236" font-family="Hanken Grotesk, sans-serif" font-size="12.5" font-weight="700" letter-spacing="1.5">
                <textPath href="#cir">FIXED PRICING ✦ PER PAGE ✦ </textPath>
              </text>
            </svg>
            <svg width="34" height="34" viewBox="-50 -50 100 100">
              <g fill="#ED3F8C">
                <ellipse rx="16" ry="27" cy="-22"/>
                <ellipse rx="16" ry="27" cy="-22" transform="rotate(72)"/>
                <ellipse rx="16" ry="27" cy="-22" transform="rotate(144)"/>
                <ellipse rx="16" ry="27" cy="-22" transform="rotate(216)"/>
                <ellipse rx="16" ry="27" cy="-22" transform="rotate(288)"/>
              </g>
              <circle r="13" fill="#F26321"/>
            </svg>
          </div>
        </div>
      </div>
    </div>

    <div class="stats-bar">
      <div class="stat-chip stat-pink"><span class="num">120+</span><span class="label">sites shipped</span></div>
      <div class="stat-chip stat-orange"><span class="num">1.2s</span><span class="label">avg. load</span></div>
      <div class="stat-chip stat-lime"><span class="num">+38%</span><span class="label">conversion lift</span></div>
      <div class="stat-chip stat-purple"><span class="num">4wk</span><span class="label">turnaround</span></div>
    </div>
  </section>

  <!-- MARQUEE -->
  <div class="marquee-band">
    <div class="marquee-track">
      <span>Modern design</span><span class="star">✦</span>
      <span>Faster build</span><span class="star">✦</span>
      <span>Fixed per page</span><span class="star">✦</span>
      <span>No surprises</span><span class="star">✦</span>
      <span>Modern design</span><span class="star">✦</span>
      <span>Faster build</span><span class="star">✦</span>
      <span>Fixed per page</span><span class="star">✦</span>
      <span>No surprises</span><span class="star">✦</span>
    </div>
  </div>

  <!-- WHAT WE DO -->
  <section id="services">
    <div class="section-inner">
      <div class="services-header">
        <div>
          <p class="eyebrow">What we do</p>
          <h2>You already have a website.<br>We just make it <em class="orange">better.</em></h2>
        </div>
        <p class="services-sub">Modern design, faster build, priced per page so you always know the cost. No bloated retainers, no surprises.</p>
      </div>

      <p class="slider-hint">← Drag the handle. The left is where a lot of sites still live.</p>
      <div class="ba-slider" id="baSlider">
        <!-- AFTER (full width, clipped by before on top) -->
        <div class="ba-after">
          <div class="ba-browser-bar">
            <div class="dot-red"></div><div class="dot-yellow"></div><div class="dot-green"></div>
            <span class="ba-url">northwind.co</span>
          </div>
          <div class="ba-content">
            <div class="ba-nav-row">
              <span class="brand">Northwind</span>
              <div class="ba-nav-links">
                <span>Work</span><span>Studio</span>
                <span class="ba-nav-cta">Contact</span>
              </div>
            </div>
            <div class="ba-hero-grid">
              <div>
                <span class="ba-tag">B2B Software</span>
                <h4 class="ba-h4">We build calm software for loud industries.</h4>
                <p class="ba-p">Tools that bring order to the chaos — designed for teams who'd rather ship than fight their dashboard.</p>
                <div class="ba-btns">
                  <span class="ba-btn-primary">Start a project →</span>
                  <span class="ba-btn-text">See our work</span>
                </div>
                <div class="ba-stats">
                  <div><div class="ba-stat-num">240+</div><div class="ba-stat-label">teams onboarded</div></div>
                  <div><div class="ba-stat-num">99.9%</div><div class="ba-stat-label">uptime</div></div>
                  <div><div class="ba-stat-num">4.9★</div><div class="ba-stat-label">avg. rating</div></div>
                </div>
              </div>
              <div class="ba-chart-box">
                <div class="ba-chart-inner">
                  <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px;">
                    <div>
                      <div class="ba-chart-label">Monthly revenue</div>
                      <div class="ba-chart-val"><span class="big">$48.2k</span><span class="ba-chart-badge">▲ 12%</span></div>
                    </div>
                    <div class="ba-chart-legend"><span class="ba-chart-legend-dot"></span>FY 2024</div>
                  </div>
                  <div class="ba-chart-area">
                    <div class="ba-chart-y"><span>50k</span><span>25k</span><span>0</span></div>
                    <div class="ba-chart-graph">
                      <div class="ba-chart-grid-top"><div></div><div></div><div></div></div>
                      <div class="ba-bars">
                        <div class="ba-bar"><span>19k</span><div class="ba-bar-rect" style="height:38%;background:var(--lime)"></div></div>
                        <div class="ba-bar"><span>32k</span><div class="ba-bar-rect" style="height:64%;background:var(--yellow)"></div></div>
                        <div class="ba-bar"><span>25k</span><div class="ba-bar-rect" style="height:50%;background:var(--orange)"></div></div>
                        <div class="ba-bar"><span>43k</span><div class="ba-bar-rect" style="height:86%;background:var(--pink)"></div></div>
                        <div class="ba-bar"><span>36k</span><div class="ba-bar-rect" style="height:72%;background:#BDE0FE"></div></div>
                      </div>
                      <div class="ba-x-labels"><span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <span class="after-badge">AFTER</span>
          </div>
        </div>

        <!-- BEFORE (clipped) -->
        <div class="ba-before" id="baBefore">
          <div class="ba-before-bar">
            <span class="ba-before-url">http://www.northwind-inc.com/home.html</span>
          </div>
          <div class="ba-before-content">
            <div class="ba-before-title">
              <span style="font-size:11px;color:#ff0;">★</span>
              <span class="ba-before-h">Welcome To Our Website!!!</span>
              <span style="font-size:11px;color:#ff0;">★</span>
            </div>
            <div class="ba-before-nav">[ Enter Site ]&nbsp;&nbsp;[ Site Map ]&nbsp;&nbsp;[ Webring ]</div>
            <p class="ba-before-p">We are a leading provider of synergistic solutions for the modern enterprise paradigm since 1998.</p>
            <div class="ba-before-counter">Visitors: 000147</div>
            <div class="ba-before-footer">🚧 Under Construction 🚧 &nbsp; Best viewed in Netscape 4.0</div>
            <span class="ba-before-badge">BEFORE</span>
          </div>
        </div>

        <!-- Handle -->
        <div class="ba-handle" id="baHandle">
          <div class="ba-handle-btn">⇄</div>
        </div>
      </div>
    </div>
  </section>

  <!-- PRICING -->
  <section id="pricing">
    <div class="section-inner">
      <div class="pricing-header">
        <p class="pricing-eyebrow">Pricing</p>
        <h2>Simple, per-page, <em class="orange">no guesswork.</em></h2>
      </div>
      <div class="pricing-cards">
        <div class="price-card">
          <div class="price-card-top" style="background:var(--pink)"></div>
          <p class="price-card-type" style="color:var(--pink)">Standard pages</p>
          <div class="price-amount"><span class="big">$250</span><span class="per">/ page</span></div>
          <p class="price-desc">Design and development included — everything needed to ship a polished page.</p>
        </div>
        <div class="price-card">
          <div class="price-card-top" style="background:var(--orange)"></div>
          <p class="price-card-type" style="color:var(--orange)">E-commerce product pages</p>
          <div class="price-amount"><span class="big">$350</span><span class="per">/ page</span></div>
          <p class="price-desc">Everything in a standard page, plus updating your product images for a clean, consistent PDP.</p>
        </div>
      </div>
      <div class="pricing-extras">
        <div class="extra-card">
          <h3>Platform pages</h3>
          <p>Thank-you, out-of-stock, and other system pages.</p>
          <div class="extra-row"><span class="name">Shopify</span><span class="badge-included">Included</span></div>
          <div class="extra-row"><span class="name">WooCommerce</span><span class="price-inline">$1,000</span></div>
          <p class="extra-note">WooCommerce platform pages take more work to rebuild.</p>
        </div>
        <div class="extra-card">
          <h3>Revisions</h3>
          <p>We refine until it's right.</p>
          <div class="extra-row"><span class="name">First revision, every page</span><span class="badge-included">Included</span></div>
          <div class="extra-row"><span class="name">Additional changes</span><span><span class="price-inline">$150</span><span class="price-rate"> / hr</span></span></div>
          <p class="extra-note">No meter running in the background — extra work is only ever by your go-ahead.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- SEO -->
  <section id="seo">
    <div class="section-inner" style="padding:clamp(40px,5vw,72px) clamp(14px,3vw,40px);">
      <div class="seo-box">
        <div class="seo-header">
          <div>
            <p class="seo-eyebrow">SEO</p>
            <h2 style="color:var(--cream)">Built to <em class="lime">rank,</em> not just to look good.</h2>
          </div>
          <p class="seo-sub">Every redesign can include the technical and on-page groundwork search engines reward.</p>
        </div>
        <div class="seo-cols">
          <div class="seo-col">
            <div class="seo-icon" style="background:var(--yellow)">
              <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="#2B2236" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5"/><path d="M9 13h6M9 17h5"/></svg>
            </div>
            <div>
              <h3>On-page SEO</h3>
              <p>Titles, structure, metadata, and internal links — set up cleanly on every page.</p>
            </div>
          </div>
          <div class="seo-col">
            <div class="seo-icon" style="background:var(--lime)">
              <svg width="25" height="25" viewBox="0 0 24 24" fill="#2B2236"><path d="M13 2 4 14h6l-1 8 9-12h-6l1-8z"/></svg>
            </div>
            <div>
              <h3>Technical SEO</h3>
              <p>Speed, mobile, crawlability, and clean code — the foundations that let you rank.</p>
            </div>
          </div>
        </div>
        <div class="seo-note">
          <span class="seo-note-dot"></span>
          <span>We don't write content SEO — blogs or copywriting. We make sure everything else is set up to rank.</span>
        </div>
      </div>
    </div>
  </section>

  <!-- PROCESS -->
  <section id="process">
    <div class="section-inner">
      <div class="process-header">
        <p class="eyebrow">How it works</p>
        <h2>Five steps, <em class="orange">start to launch.</em></h2>
      </div>
      <div class="process-steps">
        <div class="step">
          <div class="step-num" style="background:var(--yellow);color:var(--ink)">1</div>
          <h3>Tell us about your site</h3>
          <p>What's there, what's not working, and where you want it to go.</p>
        </div>
        <div class="step">
          <div class="step-num" style="background:var(--lime);color:var(--ink)">2</div>
          <h3>We scope it</h3>
          <p>A clear page count and a clear price — before anything starts.</p>
        </div>
        <div class="step">
          <div class="step-num" style="background:var(--pink);color:#fff">3</div>
          <h3>We design &amp; build</h3>
          <p>Page by page — design and development handled together.</p>
        </div>
        <div class="step">
          <div class="step-num" style="background:var(--orange);color:#fff">4</div>
          <h3>One revision</h3>
          <p>We refine each page until it's right — included with every page.</p>
        </div>
        <div class="step">
          <div class="step-num" style="background:var(--purple);color:#fff">5</div>
          <h3>Launch</h3>
          <p>We ship it live — fast, clean, and ready to work for you.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section id="faq">
    <div class="faq-box">
      <p class="faq-eyebrow">The fine print, minus the snooze</p>
      <h2 style="color:#fff;">Questions you're <em style="color:var(--lime)">too polite</em> to ask.</h2>
      <div class="faq-list">
        <div class="faq-item">
          <button class="faq-btn" onclick="toggleFaq(this)">
            <span>How do you count pages?</span>
            <span class="faq-toggle">+</span>
          </button>
          <div class="faq-answer">
            <p>Each unique layout is a page — home, about, a service page, a product page, and so on. We agree the full count with you up front, so the total never moves unless the scope does.</p>
          </div>
        </div>
        <div class="faq-item">
          <button class="faq-btn" onclick="toggleFaq(this)">
            <span>Is there a minimum or a retainer?</span>
            <span class="faq-toggle">+</span>
          </button>
          <div class="faq-answer">
            <p>No retainer and no minimum. You pay per page for the pages you want rebuilt — that's the whole model.</p>
          </div>
        </div>
        <div class="faq-item">
          <button class="faq-btn" onclick="toggleFaq(this)">
            <span>What platforms do you work with?</span>
            <span class="faq-toggle">+</span>
          </button>
          <div class="faq-answer">
            <p>We work primarily with Shopify and WooCommerce, but we're happy to discuss other platforms. If it's a website, we can probably rebuild it.</p>
          </div>
        </div>
        <div class="faq-item">
          <button class="faq-btn" onclick="toggleFaq(this)">
            <span>How long does a rebuild take?</span>
            <span class="faq-toggle">+</span>
          </button>
          <div class="faq-answer">
            <p>Typically around 4 weeks from kickoff to launch for a standard site. We work page by page and keep you updated at every step.</p>
          </div>
        </div>
        <div class="faq-item">
          <button class="faq-btn" onclick="toggleFaq(this)">
            <span>What do you need from us to get started?</span>
            <span class="faq-toggle">+</span>
          </button>
          <div class="faq-answer">
            <p>Just your current site URL and a sense of what you'd like to improve. We'll handle the rest — scoping, design direction, and all the technical setup.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section id="quote">
    <div class="cta-box">
      <svg width="50" height="50" viewBox="-50 -50 100 100" style="position:absolute;top:40px;left:8%;animation:bob 6s ease-in-out infinite;--r:-10deg;">
        <g fill="#FFC23C">
          <ellipse rx="16" ry="27" cy="-22"/><ellipse rx="16" ry="27" cy="-22" transform="rotate(72)"/>
          <ellipse rx="16" ry="27" cy="-22" transform="rotate(144)"/><ellipse rx="16" ry="27" cy="-22" transform="rotate(216)"/>
          <ellipse rx="16" ry="27" cy="-22" transform="rotate(288)"/>
        </g>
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
            <span class="pink">clic</span>
            <span class="logo-dot"><span class="ring"></span><span class="center"></span></span>
            <span class="pink">t</span>
            <span style="font-size:0.3em;font-weight:500;letter-spacing:0.5em;text-transform:uppercase;color:rgba(252,238,218,0.5);margin-left:0.7em;padding-bottom:0.2em;font-family:'Fredoka',sans-serif;">studio</span>
          </div>
          <p class="footer-tagline">A design &amp; build studio for companies who are done apologizing for their website.</p>
        </div>
        <div class="footer-links">
          <div class="footer-col">
            <span class="footer-col-title">Studio</span>
            <a href="#services">What we do</a>
            <a href="#pricing">Pricing</a>
            <a href="#process">Process</a>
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
