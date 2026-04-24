<?php
$errors = $errors ?? [];
$old = $old ?? [];

ob_start();
?>
<div class="card" style="max-width: 520px; margin: 40px auto;">
    <h2 style="margin-top: 0;">Guest Booking Entry</h2>
    <p style="color:#64748b; line-height:1.7; margin-bottom:18px;">
        Enter your mobile number to continue to the booking form.
    </p>

    <form method="GET" action="/DentalClinic/public/book/guest">
        <div class="form-group">
            <label for="contact_number">Mobile Number</label>
            <input
                type="text"
                id="contact_number"
                name="contact_number"
                value="<?= htmlspecialchars($old['contact_number'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                placeholder="09XXXXXXXXX or 639XXXXXXXXX"
                required
            >
            <?php if (!empty($errors['contact_number'])): ?>
                <div class="error"><?= htmlspecialchars($errors['contact_number'][0], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <button type="submit">Continue to Booking Form</button>
    </form>
</div>
<?php
$content = ob_get_clean();
$title = 'Guest Booking Entry';
require __DIR__ . '/../../layouts/main.php';