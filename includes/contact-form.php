<?php
declare(strict_types=1);
/** @var array $site */

$event_types = [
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
<form class="enquiry-form" id="enquiry-form" novalidate>
    <div class="form-grid">
        <div class="form-field">
            <label for="enq-name">Name <span aria-hidden="true">*</span></label>
            <input type="text" id="enq-name" name="name" required autocomplete="name" maxlength="80" placeholder="Your full name">
            <span class="field-error" data-error-for="name"></span>
        </div>
        <div class="form-field">
            <label for="enq-phone">Phone Number <span aria-hidden="true">*</span></label>
            <input type="tel" id="enq-phone" name="phone" required autocomplete="tel" maxlength="20" placeholder="WhatsApp / mobile number">
            <span class="field-error" data-error-for="phone"></span>
        </div>
        <div class="form-field">
            <label for="enq-event">Event Type <span aria-hidden="true">*</span></label>
            <select id="enq-event" name="event_type" required>
                <option value="">Select event type</option>
                <?php foreach ($event_types as $type): ?>
                    <option value="<?= e($type) ?>"><?= e($type) ?></option>
                <?php endforeach; ?>
            </select>
            <span class="field-error" data-error-for="event_type"></span>
        </div>
        <div class="form-field">
            <label for="enq-date">Event Date</label>
            <input type="date" id="enq-date" name="event_date">
            <span class="field-error" data-error-for="event_date"></span>
        </div>
        <div class="form-field form-field-full">
            <label for="enq-venue">Venue / Location</label>
            <input type="text" id="enq-venue" name="venue" maxlength="120" placeholder="Venue name or area">
            <span class="field-error" data-error-for="venue"></span>
        </div>
        <div class="form-field form-field-full">
            <label for="enq-requirements">Decoration Requirements <span aria-hidden="true">*</span></label>
            <textarea id="enq-requirements" name="requirements" required rows="4" maxlength="800" placeholder="Tell us about your decoration ideas, colours, or requirements"></textarea>
            <span class="field-error" data-error-for="requirements"></span>
        </div>
    </div>
    <p class="form-note">Your enquiry opens WhatsApp with these details prefilled so you can send it directly to Bloom Flower Decorations.</p>
    <button type="submit" class="btn btn-primary btn-lg">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
        Send Enquiry on WhatsApp
    </button>
</form>
