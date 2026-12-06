<?php
/**
 * Product lead-gen enquiry box (WhatsApp-first)
 * Expects: $product (enriched), optional $enquiry_id suffix
 */
global $config;
$enquiry_id = $enquiry_id ?? 'product';
$waMessage = "Hello AlanPlast,\n\nI want a price quotation for: {$product['name']}.\n\nPlease share sizes available, MOQ and delivery timeline.";
$waHref = whatsapp_url($waMessage);
?>
<div class="lead-box sticky-enquiry" id="lead-<?= e($enquiry_id) ?>">
    <div class="lead-box__badge">Get price in minutes</div>
    <h3 class="lead-box__title">Enquire about <?= e($product['name']) ?></h3>
    <p class="lead-box__text">Share your size and quantity — AlanPlast Kota will respond with pricing, stock and dispatch details.</p>

    <ul class="lead-box__trust">
        <li>Manufacturer since <?= (int) COMPANY_EST ?></li>
        <li><?= e(capacity_label('short')) ?> capacity</li>
        <li>Dealer &amp; bulk supply</li>
    </ul>

    <form class="lead-form" data-lead-form data-product="<?= e($product['name']) ?>" novalidate>
        <div class="form-group">
            <label for="lead-name-<?= e($enquiry_id) ?>">Your name</label>
            <input type="text" id="lead-name-<?= e($enquiry_id) ?>" name="name" placeholder="Full name" required autocomplete="name" minlength="2">
            <span class="form-error" data-error-for="name" hidden></span>
        </div>
        <div class="form-group">
            <label for="lead-phone-<?= e($enquiry_id) ?>">Phone / WhatsApp</label>
            <input type="tel" id="lead-phone-<?= e($enquiry_id) ?>" name="phone" placeholder="10-digit mobile" required autocomplete="tel" inputmode="numeric" maxlength="15">
            <span class="form-error" data-error-for="phone" hidden></span>
        </div>
        <div class="form-group">
            <label for="lead-city-<?= e($enquiry_id) ?>">City</label>
            <input type="text" id="lead-city-<?= e($enquiry_id) ?>" name="city" placeholder="Your city" autocomplete="address-level2">
        </div>
        <div class="form-group">
            <label for="lead-qty-<?= e($enquiry_id) ?>">Quantity / size needed</label>
            <input type="text" id="lead-qty-<?= e($enquiry_id) ?>" name="qty" placeholder='e.g. 50 coils of 1" × 30 mtr'>
        </div>
        <div class="form-group">
            <label for="lead-msg-<?= e($enquiry_id) ?>">Message</label>
            <textarea id="lead-msg-<?= e($enquiry_id) ?>" name="message" rows="3" placeholder="Any specification notes">I need a quotation for <?= e($product['name']) ?>.</textarea>
        </div>
        <button type="submit" class="btn btn-accent w-100">Get quote on WhatsApp</button>
        <p class="lead-form__hint">Opens WhatsApp with your enquiry details pre-filled.</p>
    </form>

    <div class="lead-box__alt">
        <a href="<?= e($waHref) ?>" class="btn btn-outline-dark w-100" target="_blank" rel="noopener">Quick WhatsApp</a>
        <a href="tel:<?= e(phone_tel($config['contact']['phone'][0])) ?>" class="btn btn-dark w-100">Call <?= e($config['contact']['phone_display'][0]) ?></a>
    </div>
</div>
