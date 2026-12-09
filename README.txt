MDIVED TECHNOLOGIES LTD. — OFFICIAL WEBSITE
============================================
Innovating Today, Empowering Tomorrow.
https://mdived.com


WHAT IS IN THIS PACKAGE
-----------------------
A complete, front-end-only corporate website, built from scratch to the
"MDIVED Website Master Specification & AI Development Handover Blueprint".

  index.php                Homepage
  about.php                About Mdived (mission, vision, philosophy, values)
  story.php                Our Story
  founder.php              Founder & CEO (approved portrait and biography)
  technology.php           Technology direction and areas of exploration
  products.php             Products & Projects catalogue (intentionally empty
                           until owner-confirmed items exist)
  support.php              Help & Support (contact channel pending owner input)
  privacy.php              Privacy Policy draft
  terms.php                Terms of Use draft
  cookies.php              Cookie Policy draft
  copyright.php            Copyright & Intellectual Property
  404.php                  Custom not-found page (also returns HTTP 404)

  includes/                Shared PHP templates
    site-config.php        Site name, base URL, tagline, helper functions
    head.php               <head> metadata, SEO, Open Graph, Twitter cards
    header.php             Header, primary navigation, search panel,
                           mobile drawer, skip link
    footer.php             Footer, back-to-top, Organization JSON-LD

  assets/css/              style.css (design tokens + base),
                           components.css (UI components),
                           responsive.css (breakpoints)
  assets/js/               navigation.js (drawer + dropdowns),
                           search.js (local client-side search),
                           main.js (scroll reveals, accordions, back-to-top)
  assets/images/           mdived-logo.png   — ORIGINAL multicolour logo,
                           unchanged from the supplied file
                           founder-nahid.png — ORIGINAL founder portrait,
                           unchanged from the supplied file
                           favicon-32.png, favicon-64.png,
                           apple-touch-icon.png, og-logo.png — derived ONLY
                           from the original logo artwork (scaled, never redrawn)
  static-fallback/         A ready-to-upload pure-HTML copy of the same website
                           for hosts that do not support PHP (identical design,
                           identical features; internal links use .html)
  robots.txt               Allows all crawlers, points to the sitemap
  sitemap.xml              Lists all 11 published pages
  .htaccess                Conservative, guarded Apache directives (optional)


DEPLOYMENT — PHP SHARED HOSTING (recommended)
---------------------------------------------
1. Upload the CONTENTS of the mdived-website/ folder (index.php, includes/,
   assets/, robots.txt, sitemap.xml, .htaccess, ...) into your hosting
   provider's public web root — commonly public_html/.
2. Point the mdived.com DNS records at the hosting provider.
3. Enable the free SSL/HTTPS certificate in the hosting control panel.
4. Confirm index.php is the default document (it is on standard Apache).
5. Visit every page once and confirm the mobile layout.

No database. No environment variables. No build step. No Composer/npm.


DEPLOYMENT — STATIC-ONLY HOSTING
--------------------------------
If the host does not run PHP, upload the CONTENTS of static-fallback/
instead. It is the same website pre-rendered as plain .html files and works
on any static host.


BEFORE GOING LIVE (owner checklist)
-----------------------------------
- Insert the official contact email in privacy.php, copyright.php and
  support.php where marked [ ... REQUIRED ] — do not publish unverified
  addresses.
- Confirm the governing-law clause in terms.php with qualified local advice.
- Review the hosting provider's server-log practices and update privacy.php
  if needed.
- If analytics or extra cookies are ever added, update cookies.php and
  privacy.php FIRST and add a consent interface.
- Social links are intentionally omitted until official URLs are confirmed.
- Sitemap URLs use https://mdived.com — verify HTTPS is active before
  submitting the sitemap in Google Search Console.


TECHNOLOGY
----------
Semantic HTML5, CSS3 (custom properties, grid, flexbox, clamp() type scale),
vanilla JavaScript (no frameworks, no external requests) and simple PHP
includes only. All icons are hand-written inline SVG (Lucide-style strokes).
No emoji icons, no icon fonts, no paid APIs, no tracking scripts.


ACCESSIBILITY & PERFORMANCE NOTES
---------------------------------
- Skip-to-content link, semantic landmarks, one H1 per page.
- Keyboard-operable menu, dropdowns, search and accordions (Escape closes,
  aria-expanded states, focus management).
- prefers-reduced-motion respected everywhere.
- Local assets only; images have explicit dimensions; below-the-fold images
  lazy-load; the local search index never leaves the browser.


© 2026 Mdived Technologies Ltd. All Rights Reserved.
