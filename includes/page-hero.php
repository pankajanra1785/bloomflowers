<?php
declare(strict_types=1);
/**
 * Premium inner-page hero.
 * Expected vars: $hero_eyebrow, $hero_title, $hero_lead, $hero_image, $hero_alt
 * Optional: $hero_actions (HTML string) or leave empty.
 */
$hero_eyebrow = $hero_eyebrow ?? '';
$hero_title = $hero_title ?? '';
$hero_lead = $hero_lead ?? '';
$hero_image = $hero_image ?? 'assets/images/gallery/img-11.jpeg';
$hero_alt = $hero_alt ?? $hero_title;
$hero_class = $hero_class ?? '';
?>
<section class="page-hero page-hero-luxe <?= e($hero_class) ?>">
    <div class="page-hero-media">
        <img src="<?= e(asset($hero_image)) ?>" alt="<?= e($hero_alt) ?>" width="1600" height="900" fetchpriority="high">
        <div class="page-hero-overlay"></div>
    </div>
    <div class="container page-hero-content">
        <?php if ($hero_eyebrow !== ''): ?>
            <p class="eyebrow"><?= e($hero_eyebrow) ?></p>
        <?php endif; ?>
        <h1><?= e($hero_title) ?></h1>
        <?php if ($hero_lead !== ''): ?>
            <p class="lead"><?= e($hero_lead) ?></p>
        <?php endif; ?>
        <?php if (!empty($hero_actions)): ?>
            <div class="page-hero-actions">
                <?= $hero_actions ?>
            </div>
        <?php endif; ?>
    </div>
</section>
