<?php
declare(strict_types=1);
/** @var array $site */

require_once __DIR__ . '/../data/locations.php';
require_once __DIR__ . '/../data/services.php';

$footer_services = services_list();
$footer_locations = locations_list();
?>
</main>

<footer class="site-footer site-footer-luxe">
    <div class="footer-cta-band">
        <div class="container footer-cta-inner">
            <div class="footer-cta-copy">
                <p class="footer-cta-eyebrow">Plan With Bloom</p>
                <h2>Let’s Create Something Beautiful for Your Celebration</h2>
                <p>Share your date, venue, and decoration ideas — we’ll guide you with thoughtful floral options.</p>
            </div>
            <div class="footer-cta-actions">
                <a class="btn btn-wa-premium" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Enquiry
                </a>
                <a class="btn btn-gold-outline footer-cta-call" href="tel:<?= e($site['phone_tel']) ?>">
                    <i class="fa-solid fa-phone" aria-hidden="true"></i> <?= e($site['phone']) ?>
                </a>
            </div>
        </div>
    </div>

    <div class="footer-body">
        <div class="container footer-grid-luxe">
            <div class="footer-about">
                <a class="brand brand-footer" href="<?= e(site_url('index.php')) ?>">
                    <img
                        src="<?= e(asset($site['logo'])) ?>"
                        alt="<?= e($site['name']) ?>"
                        width="260"
                        height="68"
                        class="footer-logo-horizontal"
                    >
                </a>
                <p class="footer-about-text"><?= e($site['short_intro']) ?></p>
                <address class="footer-address-card">
                    <span class="footer-address-label"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Studio Address</span>
                    <?= e($site['address']['full']) ?>
                </address>
            </div>

            <div class="footer-nav-col">
                <h3>Explore</h3>
                <ul>
                    <li><a href="<?= e(site_url('index.php')) ?>">Home</a></li>
                    <li><a href="<?= e(site_url('about.php')) ?>">About</a></li>
                    <li><a href="<?= e(site_url('services.php')) ?>">Services</a></li>
                    <li><a href="<?= e(site_url('locations.php')) ?>">Locations</a></li>
                    <li><a href="<?= e(site_url('gallery.php')) ?>">Gallery</a></li>
                    <li><a href="<?= e(site_url('contact.php')) ?>">Contact</a></li>
                    <li><a href="<?= e(site_url('privacy-policy.php')) ?>">Privacy Policy</a></li>
                </ul>
            </div>

            <div class="footer-nav-col footer-nav-services">
                <h3>Decorations</h3>
                <ul>
                    <?php foreach ($footer_services as $svc): ?>
                        <li><a href="<?= e(site_url($svc['file'])) ?>"><?= e($svc['name']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="footer-contact-card">
                <h3>Get in Touch</h3>
                <ul class="footer-contact-list">
                    <li>
                        <a href="tel:<?= e($site['phone_tel']) ?>">
                            <i class="fa-solid fa-phone" aria-hidden="true"></i>
                            <span>
                                <strong>Call Us</strong>
                                <?= e($site['phone']) ?>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            <span>
                                <strong>WhatsApp</strong>
                                Instant decoration enquiry
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= e(site_url('contact.php')) ?>">
                            <i class="fa-solid fa-envelope-open-text" aria-hidden="true"></i>
                            <span>
                                <strong>Contact Page</strong>
                                Share event details online
                            </span>
                        </a>
                    </li>
                </ul>
                <div class="footer-hours">
                    <i class="fa-regular fa-clock" aria-hidden="true"></i>
                    <span>Open for wedding &amp; event bookings across New Delhi</span>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-locations-luxe">
        <div class="container">
            <div class="footer-locations-head">
                <div>
                    <p class="footer-cta-eyebrow">Coverage</p>
                    <h3>Areas We Serve in New Delhi</h3>
                </div>
                <a class="footer-locations-all" href="<?= e(site_url('locations.php')) ?>">
                    View all locations <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
            <div class="footer-locations-columns">
                <?php foreach ($footer_locations as $loc): ?>
                    <a href="<?= e(location_url($loc['slug'])) ?>"><?= e($loc['name']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <p>&copy; <?= (int) $site['year'] ?> <?= e($site['name']) ?>. All rights reserved.</p>
            <p class="footer-bottom-tag">Wedding &amp; Event Flower Decorations · Khanpur, New Delhi</p>
        </div>
    </div>
</footer>

<?php
require __DIR__ . '/floating-buttons.php';
?>

<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>
<script src="<?= e(asset('assets/js/main.js')) ?>?v=<?= e((string) (@filemtime(__DIR__ . '/../assets/js/main.js') ?: time())) ?>" defer></script>
<script src="<?= e(asset('assets/js/gallery.js')) ?>?v=<?= e((string) (@filemtime(__DIR__ . '/../assets/js/gallery.js') ?: time())) ?>" defer></script>
<script src="<?= e(asset('assets/js/animations.js')) ?>?v=<?= e((string) (@filemtime(__DIR__ . '/../assets/js/animations.js') ?: time())) ?>" defer></script>
</body>
</html>
