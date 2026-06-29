# Clickt Studio Child Theme (Bricks)

A WordPress **child theme of Bricks** that ships two hand-built, fully-styled
pages — **Home** and **Pricing** — with custom fonts and GSAP animations.

The pages render via standalone PHP page templates (Approach A): pixel-perfect
and version-controlled, rather than rebuilt in the Bricks visual builder.

## Requirements

- WordPress
- **Bricks** parent theme installed (folder name must be `bricks`)

## Structure

```
clickt-studio-child/
├── style.css                 Child-theme header (Template: bricks)
├── functions.php             Conditionally enqueues fonts, CSS, GSAP & page JS
├── tmpl-clickt-home.php       "Clickt — Home" page template
├── tmpl-clickt-pricing.php    "Clickt — Pricing" page template
└── assets/
    ├── fonts/PerfectLemonade.otf
    ├── css/home.css
    ├── css/pricing.css
    └── js/
        ├── gsap/gsap.min.js          (GSAP 3.15.0, Standard License)
        ├── gsap/ScrollTrigger.min.js
        ├── gsap/SplitText.min.js
        ├── home.js                    (slider, FAQ, contact form, GSAP init)
        └── pricing.js                 (calculator, contact form, GSAP init)
```

## Setup (one-time, in WP admin)

1. **Appearance → Themes** — ensure **Bricks** is installed, then activate
   **Clickt Studio Child**.
2. **Pages → Add New**
   - Title **Home**. In *Page Attributes → Template*, choose **Clickt — Home**. Publish.
   - Title **Pricing**, with the **slug `pricing`** (important — the Home page's
     "See pricing" links point to `/pricing/`). Template **Clickt — Pricing**. Publish.
3. **Settings → Reading → Your homepage displays → A static page → Homepage: Home.**

That's it. Cross-page links and assets resolve automatically.

## Notes

- Assets load **only** on the two Clickt templates, so the rest of the site is
  untouched.
- Page `<title>` is provided by `wp_head()` (an SEO plugin or WP will populate it
  from the page title). Set meta descriptions via your SEO plugin.
- **Contact form:** replace `YOUR_FORM_ID` in `assets/js/home.js` and
  `assets/js/pricing.js` with your Formspree form ID. Update the placeholder
  email `hello@clicktstudio.com` in the same files / templates as needed.
- **GSAP licensing:** self-hosting is permitted under the GSAP Standard License.
  Keep the license header comments in the `assets/js/gsap/*.min.js` files intact.
