<?php
require_once __DIR__ . '/includes/site-config.php';

http_response_code(404);

$md_page = [
    'slug' => '404',
    'title' => 'Page Not Found — Mdived Technologies Ltd.',
    'description' => 'The page you are looking for may have moved or may no longer be available. Return to the Mdived homepage or use the site search.',
    'canonical' => MD_BASE_URL . '404.php',
];

include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/header.php';
?>

<main id="main">
  <section class="notfound">
    <div class="container">
      <p class="notfound-code" aria-hidden="true">404</p>
      <h1>Page not found.</h1>
      <p style="max-width: 520px; margin-inline: auto;">The page you are looking for may have moved or may no longer be available. Return to the Mdived homepage or use the site search to find what you need.</p>
      <div class="hero-actions" style="justify-content:center; margin-top: 28px;">
        <a class="button button-primary" href="index.php">Return to Homepage</a>
        <a class="button button-secondary" href="support.php">Help &amp; Support</a>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
