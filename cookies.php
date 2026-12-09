<?php
require_once __DIR__ . '/includes/site-config.php';

$md_page = [
    'slug' => 'cookies',
    'title' => 'Cookie Policy — Mdived Technologies Ltd.',
    'description' => 'This website is built to operate without non-essential cookies, advertising trackers or analytics. Learn how technical storage may still apply.',
    'canonical' => MD_BASE_URL . 'cookies.php',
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
        <span aria-current="page">Cookie Policy</span>
      </nav>
      <h1>Cookie Policy</h1>
      <p class="page-lede">Effective date: 08 December 2026. How this website uses — and deliberately avoids — cookies and technical storage.</p>
    </div>
  </section>

  <section class="section" style="padding-top: clamp(24px, 4vw, 48px);">
    <div class="container">
      <div class="prose">
        <h2>No non-essential cookies by default</h2>
        <p>This website is intended to operate without non-essential cookies, advertising trackers or analytics by default. It sets no advertising cookies, loads no third-party tracking scripts and stores no personal information in your browser.</p>

        <h2>Technical storage</h2>
        <p>Some technical cookies or similar storage may be used by the hosting provider or essential site functions for security, delivery or basic operation. The actual deployed configuration must be checked before this policy is finalised. This website does not use a cookie-consent banner because it does not set non-essential cookies that would require consent; if that ever changes, a preference interface (Accept All / Reject Optional / Manage Preferences) will be added and this policy updated first.</p>

        <h2>If tools are added later</h2>
        <p>If analytics, embedded media, maps, social plugins or other third-party tools are introduced in the future, this policy will be updated to identify them and explain any choices available to visitors before those tools are enabled.</p>

        <h2>Managing cookies yourself</h2>
        <p>You can control or delete cookies through your own browser settings at any time. Because this website does not rely on non-essential cookies, blocking them will not affect how these pages work.</p>

        <h2>Questions</h2>
        <p>For questions about this policy, see our <a href="privacy.php">Privacy Policy</a> and the <a href="support.php">Help &amp; Support</a> page.</p>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
