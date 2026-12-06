<?php
/**
 * AlanPlast — Site Configuration
 * Core PHP Frontend (Phase 1)
 */

declare(strict_types=1);

if (!defined('SITE_NAME')) define('SITE_NAME', 'AlanPlast');
if (!defined('SITE_TAGLINE')) define('SITE_TAGLINE', 'Quality Delivered Consistently');
if (!defined('SITE_URL')) define('SITE_URL', 'https://www.alanplast.in');
if (!defined('SITE_YEAR')) define('SITE_YEAR', (int) date('Y'));
if (!defined('COMPANY_EST')) define('COMPANY_EST', 2018);
if (!defined('BASE_PATH')) define('BASE_PATH', dirname(__DIR__));

/**
 * Web base path:
 * - Local XAMPP: /alan
 * - Live domain root: "" (empty)
 *
 * Prefer DOCUMENT_ROOT vs project path (reliable on LiteSpeed / cPanel).
 * Never emit filesystem paths into HTML.
 */
if (!defined('BASE_URL')) {
    $baseUrl = '';

    $docRoot = isset($_SERVER['DOCUMENT_ROOT'])
        ? realpath((string) $_SERVER['DOCUMENT_ROOT'])
        : false;
    $appRoot = realpath(BASE_PATH);

    if ($docRoot && $appRoot) {
        $docNorm = str_replace('\\', '/', $docRoot);
        $appNorm = str_replace('\\', '/', $appRoot);
        if (str_starts_with($appNorm, $docNorm)) {
            $baseUrl = substr($appNorm, strlen($docNorm));
            $baseUrl = '/' . trim(str_replace('\\', '/', (string) $baseUrl), '/');
            if ($baseUrl === '/') {
                $baseUrl = '';
            }
        }
    }

    // Fallback: SCRIPT_NAME directory (only if it looks like a web path)
    if ($baseUrl === '') {
        $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        if ($scriptName !== '' && str_starts_with($scriptName, '/')) {
            $dir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
            if ($dir !== '' && $dir !== '/' && $dir !== '.'
                && !preg_match('#^[a-zA-Z]:#', $dir)
                && !str_contains($dir, 'htdocs')
                && !str_contains($dir, 'public_html')
            ) {
                $baseUrl = $dir;
            }
        }
    }

    // Live domain at document root must never keep a local /alan prefix
    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    if ($host !== '' && str_contains($host, 'alanplast.in')) {
        $reqUri = str_replace('\\', '/', (string) ($_SERVER['REQUEST_URI'] ?? ''));
        $inSubdir = str_starts_with($reqUri, '/alan/') || str_starts_with($baseUrl, '/alan');
        // Production is served from domain root — clear accidental /alan base
        if (!$inSubdir || $baseUrl === '/alan') {
            // If app really lives in public_html root, force empty base
            if ($docRoot && $appRoot && realpath($docRoot) === realpath($appRoot)) {
                $baseUrl = '';
            }
        }
        // Hard safeguard: never use /alan on production hostname unless URI is under /alan/
        if ($baseUrl === '/alan' && !str_starts_with($reqUri, '/alan')) {
            $baseUrl = '';
        }
    }

    define('BASE_URL', $baseUrl);
}

/** Cache-bust token for CSS/JS (bump when deploying assets) */
if (!defined('ASSET_VERSION')) {
    define('ASSET_VERSION', '20261013a');
}

$config = [
    'company' => [
        'name'        => 'AlanPlast',
        'legal_name'  => 'AlanPlast',
        'tagline'     => 'Quality Delivered Consistently',
        'established' => 2018,
        'capacity'         => '2,000 tonnes per year',
        'capacity_short'   => '2,000 T/year',
        'experience_years' => max(1, (int) date('Y') - 2018),
        'industry'         => 'PVC & Plastic Pipe Manufacturing',
        'description'      => 'AlanPlast manufactures and supplies PVC garden pipes, suction hoses, braided pipes, LDPE & HDPE, and SWR & rigid pipes from Kota, Rajasthan since 2018.',
    ],
    'contact' => [
        'address'   => 'F-248, KUBER Extension, RIICO Industrial Area, Ranpur, Kota, Rajasthan – 325003',
        'street'    => 'F-248, KUBER Extension, RIICO Industrial Area, Ranpur',
        'city'      => 'Kota',
        'state'     => 'Rajasthan',
        'pincode'   => '325003',
        'country'   => 'India',
        'lat'       => 25.0618602,
        'lng'       => 75.8392262,
        'phone'     => ['9667865253', '9828387852'],
        'phone_display' => ['966-786-5253', '982-838-7852'],
        'phone_labels'  => ['Sales (Primary)', 'Alternate'],
        'email'     => ['info@alanplast.in', 'alanplastkota@gmail.com'],
        'email_labels' => ['Primary', 'Alternate'],
        'whatsapp'  => '919667865253',
        'brochure'  => 'brochure/Brochure.pdf',
        // Official Google Business place (Alanplast, Ranpur Kota)
        'map_link'  => 'https://www.google.com/maps/place/Alanplast/@25.0618602,75.8392262,18z/data=!3m1!4b1!4m6!3m5!1s0x396f85230a21b221:0xbffa2109c5b5877a!8m2!3d25.0618602!4d75.8392262!16s%2Fg%2F11s86tr0vw',
        'map_embed' => 'https://maps.google.com/maps?q=Alanplast,+F-248,+KUBER+Extension,+Riico+industrial+area,+Ranpur,+Kota,+Rajasthan+325003&ll=25.0618602,75.8392262&z=18&output=embed',
        'map_directions' => 'https://www.google.com/maps/dir/?api=1&destination=Alanplast,+F-248,+KUBER+Extension,+RIICO+Industrial+Area,+Ranpur,+Kota,+Rajasthan+325003',
    ],
    'social' => [
        'facebook'  => 'https://www.facebook.com/',
        'twitter'   => 'https://twitter.com/',
        'linkedin'  => 'https://www.linkedin.com/',
        'instagram' => 'https://instagram.com/',
        'youtube'   => 'https://youtube.com/',
    ],
    'about' => [
        'intro' => 'AlanPlast has manufactured PVC garden pipes, suction pipes and braided pipes since 2018. The company has expanded manufacturing and distribution to a capacity of 2,000 tonnes per year, along with related products such as waste pipes and connection pipes. We supply agricultural irrigation pipes, delivery and suction hoses for home and construction use, and braided pipes for industrial applications.',
        'manufacturing' => 'The AlanPlast manufacturing unit is at F-248, KUBER Extension, RIICO Industrial Area, Ranpur, Kota, Rajasthan – 325003. Production runs under one roof with modern machinery, testing equipment and 100% power backup. Flexible manufacturing methods, greener technologies and strict safety standards help us deliver consistent, world-class piping products.',
        'reach' => 'AlanPlast is a trusted piping solutions company with strong brand value domestically and internationally. We have a pan-India footprint and a growing customer base across the country, with ambitions in the global pipes and tubes market. We continue to expand our distribution and service network to strengthen brand equity across India.',
        'aspiration' => 'With over ' . max(1, (int) date('Y') - 2018) . ' years of proven experience, service and innovation, we are poised to become one of the leading manufacturers and suppliers of plastic garden, suction and braided piping systems on the global map.',
        'mission' => 'Our mission is to become a market leader by delivering high-quality products through continuous expansion, new technologies, stronger business practices, clear market focus and employee satisfaction. We also aim to give back to society by exploring renewable energy opportunities, and we work closely with customers to understand their long-term needs.',
        'vision' => 'Our vision is to achieve INR 100 crores of turnover by 2028. We aspire to lead in plastic piping systems by turning innovative ideas into reliable products. We continuously improve production, processes and quality control to stay competitive, and we focus on customer satisfaction through product quality, ease of use, availability and cost-performance — always conducting business with trust and quality.',
    ],
    'stats' => [
        ['value' => 2018, 'suffix' => '', 'label' => 'Established in'],
        ['value' => 2000, 'suffix' => ' T/year', 'label' => 'Annual capacity'],
        ['value' => 5, 'suffix' => '', 'label' => 'Product families'],
        ['value' => 17, 'suffix' => '+', 'label' => 'Product variants'],
        ['value' => 99, 'suffix' => '%', 'label' => 'Customer satisfaction'],
        ['value' => 100, 'suffix' => '%', 'label' => 'Power backup'],
    ],
    'seo' => [
        'default_title' => 'AlanPlast | Premium PVC Pipe Manufacturer in Kota, Rajasthan',
        'default_description' => 'AlanPlast manufactures PVC garden pipes, suction hose, braided pipes, LDPE & HDPE and SWR rigid pipes in Kota, Rajasthan since 2018 — with 2,000 tonnes per year capacity.',
        'keywords' => 'AlanPlast, PVC garden pipe, suction hose, braided pipe, LDPE HDPE, SWR pipe, Kota, Rajasthan, pipe manufacturer',
    ],
];

require_once __DIR__ . '/products.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/product-content.php';
require_once __DIR__ . '/menu.php';
