<?php
require_once __DIR__ . '/includes/site-config.php';

$md_page = [
    'slug' => 'story',
    'title' => 'Our Story — How Mdived Began',
    'description' => 'The founding motivation of Mdived Technologies Ltd.: a simple idea that technology should do more than advance — it should make life better.',
    'canonical' => MD_BASE_URL . 'story.php',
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
        <a href="about.php">About</a>
        <span class="sep" aria-hidden="true">/</span>
        <span aria-current="page">Our Story</span>
      </nav>
      <h1>Our Story</h1>
      <p class="page-lede">Mdived began with a simple idea: technology should do more than advance — it should make life better.</p>
    </div>
  </section>

  <section class="section" style="padding-top: clamp(24px, 4vw, 48px);" aria-labelledby="beginnings-title">
    <div class="container">
      <div class="editorial flip">
        <div class="prose reveal">
          <h2 id="beginnings-title">A beginning, not a milestone list</h2>
          <p>Founded by Md. Mofakkerul Islam Nahid, Mdived Technologies Ltd. reflects a commitment to learning, building and applying technology to meaningful challenges. The company was founded in Bangladesh on 08 December 2026 — and this page will grow as the company does.</p>
          <p>From Bangladesh, our outlook is open to ideas, disciplines and opportunities that can contribute to a more capable and connected world. We would rather earn each step carefully than announce milestones before they exist.</p>
          <p><a class="text-link" href="founder.php">Meet our founder
            <svg class="icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a></p>
        </div>
        <div class="editorial-media reveal" style="aspect-ratio: 4 / 3;">
          <svg viewBox="0 0 480 360" role="img" aria-label="Abstract illustration of a path moving upward" preserveAspectRatio="xMidYMid slice" style="width:100%;height:100%;display:block;">
            <rect width="480" height="360" fill="#f7f8f7"/>
            <path d="M60 300 C 160 300, 180 200, 260 180 S 420 120, 430 70" fill="none" stroke="#16834a" stroke-width="3" stroke-linecap="round" opacity="0.7"/>
            <circle cx="60" cy="300" r="7" fill="#c9d4cd"/>
            <circle cx="260" cy="180" r="7" fill="#c9d4cd"/>
            <circle cx="430" cy="70" r="8" fill="#16834a"/>
            <rect x="80" y="70" width="140" height="10" rx="5" fill="#dfe5e1"/>
            <rect x="80" y="92" width="96" height="10" rx="5" fill="#e6e9e6"/>
          </svg>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-surface" aria-labelledby="outlook-title">
    <div class="container">
      <div class="prose reveal">
        <h2 id="outlook-title">Our long-term outlook</h2>
        <p>We take a long-term view. Mdived is built to learn continuously, to stay open to many areas of technology, and to let quality — not speed — set the pace. Our founder&rsquo;s message, <strong>&ldquo;Learn and apply,&rdquo;</strong> captures how we intend to grow: study what matters, apply it carefully, and improve with every step.</p>
        <p>As a young company, we choose honesty about where we are today over claims about where we might be tomorrow. What we can promise is the approach: purposeful innovation, disciplined engineering and respect for the people our technology is meant to serve.</p>
      </div>
    </div>
  </section>

  <section class="section" style="padding-top: 0;">
    <div class="container">
      <div class="page-cta reveal">
        <h2>Where we are headed</h2>
        <p>Read about our mission, vision and the values that guide our decisions.</p>
        <div class="hero-actions" style="justify-content:center; margin-top: 24px;">
          <a class="button button-primary" href="about.php#mission-vision">Mission &amp; Vision</a>
        </div>
      </div>
    </div>
  </section>

</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
