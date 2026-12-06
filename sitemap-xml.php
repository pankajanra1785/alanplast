<?php
/**
 * XML Sitemap for Google / Bing
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

header('Content-Type: application/xml; charset=utf-8');
header('X-Robots-Tag: noindex'); // the sitemap file itself

$base = rtrim(SITE_URL, '/');
// Prefer production canonical; for local preview use current host if needed
$host = $_SERVER['HTTP_HOST'] ?? '';
if ($host && (str_contains($host, 'localhost') || str_contains($host, '127.0.0.1'))) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $base = $scheme . '://' . $host . (defined('BASE_URL') ? BASE_URL : '');
}

$urls = [];

$add = static function (string $loc, string $priority = '0.5', string $changefreq = 'monthly') use (&$urls, $base): void {
    $urls[] = [
        'loc' => $base . '/' . ltrim($loc, '/'),
        'priority' => $priority,
        'changefreq' => $changefreq,
        'lastmod' => date('Y-m-d'),
    ];
};

$add('', '1.0', 'weekly');
$add('about-us.php', '0.8', 'monthly');
$add('products.php', '0.9', 'weekly');
$add('contact-us.php', '0.8', 'monthly');
$add('privacy-policy.php', '0.3', 'yearly');
$add('terms.php', '0.3', 'yearly');
$add('sitemap.php', '0.4', 'monthly');

foreach ($categories as $cat) {
    $add('category-details.php?slug=' . rawurlencode($cat['slug']), '0.8', 'weekly');
}

foreach ($products as $product) {
    $add('product-details.php?slug=' . rawurlencode($product['slug']), '0.7', 'weekly');
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $u): ?>
  <url>
    <loc><?= htmlspecialchars($u['loc'], ENT_XML1) ?></loc>
    <lastmod><?= e($u['lastmod']) ?></lastmod>
    <changefreq><?= e($u['changefreq']) ?></changefreq>
    <priority><?= e($u['priority']) ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
