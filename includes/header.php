<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/site.php';
require_once __DIR__ . '/../data/navigation.php';
require_once __DIR__ . '/../data/services.php';

$page_title = $page_title ?? ($site['name'] . ' | Flower Decorations in Khanpur, New Delhi');
$page_description = $page_description ?? $site['short_intro'];
$page_canonical = $page_canonical ?? site_url(basename($_SERVER['PHP_SELF'] ?? 'index.php'));
$page_og_image = $page_og_image ?? asset($site['og_image']);
$body_class = $body_class ?? '';
$active_nav = $active_nav ?? '';
$show_breadcrumbs = $show_breadcrumbs ?? false;
$breadcrumb_items = $breadcrumb_items ?? [];
?>
<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?></title>
    <meta name="description" content="<?= e($page_description) ?>">
    <link rel="canonical" href="<?= e($page_canonical) ?>">
    <meta name="robots" content="index, follow">
    <meta name="geo.region" content="IN-DL">
    <meta name="geo.placename" content="Khanpur, New Delhi">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($site['name']) ?>">
    <meta property="og:title" content="<?= e($page_title) ?>">
    <meta property="og:description" content="<?= e($page_description) ?>">
    <meta property="og:url" content="<?= e($page_canonical) ?>">
    <meta property="og:image" content="<?= e($page_og_image) ?>">
    <meta property="og:locale" content="en_IN">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($page_title) ?>">
    <meta name="twitter:description" content="<?= e($page_description) ?>">
    <meta name="twitter:image" content="<?= e($page_og_image) ?>">

    <link rel="icon" href="<?= e(asset($site['logo_icon'] ?? $site['logo'])) ?>" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>?v=<?= e((string) (@filemtime(__DIR__ . '/../assets/css/style.css') ?: time())) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/responsive.css')) ?>?v=<?= e((string) (@filemtime(__DIR__ . '/../assets/css/responsive.css') ?: time())) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/animations.css')) ?>?v=<?= e((string) (@filemtime(__DIR__ . '/../assets/css/animations.css') ?: time())) ?>">

    <script type="application/ld+json">
    <?= json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Florist',
        'name' => $site['name'],
        'description' => $site['short_intro'],
        'url' => site_url(),
        'telephone' => $site['phone_tel'],
        'image' => asset($site['logo']),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Building No. F-141, Near Puspa Bhawan, Khanpur Village',
            'addressLocality' => $site['address']['city'],
            'addressRegion' => $site['address']['region'],
            'postalCode' => $site['address']['postal'],
            'addressCountry' => $site['address']['country'],
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'addressCountry' => 'IN',
        ],
        'areaServed' => [
            '@type' => 'Place',
            'name' => 'New Delhi',
        ],
        'priceRange' => '$$',
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
    </script>
</head>
<body class="<?= e($body_class) ?>">
<a class="skip-link" href="#main-content">Skip to content</a>

<div class="premium-marquee" role="region" aria-label="Site announcements">
    <div class="premium-marquee-glow" aria-hidden="true"></div>
    <div class="premium-marquee-track" aria-hidden="true">
        <?php
        $marquee_items = [
            ['icon' => 'fa-leaf', 'text' => 'Wedding & Event Flower Decorations'],
            ['icon' => 'fa-location-dot', 'text' => 'Khanpur, New Delhi'],
            ['icon' => 'fa-spa', 'text' => 'Stages · Mandaps · Entrances · Haldi'],
            ['icon' => 'fa-map', 'text' => 'Serving 50+ Areas Across Delhi'],
            ['icon' => 'fa-brands fa-whatsapp', 'text' => 'Instant WhatsApp Enquiry', 'href' => whatsapp_link()],
            ['icon' => 'fa-phone', 'text' => $site['phone'], 'href' => 'tel:' . $site['phone_tel']],
        ];
        for ($loop = 0; $loop < 2; $loop++):
            foreach ($marquee_items as $item):
                $icon_class = str_starts_with($item['icon'], 'fa-brands') ? $item['icon'] : ('fa-solid ' . $item['icon']);
                ?>
                <span class="premium-marquee-item">
                    <i class="<?= e($icon_class) ?>" aria-hidden="true"></i>
                    <?php if (!empty($item['href'])): ?>
                        <a href="<?= e($item['href']) ?>"<?= str_contains($item['href'], 'wa.me') ? ' target="_blank" rel="noopener"' : '' ?>><?= e($item['text']) ?></a>
                    <?php else: ?>
                        <span><?= e($item['text']) ?></span>
                    <?php endif; ?>
                </span>
                <span class="premium-marquee-sep" aria-hidden="true">✦</span>
            <?php
            endforeach;
        endfor;
        ?>
    </div>
    <p class="visually-hidden">Wedding and event flower decorations in Khanpur, New Delhi. Enquire on WhatsApp or call <?= e($site['phone']) ?>.</p>
</div>

<header class="site-header site-header-luxury" id="site-header">
    <div class="header-glow" aria-hidden="true"></div>
    <div class="container header-inner">
        <a class="brand brand-logo-wide" href="<?= e(site_url('index.php')) ?>" aria-label="<?= e($site['name']) ?> home">
            <img
                src="<?= e(asset($site['logo'])) ?>"
                alt="<?= e($site['name']) ?> — Blooms Flower and Decoration"
                width="280"
                height="72"
                class="brand-logo brand-logo-horizontal"
                decoding="async"
            >
        </a>

        <div class="header-nav-slot">
            <?php require __DIR__ . '/navigation.php'; ?>
        </div>

        <div class="header-actions">
            <a class="btn btn-wa-premium header-wa" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                <span>WhatsApp Enquiry</span>
            </a>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Open menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<?php
if ($show_breadcrumbs && !empty($breadcrumb_items)) {
    require __DIR__ . '/breadcrumbs.php';
}
?>

<main id="main-content">
