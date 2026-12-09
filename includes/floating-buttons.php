<?php
declare(strict_types=1);
/** @var array $site */
?>
<div class="floating-actions" aria-label="Quick contact">
    <a class="float-btn float-whatsapp" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
    </a>
    <a class="float-btn float-call" href="tel:<?= e($site['phone_tel']) ?>" aria-label="Call now">
        <i class="fa-solid fa-phone" aria-hidden="true"></i>
    </a>
    <button class="float-btn float-top" type="button" id="back-to-top" aria-label="Back to top" hidden>
        <i class="fa-solid fa-arrow-up" aria-hidden="true"></i>
    </button>
</div>
