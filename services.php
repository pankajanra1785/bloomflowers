<?php
declare(strict_types=1);

$page_title = 'Flower Decorations Services in New Delhi | Bloom Flower Decorations';
$page_description = 'Browse wedding flower, stage, mandap, entrance, reception, Haldi, and event decoration services by Bloom Flower Decorations in Khanpur, New Delhi.';
$active_nav = 'services';
$show_breadcrumbs = true;
$breadcrumb_items = [['label' => 'Services']];
$body_class = 'page-services';

require __DIR__ . '/includes/header.php';

$all_services = services_list();
?>

<section class="page-hero page-hero-services">
    <div class="page-hero-media">
        <img src="<?= e(asset('assets/images/gallery/img-12.jpeg')) ?>" alt="Floral entrance arch decoration" width="1600" height="900" fetchpriority="high">
        <div class="page-hero-overlay"></div>
    </div>
    <div class="container page-hero-content">
        <p class="eyebrow">Our Services</p>
        <h1>Flower Decorations for Weddings &amp; Events</h1>
        <p class="lead">From ceremonial stages to festive Haldi setups, explore decoration services designed for celebrations in New Delhi.</p>
        <div class="page-hero-actions">
            <a class="btn btn-whatsapp" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Enquiry
            </a>
            <a class="btn btn-gold-outline" href="#all-services">Browse All Services</a>
        </div>
    </div>
</section>

<section class="section section-services-page" id="all-services">
    <div class="signature-bg" aria-hidden="true"></div>
    <div class="container signature-services-inner">
        <div class="signature-head reveal-up">
            <p class="signature-eyebrow">
                <span class="signature-line" aria-hidden="true"></span>
                Complete Range
                <span class="signature-line" aria-hidden="true"></span>
            </p>
            <h2>Beautiful Decorations for Every Occasion</h2>
            <p class="signature-lead">Select a service to learn more, view related photos, and enquire instantly on WhatsApp.</p>
            <div class="signature-ornament" aria-hidden="true">
                <i class="fa-solid fa-spa"></i>
            </div>
        </div>

        <div class="signature-services-grid services-page-grid">
            <?php foreach ($all_services as $svc): ?>
                <?php
                $wa_svc = 'Hello Bloom Flower Decorations, I would like to enquire about ' . $svc['name'] . '. Please share the available options.';
                ?>
                <article class="signature-card">
                    <a href="<?= e(site_url($svc['file'])) ?>" class="signature-card-media">
                        <img src="<?= e(asset($svc['image'])) ?>" alt="<?= e($svc['alt']) ?>" width="640" height="420" loading="lazy">
                    </a>
                    <div class="signature-card-body">
                        <h3><a href="<?= e(site_url($svc['file'])) ?>"><?= e($svc['name']) ?></a></h3>
                        <p><?= e($svc['short']) ?></p>
                        <div class="signature-card-footer">
                            <a class="signature-explore" href="<?= e(site_url($svc['file'])) ?>">
                                Explore service <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                            <a
                                class="signature-wa"
                                href="<?= e(whatsapp_link($wa_svc)) ?>"
                                target="_blank"
                                rel="noopener"
                                aria-label="WhatsApp enquiry for <?= e($svc['name']) ?>"
                            >
                                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="section-cta signature-cta services-page-cta">
            <a class="btn btn-whatsapp btn-lg" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Send Any Enquiry on WhatsApp
            </a>
            <a class="btn btn-outline" href="<?= e(site_url('contact.php')) ?>">Contact Us</a>
        </div>
    </div>
</section>

<?php
require __DIR__ . '/includes/whatsapp-cta.php';
require __DIR__ . '/includes/footer.php';
