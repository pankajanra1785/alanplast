<?php
/**
 * Contact Us Page
 */
$meta_title = 'Contact Us | AlanPlast Kota Rajasthan';
$meta_description = 'Contact AlanPlast — PVC pipe manufacturer in Kota. Call 966-786-5253 or email info@alanplast.in. Visit F-248, KUBER Extension, RIICO Industrial Area, Ranpur, Kota – 325003.';
$meta_image = 'assets/images/gallery/contact-banner.jpg';
$body_class = 'page-contact';

$prefill_product = $_GET['product'] ?? '';
$prefill_name = $_GET['name'] ?? '';
$prefill_phone = $_GET['phone'] ?? '';
$prefill_message = $_GET['message'] ?? '';

require_once __DIR__ . '/inc/header.php';

$phones = $config['contact']['phone'];
$phoneDisplay = $config['contact']['phone_display'];
$phoneLabels = $config['contact']['phone_labels'] ?? ['Sales (Primary)', 'Alternate'];
$emails = $config['contact']['email'];
$emailLabels = $config['contact']['email_labels'] ?? ['Primary', 'Alternate'];
?>

<section class="page-hero" style="background-image:url('<?= asset('assets/images/gallery/contact-banner.jpg') ?>')">
    <div class="page-hero__overlay"></div>
    <div class="container">
        <h1 data-aos="fade-up">Contact Us</h1>
        <?php
        $items = [
            ['label' => 'Home', 'url' => site_url()],
            ['label' => 'Contact Us', 'url' => ''],
        ];
        include BASE_PATH . '/components/breadcrumb.php';
        ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head centred" data-aos="fade-up">
            <div class="section-label">Get in touch</div>
            <h2 class="section-title">We're here to help</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up">
                <div class="contact-card">
                    <div class="contact-card__icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <h3>Office location</h3>
                    <p><a href="<?= e(map_place_url()) ?>" target="_blank" rel="noopener"><?= e($config['contact']['address']) ?></a></p>
                    <div class="contact-card__actions">
                        <a href="<?= e(map_place_url()) ?>" class="btn btn-dark btn-sm" target="_blank" rel="noopener">View on Maps</a>
                        <a href="<?= e(map_directions_url()) ?>" class="btn btn-accent btn-sm" target="_blank" rel="noopener">Get directions</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="80">
                <div class="contact-card">
                    <div class="contact-card__icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                    </div>
                    <h3>Phone</h3>
                    <p class="contact-card__stack">
                        <a class="is-primary-contact" href="tel:<?= e(phone_tel($phones[0])) ?>">
                            <?= e($phoneDisplay[0]) ?>
                            <small class="contact-label"><?= e($phoneLabels[0]) ?></small>
                        </a>
                        <a href="tel:<?= e(phone_tel($phones[1])) ?>">
                            <?= e($phoneDisplay[1]) ?>
                            <small class="contact-label"><?= e($phoneLabels[1]) ?></small>
                        </a>
                    </p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="160">
                <div class="contact-card">
                    <div class="contact-card__icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <h3>Email</h3>
                    <p class="contact-card__stack">
                        <a class="is-primary-contact" href="mailto:<?= e($emails[0]) ?>">
                            <?= e($emails[0]) ?>
                            <small class="contact-label"><?= e($emailLabels[0]) ?></small>
                        </a>
                        <a href="mailto:<?= e($emails[1]) ?>">
                            <?= e($emails[1]) ?>
                            <small class="contact-label"><?= e($emailLabels[1]) ?></small>
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light" id="enquiry">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="section-label">Enquiry</div>
                <h2 class="section-title">Request a quote</h2>
                <p class="section-lead">Share your requirement and we will open WhatsApp with your message ready to send.</p>
                <div class="contact-quick">
                    <a href="<?= e(whatsapp_url('Hello AlanPlast, I would like to request a quote.')) ?>" class="btn btn-primary" target="_blank" rel="noopener">WhatsApp us</a>
                    <a href="tel:<?= e(phone_tel($phones[0])) ?>" class="btn btn-dark">Call <?= e($phoneDisplay[0]) ?></a>
                    <a href="<?= e(map_place_url()) ?>" class="btn btn-outline-dark" target="_blank" rel="noopener">View on Maps</a>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <form class="contact-form" id="contactForm" onsubmit="return handleContactSubmit(event)" novalidate>
                    <p id="contactFormError" class="form-error form-error--block" hidden role="alert"></p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="username">Your name</label>
                                <input type="text" id="username" name="username" value="<?= e($prefill_name) ?>" required autocomplete="name" minlength="2">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Email address</label>
                                <input type="email" id="email" name="email" required autocomplete="email">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone">Phone / WhatsApp</label>
                                <input type="tel" id="phone" name="phone" value="<?= e($prefill_phone) ?>" required autocomplete="tel" inputmode="numeric" maxlength="15" placeholder="10-digit mobile">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="subject">Subject</label>
                                <input type="text" id="subject" name="subject" value="<?= e($prefill_product ? 'Enquiry: ' . $prefill_product : '') ?>" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="message">Message</label>
                                <textarea id="message" name="message" rows="5" required><?= e($prefill_message) ?></textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-lg magnetic-btn"><span>Send on WhatsApp</span></button>
                            <p class="lead-form__hint">Opens WhatsApp with your enquiry details pre-filled.</p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="map-section" data-aos="fade-up">
    <div class="container">
        <div class="map-panel">
            <div class="map-panel__info">
                <div class="section-label">Find us</div>
                <h2 class="map-panel__title">AlanPlast, Kota</h2>
                <p class="map-panel__address"><?= e($config['contact']['address']) ?></p>
                <ul class="map-panel__meta">
                    <li>
                        <strong>Landmark</strong>
                        <span>RIICO Industrial Area, Ranpur</span>
                    </li>
                    <li>
                        <strong>Coordinates</strong>
                        <span><?= e((string) $config['contact']['lat']) ?>, <?= e((string) $config['contact']['lng']) ?></span>
                    </li>
                </ul>
                <div class="map-panel__actions">
                    <a href="<?= e(map_place_url()) ?>" class="btn btn-accent" target="_blank" rel="noopener">Open in Google Maps</a>
                    <a href="<?= e(map_directions_url()) ?>" class="btn btn-ink" target="_blank" rel="noopener">Get directions</a>
                </div>
            </div>
            <div class="map-panel__frame">
                <iframe
                    src="<?= e($config['contact']['map_embed']) ?>"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="AlanPlast Google Maps location — F-248 RIICO Ranpur, Kota"></iframe>
            </div>
        </div>
    </div>
</section>

<?php include BASE_PATH . '/inc/footer.php'; ?>
