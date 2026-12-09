<?php
require_once __DIR__ . '/includes/site-config.php';

$md_page = [
    'slug' => 'products',
    'title' => 'Products & Projects — A Growing Catalogue',
    'description' => 'Mdived\u2019s long-term outlook is open to products, platforms and projects across different areas of technology. This catalogue grows as initiatives are approved for public presentation.',
    'canonical' => MD_BASE_URL . 'products.php',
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
        <span aria-current="page">Products &amp; Projects</span>
      </nav>
      <h1>Products &amp; Projects</h1>
      <p class="page-lede">A flexible catalogue, designed to grow as initiatives are formally approved for public presentation.</p>
    </div>
  </section>

  <section class="section" style="padding-top: clamp(24px, 4vw, 48px);" aria-labelledby="catalogue-title">
    <div class="container">
      <div class="prose reveal">
        <h2 id="catalogue-title">Our approach to this catalogue</h2>
        <p>Mdived&rsquo;s long-term outlook is open to products, platforms and projects across different areas of technology. We publish an item here only when its name, status, public description and destination have been carefully confirmed — so this page deliberately stays focused rather than speculative.</p>
        <p>There are no items published in this initial release. As work matures, each entry will be clearly labelled with an accurate status: <span class="status-badge">Available</span>, <span class="status-badge neutral">In Development</span>, <span class="status-badge neutral">Concept</span> or <span class="status-badge neutral">Archived</span>.</p>
      </div>
    </div>
  </section>

  <section class="section section-surface" aria-labelledby="future-title">
    <div class="container">
      <div class="prose reveal">
        <h2 id="future-title">In the meantime</h2>
        <p>While the catalogue is being prepared, you can read about the areas of technology we are exploring and the principles that will shape whatever we release.</p>
        <div class="hero-actions" style="margin-top: 24px;">
          <a class="button button-primary" href="technology.php">Explore Our Technology Direction</a>
          <a class="button button-secondary" href="about.php#mission-vision">Mission &amp; Vision</a>
        </div>
      </div>
    </div>
  </section>

</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
