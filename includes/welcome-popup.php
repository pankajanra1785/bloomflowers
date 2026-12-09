<?php
declare(strict_types=1);
/** @var array $site */

$popup_events = [
    'Wedding',
    'Engagement',
    'Reception',
    'Mehndi / Haldi',
    'Anniversary',
    'Mandap / Stage',
    'Party / Event',
    'Other',
];
?>
<div class="welcome-popup" id="welcome-popup" hidden>
    <div class="welcome-popup-backdrop" data-popup-close></div>
    <div class="welcome-popup-dialog welcome-popup-dialog-form" role="dialog" aria-modal="true" aria-labelledby="welcome-popup-title">
        <button type="button" class="welcome-popup-close" data-popup-close aria-label="Close">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>

        <div class="welcome-popup-layout">
            <aside class="welcome-popup-side">
                <img src="<?= e(asset('assets/images/gallery/img-11.jpeg')) ?>" alt="Bloom Flower Decorations wedding stage" width="480" height="640" loading="eager">
                <div class="welcome-popup-side-shade"></div>
                <div class="welcome-popup-side-content">
                    <img class="welcome-popup-logo" src="<?= e(asset($site['logo'])) ?>" alt="<?= e($site['name']) ?>" width="200" height="52">
                    <p class="welcome-popup-side-tag">Wedding · Mandap · Events</p>
                    <p class="welcome-popup-side-text">Premium floral decorations in Khanpur &amp; across New Delhi.</p>
                </div>
            </aside>

            <div class="welcome-popup-body">
                <div class="welcome-popup-mobile-head">
                    <img class="welcome-popup-mobile-logo" src="<?= e(asset($site['logo'])) ?>" alt="<?= e($site['name']) ?>" width="180" height="46">
                    <p class="eyebrow">Quick Enquiry</p>
                </div>
                <p class="eyebrow welcome-popup-desk-eyebrow">Quick Enquiry</p>
                <h2 id="welcome-popup-title">Tell Us About Your Celebration</h2>
                <p class="welcome-popup-lead">Fill the form — details open on WhatsApp so you can send your enquiry instantly.</p>

                <form class="popup-enquiry-form" id="popup-enquiry-form" novalidate>
                    <div class="popup-form-grid">
                        <div class="form-field">
                            <label for="popup-name">Name <span aria-hidden="true">*</span></label>
                            <input type="text" id="popup-name" name="name" required autocomplete="name" maxlength="80" placeholder="Your name" inputmode="text">
                            <span class="field-error" data-error-for="name"></span>
                        </div>
                        <div class="form-field">
                            <label for="popup-phone">Phone / WhatsApp <span aria-hidden="true">*</span></label>
                            <input type="tel" id="popup-phone" name="phone" required autocomplete="tel" maxlength="20" placeholder="10-digit mobile" inputmode="tel">
                            <span class="field-error" data-error-for="phone"></span>
                        </div>
                        <div class="form-field">
                            <label for="popup-event">Event Type <span aria-hidden="true">*</span></label>
                            <select id="popup-event" name="event_type" required>
                                <option value="">Select event</option>
                                <?php foreach ($popup_events as $type): ?>
                                    <option value="<?= e($type) ?>"><?= e($type) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-error" data-error-for="event_type"></span>
                        </div>
                        <div class="form-field">
                            <label for="popup-date">Event Date</label>
                            <input type="date" id="popup-date" name="event_date">
                            <span class="field-error" data-error-for="event_date"></span>
                        </div>
                        <div class="form-field form-field-full">
                            <label for="popup-venue">Area / Venue</label>
                            <input type="text" id="popup-venue" name="venue" maxlength="120" placeholder="e.g. Khanpur, Saket, banquet name">
                            <span class="field-error" data-error-for="venue"></span>
                        </div>
                        <div class="form-field form-field-full">
                            <label for="popup-requirements">Decoration Needs <span aria-hidden="true">*</span></label>
                            <textarea id="popup-requirements" name="requirements" required rows="2" maxlength="500" placeholder="Stage, mandap, entrance, colours…"></textarea>
                            <span class="field-error" data-error-for="requirements"></span>
                        </div>
                    </div>
                    <div class="popup-form-actions">
                        <button type="submit" class="btn btn-whatsapp btn-lg popup-submit">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            Send on WhatsApp
                        </button>
                        <p class="welcome-popup-note">
                            <a href="tel:<?= e($site['phone_tel']) ?>"><i class="fa-solid fa-phone" aria-hidden="true"></i> <?= e($site['phone']) ?></a>
                            <span aria-hidden="true">·</span>
                            <button type="button" class="popup-skip-link" data-popup-close>Continue browsing</button>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
