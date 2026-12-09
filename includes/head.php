<?php
require_once __DIR__ . '/site-config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo md_e($md_page['title']); ?></title>
<meta name="description" content="<?php echo md_e($md_page['description']); ?>">
<link rel="canonical" href="<?php echo md_e($md_page['canonical']); ?>">
<meta name="theme-color" content="#ffffff">
<link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon-32.png">
<link rel="icon" type="image/png" sizes="64x64" href="assets/images/favicon-64.png">
<link rel="apple-touch-icon" href="assets/images/apple-touch-icon.png">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?php echo md_e(MD_SITE_NAME); ?>">
<meta property="og:title" content="<?php echo md_e($md_page['title']); ?>">
<meta property="og:description" content="<?php echo md_e($md_page['description']); ?>">
<meta property="og:url" content="<?php echo md_e($md_page['canonical']); ?>">
<meta property="og:image" content="<?php echo md_e(MD_BASE_URL . 'assets/images/og-logo.png'); ?>">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="<?php echo md_e($md_page['title']); ?>">
<meta name="twitter:description" content="<?php echo md_e($md_page['description']); ?>">
<meta name="twitter:image" content="<?php echo md_e(MD_BASE_URL . 'assets/images/og-logo.png'); ?>">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/components.css">
<link rel="stylesheet" href="assets/css/responsive.css">
<script defer src="assets/js/navigation.js"></script>
<script defer src="assets/js/search.js"></script>
<script defer src="assets/js/main.js"></script>
