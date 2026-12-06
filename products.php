<?php
/**
 * Products Listing — Main categories (click opens category page)
 */
$meta_title = 'Products | AlanPlast PVC Pipes & Hoses';
$meta_description = 'Explore AlanPlast product categories — PVC Garden Pipe, Suction Hose, Braided Pipe, LDPE & HDPE, SWR & Rigid Pipe.';
$body_class = 'page-products';

require_once __DIR__ . '/inc/header.php';
?>

<section class="page-hero" style="background-image:url('<?= asset('assets/images/gallery/page-banner.jpg') ?>')">
    <div class="page-hero__overlay"></div>
    <div class="container">
        <h1 data-aos="fade-up">Our Products</h1>
        <?php
        $items = [
            ['label' => 'Home', 'url' => site_url()],
            ['label' => 'Products', 'url' => ''],
        ];
        include BASE_PATH . '/components/breadcrumb.php';
        ?>
    </div>
</section>

<section class="section products-browse">
    <div class="container">
        <div class="section-head" data-aos="fade-up">
            <div class="section-label">Main Categories</div>
            <h2 class="section-title">Choose a product family</h2>
            <p class="section-lead">Select a category to open its full product list.</p>
        </div>

        <nav class="cat-picker" aria-label="Product categories" data-aos="fade-up">
            <?php foreach ($categories as $cat):
                $count = count(products_by_category($cat['slug']));
            ?>
            <a
                href="<?= site_url('category-details.php?slug=' . rawurlencode($cat['slug'])) ?>"
                class="cat-picker__item"
            >
                <span class="cat-picker__media">
                    <img src="<?= asset($cat['image']) ?>" alt="<?= e($cat['name']) ?>" loading="lazy">
                </span>
                <span class="cat-picker__label"><?= e($cat['name']) ?></span>
                <span class="cat-picker__count"><?= e(plural_label($count, 'product')) ?></span>
            </a>
            <?php endforeach; ?>
        </nav>
    </div>
</section>

<?php
include BASE_PATH . '/components/cta.php';
include BASE_PATH . '/inc/footer.php';
