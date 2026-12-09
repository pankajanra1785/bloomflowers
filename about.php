<?php
declare(strict_types=1);

$page_title = 'About Bloom Flower Decorations | Flower Decorators in Khanpur, New Delhi';
$page_description = 'Learn about Bloom Flower Decorations — a floral decoration studio in Khanpur, New Delhi creating wedding stages, mandaps, entrances, and event florals.';
$active_nav = 'about';
$show_breadcrumbs = true;
$breadcrumb_items = [['label' => 'About']];
$body_class = 'page-about';

require __DIR__ . '/includes/header.php';

$hero_eyebrow = 'Our Story';
$hero_title = 'About Bloom Flower Decorations';
$hero_lead = 'Based in Khanpur, New Delhi, we create floral decorations that help weddings and celebrations feel warm, personal, and beautifully complete.';
$hero_image = 'assets/images/gallery/img-11.jpeg';
$hero_alt = 'Elegant wedding stage by Bloom Flower Decorations';
$hero_actions = '
    <a class="btn btn-whatsapp" href="' . e(whatsapp_link()) . '" target="_blank" rel="noopener">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Enquiry
    </a>
    <a class="btn btn-gold-outline" href="' . e(site_url('services.php')) . '">View Decorations</a>
';
require __DIR__ . '/includes/page-hero.php';
?>

<section class="section section-soft-luxe">
    <div class="container split-layout">
        <div class="split-copy reveal-up prose">
            <p class="signature-eyebrow" style="justify-content:flex-start;letter-spacing:.22em;">
                <span class="signature-line" aria-hidden="true"></span>
                Who We Are
            </p>
            <h2>A Personal Approach to Floral Beauty</h2>
            <p>Bloom Flower Decorations began with a simple belief: flowers should feel intentional. Whether you are planning a wedding ceremony, a reception evening, or a vibrant Haldi function, the decoration should reflect your occasion — not a one-size-fits-all template.</p>
            <p>From our base near Puspa Bhawan in Khanpur Village, we work closely with families to understand colour preferences, venue spaces, and the atmosphere they hope to create. Some celebrations call for soft ivory and champagne tones; others come alive with marigolds and festive yellows.</p>
            <p>We design wedding flower decorations, stages, mandaps, floral entrance gates, reception setups, engagement corners, anniversary tributes, Mehndi and Haldi themes, fresh flower arrangements, and private event styling.</p>
            <p>What matters most to us is clear communication and careful finishing. We discuss ideas openly, refine details together, and focus on creating a space that feels right when guests walk in — and when photographs are taken later.</p>
            <div class="page-hero-actions" style="margin-top:1.5rem">
                <a class="btn btn-primary" href="<?= e(site_url('contact.php')) ?>">Get in Touch</a>
                <a class="btn btn-outline" href="<?= e(site_url('gallery.php')) ?>">View Gallery</a>
            </div>
        </div>
        <div class="image-collage collage-4">
            <figure class="reveal-clip">
                <img src="<?= e(asset('assets/images/gallery/img-03.jpeg')) ?>" alt="Wedding stage with ivory florals and fairy lights" width="600" height="600" loading="lazy">
            </figure>
            <figure class="reveal-clip">
                <img src="<?= e(asset('assets/images/gallery/img-09.jpeg')) ?>" alt="Luxury floral entrance decoration" width="600" height="600" loading="lazy">
            </figure>
            <figure class="reveal-clip">
                <img src="<?= e(asset('assets/images/gallery/img-44.jpeg')) ?>" alt="Floral mandap decoration" width="600" height="600" loading="lazy">
            </figure>
            <figure class="reveal-clip">
                <img src="<?= e(asset('assets/images/gallery/img-07.jpeg')) ?>" alt="Haldi welcome floral gate decoration" width="600" height="600" loading="lazy">
            </figure>
        </div>
    </div>
</section>

<section class="section section-signature-services section-about-values">
    <div class="container">
        <div class="signature-head reveal-up">
            <p class="signature-eyebrow">
                <span class="signature-line" aria-hidden="true"></span>
                How We Work
                <span class="signature-line" aria-hidden="true"></span>
            </p>
            <h2>What Guides Our Decorations</h2>
            <p class="signature-lead">Thoughtful planning, careful styling, and clear communication for every celebration.</p>
        </div>
        <div class="why-bloom-grid about-values-grid">
            <?php
            $about_values = [
                ['icon' => 'fa-lightbulb', 'title' => 'Occasion First', 'text' => 'Every setup begins with your celebration type, venue, and the feeling you want guests to experience.'],
                ['icon' => 'fa-seedling', 'title' => 'Colour Harmony', 'text' => 'Careful attention to colour combinations, floral balance, and styling that suits your theme.'],
                ['icon' => 'fa-spa', 'title' => 'Many Options', 'text' => 'Multiple decoration choices for weddings, pre-wedding functions, receptions, and private events.'],
                ['icon' => 'fa-wand-magic-sparkles', 'title' => 'Finishing Touches', 'text' => 'Focus on fabric drape, lighting accents, and the small details that complete a beautiful space.'],
                ['icon' => 'fa-comments', 'title' => 'Easy to Reach', 'text' => 'Share your ideas on WhatsApp or call us directly. We keep conversations clear and practical.'],
            ];
            foreach ($about_values as $value): ?>
                <article class="why-card reveal-up">
                    <div class="why-card-icon"><i class="fa-solid <?= e($value['icon']) ?>" aria-hidden="true"></i></div>
                    <h3><?= e($value['title']) ?></h3>
                    <p><?= e($value['text']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
require __DIR__ . '/includes/whatsapp-cta.php';
require __DIR__ . '/includes/footer.php';
