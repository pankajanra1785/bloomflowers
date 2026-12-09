<?php
declare(strict_types=1);

$page_title = 'Decoration Gallery | Bloom Flower Decorations Khanpur Delhi';
$page_description = 'Browse floral decoration photography — wedding stages, entrances, mandaps, receptions, and Haldi setups by Bloom Flower Decorations in New Delhi.';
$active_nav = 'gallery';
$show_breadcrumbs = true;
$breadcrumb_items = [['label' => 'Gallery']];
$body_class = 'page-gallery';

require __DIR__ . '/includes/header.php';

$categories = ['Wedding Stages', 'Floral Mandaps', 'Wedding Entrances', 'Reception Decor', 'Haldi & Mehndi', 'Fresh Flowers'];

$hero_eyebrow = 'Visual Portfolio';
$hero_title = 'A Glimpse of Floral Elegance';
$hero_lead = 'Explore decoration photography from our projects and styling. Tap any image to open a closer look.';
$hero_image = 'assets/images/gallery/img-09.jpeg';
$hero_alt = 'Floral decoration gallery';
$hero_actions = '
    <a class="btn btn-whatsapp" href="' . e(whatsapp_link('Hello Bloom Flower Decorations, I saw your gallery and would like to enquire about decorations.')) . '" target="_blank" rel="noopener">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Enquire on WhatsApp
    </a>
    <a class="btn btn-gold-outline" href="' . e(site_url('services.php')) . '">View Services</a>
';
require __DIR__ . '/includes/page-hero.php';
?>

<section class="section section-gallery-page">
    <div class="container">
        <div class="signature-head reveal-up">
            <p class="signature-eyebrow">
                <span class="signature-line" aria-hidden="true"></span>
                Our Gallery
                <span class="signature-line" aria-hidden="true"></span>
            </p>
            <h2>Decorations Captured in Detail</h2>
            <p class="signature-lead">Filter by style, then open any image for a closer look at stages, mandaps, entrances, and celebrations.</p>
        </div>

        <div class="gallery-filters" role="toolbar" aria-label="Filter gallery">
            <button type="button" class="filter-btn is-active" data-filter="all">All</button>
            <?php foreach ($categories as $cat): ?>
                <button type="button" class="filter-btn" data-filter="<?= e($cat) ?>"><?= e($cat) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="portfolio-grid gallery-page-grid">
            <?php foreach ($gallery_items as $item): ?>
                <a
                    href="<?= e(asset($item['src'])) ?>"
                    class="gallery-item portfolio-card reveal-clip"
                    data-lightbox
                    data-category="<?= e($item['category']) ?>"
                >
                    <img src="<?= e(asset($item['src'])) ?>" alt="<?= e($item['alt']) ?>" width="720" height="900" loading="lazy">
                    <span class="portfolio-card-meta">
                        <span class="portfolio-card-label"><?= e($item['category']) ?></span>
                        <span class="portfolio-card-view"><i class="fa-solid fa-expand" aria-hidden="true"></i> View</span>
                    </span>
                </a>
            <?php endforeach; ?>
            <a href="<?= e(asset('assets/images/generated/floral-mandap-decoration.jpeg')) ?>" class="gallery-item portfolio-card reveal-clip" data-lightbox data-category="Floral Mandaps">
                <img src="<?= e(asset('assets/images/generated/floral-mandap-decoration.jpeg')) ?>" alt="Floral mandap decoration inspiration" width="720" height="900" loading="lazy">
                <span class="portfolio-card-meta">
                    <span class="portfolio-card-label">Floral Mandaps</span>
                    <span class="portfolio-card-view"><i class="fa-solid fa-expand" aria-hidden="true"></i> View</span>
                </span>
            </a>
            <a href="<?= e(asset('assets/images/generated/wedding-car-decoration.jpeg')) ?>" class="gallery-item portfolio-card reveal-clip" data-lightbox data-category="Wedding Entrances">
                <img src="<?= e(asset('assets/images/generated/wedding-car-decoration.jpeg')) ?>" alt="Wedding car floral decoration inspiration" width="720" height="900" loading="lazy">
                <span class="portfolio-card-meta">
                    <span class="portfolio-card-label">Wedding Entrances</span>
                    <span class="portfolio-card-view"><i class="fa-solid fa-expand" aria-hidden="true"></i> View</span>
                </span>
            </a>
        </div>

        <p class="gallery-note">Generated inspiration images are used only where original photos for that style were unavailable. They are not presented as completed client projects.</p>

        <div class="section-cta">
            <a class="btn btn-whatsapp btn-lg" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Plan Your Decoration
            </a>
            <a class="btn btn-outline" href="<?= e(site_url('contact.php')) ?>">Contact Us</a>
        </div>
    </div>
</section>

<?php
require __DIR__ . '/includes/whatsapp-cta.php';
require __DIR__ . '/includes/footer.php';
