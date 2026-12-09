<?php
declare(strict_types=1);
/** @var array $breadcrumb_items */
if (empty($breadcrumb_items)) {
    return;
}
?>
<nav class="breadcrumbs breadcrumbs-premium" aria-label="Breadcrumb">
    <div class="container">
        <ol class="breadcrumb-trail" itemscope itemtype="https://schema.org/BreadcrumbList">
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a itemprop="item" href="<?= e(site_url('index.php')) ?>">
                    <i class="fa-solid fa-house" aria-hidden="true"></i>
                    <span itemprop="name">Home</span>
                </a>
                <meta itemprop="position" content="1">
            </li>
            <?php foreach ($breadcrumb_items as $i => $crumb): ?>
                <?php
                $pos = $i + 2;
                $is_last = ($i === count($breadcrumb_items) - 1);
                ?>
                <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"<?= $is_last ? ' aria-current="page"' : '' ?>>
                    <?php if (!$is_last && !empty($crumb['href'])): ?>
                        <a itemprop="item" href="<?= e(site_url($crumb['href'])) ?>">
                            <span itemprop="name"><?= e($crumb['label']) ?></span>
                        </a>
                    <?php else: ?>
                        <span itemprop="name"><?= e($crumb['label']) ?></span>
                        <link itemprop="item" href="<?= e($page_canonical ?? site_url()) ?>">
                    <?php endif; ?>
                    <meta itemprop="position" content="<?= (int) $pos ?>">
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</nav>
