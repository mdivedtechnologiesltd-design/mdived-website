<?php
require_once __DIR__ . '/includes/site-config.php';

$md_page = [
    'slug' => 'founder',
    'title' => 'Founder & CEO — Md. Mofakkerul Islam Nahid',
    'description' => 'Md. Mofakkerul Islam Nahid is the Founder & CEO of Mdived Technologies Ltd., based in Gaibandha, Bangladesh. His vision: simplifying and enriching technology.',
    'canonical' => MD_BASE_URL . 'founder.php',
];

include __DIR__ . '/includes/head.php';
?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Person",
  "name": "Md. Mofakkerul Islam Nahid",
  "jobTitle": "Founder & CEO",
  "worksFor": {
    "@type": "Organization",
    "name": "Mdived Technologies Ltd.",
    "url": "https://mdived.com/"
  },
  "homeLocation": {
    "@type": "Place",
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Gaibandha",
      "addressCountry": "BD"
    }
  },
  "image": "https://mdived.com/assets/images/founder-nahid.png",
  "description": "Founder & CEO of Mdived Technologies Ltd., a technology company founded in Bangladesh on 08 December 2026."
}
</script>
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="main">
  <section class="page-hero">
    <div class="container">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="index.php">Home</a>
        <span class="sep" aria-hidden="true">/</span>
        <a href="about.php">About</a>
        <span class="sep" aria-hidden="true">/</span>
        <span aria-current="page">Founder &amp; Leadership</span>
      </nav>
      <h1>Founder &amp; CEO</h1>
      <p class="page-lede">The person behind Mdived — and the thinking that started it.</p>
    </div>
  </section>

  <section class="section" style="padding-top: clamp(24px, 4vw, 48px);" aria-labelledby="bio-title">
    <div class="container">
      <div class="founder-feature">
        <div class="portrait-frame founder-portrait reveal">
          <img src="assets/images/founder-nahid.png" alt="Md. Mofakkerul Islam Nahid, Founder and CEO of Mdived Technologies Ltd." width="1535" height="1536" loading="lazy">
        </div>
        <div class="prose reveal" style="max-width:none;">
          <h2 id="bio-title">Md. Mofakkerul Islam Nahid</h2>
          <p class="status-badge">Founder &amp; CEO</p>
          <p>Md. Mofakkerul Islam Nahid is the Founder &amp; CEO of Mdived Technologies Ltd., based in Gaibandha, Bangladesh. With an interest in software engineering, technology architecture, coding and programming, learning and helping people, he founded Mdived on 08 December 2026 with the aim of making people&rsquo;s lives easier and richer through technology.</p>
          <blockquote class="founder-quote">
            <p>&ldquo;Simplifying and enriching technology.&rdquo;</p>
            <cite>Founder&rsquo;s vision</cite>
          </blockquote>
          <blockquote class="founder-quote">
            <p>&ldquo;Learn and apply.&rdquo;</p>
            <cite>Founder&rsquo;s message</cite>
          </blockquote>
          <p>His long-term aspiration is to contribute to a world where technology can help give people the gift of peace.</p>
          <h3>Education</h3>
          <p>SSC / Dakhil.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-surface" aria-labelledby="leadership-title">
    <div class="container">
      <div class="prose reveal">
        <h2 id="leadership-title">Leadership approach</h2>
        <p>At this stage of the company, leadership at Mdived means setting direction through learning: studying technology deeply, applying it honestly and holding every idea to the standard of real human usefulness. The company&rsquo;s values — innovation, integrity, quality, simplicity, human progress, collaboration and a global outlook — begin here.</p>
      </div>
    </div>
  </section>

  <section class="section" style="padding-top: 0;">
    <div class="container">
      <div class="page-cta reveal">
        <h2>The company he founded</h2>
        <p>Learn more about Mdived Technologies Ltd., its mission and its outlook.</p>
        <div class="hero-actions" style="justify-content:center; margin-top: 24px;">
          <a class="button button-primary" href="about.php">About Mdived</a>
        </div>
      </div>
    </div>
  </section>

</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
