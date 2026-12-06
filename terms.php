<?php
/**
 * Terms of Use
 */
$meta_title = 'Terms of Use | AlanPlast';
$meta_description = 'Terms of use for the AlanPlast website — product information, enquiries and website usage guidelines.';
$body_class = 'page-legal';

require_once __DIR__ . '/inc/header.php';
?>

<section class="page-hero page-hero--sm" style="background-image:url('<?= asset('assets/images/gallery/page-banner.jpg') ?>')">
    <div class="page-hero__overlay"></div>
    <div class="container">
        <h1>Terms of Use</h1>
        <?php
        $items = [
            ['label' => 'Home', 'url' => site_url()],
            ['label' => 'Terms of Use', 'url' => ''],
        ];
        include BASE_PATH . '/components/breadcrumb.php';
        ?>
    </div>
</section>

<section class="section">
    <div class="container legal-content">
        <p class="legal-updated">Last updated: <?= date('F j, Y') ?></p>
        <p>By using the AlanPlast website, you agree to these terms.</p>

        <h2>Website content</h2>
        <p>Product descriptions, specifications and images are provided for general information. Specifications may change without prior notice. Final commercial terms are confirmed in writing at the time of quotation or order.</p>

        <h2>Enquiries &amp; quotations</h2>
        <p>Submitting a form or WhatsApp message does not create a binding contract. Prices, availability and delivery timelines are confirmed by AlanPlast after review.</p>

        <h2>Intellectual property</h2>
        <p>Website design, text, logos and product imagery are owned by AlanPlast or respective rights holders. Do not copy or reuse without permission.</p>

        <h2>Limitation of liability</h2>
        <p>AlanPlast is not liable for indirect or consequential losses arising from use of this website. Product suitability for a specific application should be verified with our team.</p>

        <h2>Governing law</h2>
        <p>These terms are governed by the laws of India. Disputes are subject to the jurisdiction of courts in Kota, Rajasthan.</p>

        <h2>Contact</h2>
        <p>
            AlanPlast · <?= e($config['contact']['address']) ?><br>
            <a href="mailto:<?= e($config['contact']['email'][0]) ?>"><?= e($config['contact']['email'][0]) ?></a> ·
            <a href="tel:+91<?= e(phone_tel($config['contact']['phone'][0])) ?>">+91 <?= e($config['contact']['phone_display'][0]) ?></a>
        </p>
    </div>
</section>

<?php include BASE_PATH . '/inc/footer.php'; ?>
