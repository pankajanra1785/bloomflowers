<?php
/**
 * Bloom Flower Decorations — site configuration
 * Edit business details here; they flow through the whole website.
 */

declare(strict_types=1);

$site = [
    'name' => 'Bloom Flower Decorations',
    'tagline' => 'Turning Your Special Moments Into Floral Dreams',
    'short_intro' => 'Premium wedding and event flower decorations in Khanpur, New Delhi — stages, mandaps, entrances, and celebrations crafted with care.',
    'phone' => '+91 93512 79859',
    'phone_raw' => '919351279859',
    'phone_tel' => '+919351279859',
    'whatsapp_url' => 'https://wa.me/919351279859',
    'whatsapp_message' => 'Hello Bloom Flower Decorations, I would like to enquire about flower decoration for my event. Please share the available options.',
    'email' => '', // Add email if available for mailto / form fallback
    'address' => [
        'line1' => 'Building No. F-141, Near Puspa Bhawan',
        'line2' => 'Khanpur Village, New Delhi, Delhi – 110062',
        'full' => 'Building No. F-141, Near Puspa Bhawan, Khanpur Village, New Delhi, Delhi – 110062',
        'locality' => 'Khanpur',
        'city' => 'New Delhi',
        'region' => 'Delhi',
        'postal' => '110062',
        'country' => 'IN',
    ],
    // Auto base URL: works for http://localhost/flower and live domain root.
    'base_url' => (static function (): string {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || ((int) ($_SERVER['SERVER_PORT'] ?? 0) === 443);
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        if ($dir === '/' || $dir === '.' || $dir === '\\') {
            $basePath = '';
        } else {
            $basePath = rtrim($dir, '/');
        }
        return ($https ? 'https' : 'http') . '://' . $host . $basePath;
    })(),
    'logo' => 'assets/images/logo-horizontal.png',
    'logo_icon' => 'assets/images/logo-circle.jpeg',
    'og_image' => 'assets/images/gallery/img-03.jpeg',
    'primary_color' => '#173D32',
    'accent_gold' => '#C8A66A',
    'year' => (int) date('Y'),
];

/**
 * Build absolute site URL from a relative path.
 */
function site_url(string $path = ''): string
{
    global $site;
    $base = rtrim($site['base_url'], '/');
    $path = ltrim($path, '/');
    return $path === '' ? $base . '/' : $base . '/' . $path;
}

/**
 * Escape for HTML output.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * WhatsApp deep link with optional custom prefilled message.
 */
function whatsapp_link(?string $message = null): string
{
    global $site;
    $msg = $message ?? $site['whatsapp_message'];
    return $site['whatsapp_url'] . '?text=' . rawurlencode($msg);
}

/**
 * Asset path helper.
 */
function asset(string $path): string
{
    return site_url(ltrim($path, '/'));
}

/**
 * Google Maps directions URL for business address.
 */
function maps_directions_url(): string
{
    global $site;
    return 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($site['address']['full']);
}
