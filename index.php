<?php
declare(strict_types=1);

require_once __DIR__ . '/config/site.php';
$page_title = 'Bloom Flower Decorations | Wedding & Event Flower Decorations in Khanpur, New Delhi';
$page_description = 'Bloom Flower Decorations creates elegant wedding stages, mandaps, floral entrances, and event decorations in Khanpur, New Delhi. Discuss your celebration on WhatsApp.';
$page_canonical = site_url('index.php');
$active_nav = 'home';
$body_class = 'page-home';

require __DIR__ . '/includes/header.php';

$all_services = services_list();
$signature_services = array_slice($all_services, 0, 6);
$featured_gallery = array_slice($gallery_items, 0, 9);
$portfolio_labels = [
    'Wedding Stages' => 'Stage',
    'Floral Mandaps' => 'Mandap',
    'Wedding Entrances' => 'Entrance',
    'Haldi & Mehndi' => 'Haldi',
    'Reception Decor' => 'Reception',
    'Fresh Flowers' => 'Florals',
];
?>

<section class="hero hero-luxury hero-with-video" aria-label="Hero">
    <div class="hero-video-wrap">
        <video
            class="hero-video"
            id="hero-video"
            autoplay
            muted
            loop
            playsinline
            preload="auto"
            poster="<?= e(asset('assets/images/gallery/img-44.jpeg')) ?>"
            aria-label="Bloom Flower Decorations floral highlight video"
        >
            <source src="<?= e(asset('assets/video/hero-floral.mp4')) ?>" type="video/mp4">
        </video>
        <div class="hero-video-overlay" aria-hidden="true"></div>
    </div>

    <div class="container hero-luxury-grid hero-luxury-grid-single">
        <div class="hero-copy">
            <p class="hero-kicker">
                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                Khanpur Village, New Delhi
            </p>
            <h1 class="hero-title">
                Flower Decorations in<br>
                Khanpur, <em>New Delhi.</em>
            </h1>
            <p class="lead hero-lead">From our studio near Puspa Bhawan in Khanpur Village, we create wedding stages, floral mandaps, entrances, and event decorations for celebrations across New Delhi.</p>
            <div class="hero-actions">
                <a class="btn btn-gold btn-lg" href="<?= e(site_url('services.php')) ?>">
                    Explore Our Decorations <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
                <a class="btn btn-gold-outline btn-lg" href="<?= e(site_url('contact.php')) ?>">Plan Your Event</a>
            </div>
            <p class="hero-tags">Near Puspa Bhawan <span aria-hidden="true">•</span> Khanpur <span aria-hidden="true">•</span> Delhi 110062</p>
        </div>
    </div>
</section>

<section class="section" id="introduction">
    <div class="container split-layout">
        <div class="split-copy reveal-up">
            <p class="eyebrow">Welcome</p>
            <h2>Every Celebration Deserves Something Beautiful</h2>
            <p>Thoughtful flower arrangements can transform a venue into a memory. At Bloom Flower Decorations, we focus on colour, floral detail, and creative styling that suits your occasion — whether it is a wedding ceremony, a warm reception evening, or a joyful Haldi celebration.</p>
            <p>We take time to understand your event requirements, preferred styles, and venue space, then shape decoration concepts that feel personal and complete. From soft ivory romance to festive marigold colour, every arrangement is planned with care.</p>
            <a class="btn btn-primary" href="<?= e(site_url('about.php')) ?>">Discover Our Story</a>
        </div>
        <div class="image-collage collage-4">
            <figure class="reveal-clip">
                <img src="<?= e(asset('assets/images/gallery/img-11.jpeg')) ?>" alt="Ivory wedding stage with floral arch" width="600" height="600" loading="lazy">
            </figure>
            <figure class="reveal-clip">
                <img src="<?= e(asset('assets/images/gallery/img-12.jpeg')) ?>" alt="Blush floral entrance arch outdoors" width="600" height="600" loading="lazy">
            </figure>
            <figure class="reveal-clip">
                <img src="<?= e(asset('assets/images/gallery/img-04.jpeg')) ?>" alt="Yellow Haldi floral circular arch" width="600" height="600" loading="lazy">
            </figure>
            <figure class="reveal-clip">
                <img src="<?= e(asset('assets/images/gallery/img-15.jpeg')) ?>" alt="Festive Haldi stage with marigold drapes" width="600" height="600" loading="lazy">
            </figure>
        </div>
    </div>
</section>

<section class="section section-signature-services" id="services">
    <div class="signature-bg" aria-hidden="true"></div>
    <div class="container signature-services-inner">
        <div class="signature-head reveal-up">
            <p class="signature-eyebrow">
                <span class="signature-line" aria-hidden="true"></span>
                Our Signature Services
                <span class="signature-line" aria-hidden="true"></span>
            </p>
            <h2>Beautiful Decorations for Every Occasion</h2>
            <p class="signature-lead">From intimate gatherings to grand celebrations, we create enchanting floral decorations that turn your special moments into unforgettable memories.</p>
            <div class="signature-ornament" aria-hidden="true">
                <i class="fa-solid fa-spa"></i>
            </div>
        </div>

        <div class="signature-services-grid">
            <?php foreach ($signature_services as $svc): ?>
                <?php
                $wa_svc = 'Hello Bloom Flower Decorations, I would like to enquire about ' . $svc['name'] . '. Please share the available options.';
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
                            <a
                                class="signature-wa"
                                href="<?= e(whatsapp_link($wa_svc)) ?>"
                                target="_blank"
                                rel="noopener"
                                aria-label="WhatsApp enquiry for <?= e($svc['name']) ?>"
                            >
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

<section class="section section-portfolio" id="gallery">
    <div class="container">
        <div class="section-head center portfolio-head reveal-up">
            <p class="eyebrow">Portfolio</p>
            <h2>A Glimpse of Floral Elegance</h2>
            <p>A curated selection from our wedding stages, mandaps, entrances, and celebrations. Open any image for a closer look.</p>
        </div>
        <div class="portfolio-grid">
            <?php foreach ($featured_gallery as $i => $item): ?>
                <?php $label = $portfolio_labels[$item['category']] ?? $item['category']; ?>
                <a
                    href="<?= e(asset($item['src'])) ?>"
                    class="gallery-item portfolio-card reveal-clip<?= $i === 0 ? ' portfolio-card-feature' : '' ?>"
                    data-lightbox
                    data-category="<?= e($item['category']) ?>"
                >
                    <img src="<?= e(asset($item['src'])) ?>" alt="<?= e($item['alt']) ?>" width="720" height="900" loading="lazy">
                    <span class="portfolio-card-meta">
                        <span class="portfolio-card-label"><?= e($label) ?></span>
                        <span class="portfolio-card-view"><i class="fa-solid fa-expand" aria-hidden="true"></i> View</span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="section-cta portfolio-cta">
            <a class="btn btn-primary" href="<?= e(site_url('gallery.php')) ?>">Open Full Gallery</a>
            <a class="btn btn-whatsapp" href="<?= e(whatsapp_link('Hello Bloom Flower Decorations, I saw your portfolio and would like to enquire about decorations.')) ?>" target="_blank" rel="noopener">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Enquire on WhatsApp
            </a>
        </div>
    </div>
</section>

<div class="section-story-band">
    <div class="story-band-bg" aria-hidden="true"></div>

    <section class="section section-why-bloom" id="why-bloom">
        <div class="container">
            <div class="signature-head reveal-up">
                <p class="signature-eyebrow">
                    <span class="signature-line" aria-hidden="true"></span>
                    Why Bloom
                    <span class="signature-line" aria-hidden="true"></span>
                </p>
                <h2>Thoughtful Details. Beautiful Celebrations.</h2>
                <p class="signature-lead">Honest, service-focused reasons families choose Bloom Flower Decorations for their special occasions.</p>
            </div>
            <div class="why-bloom-grid">
                <?php
                $benefits = [
                    ['icon' => 'fa-lightbulb', 'title' => 'Tailored Ideas', 'text' => 'Decoration concepts suited to your occasion, venue, and preferred style.'],
                    ['icon' => 'fa-seedling', 'title' => 'Colour Harmony', 'text' => 'Careful attention to colour combinations and floral styling.'],
                    ['icon' => 'fa-spa', 'title' => 'Many Options', 'text' => 'Multiple decoration choices for weddings, pre-wedding functions, and events.'],
                    ['icon' => 'fa-wand-magic-sparkles', 'title' => 'Finishing Touches', 'text' => 'Focus on visual harmony and the small details that complete a setup.'],
                    ['icon' => 'fa-comments', 'title' => 'Direct Communication', 'text' => 'Discuss your requirements clearly over WhatsApp or a phone call.'],
                ];
                foreach ($benefits as $b): ?>
                    <article class="why-card reveal-up">
                        <div class="why-card-icon"><i class="fa-solid <?= e($b['icon']) ?>" aria-hidden="true"></i></div>
                        <h3><?= e($b['title']) ?></h3>
                        <p><?= e($b['text']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section section-how-it-works" id="process">
        <div class="container">
            <div class="signature-head reveal-up">
                <p class="signature-eyebrow">
                    <span class="signature-line" aria-hidden="true"></span>
                    How It Works
                    <span class="signature-line" aria-hidden="true"></span>
                </p>
                <h2>From Your Ideas to a Beautiful Celebration</h2>
            </div>
            <div class="how-timeline">
                <article class="how-step">
                    <div class="how-step-num"><span>1</span></div>
                    <h3>Share Your Vision</h3>
                    <p>Tell us about your occasion, venue, preferred style, and requirements.</p>
                </article>
                <article class="how-step">
                    <div class="how-step-num"><span>2</span></div>
                    <h3>Discuss Your Decorations</h3>
                    <p>Talk through floral arrangements, decoration preferences, and event details.</p>
                </article>
                <article class="how-step">
                    <div class="how-step-num"><span>3</span></div>
                    <h3>Plan Your Special Day</h3>
                    <p>Finalize the decoration requirements and arrangements directly with our team.</p>
                </article>
            </div>
        </div>
    </section>
</div>
<section class="section section-soft" id="occasions">
    <div class="container">
        <div class="section-head center reveal-up">
            <p class="eyebrow">Occasions</p>
            <h2>Flowers for Moments That Matter</h2>
        </div>
        <div class="occasions-grid">
            <?php foreach ($occasions as $occ): ?>
                <a class="occasion-tile reveal-clip" href="<?= e(site_url($occ['href'])) ?>">
                    <img src="<?= e(asset($occ['image'])) ?>" alt="<?= e($occ['title']) ?>" width="640" height="512" loading="lazy">
                    <span><?= e($occ['title']) ?><em>Explore</em></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/whatsapp-cta.php'; ?>

<section class="section" id="inspiration">
    <div class="container">
        <div class="section-head center reveal-up">
            <p class="eyebrow">Floral Inspiration</p>
            <h2>Moments Shaped by Flowers</h2>
            <p>A quiet look at textures, colours, and atmospheres we love creating — without invented reviews or ratings.</p>
        </div>
        <div class="inspiration-strip">
            <article class="inspiration-card reveal-clip">
                <img src="<?= e(asset('assets/images/gallery/img-09.jpeg')) ?>" alt="Luxury floral entrance with champagne drapes" width="900" height="600" loading="lazy">
                <div class="cap">
                    <h3>Entrances That Welcome</h3>
                    <p>Soft drapes and lush florals that greet every guest.</p>
                </div>
            </article>
            <article class="inspiration-card reveal-clip">
                <img src="<?= e(asset('assets/images/gallery/img-02.jpeg')) ?>" alt="Festive Haldi decoration with traditional accents" width="600" height="600" loading="lazy">
                <div class="cap">
                    <h3>Festive Colour</h3>
                    <p>Marigolds and yellow themes for Haldi joy.</p>
                </div>
            </article>
            <article class="inspiration-card reveal-clip">
                <img src="<?= e(asset('assets/images/gallery/img-10.jpeg')) ?>" alt="Anniversary floral welcome arrangement" width="600" height="600" loading="lazy">
                <div class="cap">
                    <h3>Quiet Elegance</h3>
                    <p>Ivory blooms for anniversaries and intimate evenings.</p>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="section section-soft" id="contact-home">
    <div class="container contact-grid">
        <div class="contact-card reveal-up">
            <p class="eyebrow">Contact</p>
            <h2><?= e($site['name']) ?></h2>
            <ul class="contact-list">
                <li>
                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                    <span><?= e($site['address']['full']) ?></span>
                </li>
                <li>
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                    <span><a href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= e($site['phone']) ?></a></span>
                </li>
                <li>
                    <i class="fa-solid fa-phone" aria-hidden="true"></i>
                    <span><a href="tel:<?= e($site['phone_tel']) ?>"><?= e($site['phone']) ?></a></span>
                </li>
            </ul>
            <div class="hero-actions">
                <a class="btn btn-whatsapp" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Click to Chat
                </a>
                <a class="btn btn-outline" href="<?= e(maps_directions_url()) ?>" target="_blank" rel="noopener">
                    <i class="fa-solid fa-map" aria-hidden="true"></i> Directions
                </a>
            </div>
        </div>
        <div class="reveal-up">
            <?php require __DIR__ . '/includes/contact-form.php'; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
