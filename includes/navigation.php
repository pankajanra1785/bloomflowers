<?php
declare(strict_types=1);
/** @var array $nav_primary */
/** @var string $active_nav */
/** @var array $site */
?>
<nav class="primary-nav" id="primary-nav" aria-label="Primary">
    <div class="mobile-nav-brand">
        <a href="<?= e(site_url('index.php')) ?>" class="mobile-nav-logo" aria-label="<?= e($site['name']) ?> home">
            <img
                src="<?= e(asset($site['logo'])) ?>"
                alt="<?= e($site['name']) ?>"
                width="200"
                height="52"
                class="mobile-nav-logo-img"
                decoding="async"
            >
        </a>
        <p class="mobile-nav-tagline">Wedding &amp; Event Floral Design</p>
    </div>
    <ul class="nav-list">
        <?php foreach ($nav_primary as $item): ?>
            <?php
            $is_active = ($active_nav === strtolower($item['label']))
                || ($active_nav === pathinfo($item['href'], PATHINFO_FILENAME));
            ?>
            <li>
                <a href="<?= e(site_url($item['href'])) ?>" class="<?= $is_active ? 'is-active' : '' ?>">
                    <?= e($item['label']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
    <div class="mobile-nav-cta">
        <a class="btn btn-wa-premium" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
            WhatsApp Enquiry
        </a>
    </div>
</nav>
<div class="nav-overlay" id="nav-overlay" hidden></div>
