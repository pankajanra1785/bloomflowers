<?php
declare(strict_types=1);
/** @var array $site */
$cta_heading = $cta_heading ?? "Let's Make Your Celebration Beautiful";
$cta_text = $cta_text ?? 'Tell us about your event, your preferred decoration style, and your date. Let\'s discuss ideas for your special occasion.';
$cta_button = $cta_button ?? 'Plan Your Decoration on WhatsApp';
$cta_bg = $cta_bg ?? 'assets/images/gallery/img-03.jpeg';
$cta_whatsapp_message = $cta_whatsapp_message ?? null;
?>
<section class="whatsapp-cta reveal-section" aria-labelledby="wa-cta-heading">
    <div class="whatsapp-cta-bg" style="background-image:url('<?= e(asset($cta_bg)) ?>')"></div>
    <div class="whatsapp-cta-overlay"></div>
    <div class="container whatsapp-cta-inner">
        <h2 id="wa-cta-heading"><?= e($cta_heading) ?></h2>
        <p><?= e($cta_text) ?></p>
        <a class="btn btn-gold btn-lg" href="<?= e(whatsapp_link($cta_whatsapp_message)) ?>" target="_blank" rel="noopener">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
            <?= e($cta_button) ?>
        </a>
    </div>
</section>
