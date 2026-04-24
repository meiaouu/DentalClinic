<?php

$booking = $booking ?? [];
$serviceName = $serviceName ?? '';
ob_start();
?>
<style>
    .booking-page { min-height: 100vh; background: #f3f4f6; padding: 24px 12px 40px; }
    .booking-container { max-width: 1000px; margin: 0 auto; }
    .booking-header { text-align: center; margin-bottom: 20px; }
    .booking-badge { display: inline-block; padding: 6px 12px; border-radius: 20px; background: #e5e7eb; color: #374151; font-size: 12px; font-weight: bold; margin-bottom: 10px; }
    .booking-title { margin: 0 0 8px; font-size: 28px; font-weight: bold; color: #111827; }
    .booking-subtitle { margin: 0 auto; max-width: 650px; color: #6b7280; font-size: 14px; line-height: 1.6; }
    .booking-stepper { display: flex; justify-content: center; align-items: center; gap: 10px; margin-top: 18px; flex-wrap: wrap; }
    .booking-step { display: flex; align-items: center; gap: 8px; }
    .booking-step-circle { width: 34px; height: 34px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; font-weight: bold; border: 1px solid #cbd5e1; background: #ffffff; color: #6b7280; }
    .booking-step-circle.active { background: #0f766e; border-color: #0f766e; color: #ffffff; }
    .booking-step-line { width: 32px; height: 1px; background: #cbd5e1; }
    .booking-step-label { font-size: 13px; font-weight: 600; color: #4b5563; }
    .booking-card { background: #ffffff; border: 1px solid #d1d5db; border-radius: 10px; padding: 18px; }
    .booking-summary { border: 1px solid #d1d5db; border-radius: 8px; overflow: hidden; }
    .booking-summary-head { padding: 16px; background: #f9fafb; border-bottom: 1px solid #e5e7eb; }
    .booking-summary-title { margin: 0; font-size: 18px; font-weight: bold; color: #111827; }
    .booking-summary-body { padding: 16px; display: grid; gap: 12px; }
    .booking-summary-row { display: grid; grid-template-columns: 190px 1fr; gap: 12px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9; }
    .booking-summary-label { font-weight: 700; color: #334155; font-size: 14px; }
    .booking-summary-value { color: #0f172a; font-size: 14px; line-height: 1.6; }
    .booking-actions { display: flex; justify-content: flex-end; gap: 12px; margin-top: 18px; flex-wrap: wrap; }
    .btn-primary, .btn-secondary { display: inline-flex; align-items: center; justify-content: center; min-width: 160px; padding: 12px 18px; border-radius: 8px; font-size: 14px; font-weight: 700; text-decoration: none; cursor: pointer; border: none; }
    .btn-primary { background: #0f766e; color: #ffffff; }
    .btn-secondary { background: #ffffff; color: #374151; border: 1px solid #cbd5e1; }
    @media (max-width: 640px) {
        .booking-summary-row { grid-template-columns: 1fr; }
    }
</style>

<div class="booking-page">
    <div class="booking-container">
        <div class="booking-header">
            <div class="booking-badge">Appointment Review</div>
            <h1 class="booking-title">Review Your Booking Request</h1>
            <p class="booking-subtitle">Please review the information below before submitting your booking request.</p>

            <div class="booking-stepper">
                <div class="booking-step">
                    <span class="booking-step-circle">1</span>
                    <span class="booking-step-label">Form</span>
                </div>
                <div class="booking-step-line"></div>
                <div class="booking-step">
                    <span class="booking-step-circle active">2</span>
                    <span class="booking-step-label">Review</span>
                </div>
                <div class="booking-step-line"></div>
                <div class="booking-step">
                    <span class="booking-step-circle">3</span>
                    <span class="booking-step-label">Success</span>
                </div>
            </div>
        </div>

        <div class="booking-card">
            <div class="booking-summary">
                <div class="booking-summary-head">
                    <h2 class="booking-summary-title">Booking Summary</h2>
                </div>

                <div class="booking-summary-body">
                    <div class="booking-summary-row">
                        <div class="booking-summary-label">Patient Name</div>
                        <div class="booking-summary-value">
                            <?= htmlspecialchars(trim((string) (($booking['first_name'] ?? '') . ' ' . ($booking['last_name'] ?? ''))), ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    </div>
                    <p><strong>Birthdate:</strong> <?= htmlspecialchars((string) ($booking['birth_date'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Sex:</strong> <?= htmlspecialchars((string) ($booking['sex'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Civil Status:</strong> <?= htmlspecialchars((string) ($booking['civil_status'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Occupation:</strong> <?= htmlspecialchars((string) (($booking['occupation'] ?? '') !== '' ? $booking['occupation'] : 'N/A'), ENT_QUOTES, 'UTF-8') ?></p>

                    <div class="booking-summary-row">
                        <div class="booking-summary-label">Contact Number</div>
                        <div class="booking-summary-value"><?= htmlspecialchars((string) ($booking['contact_number'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
                    </div>

                    <div class="booking-summary-row">
                        <div class="booking-summary-label">Email</div>
                        <div class="booking-summary-value"><?= htmlspecialchars((string) ($booking['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
                    </div>

                    <div class="booking-summary-row">
                        <div class="booking-summary-label">Service</div>
                        <div class="booking-summary-value"><?= htmlspecialchars((string) $serviceName, ENT_QUOTES, 'UTF-8') ?></div>
                    </div>

                    <div class="booking-summary-row">
                        <div class="booking-summary-label">Preferred Date</div>
                        <div class="booking-summary-value"><?= htmlspecialchars((string) ($booking['preferred_date'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
                    </div>

                    <div class="booking-summary-row">
                        <div class="booking-summary-label">Preferred Time</div>
                        <div class="booking-summary-value"><?= htmlspecialchars((string) ($booking['preferred_start_time'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
                    </div>

                    <div class="booking-summary-row">
                        <div class="booking-summary-label">Notes</div>
                        <div class="booking-summary-value"><?= nl2br(htmlspecialchars((string) ($booking['notes'] ?? ''), ENT_QUOTES, 'UTF-8')) ?></div>
                    </div>
                </div>
            </div>

            <form method="POST" action="/DentalClinic/public/book/store" style="margin-top:18px;">
                <?= \App\Core\Csrf::inputField(); ?>

                <?php foreach ($booking as $key => $value): ?>
                    <input type="hidden" name="<?= htmlspecialchars((string) $key, ENT_QUOTES, 'UTF-8') ?>" value="<?= htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') ?>">
                <?php endforeach; ?>

                <div class="booking-actions">
                    <a href="/DentalClinic/public/book" class="btn-secondary">Edit Booking</a>
                    <button type="submit" class="btn-primary">Submit Booking Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = 'Review Booking';
require __DIR__ . '/../../layouts/main.php';