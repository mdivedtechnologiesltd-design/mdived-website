<?php
/**
 * Mdived Technologies Ltd. — site configuration
 * Single place to update the site name, base URL and shared metadata.
 * No database, sessions or server-side business logic.
 */

define('MD_SITE_NAME', 'Mdived Technologies Ltd.');
define('MD_BRAND', 'MDIVED');
define('MD_TAGLINE', 'Innovating Today, Empowering Tomorrow.');
define('MD_BASE_URL', 'https://mdived.com/');
define('MD_FOUNDED', '08 December 2026');
define('MD_COPYRIGHT', '© 2026 Mdived Technologies Ltd. All Rights Reserved.');

/**
 * Escape output for safe HTML rendering.
 */
function md_e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
