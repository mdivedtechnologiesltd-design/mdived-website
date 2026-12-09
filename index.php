<?php
require_once __DIR__ . '/includes/site-config.php';

$md_page = [
    'slug' => 'home',
    'title' => 'Mdived Technologies Ltd. — Innovating Today, Empowering Tomorrow.',
    'description' => 'Mdived Technologies Ltd. is a technology company founded in Bangladesh, working toward meaningful, responsible and useful technology for people and organisations.',
    'canonical' => MD_BASE_URL . 'index.php',
];

include __DIR__ . '/includes/head.php';
?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Mdived Technologies Ltd.",
  "alternateName": "MDIVED",
  "url": "https://mdived.com/"
}
</script>
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="main">

  <section class="hero" aria-labelledby="hero-title">
    <div class="hero-visual" aria-hidden="true">
      <span class="shape shape-1"></span>
      <span class="shape shape-2"></span>
      <span class="shape shape-3"></span>
    </div>
    <div class="container">
      <p class="hero-eyebrow reveal">Mdived Technologies Ltd.</p>
      <h1 id="hero-title" class="reveal">Technology with purpose.</h1>
      <p class="hero-lede reveal">We believe technology should make life simpler, richer and more meaningful. Mdived Technologies Ltd. is a technology company founded in Bangladesh with a broad outlook on innovation and human progress.</p>
      <div class="hero-actions reveal">
        <a class="button button-primary" href="about.php">
          Discover Mdived
          <svg class="icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
        <a class="button button-secondary" href="about.php#mission-vision">Explore Our Vision</a>
      </div>
    </div>
  </section>

  <section class="section" aria-labelledby="intro-title">
    <div class="container">
      <div class="editorial flip">
        <div class="reveal">
          <span class="section-eyebrow">Who we are</span>
          <h2 id="intro-title">A technology company with a broader horizon.</h2>
          <p>Our identity is not limited to a single product or category. We look toward a future shaped by thoughtful innovation, responsible development and useful technology.</p>
          <p>Mdived exists to explore ideas across disciplines and turn them into technology that serves real human needs — carefully, honestly and for the long term.</p>
          <a class="text-link" href="about.php">
            Learn more about Mdived
            <svg class="icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
        </div>
        <div class="editorial-media reveal" style="aspect-ratio: 4 / 3;">
          <svg viewBox="0 0 480 360" role="img" aria-label="Abstract geometric composition representing connected technology" preserveAspectRatio="xMidYMid slice" style="width:100%;height:100%;display:block;">
            <rect width="480" height="360" fill="#f7f8f7"/>
            <circle cx="352" cy="128" r="104" fill="#e9f4ee"/>
            <circle cx="352" cy="128" r="56" fill="#16834a" opacity="0.16"/>
            <rect x="96" y="152" width="168" height="168" rx="20" fill="#ffffff" stroke="#e6e9e6"/>
            <rect x="128" y="184" width="104" height="8" rx="4" fill="#16834a" opacity="0.55"/>
            <rect x="128" y="204" width="72" height="8" rx="4" fill="#dfe5e1"/>
            <rect x="128" y="224" width="88" height="8" rx="4" fill="#dfe5e1"/>
            <line x1="264" y1="236" x2="308" y2="188" stroke="#c9d4cd" stroke-width="2"/>
            <circle cx="308" cy="188" r="6" fill="#16834a"/>
            <circle cx="96" cy="152" r="6" fill="#c9d4cd"/>
          </svg>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-surface" aria-labelledby="philosophy-title">
    <div class="container">
      <div class="section-head centered reveal">
        <span class="section-eyebrow">Our philosophy</span>
        <h2 id="philosophy-title">Technology should serve people.</h2>
        <p>We value purposeful innovation, thoughtful engineering and solutions designed around real human needs.</p>
      </div>
      <div class="feature-grid trio">
        <div class="feature-tile reveal">
          <span class="icon-wrap" aria-hidden="true">
            <svg class="icon" focusable="false" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5"/></svg>
          </span>
          <h3>Purposeful innovation</h3>
          <p>New ideas matter when they solve meaningful problems and improve everyday life.</p>
        </div>
        <div class="feature-tile reveal">
          <span class="icon-wrap" aria-hidden="true">
            <svg class="icon" focusable="false" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l2.4 4.9 5.4.8-3.9 3.8.9 5.4-4.8-2.5-4.8 2.5.9-5.4L4.2 7.7l5.4-.8z"/></svg>
          </span>
          <h3>Thoughtful engineering</h3>
          <p>Imagination must be matched with discipline, care and a commitment to quality.</p>
        </div>
        <div class="feature-tile reveal">
          <span class="icon-wrap" aria-hidden="true">
            <svg class="icon" focusable="false" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          </span>
          <h3>Human needs first</h3>
          <p>Solutions are designed around people — their goals, their context and their dignity.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section" aria-labelledby="areas-title">
    <div class="container">
      <div class="section-head reveal">
        <span class="section-eyebrow">Areas of exploration</span>
        <h2 id="areas-title">Where our attention is directed.</h2>
        <p>These describe broad areas of interest and exploration. They are not presented as currently available products or services.</p>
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
          <h3>Intelligent systems</h3>
          <p>Automation and AI as areas of study — applied carefully, responsibly and transparently.</p>
        </div>
        <div class="feature-tile reveal">
          <span class="icon-wrap" aria-hidden="true">
            <svg class="icon" focusable="false" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a14 14 0 0 1 0 18a14 14 0 0 1 0-18z"/></svg>
          </span>
          <h3>Connected technologies</h3>
          <p>Systems and platforms that help people and organisations stay reliably connected.</p>
        </div>
        <div class="feature-tile reveal">
          <span class="icon-wrap" aria-hidden="true">
            <svg class="icon" focusable="false" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="M2 2l7.586 7.586"/><circle cx="11" cy="11" r="2"/></svg>
          </span>
          <h3>Future-facing research</h3>
          <p>Learning, experimenting and preparing for technologies that do not yet exist.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-surface" id="mission-vision" aria-labelledby="mv-title">
    <div class="container">
      <div class="section-head centered reveal">
        <span class="section-eyebrow">Mission &amp; vision</span>
        <h2 id="mv-title">What drives us forward.</h2>
      </div>
      <div class="mission-vision">
        <div class="mv-card reveal">
          <span class="kicker">Our mission</span>
          <p>To develop meaningful technology through innovation, engineering and responsible creativity, making technology simpler, more useful and accessible for people and organisations.</p>
        </div>
        <div class="mv-card reveal">
          <span class="kicker">Our vision</span>
          <p>A technologically advanced world where innovation creates opportunity, knowledge drives progress and reliable technology is accessible to all.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section" aria-labelledby="founder-title">
    <div class="container">
      <div class="founder-feature">
        <div class="portrait-frame founder-portrait reveal">
          <img src="assets/images/founder-nahid.png" alt="Md. Mofakkerul Islam Nahid, Founder and CEO of Mdived Technologies Ltd." width="1535" height="1536" loading="lazy">
        </div>
        <div class="reveal">
          <span class="section-eyebrow">Leadership</span>
          <h2 id="founder-title">Meet the Founder.</h2>
          <p>Md. Mofakkerul Islam Nahid founded Mdived Technologies Ltd. with a vision to make people&rsquo;s lives easier and richer through technology.</p>
          <blockquote class="founder-quote">
            <p>&ldquo;Simplifying and enriching technology.&rdquo;</p>
            <cite>Md. Mofakkerul Islam Nahid — Founder &amp; CEO</cite>
          </blockquote>
          <a class="button button-secondary" href="founder.php">
            Meet Our Founder
            <svg class="icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-surface" aria-labelledby="values-title">
    <div class="container">
      <div class="section-head centered reveal">
        <span class="section-eyebrow">Our principles</span>
        <h2 id="values-title">The values we hold.</h2>
      </div>
      <div class="feature-grid value-list">
        <div class="feature-tile reveal">
          <span class="icon-wrap" aria-hidden="true">
            <svg class="icon" focusable="false" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6"/><path d="M10 22h4"/><path d="M12 2a7 7 0 0 0-4 12.7c.6.5 1 1.3 1 2.3h6c0-1 .4-1.8 1-2.3A7 7 0 0 0 12 2z"/></svg>
          </span>
          <h3>Innovation</h3>
          <p>Explore ideas, challenge limitations and pursue meaningful progress.</p>
        </div>
        <div class="feature-tile reveal">
          <span class="icon-wrap" aria-hidden="true">
            <svg class="icon" focusable="false" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 11.5 11.5 14 15.5 9.5"/></svg>
          </span>
          <h3>Integrity</h3>
          <p>Act honestly, communicate clearly and take responsibility.</p>
        </div>
        <div class="feature-tile reveal">
          <span class="icon-wrap" aria-hidden="true">
            <svg class="icon" focusable="false" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l2.6 5.3 5.9.9-4.3 4.1 1 5.9L12 15.4l-5.2 2.8 1-5.9L3.5 8.2l5.9-.9z"/><polyline points="9 11.7 11.2 13.9 15.3 9.8"/></svg>
          </span>
          <h3>Quality</h3>
          <p>Approach every detail with care, discipline and a commitment to reliability.</p>
        </div>
        <div class="feature-tile reveal">
          <span class="icon-wrap" aria-hidden="true">
            <svg class="icon" focusable="false" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
          </span>
          <h3>Simplicity</h3>
          <p>Make technology easier to understand, use and access.</p>
        </div>
        <div class="feature-tile reveal">
          <span class="icon-wrap" aria-hidden="true">
            <svg class="icon" focusable="false" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </span>
          <h3>Human Progress</h3>
          <p>Put people and meaningful outcomes at the centre of innovation.</p>
        </div>
        <div class="feature-tile reveal">
          <span class="icon-wrap" aria-hidden="true">
            <svg class="icon" focusable="false" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M11 17a4 4 0 0 1-5.66 0l-2.34-2.34a4 4 0 0 1 0-5.66l1.42-1.42a4 4 0 0 1 5.66 0"/><path d="M13 7a4 4 0 0 1 5.66 0l2.34 2.34a4 4 0 0 1 0 5.66l-1.42 1.42a4 4 0 0 1-5.66 0"/></svg>
          </span>
          <h3>Collaboration</h3>
          <p>Learn from different perspectives and build through shared effort.</p>
        </div>
        <div class="feature-tile reveal">
          <span class="icon-wrap" aria-hidden="true">
            <svg class="icon" focusable="false" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a14 14 0 0 1 0 18a14 14 0 0 1 0-18z"/></svg>
          </span>
          <h3>Global Outlook</h3>
          <p>Think beyond borders while remaining rooted in our origin in Bangladesh.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section closing-cta" aria-labelledby="closing-title">
    <div class="container">
      <h2 id="closing-title" class="reveal">The future is built through what we learn and apply.</h2>
      <p class="reveal">Discover the thinking behind Mdived — our purpose, our principles and where we are headed.</p>
      <div class="hero-actions reveal" style="justify-content:center;">
        <a class="button button-primary" href="about.php">About Mdived</a>
      </div>
    </div>
  </section>

</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
