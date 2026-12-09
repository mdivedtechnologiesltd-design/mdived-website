<?php
require_once __DIR__ . '/includes/site-config.php';

$md_page = [
    'slug' => 'technology',
    'title' => 'Technology — Our Direction and Areas of Exploration',
    'description' => 'Mdived\u2019s technology outlook: digital experiences, software, intelligent systems, connected technologies and future areas of innovation — guided by curiosity and responsibility.',
    'canonical' => MD_BASE_URL . 'technology.php',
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
        <span aria-current="page">Technology</span>
      </nav>
      <h1>Technology</h1>
      <p class="page-lede">Technology is broader than any single discipline. Our outlook is open, curious and guided by responsibility.</p>
    </div>
  </section>

  <section class="section" style="padding-top: clamp(24px, 4vw, 48px);" aria-labelledby="outlook-title">
    <div class="container">
      <div class="prose reveal">
        <h2 id="outlook-title">Our outlook</h2>
        <p>At Mdived, our outlook is open to digital experiences, software, intelligent systems, hardware, connected technologies and future areas of innovation. We are guided by curiosity, learning and the belief that technology should be useful, responsible and designed around people.</p>
        <p>This page describes our direction and interests. It does not imply that every listed area is an active service, a completed product or a deployed capability — these are the fields we are learning in and preparing for.</p>
      </div>
    </div>
  </section>

  <section class="section section-surface" aria-labelledby="areas-title">
    <div class="container">
      <div class="section-head reveal">
        <span class="section-eyebrow">Areas of interest</span>
        <h2 id="areas-title">What we are exploring</h2>
      </div>
      <div class="feature-grid quad">
        <div class="feature-tile reveal">
          <span class="icon-wrap" aria-hidden="true">
            <svg class="icon" focusable="false" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="14" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="8" y1="21" x2="16" y2="21"/></svg>
          </span>
          <h3>Digital experiences</h3>
          <p>Software and interfaces that make everyday tasks clearer, faster and more human.</p>
        </div>
        <div class="feature-tile reveal">
          <span class="icon-wrap" aria-hidden="true">
            <svg class="icon" focusable="false" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a5 5 0 0 1 5 5c0 1.7-.8 3-1.9 4-.7.7-1.1 1.5-1.1 2.5V16h-4v-1.5c0-1-.4-1.8-1.1-2.5A5 5 0 0 1 12 3z"/><line x1="10" y1="20" x2="14" y2="20"/></svg>
          </span>
          <h3>AI &amp; automation</h3>
          <p>An area of interest and study — approached carefully, responsibly and transparently.</p>
        </div>
        <div class="feature-tile reveal">
          <span class="icon-wrap" aria-hidden="true">
            <svg class="icon" focusable="false" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l8.5 4.9v9.7L12 21.5 3.5 16.6V6.9z"/><path d="M12 12l8.5-4.9"/><path d="M12 12v9.5"/><path d="M12 12L3.5 7.1"/></svg>
          </span>
          <h3>Connected technologies</h3>
          <p>Systems and platforms that help people and organisations stay reliably connected.</p>
        </div>
        <div class="feature-tile reveal">
          <span class="icon-wrap" aria-hidden="true">
            <svg class="icon" focusable="false" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 11.5 11.5 14 15.5 9.5"/></svg>
          </span>
          <h3>Security &amp; privacy</h3>
          <p>Responsible development that treats trust, safety and privacy as foundations.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section" aria-labelledby="principles-title">
    <div class="container">
      <div class="prose reveal">
        <h2 id="principles-title">How we think about technology</h2>
        <ul>
          <li><strong>Useful first.</strong> Technology earns its place by solving real problems for real people.</li>
          <li><strong>Responsible by design.</strong> Security, privacy and honesty are part of the work, not an afterthought.</li>
          <li><strong>Learning-driven.</strong> We study deeply before we build, and we keep studying after we ship.</li>
          <li><strong>Human-centred.</strong> Tools should adapt to people — never the other way around.</li>
        </ul>
      </div>
    </div>
  </section>

  <section class="section" style="padding-top: 0;">
    <div class="container">
      <div class="page-cta reveal">
        <h2>From exploration to substance</h2>
        <p>See how our areas of interest connect to products and projects as they are approved for public presentation.</p>
        <div class="hero-actions" style="justify-content:center; margin-top: 24px;">
          <a class="button button-primary" href="products.php">Products &amp; Projects</a>
        </div>
      </div>
    </div>
  </section>

</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
