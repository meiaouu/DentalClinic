<?php
$requestCode = $requestCode ?? '';
ob_start();
?>
<style>
    .booking-page { min-height: 100vh; background: #f3f4f6; padding: 24px 12px 40px; display: flex; align-items: center; }
    .booking-container { max-width: 860px; margin: 0 auto; width: 100%; }
    .booking-header { text-align: center; margin-bottom: 20px; }
    .booking-badge { display: inline-block; padding: 6px 12px; border-radius: 20px; background: #dcfce7; color: #166534; font-size: 12px; font-weight: bold; margin-bottom: 10px; }
    .booking-title { margin: 0 0 8px; font-size: 32px; font-weight: bold; color: #111827; }
    .booking-subtitle { margin: 0 auto; max-width: 650px; color: #6b7280; font-size: 14px; line-height: 1.6; }
    .booking-stepper { display: flex; justify-content: center; align-items: center; gap: 10px; margin-top: 18px; flex-wrap: wrap; }
    .booking-step { display: flex; align-items: center; gap: 8px; }
    .booking-step-circle { width: 34px; height: 34px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; font-weight: bold; border: 1px solid #cbd5e1; background: #ffffff; color: #6b7280; }
    .booking-step-circle.active { background: #0f766e; border-color: #0f766e; color: #ffffff; }
    .booking-step-line { width: 32px; height: 1px; background: #cbd5e1; }
    .booking-step-label { font-size: 13px; font-weight: 600; color: #4b5563; }
    .booking-card { background: #ffffff; border: 1px solid #d1d5db; border-radius: 12px; padding: 28px; text-align: center; }
    .success-icon { width: 74px; height: 74px; margin: 0 auto 18px; border-radius: 999px; background: #dcfce7; color: #166534; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 800; }
    .success-code { display: inline-block; margin-top: 12px; padding: 10px 14px; border-radius: 8px; background: #f8fafc; border: 1px solid #cbd5e1; color: #0f172a; font-weight: 800; letter-spacing: .5px; }
    .success-copy { color: #475569; line-height: 1.8; max-width: 620px; margin: 14px auto 0; }
    .booking-actions { display: flex; justify-content: center; gap: 12px; margin-top: 24px; flex-wrap: wrap; }
    .btn-primary, .btn-secondary { display: inline-flex; align-items: center; justify-content: center; min-width: 180px; padding: 12px 18px; border-radius: 8px; font-size: 14px; font-weight: 700; text-decoration: none; cursor: pointer; border: none; }
    .btn-primary { background: #0f766e; color: #ffffff; }
    .btn-secondary { background: #ffffff; color: #374151; border: 1px solid #cbd5e1; }
</style>

<div class="booking-page">
    <div class="booking-container">
        <div class="booking-header">
            <div class="booking-badge">Booking Submitted</div>
            <h1 class="booking-title">Your Booking Request Was Sent</h1>
            <p class="booking-subtitle">The clinic will review your appointment request and contact you once it is confirmed.</p>

            <div class="booking-stepper">
                <div class="booking-step">
                    <span class="booking-step-circle">1</span>
                    <span class="booking-step-label">Form</span>
                </div>
                <div class="booking-step-line"></div>
                <div class="booking-step">
                    <span class="booking-step-circle">2</span>
                    <span class="booking-step-label">Review</span>
                </div>
                <div class="booking-step-line"></div>
                <div class="booking-step">
                    <span class="booking-step-circle active">3</span>
                    <span class="booking-step-label">Success</span>
                </div>
            </div>
        </div>

        <div class="booking-card">
            <div class="success-icon">✓</div>
            <h2 style="margin:0; font-size:24px; color:#111827;">Thank you for booking with us</h2>
            <div class="success-copy">
                Please save your request code for tracking and reference. The clinic will review your preferred date and time before final confirmation.
            </div>

            <div class="success-code">
                Request Code: <?= htmlspecialchars((string) $requestCode, ENT_QUOTES, 'UTF-8') ?>
            </div>

            <div class="booking-actions">
                <a href="/DentalClinic/public/" class="btn-secondary">Back to Home</a>
<a href="/DentalClinic/public/book" class="btn-primary">Create Another Booking</a>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = 'Booking Success';
require __DIR__ . '/../../layouts/main.php';