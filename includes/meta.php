<?php
/**
 * AlanPlast — SEO Meta Tags
 * Expects: $meta_title, $meta_description, $meta_image, $canonical (optional)
 */

declare(strict_types=1);

global $config;

$meta_title       = $meta_title ?? $config['seo']['default_title'];
$meta_description = $meta_description ?? $config['seo']['default_description'];
$meta_keywords    = $meta_keywords ?? $config['seo']['keywords'];
$meta_image       = $meta_image ?? 'assets/images/hero/hero-facility.jpg';
$requestPath      = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
// Prefer clean production paths for canonical (strip local /alan etc.)
$canonicalPath    = $requestPath;
if (defined('BASE_URL') && BASE_URL !== '' && str_starts_with($canonicalPath, BASE_URL)) {
    $canonicalPath = substr($canonicalPath, strlen(BASE_URL)) ?: '/';
}
$canonical        = $canonical ?? (rtrim(SITE_URL, '/') . ($canonicalPath === '/' ? '/' : $canonicalPath));
$og_type          = $og_type ?? 'website';
$og_image         = absolute_url(is_string($meta_image) ? $meta_image : 'assets/images/hero/hero-facility.jpg');
?>
<title><?= e($meta_title) ?></title>
<meta name="description" content="<?= e($meta_description) ?>">
<meta name="keywords" content="<?= e($meta_keywords) ?>">
<meta name="author" content="<?= e(SITE_NAME) ?>">
<meta name="robots" content="index, follow">
<link rel="canonical" href="<?= e($canonical) ?>">

<!-- Open Graph -->
<meta property="og:type" content="<?= e($og_type) ?>">
<meta property="og:title" content="<?= e($meta_title) ?>">
<meta property="og:description" content="<?= e($meta_description) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($og_image) ?>">
<meta property="og:site_name" content="<?= e(SITE_NAME) ?>">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($meta_title) ?>">
<meta name="twitter:description" content="<?= e($meta_description) ?>">
<meta name="twitter:image" content="<?= e($og_image) ?>">

<!-- Schema.org Organization (placeholder) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "<?= e(SITE_NAME) ?>",
  "url": "<?= e(SITE_URL) ?>",
  "logo": "<?= e(SITE_URL) ?>/assets/images/logos/logo-dark.png",
  "description": "<?= e($config['seo']['default_description']) ?>",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "<?= e($config['contact']['street']) ?>",
    "addressLocality": "<?= e($config['contact']['city']) ?>",
    "addressRegion": "<?= e($config['contact']['state']) ?>",
    "postalCode": "<?= e($config['contact']['pincode']) ?>",
    "addressCountry": "IN"
  },
  "telephone": "+91-<?= e($config['contact']['phone'][0]) ?>",
  "email": "<?= e($config['contact']['email'][0]) ?>"
}
</script>
