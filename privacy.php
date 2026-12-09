<?php
require_once __DIR__ . '/includes/site-config.php';

$md_page = [
    'slug' => 'privacy',
    'title' => 'Privacy Policy — Mdived Technologies Ltd.',
    'description' => 'How the Mdived Technologies Ltd. website handles information: no accounts, no tracking scripts and no non-essential cookies in this initial release.',
    'canonical' => MD_BASE_URL . 'privacy.php',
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
        <span aria-current="page">Privacy Policy</span>
      </nav>
      <h1>Privacy Policy</h1>
      <p class="page-lede">Effective date: 08 December 2026. This policy describes the actual data practices of this website in its initial release.</p>
    </div>
  </section>

  <section class="section" style="padding-top: clamp(24px, 4vw, 48px);">
    <div class="container">
      <div class="prose">
        <p class="meta-note">This policy is a practical first draft for a simple informational website — not a legal opinion. The owner must review the hosting provider&rsquo;s practices and applicable laws before final publication.</p>

        <h2>Overview</h2>
        <p>Mdived Technologies Ltd. (&ldquo;Mdived&rdquo;, &ldquo;we&rdquo;, &ldquo;our&rdquo; or &ldquo;us&rdquo;) respects the privacy of visitors to mdived.com. This website is intended primarily to provide information about the company, its purpose, technology interests and publicly announced initiatives.</p>

        <h2>Information we may process</h2>
        <p>When you visit this website, the web hosting provider and standard server infrastructure may automatically process technical information such as an IP address, browser and device information, requested pages, timestamps and security logs. The precise information retained depends on the hosting provider and its configuration. Mdived must verify the provider&rsquo;s actual logging and retention practices before publishing a definitive statement.</p>
        <p>This initial website release does not provide user registration, account login, a member dashboard, payment processing or a database-backed profile system. This website does not include contact forms, newsletter subscriptions, analytics, advertising pixels or third-party tracking.</p>

        <h2>How information may be used</h2>
        <p>Technical information may be processed by the hosting provider or relevant infrastructure to deliver the website, maintain security, diagnose errors, prevent abuse and keep the service reliable. Any additional purpose must be disclosed before the relevant feature is enabled.</p>

        <h2>Cookies and similar technologies</h2>
        <p>This website is developed without non-essential cookies or tracking by default. The hosting provider, security layer or essential website functions may use technical storage or cookies. The owner should inspect the deployed site and hosting configuration and update this policy if any cookies, analytics or embedded third-party services are introduced. See our <a href="cookies.php">Cookie Policy</a> for details.</p>

        <h2>Third-party services and links</h2>
        <p>The website may link to external websites or social platforms. Those services operate under their own privacy practices and terms. Mdived does not control third-party websites. External links are added only after the owner confirms the official destination.</p>

        <h2>Data security and retention</h2>
        <p>Reasonable steps are taken to keep the website and its hosting environment secure. Technical log retention is determined in part by the hosting provider; no specific retention period is promised unless verified.</p>

        <h2>Your choices and contact</h2>
        <p>If you have a privacy-related question or request, contact Mdived through the official privacy contact published on this website. <span class="owner-input">[PRIVACY CONTACT EMAIL REQUIRED — to be inserted by the owner before publication]</span></p>

        <h2>Changes</h2>
        <p>This policy may be updated when the website or its data practices change. The effective date at the top will be updated whenever a revised version is published.</p>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
