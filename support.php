<?php
require_once __DIR__ . '/includes/site-config.php';

$md_page = [
    'slug' => 'support',
    'title' => 'Help & Support — Contacting Mdived',
    'description' => 'Support routes for questions about Mdived Technologies Ltd. and the information presented on this website.',
    'canonical' => MD_BASE_URL . 'support.php',
];

include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/header.php';
?>

<main id="main">
  <section class="page-hero">
    <div class="container">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="index.php">Home</a>
        <span class="sep" aria-hidden="true">/</span>
        <span aria-current="page">Help &amp; Support</span>
      </nav>
      <h1>Help &amp; Support</h1>
      <p class="page-lede">For questions about Mdived Technologies Ltd. or the information presented on this website, start here.</p>
    </div>
  </section>

  <section class="section" style="padding-top: clamp(24px, 4vw, 48px);" aria-labelledby="routes-title">
    <div class="container">
      <div class="prose reveal">
        <h2 id="routes-title">How to reach us</h2>
        <p>We aim to make company information clear and accessible. A public contact email address and contact form will be published on this page once the official, monitored destination has been confirmed by the company. Until then, this page explains where to find answers.</p>
      </div>
      <div class="feature-grid trio" style="margin-top: clamp(32px, 5vw, 56px);">
        <div class="feature-tile reveal">
          <span class="icon-wrap" aria-hidden="true">
            <svg class="icon" focusable="false" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4h20v16H2z"/><path d="M2 4l10 8L22 4" /></svg>
          </span>
          <h3>Email</h3>
          <p>An official contact address will be published here once confirmed. We do not list unmonitored inboxes.</p>
        </div>
        <div class="feature-tile reveal">
          <span class="icon-wrap" aria-hidden="true">
            <svg class="icon" focusable="false" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5"/></svg>
          </span>
          <h3>Company information</h3>
          <p>Most questions about who we are, what we do and where we are headed are answered on this website.</p>
        </div>
        <div class="feature-tile reveal">
          <span class="icon-wrap" aria-hidden="true">
            <svg class="icon" focusable="false" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 11.5 11.5 14 15.5 9.5"/></svg>
          </span>
          <h3>Privacy &amp; security</h3>
          <p>Questions about privacy or the responsible handling of information are covered in our policy pages.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-surface" aria-labelledby="faq-title">
    <div class="container">
      <div class="section-head reveal">
        <span class="section-eyebrow">Common questions</span>
        <h2 id="faq-title">Frequently asked questions</h2>
      </div>
      <div class="accordion reveal">
        <div class="accordion-item">
          <h3 class="accordion-heading">
            <button class="accordion-trigger" type="button" aria-expanded="false" aria-controls="faq-1">
              What is Mdived Technologies Ltd.?
              <svg class="icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
          </h3>
          <div class="accordion-panel" id="faq-1" role="region">
            <div class="accordion-panel-inner">
              <p>Mdived Technologies Ltd. is a technology company founded in Bangladesh on 08 December 2026. It exists to develop meaningful technology through innovation, engineering and responsible creativity.</p>
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h3 class="accordion-heading">
            <button class="accordion-trigger" type="button" aria-expanded="false" aria-controls="faq-2">
              Who founded Mdived?
              <svg class="icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
          </h3>
          <div class="accordion-panel" id="faq-2" role="region">
            <div class="accordion-panel-inner">
              <p>The company was founded by Md. Mofakkerul Islam Nahid, who serves as Founder &amp; CEO. You can read more on the <a href="founder.php">Founder &amp; Leadership</a> page.</p>
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h3 class="accordion-heading">
            <button class="accordion-trigger" type="button" aria-expanded="false" aria-controls="faq-3">
              Does Mdived currently offer products or services?
              <svg class="icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
          </h3>
          <div class="accordion-panel" id="faq-3" role="region">
            <div class="accordion-panel-inner">
              <p>No products or services are published in this initial release. The <a href="products.php">Products &amp; Projects</a> page explains how the catalogue will grow as initiatives are confirmed.</p>
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h3 class="accordion-heading">
            <button class="accordion-trigger" type="button" aria-expanded="false" aria-controls="faq-4">
              Does this website use cookies or track me?
              <svg class="icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
          </h3>
          <div class="accordion-panel" id="faq-4" role="region">
            <div class="accordion-panel-inner">
              <p>This website is built to operate without non-essential cookies, advertising trackers or analytics. See the <a href="cookies.php">Cookie Policy</a> and <a href="privacy.php">Privacy Policy</a> for details.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
