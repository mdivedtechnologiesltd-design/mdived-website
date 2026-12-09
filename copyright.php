<?php
require_once __DIR__ . '/includes/site-config.php';

$md_page = [
    'slug' => 'copyright',
    'title' => 'Copyright & Intellectual Property — Mdived Technologies Ltd.',
    'description' => 'Ownership of the materials on this website, third-party rights and how to request permission to reuse Mdived content.',
    'canonical' => MD_BASE_URL . 'copyright.php',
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
        <span aria-current="page">Copyright &amp; IP</span>
      </nav>
      <h1>Copyright &amp; Intellectual Property</h1>
      <p class="page-lede"><?php echo md_e(MD_COPYRIGHT); ?></p>
    </div>
  </section>

  <section class="section" style="padding-top: clamp(24px, 4vw, 48px);">
    <div class="container">
      <div class="prose">
        <h2>Ownership</h2>
        <p>The Mdived name, the supplied company logo, original website copy, original graphics and other materials created by or lawfully owned by Mdived Technologies Ltd. are reserved to the extent protected by applicable intellectual-property law. Ownership of commissioned or third-party work depends on the applicable contract, assignment, licence and law. Materials belonging to third parties remain the property of their respective owners.</p>

        <h2>What copyright and trademark cover</h2>
        <p>Copyright generally protects qualifying original expression, not abstract ideas, facts, methods or short phrases by themselves. Trademark rights concern distinctive signs used to identify goods or services and depend on applicable law and registration or use. The &ldquo;All Rights Reserved&rdquo; notice is a rights notice; it does not itself create worldwide registration or guarantee ownership of every item displayed.</p>

        <h2>Using materials from this website</h2>
        <p>No part of the website that is identified as Mdived-owned may be reproduced, modified, distributed or commercially exploited without permission, except where permitted by law. For permission requests, insert a verified contact address: <span class="owner-input">[IP CONTACT EMAIL REQUIRED — to be inserted by the owner before publication]</span></p>

        <h2>Third-party references</h2>
        <p>References to third-party companies, products or platforms on this website are for identification and reference only. Such references do not imply endorsement, affiliation or partnership unless explicitly stated.</p>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
