<?php
use App\Core\Csrf;

$errors = $errors ?? [];
$old = $old ?? [];
$result = $result ?? null;
$answers = $answers ?? [];
$flash_success = $flash_success ?? null;
$flash_error = $flash_error ?? null;
?>
<div class="card" style="max-width:900px;margin:30px auto;padding:24px;">
    <h1 style="margin-top:0;">Track Appointment Request</h1>
    <p>Enter your request code and mobile number to check your booking status.</p>

    <?php if ($flash_success): ?>
        <p style="color:green;"><?= htmlspecialchars($flash_success) ?></p>
    <?php endif; ?>

    <?php if ($flash_error): ?>
        <p style="color:red;"><?= htmlspecialchars($flash_error) ?></p>
    <?php endif; ?>

    <form method="POST" action="/DentalClinic/public/track-request/search" style="margin-bottom:24px;">
        <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">

        <div style="margin-bottom:12px;">
            <label>Request Code</label><br>
            <input
                type="text"
                name="request_code"
                value="<?= htmlspecialchars($old['request_code'] ?? '') ?>"
                style="width:100%;padding:10px;">
            <?php if (!empty($errors['request_code'])): ?>
                <small style="color:red;"><?= htmlspecialchars($errors['request_code'][0]) ?></small>
            <?php endif; ?>
        </div>

        <div style="margin-bottom:12px;">
            <label>Mobile Number</label><br>
            <input
                type="text"
                name="contact_number"
                value="<?= htmlspecialchars($old['contact_number'] ?? '') ?>"
                style="width:100%;padding:10px;">
            <?php if (!empty($errors['contact_number'])): ?>
                <small style="color:red;"><?= htmlspecialchars($errors['contact_number'][0]) ?></small>
            <?php endif; ?>
        </div>

        <button type="submit">Track Request</button>
    </form>

    <?php if ($result): ?>
        <hr>

        <h2>Request Details</h2>

        <p><strong>Request Code:</strong> <?= htmlspecialchars($result['request_code']) ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars($result['request_status']) ?></p>
        <p><strong>Patient:</strong>
            <?= htmlspecialchars(trim(($result['guest_first_name'] ?? $result['patient_first_name'] ?? '') . ' ' . ($result['guest_last_name'] ?? $result['patient_last_name'] ?? ''))) ?>
        </p>
        <p><strong>Service:</strong> <?= htmlspecialchars($result['service_name'] ?? 'N/A') ?></p>
        <p><strong>Preferred Date:</strong> <?= htmlspecialchars($result['preferred_date'] ?? 'N/A') ?></p>
        <p><strong>Preferred Time:</strong> <?= htmlspecialchars($result['preferred_start_time'] ?? 'N/A') ?></p>
        <p><strong>Dentist:</strong>
            <?= htmlspecialchars(trim(($result['dentist_first_name'] ?? '') . ' ' . ($result['dentist_last_name'] ?? ''))) ?>
        </p>
        <p><strong>Notes:</strong> <?= nl2br(htmlspecialchars($result['notes'] ?? '')) ?></p>

        <?php if (!empty($answers)): ?>
            <h3>Service Answers</h3>
            <ul>
                <?php foreach ($answers as $answer): ?>
                    <li>
                        <strong><?= htmlspecialchars($answer['option_name'] ?? 'Question') ?>:</strong>
                        <?= htmlspecialchars($answer['value_label'] ?? $answer['answer_text'] ?? '') ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php if (in_array($result['request_status'], ['pending', 'under_review', 'rescheduled'], true)): ?>
            <hr>
            <h3>Cancel Request</h3>
            <form method="POST" action="/DentalClinic/public/track-request/cancel">
                <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">
                <input type="hidden" name="request_code" value="<?= htmlspecialchars($result['request_code']) ?>">
                <input type="hidden" name="contact_number" value="<?= htmlspecialchars($result['guest_contact_number'] ?? '') ?>">

                <div style="margin-bottom:12px;">
                    <label>Reason</label><br>
                    <textarea name="reason" rows="3" style="width:100%;padding:10px;"></textarea>
                </div>

                <button type="submit" onclick="return confirm('Are you sure you want to cancel this request?');">
                    Cancel Pending Request
                </button>
            </form>
        <?php endif; ?>
    <?php endif; ?>
</div>