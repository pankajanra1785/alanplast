<?php
/**
 * HTML Sitemap — SEO & user navigation
 */
$meta_title = 'Sitemap | AlanPlast';
$meta_description = 'Complete sitemap of AlanPlast website — pages, product categories and all PVC pipe products.';
$body_class = 'page-sitemap';

require_once __DIR__ . '/inc/header.php';
?>

<section class="page-hero page-hero--sm" style="background-image:url('<?= asset('assets/images/gallery/page-banner.jpg') ?>')">
    <div class="page-hero__overlay"></div>
    <div class="container">
        <h1>Sitemap</h1>
        <?php
        $items = [
            ['label' => 'Home', 'url' => site_url()],
            ['label' => 'Sitemap', 'url' => ''],
        ];
        include BASE_PATH . '/components/breadcrumb.php';
        ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="sitemap-grid">
            <div>
                <h2>Main Pages</h2>
                <ul class="sitemap-list">
                    <li><a href="<?= site_url() ?>">Home</a></li>
                    <li><a href="<?= site_url('about-us.php') ?>">About Us</a></li>
                    <li><a href="<?= site_url('about-us.php') ?>#mission">Mission &amp; Vision</a></li>
                    <li><a href="<?= site_url('about-us.php') ?>#infrastructure">Infrastructure</a></li>
                    <li><a href="<?= site_url('about-us.php') ?>#quality">Quality</a></li>
                    <li><a href="<?= site_url('products.php') ?>">Products</a></li>
                    <li><a href="<?= site_url('contact-us.php') ?>">Contact Us</a></li>
                    <li><a href="<?= site_url('privacy-policy.php') ?>">Privacy Policy</a></li>
                    <li><a href="<?= site_url('terms.php') ?>">Terms of Use</a></li>
                </ul>
            </div>

            <div>
                <h2>Categories</h2>
                <ul class="sitemap-list">
                    <?php foreach ($categories as $cat): ?>
                    <li><a href="<?= site_url('category-details.php?slug=') ?><?= e($cat['slug']) ?>"><?= e($cat['name']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="sitemap-products">
                <h2>All Products</h2>
                <ul class="sitemap-list sitemap-list--cols">
                    <?php foreach ($products as $product): ?>
                    <li>
                        <a href="<?= site_url('product-details.php?slug=') ?><?= e($product['slug']) ?>">
                            <?= e($product['name']) ?>
                        </a>
                        <small><?= e($categories[$product['category']]['name'] ?? '') ?></small>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php include BASE_PATH . '/inc/footer.php'; ?>
