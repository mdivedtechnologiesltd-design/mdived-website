<?php
require_once __DIR__ . '/includes/site-config.php';

$md_page = [
    'slug' => 'about',
    'title' => 'About Mdived — Purpose, Mission and Values',
    'description' => 'Learn about Mdived Technologies Ltd.: a technology company founded in Bangladesh, guided by meaningful innovation, responsible development and human progress.',
    'canonical' => MD_BASE_URL . 'about.php',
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
        <span aria-current="page">About Mdived</span>
      </nav>
      <h1>About Mdived</h1>
      <p class="page-lede">Mdived Technologies Ltd. is a technology company founded in Bangladesh on 08 December 2026, built on the belief that technology should serve people.</p>
    </div>
  </section>

  <section class="section" style="padding-top: clamp(24px, 4vw, 48px);" aria-labelledby="identity-title">
    <div class="container">
      <div class="prose reveal">
        <h2 id="identity-title">Who we are</h2>
        <p>Guided by the belief that technology should serve people, Mdived looks beyond individual products or categories to explore ideas and develop meaningful technology. Our purpose is to make people&rsquo;s lives simpler, richer and more connected through thoughtful innovation, responsible development and a commitment to lasting human progress.</p>
        <p>We are a broad technology company — not a software-only or hardware-only business. That openness is deliberate: it keeps our identity ready for a wide range of present and future technologies, platforms, research and innovations.</p>
      </div>
    </div>
  </section>

  <section class="section section-surface" id="mission-vision" aria-labelledby="mv-title">
    <div class="container">
      <div class="section-head reveal">
        <span class="section-eyebrow">Direction</span>
        <h2 id="mv-title">Mission &amp; Vision</h2>
      </div>
      <div class="mission-vision">
        <div class="mv-card reveal">
          <span class="kicker">Our mission</span>
          <p>To develop meaningful technology through innovation, engineering and responsible creativity — making technology simpler, more useful and accessible for people and organisations in Bangladesh and beyond.</p>
        </div>
        <div class="mv-card reveal">
          <span class="kicker">Our vision</span>
          <p>To contribute to a technologically advanced world where innovation creates opportunity, knowledge drives progress and reliable technology is accessible to all, while helping strengthen Bangladesh&rsquo;s contribution to the global technology landscape.</p>
        </div>
      </div>
      <div class="prose reveal" style="margin-top: clamp(36px, 5vw, 64px);">
        <h2>Our philosophy</h2>
        <p>Technology should serve people and solve meaningful problems. We believe imagination must be matched with disciplined engineering, and that substance matters more than appearance. Trust, quality, simplicity and human needs should guide the way technology is conceived, developed and improved.</p>
      </div>
    </div>
  </section>

  <section class="section" id="values" aria-labelledby="values-title">
    <div class="container">
      <div class="section-head reveal">
        <span class="section-eyebrow">What we stand for</span>
        <h2 id="values-title">Our values</h2>
        <p>Seven principles guide how we think, build and work with others.</p>
      </div>
      <div class="feature-grid value-list">
        <div class="feature-tile reveal">
          <h3>Innovation</h3>
          <p>Explore ideas, challenge limitations and pursue meaningful progress.</p>
        </div>
        <div class="feature-tile reveal">
          <h3>Integrity</h3>
          <p>Act honestly, communicate clearly and take responsibility.</p>
        </div>
        <div class="feature-tile reveal">
          <h3>Quality</h3>
          <p>Approach every detail with care, discipline and a commitment to reliability.</p>
        </div>
        <div class="feature-tile reveal">
          <h3>Simplicity</h3>
          <p>Make technology easier to understand, use and access.</p>
        </div>
        <div class="feature-tile reveal">
          <h3>Human Progress</h3>
          <p>Put people and meaningful outcomes at the centre of innovation.</p>
        </div>
        <div class="feature-tile reveal">
          <h3>Collaboration</h3>
          <p>Learn from different perspectives and build through shared effort.</p>
        </div>
        <div class="feature-tile reveal">
          <h3>Global Outlook</h3>
          <p>Think beyond borders while remaining rooted in our origin in Bangladesh.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section" style="padding-top: 0;">
    <div class="container">
      <div class="page-cta reveal">
        <h2>Get to know us better</h2>
        <p>Read the story behind Mdived, or meet the founder who started it.</p>
        <div class="hero-actions" style="justify-content:center; margin-top: 24px;">
          <a class="button button-primary" href="story.php">Our Story</a>
          <a class="button button-secondary" href="founder.php">Founder &amp; Leadership</a>
        </div>
      </div>
    </div>
  </section>

</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
