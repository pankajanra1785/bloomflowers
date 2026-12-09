<?php
declare(strict_types=1);

$page_title = 'Privacy Policy | Bloom Flower Decorations';
$page_description = 'Privacy policy for Bloom Flower Decorations website visitors and enquiry form users.';
$active_nav = '';
$show_breadcrumbs = true;
$breadcrumb_items = [['label' => 'Privacy Policy']];
$body_class = 'page-privacy';

require __DIR__ . '/includes/header.php';

$hero_eyebrow = 'Legal';
$hero_title = 'Privacy Policy';
$hero_lead = 'How Bloom Flower Decorations handles information when you use this website.';
$hero_image = 'assets/images/gallery/img-11.jpeg';
$hero_alt = 'Bloom Flower Decorations';
$hero_class = 'page-hero-compact';
require __DIR__ . '/includes/page-hero.php';
?>

<section class="section section-soft-luxe">
    <div class="container prose prose-luxe reveal-up">
        <p>This Privacy Policy explains how Bloom Flower Decorations (“we”, “our”) handles information when you use this website.</p>

        <h2>Information You Share</h2>
        <p>When you use our enquiry form, the details you enter (such as name, phone number, event type, date, venue, and decoration requirements) are used to prepare a WhatsApp message that you send to us. We do not store form submissions in a database on this website.</p>

        <h2>How We Use Information</h2>
        <p>Information you send via WhatsApp or phone is used only to respond to your decoration enquiry and communicate about your event. We do not sell personal information.</p>

        <h2>Cookies &amp; Analytics</h2>
        <p>This static website does not use advertising cookies. Third-party libraries (such as fonts or scripts loaded from CDNs) may process technical requests according to their own policies.</p>

        <h2>Third-Party Services</h2>
        <p>WhatsApp, Google Maps, and CDN providers are independent services. Their terms and privacy practices apply when you use those features.</p>

        <h2>Contact</h2>
        <p>For privacy questions, contact us on WhatsApp at <?= e($site['phone']) ?> or visit us at <?= e($site['address']['full']) ?>.</p>
        <p><em>Last updated: <?= e(date('F Y')) ?></em></p>

        <div class="page-hero-actions" style="margin-top:2rem">
            <a class="btn btn-whatsapp" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Contact on WhatsApp
            </a>
            <a class="btn btn-outline" href="<?= e(site_url('index.php')) ?>">Back to Home</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
