<?php
/**
 * Dynamic XML sitemap — visit /flower/sitemap.php
 * Or use the static sitemap.xml generated for common crawlers.
 */
declare(strict_types=1);

require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/data/services.php';
require_once __DIR__ . '/data/locations.php';

header('Content-Type: application/xml; charset=utf-8');

$pages = [
    ['loc' => 'index.php', 'priority' => '1.0'],
    ['loc' => 'about.php', 'priority' => '0.8'],
    ['loc' => 'services.php', 'priority' => '0.9'],
    ['loc' => 'locations.php', 'priority' => '0.9'],
    ['loc' => 'gallery.php', 'priority' => '0.8'],
    ['loc' => 'contact.php', 'priority' => '0.9'],
    ['loc' => 'privacy-policy.php', 'priority' => '0.3'],
];

foreach (services_list() as $svc) {
    $pages[] = ['loc' => $svc['file'], 'priority' => '0.8'];
}

foreach (locations_list() as $loc) {
    $pages[] = ['loc' => 'location.php?area=' . rawurlencode($loc['slug']), 'priority' => '0.7'];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($pages as $page): ?>
  <url>
    <loc><?= htmlspecialchars(site_url($page['loc']), ENT_XML1) ?></loc>
    <changefreq>monthly</changefreq>
    <priority><?= htmlspecialchars($page['priority'], ENT_XML1) ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
