<?php
require_once __DIR__ . '/site-config.php';
?>
<a class="skip-link" href="#main">Skip to main content</a>
<header class="site-header">
  <div class="container header-inner">
    <div class="header-left">
      <button class="icon-button menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-drawer" aria-label="Open navigation menu">
        <svg class="icon icon-menu" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/></svg>
        <svg class="icon icon-close" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="6" y1="6" x2="18" y2="18"/><line x1="18" y1="6" x2="6" y2="18"/></svg>
      </button>
      <a class="brand" href="index.php" aria-label="Mdived Technologies Ltd. — Home">
        <img src="assets/images/mdived-logo.png" alt="Mdived Technologies Ltd. multicolour wordmark" width="124" height="62" class="brand-logo">
      </a>
    </div>
    <nav class="primary-nav" aria-label="Primary">
      <ul class="nav-list">
        <li class="nav-item has-dropdown">
          <button type="button" class="nav-link dropdown-toggle<?php echo $md_page['slug'] === 'about' || $md_page['slug'] === 'story' || $md_page['slug'] === 'founder' ? ' is-active' : ''; ?>" aria-expanded="false" aria-controls="dropdown-company">
            Company
            <svg class="icon icon-chevron" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <ul class="dropdown" id="dropdown-company">
            <li><a href="about.php"<?php echo $md_page['slug'] === 'about' ? ' aria-current="page"' : ''; ?>>About Mdived</a></li>
            <li><a href="story.php"<?php echo $md_page['slug'] === 'story' ? ' aria-current="page"' : ''; ?>>Our Story</a></li>
            <li><a href="about.php#mission-vision">Mission &amp; Vision</a></li>
            <li><a href="founder.php"<?php echo $md_page['slug'] === 'founder' ? ' aria-current="page"' : ''; ?>>Founder &amp; Leadership</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link<?php echo $md_page['slug'] === 'technology' ? ' is-active' : ''; ?>" href="technology.php"<?php echo $md_page['slug'] === 'technology' ? ' aria-current="page"' : ''; ?>>Technology</a></li>
        <li class="nav-item"><a class="nav-link<?php echo $md_page['slug'] === 'products' ? ' is-active' : ''; ?>" href="products.php"<?php echo $md_page['slug'] === 'products' ? ' aria-current="page"' : ''; ?>>Products</a></li>
        <li class="nav-item"><a class="nav-link<?php echo $md_page['slug'] === 'support' ? ' is-active' : ''; ?>" href="support.php"<?php echo $md_page['slug'] === 'support' ? ' aria-current="page"' : ''; ?>>Support</a></li>
      </ul>
    </nav>
    <div class="header-actions">
      <button class="icon-button search-toggle" type="button" aria-expanded="false" aria-controls="search-panel" aria-label="Open site search">
        <svg class="icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.3" y2="16.3"/></svg>
      </button>
    </div>
  </div>
  <div class="search-panel" id="search-panel" hidden>
    <div class="container">
      <form class="search-form" role="search" onsubmit="return false;">
        <label class="search-label" for="site-search-input">Search this website</label>
        <div class="search-field">
          <svg class="icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.3" y2="16.3"/></svg>
          <input type="search" id="site-search-input" name="q" placeholder="Search pages — try “mission” or “founder”" autocomplete="off">
          <button type="button" class="icon-button search-close" aria-label="Close search">
            <svg class="icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="6" y1="6" x2="18" y2="18"/><line x1="18" y1="6" x2="6" y2="18"/></svg>
          </button>
        </div>
      </form>
      <ul class="search-results" id="search-results" aria-live="polite"></ul>
    </div>
  </div>
</header>

<div class="drawer-backdrop" hidden></div>
<nav class="mobile-drawer" id="mobile-drawer" aria-label="Site menu" hidden>
  <div class="drawer-head">
    <span class="drawer-title">Menu</span>
    <button class="icon-button drawer-close" type="button" aria-label="Close navigation menu">
      <svg class="icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="6" y1="6" x2="18" y2="18"/><line x1="18" y1="6" x2="6" y2="18"/></svg>
    </button>
  </div>
  <div class="drawer-body">
    <p class="drawer-group-title">Company</p>
    <ul class="drawer-list">
      <li><a href="about.php">About Mdived</a></li>
      <li><a href="story.php">Our Story</a></li>
      <li><a href="about.php#mission-vision">Mission &amp; Vision</a></li>
      <li><a href="founder.php">Founder &amp; Leadership</a></li>
    </ul>
    <p class="drawer-group-title">Explore</p>
    <ul class="drawer-list">
      <li><a href="technology.php">Technology</a></li>
      <li><a href="products.php">Products &amp; Projects</a></li>
    </ul>
    <p class="drawer-group-title">Support</p>
    <ul class="drawer-list">
      <li><a href="support.php">Help &amp; Support</a></li>
    </ul>
    <p class="drawer-group-title">Legal</p>
    <ul class="drawer-list">
      <li><a href="privacy.php">Privacy Policy</a></li>
      <li><a href="terms.php">Terms of Use</a></li>
      <li><a href="cookies.php">Cookie Policy</a></li>
      <li><a href="copyright.php">Copyright &amp; Intellectual Property</a></li>
    </ul>
  </div>
</nav>
