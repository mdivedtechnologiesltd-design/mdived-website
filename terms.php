<?php
require_once __DIR__ . '/includes/site-config.php';

$md_page = [
    'slug' => 'terms',
    'title' => 'Terms of Use — Mdived Technologies Ltd.',
    'description' => 'The terms that govern use of the official Mdived Technologies Ltd. website: acceptable use, intellectual property, disclaimers and changes.',
    'canonical' => MD_BASE_URL . 'terms.php',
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
        <span aria-current="page">Terms of Use</span>
      </nav>
      <h1>Terms of Use</h1>
      <p class="page-lede">Effective date: 08 December 2026. By accessing or using this website, you agree to use it lawfully and responsibly.</p>
    </div>
  </section>

  <section class="section" style="padding-top: clamp(24px, 4vw, 48px);">
    <div class="container">
      <div class="prose">
        <p class="meta-note">These terms are a practical first draft — not a legal opinion. The governing-law and jurisdiction clause requires local legal review before final publication.</p>

        <h2>Welcome</h2>
        <p>Welcome to mdived.com, the official website of Mdived Technologies Ltd. If you do not agree with these terms, please discontinue use of the website.</p>

        <h2>Website purpose</h2>
        <p>This website provides general information about Mdived Technologies Ltd., its corporate identity, philosophy, technology interests and initiatives that have been approved for public announcement. Unless expressly stated otherwise, website content is informational and does not constitute a commercial offer, professional advice, warranty or contractual commitment.</p>

        <h2>Acceptable use</h2>
        <p>You must not misuse the website, attempt unauthorised access, interfere with its operation, introduce malicious code, scrape or overload the service, misrepresent your affiliation with Mdived, or use the website in a way that violates applicable law or the rights of others.</p>

        <h2>Intellectual property</h2>
        <p>Unless a page states otherwise, original text, graphics, design elements and other materials created by or lawfully owned by Mdived are protected by applicable intellectual-property laws. The Mdived name and logo must not be used in a way that suggests endorsement, affiliation or permission without written authorisation. Third-party names, marks and materials remain the property of their respective owners. See <a href="copyright.php">Copyright &amp; Intellectual Property</a>.</p>

        <h2>External links</h2>
        <p>Links to third-party websites are provided for convenience or reference. Mdived does not control and is not responsible for third-party content, availability, terms or privacy practices.</p>

        <h2>Availability and disclaimers</h2>
        <p>We aim to keep the website available and accurate, but do not guarantee uninterrupted access, error-free operation or that every page will always be current. To the extent permitted by applicable law, the website is provided on an &ldquo;as is&rdquo; and &ldquo;as available&rdquo; basis. Nothing in these terms excludes rights or remedies that cannot lawfully be excluded.</p>

        <h2>Changes and governing law</h2>
        <p>Mdived may update the website or these terms. The updated version will be published on this page with a revised effective date. <span class="owner-input">[GOVERNING LAW / JURISDICTION — to be confirmed by the owner with qualified local legal advice]</span></p>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
