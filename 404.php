<?php
/**
 * 404 Page
 */
http_response_code(404);
$meta_title = 'Page Not Found | AlanPlast';
$meta_description = 'The page you are looking for could not be found.';
$body_class = 'page-404';

require_once __DIR__ . '/inc/header.php';
?>

<section class="section error-section">
    <div class="container">
        <div class="error-content" data-aos="fade-up">
            <span class="error-code">404</span>
            <h1>Page not found</h1>
            <p>The page you requested doesn't exist or has been moved. Explore our products or return home.</p>
            <div class="error-actions">
                <a href="<?= site_url() ?>" class="btn btn-primary">Back to Home</a>
                <a href="<?= site_url('products.php') ?>" class="btn btn-dark">View Products</a>
            </div>
        </div>
    </div>
</section>

<?php include BASE_PATH . '/inc/footer.php'; ?>
