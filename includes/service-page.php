<?php
/**
 * Reusable service page template.
 * Set $service_slug before including this file.
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/site.php';
require_once __DIR__ . '/../data/services.php';

$service = get_service($service_slug);
if (!$service) {
    http_response_code(404);
    echo 'Service not found.';
    exit;
}

$page_title = $service['meta_title'];
$page_description = $service['meta_description'];
$page_canonical = site_url($service['file']);
$page_og_image = asset($service['image']);
$active_nav = 'services';
$show_breadcrumbs = true;
$breadcrumb_items = [
    ['label' => 'Services', 'href' => 'services.php'],
    ['label' => $service['name']],
];
$body_class = 'page-service';

require __DIR__ . '/header.php';

$related = array_values(array_filter(services_list(), static function ($s) use ($service) {
    return $s['slug'] !== $service['slug'];
}));
$related = array_slice($related, 0, 3);

$wa_service = 'Hello Bloom Flower Decorations, I am interested in ' . $service['name'] . '. Please share available options.';

$hero_eyebrow = 'Bloom Flower Decorations';
$hero_title = $service['h1'];
$hero_lead = $service['short'];
$hero_image = $service['image'];
$hero_alt = $service['alt'];
$hero_actions = '
    <a class="btn btn-whatsapp" href="' . e(whatsapp_link($wa_service)) . '" target="_blank" rel="noopener">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Discuss This Decoration
    </a>
    <a class="btn btn-gold-outline" href="' . e(site_url('gallery.php')) . '">View Gallery</a>
';
require __DIR__ . '/page-hero.php';
?>

<section class="section section-soft-luxe service-detail">
    <div class="container split-layout">
        <div class="split-copy reveal-up">
            <p class="signature-eyebrow" style="justify-content:flex-start;letter-spacing:.22em;">
                <span class="signature-line" aria-hidden="true"></span>
                Service Detail
            </p>
            <h2>Designed for Your Occasion</h2>
            <p><?= e($service['intro']) ?></p>
            <?php if (!empty($service_extra)): ?>
                <?php foreach ($service_extra as $para): ?>
                    <p><?= e($para) ?></p>
                <?php endforeach; ?>
            <?php endif; ?>
            <ul class="check-list">
                <?php foreach (($service_points ?? [
                    'Decoration ideas tailored to your venue and occasion',
                    'Careful attention to colour combinations and floral styling',
                    'Direct discussion of requirements over WhatsApp or call',
                    'Finishing details that photograph beautifully',
                ]) as $point): ?>
                    <li><i class="fa-solid fa-leaf" aria-hidden="true"></i> <?= e($point) ?></li>
                <?php endforeach; ?>
            </ul>
            <div class="page-hero-actions" style="margin-top:1.5rem">
                <a class="btn btn-whatsapp" href="<?= e(whatsapp_link($wa_service)) ?>" target="_blank" rel="noopener">
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Enquiry
                </a>
                <a class="btn btn-outline" href="<?= e(site_url('contact.php')) ?>">Contact Form</a>
            </div>
        </div>
        <div class="split-media reveal-clip">
            <img src="<?= e(asset($service['gallery'][1] ?? $service['image'])) ?>" alt="<?= e($service['alt']) ?>" width="800" height="1000" loading="lazy">
        </div>
    </div>
</section>

<?php if (!empty($service['gallery'])): ?>
<section class="section section-portfolio">
    <div class="container">
        <div class="signature-head reveal-up">
            <p class="signature-eyebrow">
                <span class="signature-line" aria-hidden="true"></span>
                Inspiration
                <span class="signature-line" aria-hidden="true"></span>
            </p>
            <h2>Floral Details from Our Work</h2>
            <p class="signature-lead">Photos from our decoration projects and styling inspiration for <?= e($service['name']) ?>.</p>
        </div>
        <div class="portfolio-grid service-portfolio-grid">
            <?php foreach ($service['gallery'] as $img): ?>
                <a href="<?= e(asset($img)) ?>" class="gallery-item portfolio-card reveal-clip" data-lightbox data-category="<?= e($service['category']) ?>">
                    <img src="<?= e(asset($img)) ?>" alt="<?= e($service['alt']) ?>" width="720" height="900" loading="lazy">
                    <span class="portfolio-card-meta">
                        <span class="portfolio-card-label"><?= e($service['category']) ?></span>
                        <span class="portfolio-card-view"><i class="fa-solid fa-expand" aria-hidden="true"></i> View</span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section section-signature-services section-related-decorations">
    <div class="container signature-services-inner">
        <div class="signature-head reveal-up">
            <p class="signature-eyebrow">
                <span class="signature-line" aria-hidden="true"></span>
                Explore More
                <span class="signature-line" aria-hidden="true"></span>
            </p>
            <h2>Related Decorations</h2>
            <p class="signature-lead">Discover more floral decoration styles for your wedding and celebrations.</p>
        </div>
        <div class="signature-services-grid">
            <?php foreach ($related as $svc): ?>
                <?php
                $wa_rel = 'Hello Bloom Flower Decorations, I would like to enquire about ' . $svc['name'] . '. Please share the available options.';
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
                            <a class="signature-wa" href="<?= e(whatsapp_link($wa_rel)) ?>" target="_blank" rel="noopener" aria-label="WhatsApp enquiry for <?= e($svc['name']) ?>">
                                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="section-cta signature-cta">
            <a class="btn btn-outline" href="<?= e(site_url('services.php')) ?>">View All Decorations</a>
            <a class="btn btn-whatsapp" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Enquire on WhatsApp
            </a>
        </div>
    </div>
</section>

<?php
require __DIR__ . '/whatsapp-cta.php';
require __DIR__ . '/footer.php';
