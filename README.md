# Bloom Flower Decorations — Premium Static PHP Website

Elegant wedding and event flower decoration website for **Bloom Flower Decorations**, Khanpur, New Delhi.

Built with PHP includes, HTML5, CSS3, JavaScript, GSAP + ScrollTrigger, and Swiper-ready markup. No database, WordPress, or framework required.

## Run locally (XAMPP)

1. Ensure the project lives at `C:\xampp\htdocs\flower` (already set up).
2. Start **Apache** from the XAMPP Control Panel.
3. Open: [http://localhost/flower/](http://localhost/flower/)

If you deploy to another folder or domain, update `base_url` logic in `config/site.php` and the Sitemap line in `robots.txt`.

## Edit business details

Open **`config/site.php`** to change:

- Business name, tagline, intro
- Phone / WhatsApp number and prefilled message
- Address
- Logo path and default Open Graph image

## Edit services & images

Open **`data/services.php`** to update:

- Service names, short descriptions, SEO titles
- Featured image and gallery image paths
- Homepage gallery items and occasion tiles

Original photos remain in **`flower images/`**. Working copies used by the site are in:

- `assets/images/gallery/` — numbered copies (`img-01.jpeg` …)
- `assets/images/generated/` — generated assets (wedding car, mandap inspiration)
- `assets/images/logo.jpeg` — brand logo

To replace a service image, drop a new file into `assets/images/gallery/` (or `generated/`) and update the path in `data/services.php`.

## Colours & design

CSS variables live at the top of **`assets/css/style.css`**:

| Token | Value |
|-------|-------|
| Forest green | `#173D32` |
| Ivory | `#FFF9F1` |
| Champagne gold | `#C8A66A` |
| Blush | `#E9C6C3` |
| Ink | `#252923` |

Responsive rules: `assets/css/responsive.css`  
Motion helpers: `assets/css/animations.css`

## Animations

- **`assets/js/animations.js`** — GSAP + ScrollTrigger (hero, reveals, parallax, cards)
- Respects `prefers-reduced-motion` and simplifies on small screens
- Site remains usable if GSAP fails to load

## Enquiry form

The contact form validates in the browser, then opens WhatsApp with the details prefilled (`https://wa.me/919351279859`). Nothing is stored in a database.

## Page list

| File | Purpose |
|------|---------|
| `index.php` | Homepage |
| `about.php` | About |
| `services.php` | All services |
| `*-decoration.php` | Individual service pages |
| `gallery.php` | Portfolio + lightbox |
| `contact.php` | Contact + enquiry |
| `privacy-policy.php` | Privacy |
| `sitemap.php` / `sitemap.xml` | SEO sitemap |
| `robots.txt` | Crawler rules |

## Shared includes

- `includes/header.php` — meta, schema, announcement, header
- `includes/navigation.php` — primary nav
- `includes/footer.php` — footer + scripts
- `includes/floating-buttons.php` — WhatsApp, Call, Back to top
- `includes/contact-form.php` — enquiry form
- `includes/whatsapp-cta.php` — full-width CTA band
- `includes/service-page.php` — shared service layout

## SEO notes

- Unique title & meta description per page
- Canonical URLs via `site_url()`
- Open Graph tags
- Florist structured data (accurate contact/address only — no fake ratings)
- Internal links between home, services, gallery, and contact

## Tips

- Do not invent testimonials, awards, or years of experience in copy.
- Keep generated images labeled as inspiration when used.
- After changing the live domain, regenerate or update `sitemap.xml` and `robots.txt`.
