<?php
/**
 * CTA Banner — lead conversion band
 */
$cta_title = $cta_title ?? 'Need a custom piping solution?';
$cta_text  = $cta_text ?? 'Speak with our team for specifications, bulk orders and technical guidance.';
$cta_btn   = $cta_btn ?? 'Contact Sales';
$cta_url   = $cta_url ?? site_url('contact-us.php');
$cta_btn2  = $cta_btn2 ?? '';
$cta_url2  = $cta_url2 ?? '';
$cta_label = $cta_label ?? 'Dealer & bulk enquiries';
?>
<section class="cta-section">
    <div class="container">
        <div class="cta-band" data-aos="fade-up">
            <div class="cta-band__copy">
                <?php if ($cta_label !== ''): ?>
                <p class="cta-band__label"><?= e($cta_label) ?></p>
                <?php endif; ?>
                <h2 class="cta-band__title"><?= e($cta_title) ?></h2>
                <p class="cta-band__text"><?= e($cta_text) ?></p>
            </div>
            <div class="cta-band__actions">
                <a href="<?= e($cta_url) ?>" class="btn btn-accent btn-lg"><?= e($cta_btn) ?></a>
                <?php if ($cta_btn2 !== '' && $cta_url2 !== ''): ?>
                <a href="<?= e($cta_url2) ?>" class="btn btn-ghost btn-lg" <?= str_contains($cta_url2, 'wa.me') ? 'target="_blank" rel="noopener"' : '' ?>><?= e($cta_btn2) ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
