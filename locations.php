<?php
declare(strict_types=1);

require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/data/locations.php';

$page_title = 'Flower Decoration Locations in New Delhi | Bloom Flower Decorations';
$page_description = 'Bloom Flower Decorations serves Khanpur, Saket, Chhatarpur, Vasant Kunj, Dwarka, Connaught Place and 50 areas across New Delhi. Find flower decoration services near you.';
$page_canonical = site_url('locations.php');
$active_nav = 'locations';
$show_breadcrumbs = true;
$breadcrumb_items = [['label' => 'Locations']];
$body_class = 'page-locations';

require __DIR__ . '/includes/header.php';

$by_priority = [1 => [], 2 => [], 3 => []];
foreach (locations_list() as $loc) {
    $by_priority[(int) $loc['priority']][] = $loc;
}
$priority_labels = [
    1 => 'Nearby & Core South Delhi Areas',
    2 => 'Extended South Delhi Coverage',
    3 => 'Wider Delhi Service Areas',
];

$hero_eyebrow = 'Service Areas';
$hero_title = 'Flower Decorations Across New Delhi';
$hero_lead = 'Choose your area to explore wedding flower decorations, stages, mandaps, and event décor available near you.';
$hero_image = 'assets/images/gallery/img-03.jpeg';
$hero_alt = 'Flower decorations across New Delhi';
$hero_actions = '
    <a class="btn btn-whatsapp" href="' . e(whatsapp_link()) . '" target="_blank" rel="noopener">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Enquiry
    </a>
    <a class="btn btn-gold-outline" href="' . e(site_url('services.php')) . '">Browse Services</a>
';
require __DIR__ . '/includes/page-hero.php';
?>

<section class="section section-locations-page">
    <div class="container">
        <div class="signature-head reveal-up">
            <p class="signature-eyebrow">
                <span class="signature-line" aria-hidden="true"></span>
                50 Locations
                <span class="signature-line" aria-hidden="true"></span>
            </p>
            <h2>Find Decorations Near Your Venue</h2>
            <p class="signature-lead">Click any location for local decoration details, services, and WhatsApp enquiry options. Based in Khanpur, we serve families across South Delhi and beyond.</p>
        </div>

        <?php foreach ($priority_labels as $priority => $label): ?>
            <div class="location-group reveal-up">
                <h3 class="location-group-title"><?= e($label) ?></h3>
                <div class="locations-grid">
                    <?php foreach ($by_priority[$priority] as $loc): ?>
                        <a class="location-chip" href="<?= e(location_url($loc['slug'])) ?>">
                            <span class="location-chip-name"><?= e($loc['name']) ?></span>
                            <span class="location-chip-meta"><?= e($loc['zone']) ?></span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="section-cta">
            <a class="btn btn-whatsapp btn-lg" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Enquire for Your Area
            </a>
        </div>
    </div>
</section>

<?php
require __DIR__ . '/includes/whatsapp-cta.php';
require __DIR__ . '/includes/footer.php';
