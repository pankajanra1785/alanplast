<?php
/**
 * Product Details — SEO + Lead Generation layout
 */
require_once __DIR__ . '/includes/config.php';

$slug = $_GET['slug'] ?? '';
$product = get_product($slug);

if (!$product) {
    header('Location: ' . site_url('404.php'));
    exit;
}

$product = enrich_product($product);
$category = get_category($product['category']);
$related = related_products($slug, 4);
$related = array_map('enrich_product', $related);

$meta_title = $product['seo_title'];
$meta_description = $product['seo_description'];
$meta_keywords = $product['keywords'];
$meta_image = asset($product['image']);
$body_class = 'page-product';
$og_type = 'product';
$canonical = SITE_URL . '/product-details.php?slug=' . rawurlencode($product['slug']);

$waQuick = whatsapp_url(
    "Hello AlanPlast,\n\nI want pricing for {$product['name']}.\nPlease share available sizes, MOQ and delivery."
);
$callTel = phone_tel($config['contact']['phone'][0]);
$callDisplay = $config['contact']['phone_display'][0];

$faqSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(static function ($faq) {
        return [
            '@type' => 'Question',
            'name' => $faq['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faq['a'],
            ],
        ];
    }, $product['faqs'] ?? []),
];

$productSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $product['name'],
    'description' => $product['seo_description'],
    'image' => SITE_URL . '/' . ltrim($product['image'], '/'),
    'sku' => $product['slug'],
    'brand' => ['@type' => 'Brand', 'name' => 'AlanPlast'],
    'manufacturer' => [
        '@type' => 'Organization',
        'name' => 'AlanPlast',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $config['contact']['street'],
            'addressLocality' => $config['contact']['city'],
            'addressRegion' => $config['contact']['state'],
            'postalCode' => $config['contact']['pincode'],
            'addressCountry' => 'IN',
        ],
    ],
    'category' => $category['name'] ?? 'PVC Pipe',
    'offers' => [
        '@type' => 'Offer',
        'availability' => 'https://schema.org/InStock',
        'priceCurrency' => 'INR',
        'url' => $canonical,
        'seller' => ['@type' => 'Organization', 'name' => 'AlanPlast'],
    ],
];

$breadcrumbSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => SITE_URL . '/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Products', 'item' => SITE_URL . '/products.php'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $category['name'] ?? 'Category', 'item' => SITE_URL . '/category-details.php?slug=' . rawurlencode($product['category'])],
        ['@type' => 'ListItem', 'position' => 4, 'name' => $product['name'], 'item' => $canonical],
    ],
];

require_once __DIR__ . '/inc/header.php';
?>

<script type="application/ld+json"><?= json_encode($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<script type="application/ld+json"><?= json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<script type="application/ld+json"><?= json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>

<!-- Product hero -->
<section class="pd-hero">
    <div class="container">
        <nav class="pd-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= site_url() ?>">Home</a>
            <span>/</span>
            <a href="<?= site_url('products.php') ?>">Products</a>
            <span>/</span>
            <a href="<?= site_url('category-details.php?slug=' . rawurlencode($product['category'])) ?>"><?= e($category['name'] ?? 'Category') ?></a>
            <span>/</span>
            <span><?= e($product['name']) ?></span>
        </nav>

        <div class="pd-hero__grid">
            <div class="pd-gallery" data-aos="fade-right">
                <a href="<?= asset($product['image']) ?>" class="glightbox pd-gallery__main" data-gallery="product">
                    <img src="<?= asset($product['image']) ?>" alt="<?= e($product['name']) ?> – AlanPlast PVC pipe manufacturer Kota" width="640" height="480">
                    <span class="pd-gallery__zoom">View</span>
                </a>
                <?php if (!empty($product['gallery']) && count($product['gallery']) > 1): ?>
                <div class="pd-gallery__thumbs">
                    <?php foreach ($product['gallery'] as $i => $img): ?>
                    <a href="<?= asset($img) ?>" class="glightbox <?= $i === 0 ? 'is-active' : '' ?>" data-gallery="product">
                        <img src="<?= asset($img) ?>" alt="<?= e($product['name']) ?> image <?= $i + 1 ?>" loading="lazy" width="96" height="72">
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="pd-summary" data-aos="fade-left">
                <a href="<?= site_url('category-details.php?slug=' . rawurlencode($product['category'])) ?>" class="pd-summary__cat"><?= e($category['name'] ?? '') ?></a>
                <h1><?= e($product['h1']) ?></h1>
                <p class="pd-summary__short"><?= e($product['short']) ?></p>

                <ul class="pd-chips">
                    <li>Made in Kota, Rajasthan</li>
                    <li>Since <?= (int) COMPANY_EST ?></li>
                    <li>Dealer &amp; bulk supply</li>
                    <li>PAN India dispatch</li>
                </ul>

                <?php if (!empty($product['features'])): ?>
                <ul class="pd-feature-hits">
                    <?php foreach (array_slice($product['features'], 0, 4) as $f): ?>
                    <li><?= e($f) ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>

                <div class="pd-summary__cta">
                    <a href="#get-quote" class="btn btn-accent btn-lg">Get Best Price</a>
                    <a href="<?= e($waQuick) ?>" class="btn btn-dark btn-lg" target="_blank" rel="noopener">Get quote on WhatsApp</a>
                    <a href="tel:<?= e($callTel) ?>" class="btn btn-outline-dark">Call <?= e($callDisplay) ?></a>
                </div>

                <p class="pd-summary__note">Need sizes, MOQ or dealer rates? Our Kota team typically responds the same business day.</p>
            </div>
        </div>
    </div>
</section>

<!-- Trust strip -->
<section class="pd-trust">
    <div class="container">
        <div class="pd-trust__row">
            <div class="pd-trust__item"><strong>2,000 T/year</strong><span>Annual capacity</span></div>
            <div class="pd-trust__item"><strong>5</strong><span>Product families</span></div>
            <div class="pd-trust__item"><strong>17+</strong><span>Product variants</span></div>
            <div class="pd-trust__item"><strong>100%</strong><span>Power backup</span></div>
        </div>
    </div>
</section>

<section class="section pd-main">
    <div class="container">
        <div class="pd-layout">
            <div class="pd-content">

                <!-- SEO intro -->
                <article class="pd-block" id="overview" data-aos="fade-up">
                    <h2>About <?= e($product['name']) ?></h2>
                    <?php foreach ($product['intro'] as $para): ?>
                    <p><?= e($para) ?></p>
                    <?php endforeach; ?>
                    <p>
                        Looking for a reliable <strong><?= e($category['name'] ?? 'PVC pipe') ?> manufacturer in Kota</strong>?
                        AlanPlast supplies <strong><?= e($product['name']) ?></strong> to dealers, contractors and industrial buyers across India.
                        <a href="#get-quote">Request a quotation</a> or
                        <a href="<?= e($waQuick) ?>" target="_blank" rel="noopener">message us on WhatsApp</a>.
                    </p>
                </article>

                <?php if (!empty($product['benefits'])): ?>
                <div class="pd-block" data-aos="fade-up">
                    <h2>Key Benefits</h2>
                    <div class="pd-benefits">
                        <?php foreach ($product['benefits'] as $b): ?>
                        <div class="pd-benefit">
                            <h3><?= e($b['title']) ?></h3>
                            <p><?= e($b['text']) ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="pd-split" data-aos="fade-up">
                    <?php if (!empty($product['features'])): ?>
                    <div class="pd-block">
                        <h2>Features</h2>
                        <ul class="check-list">
                            <?php foreach ($product['features'] as $f): ?>
                            <li><?= e($f) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($product['applications'])): ?>
                    <div class="pd-block">
                        <h2>Applications</h2>
                        <ul class="check-list">
                            <?php foreach ($product['applications'] as $a): ?>
                            <li><?= e($a) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($product['ideal_for'])): ?>
                <div class="pd-block" data-aos="fade-up">
                    <h2>Ideal For</h2>
                    <div class="pd-tags">
                        <?php foreach ($product['ideal_for'] as $tag): ?>
                        <span><?= e($tag) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($product['specs'])): ?>
                <div class="pd-block" data-aos="fade-up">
                    <h2>Specifications — <?= e($product['name']) ?></h2>
                    <p class="pd-muted">Indicative sizes from AlanPlast. Confirm latest stock and custom lengths when you enquire.</p>
                    <div class="table-responsive">
                        <table class="specs-table">
                            <thead>
                                <tr>
                                    <?php foreach ($product['spec_headers'] as $h): ?>
                                    <th><?= e($h) ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($product['specs'] as $row): ?>
                                <tr>
                                    <td><?= e($row['size_inch']) ?></td>
                                    <td><?= e($row['size_mm']) ?></td>
                                    <td><?= e($row['weight']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="pd-inline-cta">
                        <span>Need a size not listed?</span>
                        <a href="<?= e($waQuick) ?>" class="btn btn-accent btn-sm" target="_blank" rel="noopener">Ask on WhatsApp</a>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Mid-page lead magnet -->
                <aside class="pd-mid-cta" data-aos="fade-up">
                    <div>
                        <h2>Ready to order <?= e($product['name']) ?>?</h2>
                        <p>Get dealer rates, bulk pricing and dispatch timelines from our Kota plant — free quotation, no obligation.</p>
                    </div>
                    <div class="pd-mid-cta__actions">
                        <a href="#get-quote" class="btn btn-accent">Request Quote</a>
                        <a href="tel:<?= e($callTel) ?>" class="btn btn-dark">Call Now</a>
                    </div>
                </aside>

                <div class="pd-block pd-why" data-aos="fade-up">
                    <h2>Why Buy <?= e($product['name']) ?> from AlanPlast?</h2>
                    <div class="pd-why__grid">
                        <div>
                            <h3>Direct manufacturer</h3>
                            <p>Produced at our RIICO Industrial Area unit in Ranpur, Kota — clearer quality control and commercial terms.</p>
                        </div>
                        <div>
                            <h3>Consistent batches</h3>
                            <p>Process discipline and testing support help dealers and projects receive dependable pipe quality.</p>
                        </div>
                        <div>
                            <h3>Full PVC range</h3>
                            <p>Garden, suction, braided, LDPE/HDPE and SWR — one supplier for related piping needs.</p>
                        </div>
                        <div>
                            <h3>Fast response</h3>
                            <p>Call, WhatsApp or form enquiry — our team helps with sizes, MOQ and logistics.</p>
                        </div>
                    </div>
                </div>

                <?php if (!empty($product['faqs'])): ?>
                <div class="pd-block" id="faq" data-aos="fade-up">
                    <h2>FAQs — <?= e($product['name']) ?></h2>
                    <div class="pd-faq">
                        <?php foreach ($product['faqs'] as $i => $faq): ?>
                        <details class="pd-faq__item" <?= $i === 0 ? 'open' : '' ?>>
                            <summary><?= e($faq['q']) ?></summary>
                            <p><?= e($faq['a']) ?></p>
                        </details>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($related)): ?>
                <div class="pd-block" data-aos="fade-up">
                    <div class="pd-related-head">
                        <h2>Related <?= e($category['name'] ?? 'Products') ?></h2>
                        <a href="<?= site_url('category-details.php?slug=' . rawurlencode($product['category'])) ?>">View all →</a>
                    </div>
                    <div class="pd-related">
                        <?php foreach ($related as $rel): ?>
                        <a href="<?= site_url('product-details.php?slug=' . rawurlencode($rel['slug'])) ?>" class="pd-related__card">
                            <img src="<?= asset($rel['image']) ?>" alt="<?= e($rel['name']) ?>" loading="lazy" width="220" height="140">
                            <div>
                                <strong><?= e($rel['name']) ?></strong>
                                <span>Get price →</span>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <aside class="pd-aside" id="get-quote">
                <?php
                $enquiry_id = 'side';
                include BASE_PATH . '/components/product-enquiry.php';
                ?>
                <div class="pd-aside__contact">
                    <h4>Talk to sales</h4>
                    <a href="tel:<?= e(phone_tel($config['contact']['phone'][0])) ?>"><?= e($config['contact']['phone_display'][0]) ?></a>
                    <a href="tel:<?= e(phone_tel($config['contact']['phone'][1])) ?>"><?= e($config['contact']['phone_display'][1]) ?></a>
                    <a href="mailto:<?= e($config['contact']['email'][0]) ?>"><?= e($config['contact']['email'][0]) ?></a>
                    <p><?= e($config['contact']['address']) ?></p>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php
$cta_label = 'Bulk & dealer supply';
$cta_title = 'Need bulk supply of ' . $product['name'] . '?';
$cta_text  = 'Speak with AlanPlast for dealer rates, project quantities and technical guidance from our Kota plant.';
$cta_btn   = 'Contact Sales';
$cta_url   = site_url('contact-us.php') . '?product=' . rawurlencode($product['name']) . '#enquiry';
$cta_btn2  = 'WhatsApp quote';
$cta_url2  = $waQuick;
include BASE_PATH . '/components/cta.php';
$slim_footer = true;
include BASE_PATH . '/inc/footer.php';
?>
