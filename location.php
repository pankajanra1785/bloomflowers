<?php
declare(strict_types=1);

require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/data/locations.php';
require_once __DIR__ . '/data/services.php';

$slug = isset($_GET['area']) ? strtolower(trim((string) $_GET['area'])) : '';
$slug = preg_replace('/[^a-z0-9\-]/', '', $slug) ?? '';
$loc = $slug !== '' ? get_location_by_slug($slug) : null;

if (!$loc) {
    http_response_code(404);
    $page_title = 'Location Not Found | Bloom Flower Decorations';
    $page_description = 'The requested location page was not found.';
    $active_nav = 'locations';
    require __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="container prose"><h1>Location not found</h1><p><a class="btn btn-primary" href="' . e(site_url('locations.php')) . '">View all locations</a></p></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$content = location_content($loc);
$page_title = $content['meta_title'];
$page_description = $content['meta_description'];
$page_canonical = location_url($loc['slug']);
$page_og_image = asset('assets/images/gallery/img-03.jpeg');
$active_nav = 'locations';
$show_breadcrumbs = true;
$breadcrumb_items = [
    ['label' => 'Locations', 'href' => 'locations.php'],
    ['label' => $loc['name']],
];
$body_class = 'page-location page-home-like';

require __DIR__ . '/includes/header.php';

$all_services = services_list();
$nearby = array_values(array_filter(locations_list(), static function ($item) use ($loc) {
    return $item['slug'] !== $loc['slug'] && $item['zone'] === $loc['zone'];
}));
$nearby = array_slice($nearby, 0, 8);
if (count($nearby) < 4) {
    $nearby = array_slice(array_values(array_filter(locations_list(), static fn($item) => $item['slug'] !== $loc['slug'])), 0, 8);
}

$wa_msg = "Hello Bloom Flower Decorations, I would like to enquire about flower decoration in {$loc['name']}, New Delhi. Please share the available options.";
?>

<section class="hero hero-luxury hero-with-video hero-location" aria-label="Hero">
    <div class="hero-video-wrap">
        <video class="hero-video" autoplay muted loop playsinline preload="metadata" poster="<?= e(asset('assets/images/gallery/img-03.jpeg')) ?>">
            <source src="<?= e(asset('assets/video/hero-floral.mp4')) ?>" type="video/mp4">
        </video>
        <div class="hero-video-overlay" aria-hidden="true"></div>
    </div>

    <div class="container hero-luxury-grid hero-luxury-grid-single">
        <div class="hero-copy">
            <p class="hero-kicker">
                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                <?= e($content['kicker']) ?>
            </p>
            <h1><?= e($content['h1']) ?></h1>
            <p class="lead"><?= e($content['lead']) ?></p>
            <div class="hero-actions">
                <a class="btn btn-gold btn-lg" href="<?= e(whatsapp_link($wa_msg)) ?>" target="_blank" rel="noopener">
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Enquire for <?= e($loc['name']) ?>
                </a>
                <a class="btn btn-gold-outline btn-lg" href="<?= e(site_url('services.php')) ?>">View Decorations</a>
            </div>
            <p class="hero-tags">Wedding Decor <span aria-hidden="true">•</span> Mandap <span aria-hidden="true">•</span> Stage <span aria-hidden="true">•</span> Events in <?= e($loc['name']) ?></p>
        </div>
    </div>

</section>

<section class="section" id="introduction">
    <div class="container split-layout">
        <div class="split-copy reveal-up prose">
            <p class="eyebrow">Local Floral Décor</p>
            <h2>Wedding &amp; Event Flower Decorations in <?= e($loc['name']) ?></h2>
            <?php foreach ($content['intro'] as $para): ?>
                <p><?= e($para) ?></p>
            <?php endforeach; ?>
            <ul class="check-list">
                <?php foreach ($content['keywords'] as $kw): ?>
                    <li><i class="fa-solid fa-leaf" aria-hidden="true"></i> <?= e($kw) ?></li>
                <?php endforeach; ?>
            </ul>
            <a class="btn btn-primary" href="<?= e(whatsapp_link($wa_msg)) ?>" target="_blank" rel="noopener">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Discuss Your <?= e($loc['name']) ?> Event
            </a>
        </div>
        <div class="image-collage">
            <figure class="tall reveal-clip">
                <img src="<?= e(asset('assets/images/gallery/img-11.jpeg')) ?>" alt="Wedding stage flower decoration in <?= e($loc['name']) ?>" width="700" height="900" loading="lazy">
            </figure>
            <figure class="reveal-clip">
                <img src="<?= e(asset('assets/images/gallery/img-12.jpeg')) ?>" alt="Floral entrance decoration near <?= e($loc['name']) ?>" width="500" height="400" loading="lazy">
            </figure>
            <figure class="reveal-clip">
                <img src="<?= e(asset('assets/images/gallery/img-04.jpeg')) ?>" alt="Haldi flower decoration in <?= e($loc['name']) ?> New Delhi" width="500" height="400" loading="lazy">
            </figure>
        </div>
    </div>
</section>

<section class="section section-signature-services" id="services">
    <div class="container">
        <div class="signature-head reveal-up">
            <p class="signature-eyebrow">
                <span class="signature-line" aria-hidden="true"></span>
                Services in <?= e($loc['name']) ?>
                <span class="signature-line" aria-hidden="true"></span>
            </p>
            <h2>Decorations We Create Near You</h2>
            <p class="signature-lead">Explore decoration options for venues and homes in <?= e($loc['name']) ?> and surrounding <?= e($loc['zone']) ?> areas.</p>
        </div>
        <div class="signature-services-grid">
            <?php foreach (array_slice($all_services, 0, 6) as $svc): ?>
                <?php
                $wa_loc_svc = "Hello Bloom Flower Decorations, I would like to enquire about {$svc['name']} in {$loc['name']}. Please share the available options.";
                ?>
                <article class="signature-card">
                    <a href="<?= e(site_url($svc['file'])) ?>" class="signature-card-media">
                        <img src="<?= e(asset($svc['image'])) ?>" alt="<?= e($svc['name']) ?> in <?= e($loc['name']) ?>" width="640" height="420" loading="lazy">
                    </a>
                    <div class="signature-card-body">
                        <h3><a href="<?= e(site_url($svc['file'])) ?>"><?= e($svc['name']) ?></a></h3>
                        <p><?= e($svc['short']) ?></p>
                        <div class="signature-card-footer">
                            <a class="signature-explore" href="<?= e(site_url($svc['file'])) ?>">
                                Explore service <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                            <a class="signature-wa" href="<?= e(whatsapp_link($wa_loc_svc)) ?>" target="_blank" rel="noopener" aria-label="WhatsApp for <?= e($svc['name']) ?> in <?= e($loc['name']) ?>">
                                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="section-cta signature-cta">
            <a class="btn btn-outline" href="<?= e(site_url('services.php')) ?>">View All Decorations</a>
        </div>
    </div>
</section>

<div class="section-story-band">
    <div class="story-band-bg" aria-hidden="true"></div>
    <section class="section section-how-it-works" id="process">
        <div class="container">
            <div class="signature-head reveal-up">
                <p class="signature-eyebrow">
                    <span class="signature-line" aria-hidden="true"></span>
                    How It Works
                    <span class="signature-line" aria-hidden="true"></span>
                </p>
                <h2>Planning Decorations in <?= e($loc['name']) ?></h2>
            </div>
            <div class="how-timeline">
                <article class="how-step">
                    <div class="how-step-num"><span>1</span></div>
                    <h3>Share Your Venue</h3>
                    <p>Tell us your date, venue in <?= e($loc['name']) ?>, and preferred decoration style.</p>
                </article>
                <article class="how-step">
                    <div class="how-step-num"><span>2</span></div>
                    <h3>Discuss Floral Ideas</h3>
                    <p>Talk through stage, mandap, entrance, or Haldi options suited to your space.</p>
                </article>
                <article class="how-step">
                    <div class="how-step-num"><span>3</span></div>
                    <h3>Confirm on WhatsApp</h3>
                    <p>Finalise requirements with Bloom for your <?= e($loc['name']) ?> celebration.</p>
                </article>
            </div>
        </div>
    </section>
</div>

<section class="section section-locations-page">
    <div class="container">
        <div class="signature-head reveal-up">
            <p class="signature-eyebrow">
                <span class="signature-line" aria-hidden="true"></span>
                Nearby Areas
                <span class="signature-line" aria-hidden="true"></span>
            </p>
            <h2>Also Serving Around <?= e($loc['name']) ?></h2>
        </div>
        <div class="locations-grid">
            <?php foreach ($nearby as $near): ?>
                <a class="location-chip" href="<?= e(location_url($near['slug'])) ?>">
                    <span class="location-chip-name"><?= e($near['name']) ?></span>
                    <span class="location-chip-meta">Flower decorations</span>
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="section-cta">
            <a class="btn btn-outline" href="<?= e(site_url('locations.php')) ?>">View All 50 Locations</a>
        </div>
    </div>
</section>

<?php
$cta_heading = "Plan Flower Decorations in {$loc['name']}";
$cta_text = "Share your event date, venue details in {$loc['name']}, and decoration preferences. We will discuss options suited to your celebration.";
$cta_button = "WhatsApp for {$loc['name']} Décor";
$cta_whatsapp_message = $wa_msg;
require __DIR__ . '/includes/whatsapp-cta.php';
?>

<section class="section" id="contact-location">
    <div class="container contact-grid">
        <div class="contact-card contact-card-luxe reveal-up">
            <p class="eyebrow">Local Enquiry</p>
            <h2>Flower Decorations in <?= e($loc['name']) ?></h2>
            <p>Bloom Flower Decorations is based in Khanpur, New Delhi, and regularly creates wedding and event florals for clients in <?= e($loc['name']) ?> and nearby areas.</p>
            <ul class="contact-list">
                <li>
                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                    <span><?= e($site['address']['full']) ?></span>
                </li>
                <li>
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                    <span><a href="<?= e(whatsapp_link($wa_msg)) ?>" target="_blank" rel="noopener"><?= e($site['phone']) ?></a></span>
                </li>
            </ul>
            <a class="btn btn-whatsapp" href="<?= e(whatsapp_link($wa_msg)) ?>" target="_blank" rel="noopener">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Chat for <?= e($loc['name']) ?>
            </a>
        </div>
        <div class="reveal-up">
            <?php require __DIR__ . '/includes/contact-form.php'; ?>
        </div>
    </div>
</section>

<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => "Flower Decorations in {$loc['name']}",
    'serviceType' => 'Wedding and Event Flower Decorations',
    'provider' => [
        '@type' => 'Florist',
        'name' => $site['name'],
        'telephone' => $site['phone_tel'],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Building No. F-141, Near Puspa Bhawan, Khanpur Village',
            'addressLocality' => 'New Delhi',
            'addressRegion' => 'Delhi',
            'postalCode' => '110062',
            'addressCountry' => 'IN',
        ],
    ],
    'areaServed' => [
        '@type' => 'Place',
        'name' => $loc['name'] . ', New Delhi',
    ],
    'url' => location_url($loc['slug']),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
