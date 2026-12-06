<?php
/**
 * Privacy Policy
 */
$meta_title = 'Privacy Policy | AlanPlast';
$meta_description = 'Privacy policy of AlanPlast — how we collect, use and protect information submitted via our website and enquiry forms.';
$body_class = 'page-legal';

require_once __DIR__ . '/inc/header.php';
?>

<section class="page-hero page-hero--sm" style="background-image:url('<?= asset('assets/images/gallery/page-banner.jpg') ?>')">
    <div class="page-hero__overlay"></div>
    <div class="container">
        <h1>Privacy Policy</h1>
        <?php
        $items = [
            ['label' => 'Home', 'url' => site_url()],
            ['label' => 'Privacy Policy', 'url' => ''],
        ];
        include BASE_PATH . '/components/breadcrumb.php';
        ?>
    </div>
</section>

<section class="section">
    <div class="container legal-content">
        <p class="legal-updated">Last updated: <?= date('F j, Y') ?></p>
        <p>AlanPlast (“we”, “us”, “our”) respects your privacy. This policy explains how information collected through <a href="<?= e(SITE_URL) ?>"><?= e(SITE_URL) ?></a> is handled.</p>

        <h2>Information we collect</h2>
        <ul>
            <li>Contact details you submit (name, phone, email, message) via enquiry or contact forms</li>
            <li>Basic technical data such as browser type, device and pages visited (via server logs / analytics if enabled)</li>
        </ul>

        <h2>How we use information</h2>
        <ul>
            <li>To respond to product enquiries and quotation requests</li>
            <li>To improve website performance and user experience</li>
            <li>To communicate regarding orders, support or business partnerships</li>
        </ul>

        <h2>Sharing</h2>
        <p>We do not sell personal information. Data may be shared only with service providers needed to operate communications (for example email or WhatsApp) or when required by law.</p>

        <h2>Data security</h2>
        <p>We take reasonable measures to protect information submitted to us. No internet transmission is 100% secure.</p>

        <h2>Your choices</h2>
        <p>You may request access, correction or deletion of your personal information by contacting us at <a href="mailto:<?= e($config['contact']['email'][0]) ?>"><?= e($config['contact']['email'][0]) ?></a> or calling <a href="tel:+91<?= e(phone_tel($config['contact']['phone'][0])) ?>">+91 <?= e($config['contact']['phone_display'][0]) ?></a>.</p>

        <h2>Contact</h2>
        <p>
            AlanPlast<br>
            <?= e($config['contact']['address']) ?><br>
            Email: <a href="mailto:<?= e($config['contact']['email'][0]) ?>"><?= e($config['contact']['email'][0]) ?></a>
        </p>
    </div>
</section>

<?php include BASE_PATH . '/inc/footer.php'; ?>
