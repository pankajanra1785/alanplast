<?php
/**
 * Header — Clean 2026 industrial (responsive mobile + desktop)
 */
global $config, $main_menu, $categories;
?>
<div class="page-loader" id="pageLoader">
    <div class="loader-mark">
        <img src="<?= asset('assets/images/logos/logo-mark.png') ?>" alt="AlanPlast" width="56" height="56">
        <span class="loader-word">AlanPlast</span>
    </div>
</div>

<div class="cursor-dot" id="cursorDot"></div>
<div class="cursor-ring" id="cursorRing"></div>

<header class="site-header" id="siteHeader">
    <div class="container header-shell">
        <a href="<?= site_url() ?>" class="header__logo" aria-label="AlanPlast Home">
            <img src="<?= asset('assets/images/logos/logo-dark.png') ?>" alt="AlanPlast" class="logo-dark" width="168" height="44">
            <img src="<?= asset('assets/images/logos/logo-light.png') ?>" alt="AlanPlast" class="logo-light" width="168" height="44">
        </a>

        <?php include BASE_PATH . '/components/navbar.php'; ?>

        <div class="header__actions">
            <a href="tel:<?= e(phone_tel($config['contact']['phone'][0])) ?>"
               class="header-phone"
               aria-label="Call AlanPlast <?= e($config['contact']['phone_display'][0]) ?>">
                <span class="header-phone__icon" aria-hidden="true">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                </span>
                <span class="header-phone__text">
                    <span class="header-phone__label">Call us</span>
                    <span class="header-phone__num"><?= e($config['contact']['phone_display'][0]) ?></span>
                </span>
            </a>

            <a href="<?= asset($config['contact']['brochure'] ?? 'brochure/Brochure.pdf') ?>"
               class="header-brochure"
               download="AlanPlast-Brochure.pdf"
               target="_blank"
               rel="noopener"
               aria-label="Download AlanPlast Brochure PDF">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true">
                    <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                <span class="header-brochure__label"><span class="header-brochure__full">Download </span>Brochure</span>
            </a>

            <button type="button" class="nav-toggle" id="navToggle" aria-label="Open menu" aria-expanded="false" aria-controls="mobileNav">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<div class="mobile-nav" id="mobileNav" hidden>
    <div class="mobile-nav__backdrop" data-nav-close></div>
    <div class="mobile-nav__panel">
        <div class="mobile-nav__head">
            <img src="<?= asset('assets/images/logos/logo-dark.png') ?>" alt="AlanPlast" width="130" height="34">
            <button type="button" class="mobile-nav__close" id="navClose" aria-label="Close menu">&times;</button>
        </div>

        <div class="mobile-nav__quick">
            <a href="tel:<?= e(phone_tel($config['contact']['phone'][0])) ?>" class="mobile-nav__quick-btn mobile-nav__quick-btn--call">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                Call
            </a>
            <a href="<?= site_url('contact-us.php') ?>#enquiry" class="mobile-nav__quick-btn mobile-nav__quick-btn--quote">
                Get Quote
            </a>
        </div>

        <nav class="mobile-nav__menu" aria-label="Mobile">
            <a href="<?= site_url() ?>">Home</a>
            <a href="<?= site_url('about-us.php') ?>">About</a>
            <a href="<?= site_url('products.php') ?>">All products</a>

            <p class="mobile-nav__section-label">Product families</p>
            <?php foreach ($categories as $cat): ?>
            <a href="<?= site_url('category-details.php?slug=' . rawurlencode($cat['slug'])) ?>" class="mobile-nav__cat-link">
                <span><?= e($cat['name']) ?></span>
                <span class="mobile-nav__cat-count"><?= e(plural_label(count(products_by_category($cat['slug'])), 'variant')) ?></span>
            </a>
            <?php endforeach; ?>

            <a href="<?= site_url('about-us.php') ?>#infrastructure">Infrastructure</a>
            <a href="<?= site_url('about-us.php') ?>#quality">Quality</a>
            <a href="<?= site_url('contact-us.php') ?>">Contact</a>
        </nav>

        <a href="<?= asset($config['contact']['brochure'] ?? 'brochure/Brochure.pdf') ?>"
           class="mobile-nav__brochure"
           download="AlanPlast-Brochure.pdf"
           target="_blank"
           rel="noopener">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true">
                <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                <polyline points="7 10 12 15 17 10"/>
                <line x1="12" y1="15" x2="12" y2="3"/>
            </svg>
            Download Brochure
        </a>

        <div class="mobile-nav__contact">
            <a href="tel:<?= e(phone_tel($config['contact']['phone'][0])) ?>"><?= e($config['contact']['phone_display'][0]) ?></a>
            <a href="mailto:<?= e($config['contact']['email'][0]) ?>"><?= e($config['contact']['email'][0]) ?></a>
        </div>
    </div>
</div>
