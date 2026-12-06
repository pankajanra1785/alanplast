<?php
/**
 * AlanPlast — Helper Functions
 */

declare(strict_types=1);

function e(?string $str): string
{
    return htmlspecialchars((string) $str, ENT_QUOTES, 'UTF-8');
}

function asset(string $path): string
{
    $path = ltrim($path, '/');
    $base = defined('BASE_URL') ? BASE_URL : '';
    $url = ($base === '' ? '' : $base) . '/' . $path;

    // Optional cache-bust: asset('assets/css/main.css', true) via query not used —
    // callers append ?v= manually or use asset_ver().
    return $url;
}

/** Asset URL with cache-busting version (use for CSS/JS). */
function asset_ver(string $path): string
{
    $v = defined('ASSET_VERSION') ? ASSET_VERSION : (string) time();
    return asset($path) . '?v=' . rawurlencode($v);
}

function url_to(string $page = '', array $params = []): string
{
    $basePrefix = defined('BASE_URL') ? BASE_URL : '';
    if ($page === '' || $page === 'index' || $page === 'home') {
        $base = $basePrefix . '/';
    } else {
        $base = $basePrefix . '/' . ltrim($page, '/');
    }
    if (!empty($params)) {
        $base .= (str_contains($base, '?') ? '&' : '?') . http_build_query($params);
    }
    return $base;
}

function site_url(string $path = ''): string
{
    $base = defined('BASE_URL') ? BASE_URL : '';
    if ($path === '' || $path === '/') {
        return $base . '/';
    }
    return $base . '/' . ltrim($path, '/');
}

function current_page(): string
{
    $script = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php', '.php');
    return $script === 'index' ? 'home' : $script;
}

function is_active(string $page): bool
{
    return current_page() === $page;
}

function get_category(string $slug): ?array
{
    global $categories;
    return $categories[$slug] ?? null;
}

function get_product(string $slug): ?array
{
    global $products;
    return $products[$slug] ?? null;
}

function products_by_category(string $categorySlug): array
{
    global $products;
    return array_filter($products, static fn($p) => ($p['category'] ?? '') === $categorySlug);
}

function featured_products(int $limit = 8): array
{
    global $products;
    $featured = array_filter($products, static fn($p) => !empty($p['featured']));
    return array_slice($featured, 0, $limit);
}

function related_products(string $slug, int $limit = 4): array
{
    $product = get_product($slug);
    if (!$product) {
        return [];
    }
    $related = products_by_category($product['category']);
    unset($related[$slug]);
    return array_slice($related, 0, $limit);
}

function phone_tel(string $phone): string
{
    return preg_replace('/\D+/', '', $phone) ?? $phone;
}

function whatsapp_url(string $message = ''): string
{
    global $config;
    $wa = $config['contact']['whatsapp'] ?? '919667865253';
    $url = 'https://wa.me/' . $wa;
    if ($message !== '') {
        $url .= '?text=' . rawurlencode($message);
    }
    return $url;
}

function format_phone(string $phone): string
{
    $digits = phone_tel($phone);
    if (strlen($digits) === 10) {
        return substr($digits, 0, 3) . '-' . substr($digits, 3, 3) . '-' . substr($digits, 6);
    }
    return $phone;
}

/** Pluralize a noun for product counts (1 product / 2 products). */
function plural_label(int $count, string $singular, string $plural = ''): string
{
    $plural = $plural !== '' ? $plural : $singular . 's';
    return $count . ' ' . ($count === 1 ? $singular : $plural);
}

function capacity_label(string $mode = 'full'): string
{
    global $config;
    if ($mode === 'short') {
        return (string) ($config['company']['capacity_short'] ?? '2,000 T/year');
    }
    return (string) ($config['company']['capacity'] ?? '2,000 tonnes per year');
}

function map_directions_url(): string
{
    global $config;
    return (string) ($config['contact']['map_directions']
        ?? $config['contact']['map_link']
        ?? '');
}

function map_place_url(): string
{
    global $config;
    return (string) ($config['contact']['map_link']
        ?? $config['contact']['map_directions']
        ?? '');
}

/** Absolute URL for OG/meta images (production SITE_URL, strips local BASE_URL). */
function absolute_url(string $path): string
{
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    if (defined('BASE_URL') && BASE_URL !== '' && str_starts_with($path, BASE_URL . '/')) {
        $path = substr($path, strlen(BASE_URL));
    }
    return rtrim(SITE_URL, '/') . '/' . ltrim($path, '/');
}

function excerpt(string $text, int $limit = 220): string
{
    $text = trim(preg_replace('/\s+/', ' ', $text) ?? $text);
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    $cut = mb_substr($text, 0, $limit);
    $space = mb_strrpos($cut, ' ');
    if ($space !== false && $space > (int) ($limit * 0.6)) {
        $cut = mb_substr($cut, 0, $space);
    }
    return rtrim($cut, ".,;: ") . '…';
}

function page_title(string $title = ''): string
{
    global $config;
    if ($title === '') {
        return $config['seo']['default_title'];
    }
    return $title . ' | ' . SITE_NAME;
}

/**
 * SVG icon for social networks
 */
function social_icon(string $network, int $size = 18): string
{
    $s = (string) $size;
    $icons = [
        'facebook' => '<svg xmlns="http://www.w3.org/2000/svg" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"/></svg>',
        'twitter' => '<svg xmlns="http://www.w3.org/2000/svg" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.744l7.727-8.835L1.254 2.25H8.08l4.253 5.622L18.244 2.25zm-1.161 17.52h1.833L7.084 4.126H5.117L17.083 19.77z"/></svg>',
        'linkedin' => '<svg xmlns="http://www.w3.org/2000/svg" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>',
        'instagram' => '<svg xmlns="http://www.w3.org/2000/svg" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>',
        'youtube' => '<svg xmlns="http://www.w3.org/2000/svg" width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
    ];

    return $icons[$network] ?? '';
}

function render_social_links(string $class = 'footer-social'): void
{
    global $config;
    $labels = [
        'facebook'  => 'Facebook',
        'twitter'   => 'Twitter / X',
        'linkedin'  => 'LinkedIn',
        'instagram' => 'Instagram',
        'youtube'   => 'YouTube',
    ];
    echo '<ul class="' . e($class) . '">';
    foreach ($config['social'] as $network => $link) {
        $label = $labels[$network] ?? ucfirst($network);
        echo '<li>';
        echo '<a href="' . e($link) . '" target="_blank" rel="noopener noreferrer" class="social-icon social-icon--' . e($network) . '" aria-label="' . e($label) . '" title="' . e($label) . '">';
        echo social_icon($network, 18);
        echo '</a>';
        echo '</li>';
    }
    echo '</ul>';
}

function render_breadcrumb(array $items): void
{
    include BASE_PATH . '/components/breadcrumb.php';
}

function include_component(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    $file = BASE_PATH . '/components/' . $name . '.php';
    if (file_exists($file)) {
        include $file;
    }
}
