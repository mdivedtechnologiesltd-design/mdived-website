<?php require_once __DIR__ . '/site-config.php'; ?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-top">
      <div class="footer-brand">
        <img src="assets/images/mdived-logo.png" alt="Mdived Technologies Ltd. multicolour wordmark" width="124" height="62" loading="lazy">
        <p class="footer-tagline"><?php echo md_e(MD_TAGLINE); ?></p>
        <p class="footer-note">A technology company founded in Bangladesh<?php echo md_e(', ' . MD_FOUNDED . '.'); ?></p>
      </div>
      <nav class="footer-columns" aria-label="Footer">
        <div class="footer-column">
          <h2 class="footer-heading">Company</h2>
          <ul>
            <li><a href="about.php">About Mdived</a></li>
            <li><a href="story.php">Our Story</a></li>
            <li><a href="founder.php">Founder &amp; Leadership</a></li>
          </ul>
        </div>
        <div class="footer-column">
          <h2 class="footer-heading">Explore</h2>
          <ul>
            <li><a href="technology.php">Technology</a></li>
            <li><a href="products.php">Products &amp; Projects</a></li>
            <li><a href="about.php#mission-vision">Mission &amp; Vision</a></li>
          </ul>
        </div>
        <div class="footer-column">
          <h2 class="footer-heading">Support</h2>
          <ul>
            <li><a href="support.php">Help &amp; Support</a></li>
            <li><a href="index.php">Home</a></li>
          </ul>
        </div>
        <div class="footer-column">
          <h2 class="footer-heading">Legal</h2>
          <ul>
            <li><a href="privacy.php">Privacy Policy</a></li>
            <li><a href="terms.php">Terms of Use</a></li>
            <li><a href="cookies.php">Cookie Policy</a></li>
            <li><a href="copyright.php">Copyright &amp; IP</a></li>
          </ul>
        </div>
      </nav>
    </div>
    <div class="footer-bottom">
      <p><?php echo md_e(MD_COPYRIGHT); ?></p>
      <ul class="footer-legal-links">
        <li><a href="privacy.php">Privacy</a></li>
        <li><a href="terms.php">Terms</a></li>
        <li><a href="cookies.php">Cookies</a></li>
      </ul>
    </div>
  </div>
</footer>
<button class="back-to-top" type="button" hidden aria-label="Back to top">
  <svg class="icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
</button>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Mdived Technologies Ltd.",
  "alternateName": "MDIVED",
  "url": "https://mdived.com/",
  "logo": "https://mdived.com/assets/images/mdived-logo.png",
  "slogan": "Innovating Today, Empowering Tomorrow.",
  "foundingDate": "2026-12-08",
  "foundingLocation": {
    "@type": "Place",
    "address": {
      "@type": "PostalAddress",
      "addressCountry": "BD"
    }
  },
  "founder": {
    "@type": "Person",
    "name": "Md. Mofakkerul Islam Nahid",
    "jobTitle": "Founder & CEO",
    "worksFor": {
      "@type": "Organization",
      "name": "Mdived Technologies Ltd."
    }
  },
  "description": "Mdived Technologies Ltd. is a technology company founded in Bangladesh with a broad outlook on innovation, responsible development and useful technology."
}
</script>
</body>
</html>
