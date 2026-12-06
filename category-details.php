<?php
/**
 * Category Details — all products of selected main category
 */
require_once __DIR__ . '/includes/config.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$category = get_category($slug);

if (!$category) {
    header('Location: ' . site_url('404.php'));
    exit;
}

$meta_title = $category['name'] . ' | AlanPlast';
$meta_description = $category['description'];
$meta_image = $category['image'];
$body_class = 'page-category';
$og_type = 'product.group';
$canonical = SITE_URL . '/category-details.php?slug=' . rawurlencode($slug);

require_once __DIR__ . '/inc/header.php';

// Load after header so navbar loops cannot overwrite this list
$categoryProducts = array_values(products_by_category($slug));
$productCount = count($categoryProducts);
?>

<section class="page-hero" style="background-image:url('<?= asset('assets/images/gallery/page-banner.jpg') ?>')">
    <div class="page-hero__overlay"></div>
    <div class="container">
        <h1 data-aos="fade-up"><?= e($category['name']) ?></h1>
        <?php
        $items = [
            ['label' => 'Home', 'url' => site_url()],
            ['label' => 'Products', 'url' => site_url('products.php')],
            ['label' => $category['name'], 'url' => ''],
        ];
        include BASE_PATH . '/components/breadcrumb.php';
        ?>
    </div>
</section>

<section class="section products-browse category-page">
    <div class="container">
        <nav class="cat-picker cat-picker--compact" aria-label="Product categories" data-aos="fade-up">
            <?php foreach ($categories as $cat):
                $count = count(products_by_category($cat['slug']));
                $isActive = $slug === $cat['slug'];
            ?>
            <a
                href="<?= site_url('category-details.php?slug=' . rawurlencode($cat['slug'])) ?>"
                class="cat-picker__item<?= $isActive ? ' is-active' : '' ?>"
                <?= $isActive ? 'aria-current="true"' : '' ?>
            >
                <span class="cat-picker__media">
                    <img src="<?= asset($cat['image']) ?>" alt="<?= e($cat['name']) ?>" loading="lazy">
                </span>
                <span class="cat-picker__label"><?= e($cat['name']) ?></span>
                <span class="cat-picker__count"><?= e(plural_label($count, 'product')) ?></span>
            </a>
            <?php endforeach; ?>
        </nav>

        <div class="products-browse__head" data-aos="fade-up">
            <div>
                <div class="section-label">Category products</div>
                <h2 class="section-title"><?= e($category['name']) ?></h2>
                <p class="section-lead"><?= e($category['description']) ?></p>
            </div>
            <span class="products-browse__badge"><?= e(plural_label($productCount, 'product')) ?></span>
        </div>

        <div class="row g-4">
            <?php if ($productCount === 0): ?>
            <div class="col-12">
                <p class="products-browse__empty">No products found in this category.</p>
            </div>
            <?php else: ?>
                <?php foreach ($categoryProducts as $product): ?>
                <div class="col-sm-6 col-lg-3" data-aos="fade-up">
                    <article class="product-card">
                        <a href="<?= site_url('product-details.php?slug=' . rawurlencode($product['slug'])) ?>" class="product-card__media">
                            <img src="<?= asset($product['image']) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
                            <span class="product-card__hover">
                                <span class="btn btn-primary btn-sm">View details</span>
                            </span>
                        </a>
                        <div class="product-card__body">
                            <span class="product-card__cat"><?= e($category['name']) ?></span>
                            <h3><a href="<?= site_url('product-details.php?slug=' . rawurlencode($product['slug'])) ?>"><?= e($product['name']) ?></a></h3>
                            <p><?= e($product['short']) ?></p>
                        </div>
                    </article>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
include BASE_PATH . '/components/cta.php';
include BASE_PATH . '/inc/footer.php';
