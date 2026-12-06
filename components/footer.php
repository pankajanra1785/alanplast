<?php
/**
 * AlanPlast — Full SEO Footer
 * Internal links · NAP · Product silos · Trust signals
 */
global $config, $categories, $products;
$slim_footer = !empty($slim_footer);
?>
<footer class="site-footer<?= $slim_footer ? ' site-footer--slim' : '' ?>" itemscope itemtype="https://schema.org/Organization">
    <meta itemprop="name" content="AlanPlast">
    <meta itemprop="url" content="<?= e(SITE_URL) ?>">
    <link itemprop="logo" href="<?= e(SITE_URL) ?>/assets/images/logos/logo-dark.png">

    <!-- CTA band -->
    <div class="footer-cta">
        <div class="container footer-cta__inner">
            <div>
                <h2>Looking for quality PVC pipes from Kota?</h2>
                <p>Request a quote for garden, suction, braided, LDPE/HDPE or SWR piping solutions.</p>
            </div>
            <div class="footer-cta__actions">
                <a href="<?= site_url('contact-us.php') ?>#enquiry" class="btn btn-ink magnetic-btn"><span>Request quote</span></a>
                <a href="<?= e(whatsapp_url('Hello AlanPlast, I would like to request a quote.')) ?>" class="btn btn-ghost" target="_blank" rel="noopener">WhatsApp</a>
                <a href="tel:<?= e(phone_tel($config['contact']['phone'][0])) ?>" class="btn btn-ghost"><?= e($config['contact']['phone_display'][0]) ?></a>
            </div>
        </div>
    </div>

    <div class="footer-main">
        <div class="container">
            <div class="footer-grid">

                <!-- Brand + NAP (critical for local SEO) -->
                <div class="footer-col footer-col--brand" itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
                    <a href="<?= site_url() ?>" class="footer-logo" aria-label="AlanPlast Home">
                        <img src="<?= asset('assets/images/logos/logo-light.png') ?>" alt="AlanPlast PVC Pipe Manufacturer Kota" width="160" height="42" itemprop="image">
                    </a>
                    <p class="footer-about" itemprop="description">
                        <strong>AlanPlast</strong> is a PVC pipe manufacturer and distributor based in Kota, Rajasthan since <?= (int)$config['company']['established'] ?>.
                        We produce PVC garden pipes, suction hoses, braided pipes, LDPE &amp; HDPE and SWR &amp; rigid pipes with an annual capacity of <?= e(capacity_label()) ?>.
                    </p>
                    <ul class="footer-contact">
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <a href="<?= e(map_directions_url()) ?>" target="_blank" rel="noopener">
                                <span itemprop="streetAddress"><?= e($config['contact']['street']) ?></span>,
                                <span itemprop="addressLocality"><?= e($config['contact']['city']) ?></span>,
                                <span itemprop="addressRegion"><?= e($config['contact']['state']) ?></span>
                                <span itemprop="postalCode"><?= e($config['contact']['pincode']) ?></span>,
                                <span itemprop="addressCountry"><?= e($config['contact']['country']) ?></span>
                            </a>
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                            <span>
                                <a class="is-primary-contact" href="tel:+91<?= e(phone_tel($config['contact']['phone'][0])) ?>" itemprop="telephone">+91 <?= e($config['contact']['phone_display'][0]) ?></a>
                                <small class="contact-label">Sales (primary)</small><br>
                                <a href="tel:+91<?= e(phone_tel($config['contact']['phone'][1])) ?>">+91 <?= e($config['contact']['phone_display'][1]) ?></a>
                            </span>
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            <span>
                                <a class="is-primary-contact" href="mailto:<?= e($config['contact']['email'][0]) ?>" itemprop="email"><?= e($config['contact']['email'][0]) ?></a>
                                <small class="contact-label">Primary</small><br>
                                <a href="mailto:<?= e($config['contact']['email'][1]) ?>"><?= e($config['contact']['email'][1]) ?></a>
                            </span>
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 010 20M12 2a15.3 15.3 0 000 20"/></svg>
                            <a href="<?= e(SITE_URL) ?>" itemprop="url"><?= e(preg_replace('#^https?://#', '', SITE_URL)) ?></a>
                        </li>
                    </ul>
                    <div class="footer-hours">
                        <strong>Business hours</strong>
                        <span>Mon – Sat: 9:00 AM – 6:00 PM IST</span>
                        <span>Sunday: Closed</span>
                    </div>
                </div>

                <!-- Quick links -->
                <div class="footer-col">
                    <h3 class="footer-title">Company</h3>
                    <ul class="footer-links">
                        <li><a href="<?= site_url() ?>">Home</a></li>
                        <li><a href="<?= site_url('about-us.php') ?>">About AlanPlast</a></li>
                        <li><a href="<?= site_url('about-us.php') ?>#mission">Mission &amp; Vision</a></li>
                        <li><a href="<?= site_url('about-us.php') ?>#infrastructure">Infrastructure</a></li>
                        <li><a href="<?= site_url('about-us.php') ?>#quality">Quality Assurance</a></li>
                        <li><a href="<?= site_url('products.php') ?>">All Products</a></li>
                        <li><a href="<?= site_url('contact-us.php') ?>">Contact Us</a></li>
                        <li><a href="<?= site_url('contact-us.php') ?>#enquiry">Request a Quote</a></li>
                        <li><a href="<?= site_url('sitemap.php') ?>">HTML Sitemap</a></li>
                    </ul>
                </div>

                <!-- Categories -->
                <div class="footer-col">
                    <h3 class="footer-title">Product Categories</h3>
                    <ul class="footer-links">
                        <?php foreach ($categories as $cat): ?>
                        <li>
                            <a href="<?= site_url('category-details.php?slug=') ?><?= e($cat['slug']) ?>">
                                <?= e($cat['name']) ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <h3 class="footer-title footer-title--spaced">Applications</h3>
                    <ul class="footer-links">
                        <li><a href="<?= site_url('products.php') ?>">Agriculture &amp; Irrigation</a></li>
                        <li><a href="<?= site_url('products.php') ?>">Construction Sites</a></li>
                        <li><a href="<?= site_url('products.php') ?>">Industrial Service</a></li>
                        <li><a href="<?= site_url('category-details.php?slug=swr-rigid-pipe') ?>">Building Drainage</a></li>
                        <li><a href="<?= site_url('category-details.php?slug=pvc-garden-pipe') ?>">Household &amp; Gardening</a></li>
                    </ul>
                </div>

                <?php if (!$slim_footer): ?>
                <!-- Featured product links (keep footer light; full list lives on sitemap) -->
                <div class="footer-col footer-col--products">
                    <h3 class="footer-title">Popular products</h3>
                    <ul class="footer-links footer-links--dense">
                        <?php foreach (array_slice(array_values(featured_products(8)), 0, 8) as $footerProduct): ?>
                        <li>
                            <a href="<?= site_url('product-details.php?slug=' . rawurlencode($footerProduct['slug'])) ?>">
                                <?= e($footerProduct['name']) ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                        <li><a href="<?= site_url('products.php') ?>">View all products →</a></li>
                        <li><a href="<?= site_url('sitemap.php') ?>">Full product sitemap</a></li>
                    </ul>
                </div>
                <?php else: ?>
                <div class="footer-col footer-col--products">
                    <h3 class="footer-title">Quick links</h3>
                    <ul class="footer-links">
                        <li><a href="<?= site_url('products.php') ?>">All products</a></li>
                        <li><a href="<?= site_url('contact-us.php') ?>#enquiry">Request a quote</a></li>
                        <li><a href="<?= e(map_directions_url()) ?>" target="_blank" rel="noopener">Get directions</a></li>
                        <li><a href="<?= site_url('sitemap.php') ?>">Sitemap</a></li>
                    </ul>
                </div>
                <?php endif; ?>
            </div>

            <?php if (!$slim_footer): ?>
            <div class="footer-seo">
                <h3 class="footer-title">PVC pipe manufacturer in Kota, Rajasthan</h3>
                <p>
                    AlanPlast supplies PVC garden pipes, suction hose, braided pipe, LDPE &amp; HDPE and SWR &amp; rigid pipes
                    across India from Kota. We support distributors, dealers, contractors and industrial buyers
                    with irrigation, construction, compressor and drainage piping solutions.
                </p>
                <p class="footer-areas">
                    <strong>Service focus:</strong>
                    Kota · Rajasthan · Pan-India distribution · Bulk &amp; dealer enquiries welcome
                </p>
            </div>
            <?php endif; ?>

            <!-- Trust + social + legal -->
            <div class="footer-trust">
                <div class="footer-trust__badges">
                    <div class="footer-badge"><strong>Est. <?= (int)$config['company']['established'] ?></strong><span>Manufacturing since</span></div>
                    <div class="footer-badge"><strong><?= e(capacity_label('short')) ?></strong><span>Annual capacity</span></div>
                    <div class="footer-badge"><strong>5 families</strong><span>Product ranges</span></div>
                    <div class="footer-badge"><strong>17+ variants</strong><span>Active products</span></div>
                </div>
                <div class="footer-trust__connect">
                    <h3 class="footer-title">Connect</h3>
                    <?php render_social_links('footer-social'); ?>
                    <div class="footer-quick-actions">
                        <a href="<?= e(whatsapp_url('Hello AlanPlast, I would like to enquire about your products.')) ?>" target="_blank" rel="noopener">WhatsApp enquiry</a>
                        <a href="mailto:<?= e($config['contact']['email'][0]) ?>">Email us</a>
                        <a href="<?= e(map_directions_url()) ?>" target="_blank" rel="noopener">Get directions</a>
                    </div>
                </div>
            </div>

            <div class="footer-map">
                <div class="footer-map__head">
                    <div>
                        <h3 class="footer-title">Find us on Google Maps</h3>
                        <p><?= e($config['contact']['address']) ?></p>
                    </div>
                    <div class="footer-map__actions">
                        <a href="<?= e(map_place_url()) ?>" class="btn btn-ghost btn-sm" target="_blank" rel="noopener">Open Maps</a>
                        <a href="<?= e(map_directions_url()) ?>" class="btn btn-accent btn-sm" target="_blank" rel="noopener">Get directions</a>
                    </div>
                </div>
                <div class="footer-map__frame">
                    <iframe
                        src="<?= e($config['contact']['map_embed']) ?>"
                        width="100%"
                        height="280"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="AlanPlast location on Google Maps — RIICO Ranpur, Kota"></iframe>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom__inner">
            <p>
                &copy; <?= SITE_YEAR ?> <span itemprop="legalName">AlanPlast</span>. All Rights Reserved.
                PVC pipe manufacturer in Kota, Rajasthan, India.
            </p>
            <nav class="footer-legal" aria-label="Legal">
                <a href="<?= site_url('privacy-policy.php') ?>">Privacy Policy</a>
                <a href="<?= site_url('terms.php') ?>">Terms of Use</a>
                <a href="<?= site_url('sitemap.php') ?>">Sitemap</a>
                <a href="<?= site_url('robots.txt') ?>">Robots.txt</a>
            </nav>
            <p class="footer-tagline"><?= e(SITE_TAGLINE) ?></p>
        </div>
    </div>
</footer>

<!-- LocalBusiness JSON-LD (Google local / NAP consistency) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": ["Organization", "LocalBusiness", "Manufacturer"],
  "name": "AlanPlast",
  "alternateName": "Alan Plast",
  "url": "<?= e(SITE_URL) ?>",
  "logo": "<?= e(SITE_URL) ?>/assets/images/logos/logo-dark.png",
  "image": "<?= e(SITE_URL) ?>/assets/images/logos/logo-mark.png",
  "description": "<?= e($config['seo']['default_description']) ?>",
  "foundingDate": "<?= (int)$config['company']['established'] ?>",
  "telephone": "+91-<?= e($config['contact']['phone'][0]) ?>",
  "email": "<?= e($config['contact']['email'][0]) ?>",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "<?= e($config['contact']['street']) ?>",
    "addressLocality": "<?= e($config['contact']['city']) ?>",
    "addressRegion": "<?= e($config['contact']['state']) ?>",
    "postalCode": "<?= e($config['contact']['pincode']) ?>",
    "addressCountry": "IN"
  },
  "hasMap": "<?= e(map_place_url()) ?>",
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": <?= json_encode((float) $config['contact']['lat']) ?>,
    "longitude": <?= json_encode((float) $config['contact']['lng']) ?>
  },
  "openingHoursSpecification": {
    "@type": "OpeningHoursSpecification",
    "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"],
    "opens": "09:00",
    "closes": "18:00"
  },
  "areaServed": {
    "@type": "Country",
    "name": "India"
  },
  "sameAs": [
    <?= implode(",\n    ", array_map(static fn($u) => '"' . $u . '"', array_values($config['social']))) ?>
  ],
  "contactPoint": [{
    "@type": "ContactPoint",
    "telephone": "+91-<?= e($config['contact']['phone'][0]) ?>",
    "contactType": "sales",
    "areaServed": "IN",
    "availableLanguage": ["English", "Hindi"]
  }]
}
</script>

<?php include BASE_PATH . '/components/floating-buttons.php'; ?>
<?php include BASE_PATH . '/components/app-nav.php'; ?>
