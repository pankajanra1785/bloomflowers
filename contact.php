<?php
declare(strict_types=1);

$page_title = 'Contact Bloom Flower Decorations | Khanpur, New Delhi';
$page_description = 'Contact Bloom Flower Decorations in Khanpur, New Delhi. Call or WhatsApp +91 93512 79859 to discuss wedding and event flower decorations.';
$active_nav = 'contact';
$show_breadcrumbs = true;
$breadcrumb_items = [['label' => 'Contact']];
$body_class = 'page-contact';

require __DIR__ . '/includes/header.php';

$hero_eyebrow = 'Enquire';
$hero_title = 'Let’s Plan Your Decoration';
$hero_lead = 'Share your event details and we will discuss decoration ideas suited to your celebration in New Delhi.';
$hero_image = 'assets/images/gallery/img-03.jpeg';
$hero_alt = 'Contact Bloom Flower Decorations';
$hero_actions = '
    <a class="btn btn-whatsapp" href="' . e(whatsapp_link()) . '" target="_blank" rel="noopener">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Click to Chat
    </a>
    <a class="btn btn-gold-outline" href="tel:' . e($site['phone_tel']) . '">
        <i class="fa-solid fa-phone" aria-hidden="true"></i> ' . e($site['phone']) . '
    </a>
';
require __DIR__ . '/includes/page-hero.php';
?>

<section class="section section-contact-page">
    <div class="container contact-grid">
        <div class="contact-card contact-card-luxe reveal-up">
            <p class="eyebrow">Visit &amp; Connect</p>
            <h2><?= e($site['name']) ?></h2>
            <ul class="contact-list">
                <li>
                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                    <span><?= e($site['address']['full']) ?></span>
                </li>
                <li>
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                    <span>
                        WhatsApp<br>
                        <a href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= e($site['phone']) ?></a>
                    </span>
                </li>
                <li>
                    <i class="fa-solid fa-phone" aria-hidden="true"></i>
                    <span>
                        Call<br>
                        <a href="tel:<?= e($site['phone_tel']) ?>"><?= e($site['phone']) ?></a>
                    </span>
                </li>
                
<li>
    <i class="fa-solid fa-phone" aria-hidden="true"></i>
    <span>
        Call<br>
        <a href="tel:+91 9891171542">+91 9891171542</a>
    </span>
</li>

            </ul>
            <div class="page-hero-actions contact-card-actions">
                <a class="btn btn-whatsapp" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp
                </a>
                <a class="btn btn-outline" href="<?= e(maps_directions_url()) ?>" target="_blank" rel="noopener">
                    Get Directions
                </a>
            </div>
            <iframe
                class="map-embed"
                title="Map directions to Bloom Flower Decorations"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                src="https://maps.google.com/maps?q=<?= e(rawurlencode($site['address']['full'])) ?>&output=embed">
            </iframe>
        </div>

        <div class="contact-form-panel reveal-up">
            <div class="signature-head contact-form-head">
                <p class="signature-eyebrow">
                    <span class="signature-line" aria-hidden="true"></span>
                    Quick Enquiry
                    <span class="signature-line" aria-hidden="true"></span>
                </p>
                <h2>Send an Enquiry</h2>
                <p class="signature-lead">Fill in the form — details open on WhatsApp so you can send them instantly. No account required.</p>
            </div>
            <?php require __DIR__ . '/includes/contact-form.php'; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
