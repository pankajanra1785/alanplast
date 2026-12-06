<?php
/**
 * Home — Completely new 2026 industrial layout
 * Deliberately different from previous template structure
 */
$meta_title = 'AlanPlast | PVC Pipe Manufacturer · Kota';
$meta_description = 'AlanPlast manufactures PVC garden, suction, braided, LDPE/HDPE and SWR pipes from Kota, Rajasthan since 2018 — 2,000 tonnes per year capacity.';
$meta_image = 'assets/images/hero/hero-facility.jpg';
$header_transparent = true;
$body_class = 'page-home theme-v2';

require_once __DIR__ . '/inc/header.php';
?>

<!-- HERO -->
<section class="v2-hero" id="top">
    <div class="v2-hero__media">
        <img
            src="<?= asset('assets/images/hero/hero-facility.jpg') ?>"
            alt="AlanPlast manufacturing facility"
            class="v2-hero__img"
            fetchpriority="high"
        >
        <div class="v2-hero__veil"></div>
        <div class="v2-hero__glow"></div>
    </div>

    <div class="container v2-hero__inner">
        <div class="v2-hero__copy">
            <div class="v2-kicker-row">
                <span class="v2-kicker-line" aria-hidden="true"></span>
                <p class="v2-kicker">Manufacturing · Kota, Rajasthan · Est. 2018</p>
            </div>

            <h1 class="v2-brand">AlanPlast</h1>
            <p class="v2-headline">Piping systems built for performance.</p>
            <p class="v2-lead">Garden, suction and braided PVC — engineered under one roof for agriculture, construction and industry.</p>

            <div class="v2-hero__actions">
                <a href="<?= site_url('products.php') ?>" class="btn btn-accent btn-lg magnetic-btn">
                    <span>Explore products</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </a>
                <a href="<?= site_url('contact-us.php') ?>#enquiry" class="btn btn-ghost btn-lg">Request quote</a>
            </div>
        </div>

        <div class="v2-hero__stats">
            <div class="v2-stat">
                <strong class="v2-stat__num"><span class="countup" data-target="2000">2,000</span> T/year</strong>
                <span class="v2-stat__label">Annual capacity</span>
            </div>
            <div class="v2-stat">
                <strong class="v2-stat__num"><span class="countup" data-target="5">5</span></strong>
                <span class="v2-stat__label">Product families</span>
            </div>
            <div class="v2-stat">
                <strong class="v2-stat__num"><span class="countup" data-target="17">17</span>+</strong>
                <span class="v2-stat__label">Product variants</span>
            </div>
            <div class="v2-stat">
                <strong class="v2-stat__num"><span class="countup" data-target="2018">2018</span></strong>
                <span class="v2-stat__label">Established in</span>
            </div>
        </div>
    </div>

    <div class="v2-hero__bottom">
        <a href="#story" class="v2-scroll">
            <span class="v2-scroll__label">Scroll</span>
            <span class="v2-scroll__track"><span class="v2-scroll__thumb"></span></span>
        </a>
        <p class="v2-hero__loc">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
            RIICO Industrial Area, Ranpur, Kota
        </p>
    </div>
</section>

<!-- MARQUEE categories -->
<div class="v2-marquee" aria-hidden="true">
    <div class="v2-marquee__track">
        <?php for ($m = 0; $m < 2; $m++): foreach ($categories as $cat): ?>
        <span><?= e($cat['name']) ?></span>
        <?php endforeach; endfor; ?>
    </div>
</div>

<!-- STORY: asymmetric editorial -->
<section class="v2-section v2-story" id="story">
    <div class="container">
        <div class="v2-story__layout">
            <div class="v2-story__left" data-aos="fade-up">
                <p class="v2-eyebrow">The company</p>
                <h2 class="v2-display">One plant.<br>National reach.</h2>
            </div>
            <div class="v2-story__right" data-aos="fade-up" data-aos-delay="100">
                <p><?= e($config['about']['intro']) ?></p>
                <a href="<?= site_url('about-us.php') ?>" class="v2-textlink">Read about AlanPlast →</a>
            </div>
        </div>
        <div class="v2-story__visual" data-aos="fade-up">
            <img src="<?= asset('assets/images/about/manufacturing.jpg') ?>" alt="AlanPlast facility" loading="lazy">
            <div class="v2-story__caption">
                <strong>Ranpur, Kota</strong>
                <span>RIICO · Kuber Extension</span>
            </div>
        </div>
    </div>
</section>

<!-- RANGE INDEX: numbered list (not old-style image cards) -->
<section class="v2-section v2-range">
    <div class="container">
        <div class="v2-range__head">
            <p class="v2-eyebrow">Product range</p>
            <h2 class="v2-display">Five families.<br>Zero compromise.</h2>
        </div>
        <ol class="v2-index">
            <?php $n = 1; foreach ($categories as $cat): ?>
            <li class="v2-index__item" data-aos="fade-up">
                <a href="<?= site_url('category-details.php?slug=') ?><?= e($cat['slug']) ?>" class="v2-index__link">
                    <span class="v2-index__num"><?= str_pad((string)$n, 2, '0', STR_PAD_LEFT) ?></span>
                    <span class="v2-index__name"><?= e($cat['name']) ?></span>
                    <span class="v2-index__count"><?= e(plural_label(count(products_by_category($cat['slug'])), 'variant')) ?></span>
                    <span class="v2-index__arrow">→</span>
                </a>
                <div class="v2-index__preview">
                    <img src="<?= asset($cat['image']) ?>" alt="" loading="lazy">
                </div>
            </li>
            <?php $n++; endforeach; ?>
        </ol>
    </div>
</section>

<!-- FEATURED: large + rail -->
<section class="v2-section v2-featured">
    <div class="container">
        <div class="v2-featured__head">
            <div>
                <p class="v2-eyebrow">Selected products</p>
                <h2 class="v2-display">Built to perform</h2>
            </div>
            <a href="<?= site_url('products.php') ?>" class="btn btn-ink">Full catalogue</a>
        </div>
        <div class="v2-featured__grid">
            <?php
            $featured = array_values(featured_products(6));
            $heroProduct = $featured[0] ?? null;
            $rest = array_slice($featured, 1);
            if ($heroProduct):
            ?>
            <a href="<?= site_url('product-details.php?slug=') ?><?= e($heroProduct['slug']) ?>" class="v2-feature-hero" data-aos="fade-up">
                <img src="<?= asset($heroProduct['image']) ?>" alt="<?= e($heroProduct['name']) ?>" loading="lazy">
                <div class="v2-feature-hero__body">
                    <span><?= e($categories[$heroProduct['category']]['name'] ?? '') ?></span>
                    <h3><?= e($heroProduct['name']) ?></h3>
                    <p><?= e($heroProduct['short']) ?></p>
                </div>
            </a>
            <?php endif; ?>
            <div class="v2-feature-list">
                <?php foreach ($rest as $i => $product): ?>
                <a href="<?= site_url('product-details.php?slug=') ?><?= e($product['slug']) ?>" class="v2-feature-row" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
                    <img src="<?= asset($product['image']) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
                    <div>
                        <h3><?= e($product['name']) ?></h3>
                        <p><?= e($categories[$product['category']]['name'] ?? '') ?></p>
                    </div>
                    <span>View details →</span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- PLANT: split screen -->
<section class="v2-plant">
    <div class="v2-plant__img" style="background-image:url('<?= asset('assets/images/hero/hero-garden.jpg') ?>')"></div>
    <div class="v2-plant__panel">
        <p class="v2-eyebrow light">Infrastructure</p>
        <h2 class="v2-display light">Precision under<br>one roof</h2>
        <p class="v2-plant__text"><?= e(excerpt($config['about']['manufacturing'], 240)) ?></p>
        <ul class="v2-ticks">
            <li>Modern machinery & testing</li>
            <li>100% power backup</li>
            <li>PAN India distribution</li>
        </ul>
        <a href="<?= site_url('about-us.php') ?>#infrastructure" class="btn btn-accent">Tour the plant</a>
    </div>
</section>

<!-- APPLICATIONS: thin rule list -->
<section class="v2-section v2-apps">
    <div class="container">
        <p class="v2-eyebrow">Applications</p>
        <h2 class="v2-display">Where the pipes work</h2>
        <ul class="v2-apps__list">
            <?php
            $apps = [
                'Agriculture & irrigation',
                'Construction water transfer',
                'Industrial service lines',
                'Building drainage (SWR)',
                'Household & sanitary',
                'Horticulture & landscaping',
            ];
            foreach ($apps as $i => $app):
            ?>
            <li data-aos="fade-up" data-aos-delay="<?= $i * 40 ?>">
                <span><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                <strong><?= e($app) ?></strong>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- TRUST strip -->
<section class="v2-trust">
    <div class="container v2-trust__row">
        <div class="v2-trust__item">
            <span class="v2-trust__kicker">Promise</span>
            <strong>Quality first</strong>
            <span>Continuous testing and process control at every stage</span>
        </div>
        <div class="v2-trust__item">
            <span class="v2-trust__kicker">Origin</span>
            <strong>Made in Kota</strong>
            <span>Single-location manufacturing with pan-India reach</span>
        </div>
        <div class="v2-trust__item">
            <span class="v2-trust__kicker">Ambition</span>
            <strong>Vision 2028</strong>
            <span>INR 100 crore turnover goal through trusted supply</span>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="v2-cta">
    <div class="container v2-cta__inner">
        <h2 class="v2-display">Need pipes that<br>hold their promise?</h2>
        <div class="v2-cta__actions">
            <a href="<?= site_url('contact-us.php') ?>#enquiry" class="btn btn-accent btn-lg magnetic-btn"><span>Request a quote</span></a>
            <a href="<?= e(whatsapp_url('Hello AlanPlast, I would like to request a quote for your PVC pipes.')) ?>" class="btn btn-ghost" target="_blank" rel="noopener">WhatsApp</a>
        </div>
    </div>
</section>

<?php include BASE_PATH . '/inc/footer.php'; ?>
