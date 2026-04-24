<?php

use App\Core\Csrf;

$errors = $errors ?? [];
$old = $old ?? [];
$services = $services ?? [];
$isGuest = $isGuest ?? true;
$prefillContact = $prefillContact ?? ($old['contact_number'] ?? '');
$regions = $regions ?? [];

ob_start();
?>
<style>
    .booking-page {
        min-height: 100vh;
        background: #f3f4f6;
        padding: 24px 12px 40px;
    }

    .booking-container {
        max-width: 1100px;
        margin: 0 auto;
    }

    .booking-header {
        text-align: center;
        margin-bottom: 20px;
    }

    .booking-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        background: #e5e7eb;
        color: #374151;
        font-size: 12px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .booking-title {
        margin: 0 0 8px;
        font-size: 28px;
        font-weight: bold;
        color: #111827;
        line-height: 1.2;
    }

    .booking-subtitle {
        margin: 0 auto;
        max-width: 700px;
        color: #6b7280;
        font-size: 14px;
        line-height: 1.6;
    }

    .booking-stepper {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        margin-top: 18px;
        flex-wrap: wrap;
    }

    .booking-step {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .booking-step-circle {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: bold;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #6b7280;
    }

    .booking-step-circle.active {
        background: #0f766e;
        border-color: #0f766e;
        color: #ffffff;
    }

    .booking-step-line {
        width: 32px;
        height: 1px;
        background: #cbd5e1;
    }

    .booking-step-label {
        font-size: 13px;
        font-weight: 600;
        color: #4b5563;
    }

    .booking-card {
        background: #ffffff;
        border: 1px solid #d1d5db;
        border-radius: 12px;
        padding: 18px;
    }

    .booking-section {
        border: 1px solid #d1d5db;
        border-radius: 10px;
        padding: 16px;
        background: #ffffff;
    }

    .booking-section + .booking-section {
        margin-top: 16px;
    }

    .booking-section-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e5e7eb;
    }

    .booking-section-title-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .booking-section-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #e5e7eb;
        color: #111827;
        font-weight: bold;
        font-size: 14px;
        flex-shrink: 0;
    }

    .booking-section-title {
        margin: 0;
        font-size: 18px;
        font-weight: bold;
        color: #111827;
        line-height: 1.2;
    }

    .booking-section-subtitle {
        margin: 3px 0 0;
        font-size: 13px;
        color: #6b7280;
        line-height: 1.5;
    }

    .booking-section-note {
        font-size: 11px;
        font-weight: bold;
        color: #374151;
        background: #f3f4f6;
        border-radius: 20px;
        padding: 6px 10px;
        white-space: nowrap;
        border: 1px solid #d1d5db;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-label {
        font-size: 13px;
        font-weight: bold;
        color: #1f2937;
        margin-bottom: 6px;
        display: block;
    }

    .form-control,
    .form-select {
        width: 100%;
        height: 44px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        font-size: 14px;
        color: #111827;
        background: #ffffff;
        padding: 0 12px;
        outline: none;
        box-sizing: border-box;
    }

    textarea.form-control {
        min-height: 100px;
        height: auto;
        padding-top: 10px;
        resize: vertical;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #14b8a6;
        box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.10);
    }

    .booking-panel {
        border: 1px solid #d1d5db;
        border-radius: 10px;
        padding: 14px;
        background: #fafafa;
    }

    .booking-panel-title {
        margin: 0 0 8px;
        font-size: 14px;
        font-weight: bold;
        color: #111827;
    }

    .booking-panel-text {
        font-size: 13px;
        line-height: 1.6;
        color: #4b5563;
    }

    .booking-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 18px;
        flex-wrap: wrap;
    }

    .btn-primary,
    .btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: 0.2s ease;
        min-width: 160px;
        padding: 12px 18px;
        border: none;
    }

    .btn-primary {
        background: #0f766e;
        color: #ffffff;
    }

    .btn-primary:hover {
        background: #0b5f59;
    }

    .btn-secondary {
        background: #ffffff;
        color: #374151;
        border: 1px solid #cbd5e1;
    }

    .btn-secondary:hover {
        background: #f9fafb;
    }

    .error {
        margin-top: 6px;
        color: #b91c1c;
        font-size: 12px;
        font-weight: 600;
    }

    .helper-text {
        margin-top: 6px;
        color: #6b7280;
        font-size: 12px;
        line-height: 1.5;
    }

    .dynamic-questions {
        margin-top: 14px;
        display: none;
    }

    .dynamic-questions.active {
        display: block;
    }

    .loading-box,
    .empty-box {
        border: 1px dashed #d1d5db;
        border-radius: 12px;
        padding: 14px;
        font-size: 13px;
        color: #6b7280;
        background: #fafafa;
    }

    .schedule-shell {
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        background: #f8fafc;
        padding: 18px;
    }

    .schedule-header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .schedule-header-left,
    .schedule-header-right {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .schedule-mini-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 999px;
        background: #d1fae5;
        color: #065f46;
        font-size: 12px;
        font-weight: 700;
    }

    .week-label {
        font-size: 14px;
        font-weight: 800;
        color: #1f2937;
        min-width: 230px;
        text-align: center;
    }

    .week-nav-btn {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        font-size: 18px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .week-nav-btn:hover {
        background: #f3f4f6;
    }

    .schedule-date-strip-wrap {
        margin-bottom: 18px;
    }

    .schedule-date-strip {
        display: flex;
        gap: 12px;
        overflow-x: auto;
        padding: 4px 2px 12px;
        scroll-behavior: smooth;
    }

    .schedule-date-strip::-webkit-scrollbar {
        height: 8px;
    }

    .schedule-date-strip::-webkit-scrollbar-track {
        background: #e5e7eb;
        border-radius: 999px;
    }

    .schedule-date-strip::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }

    .date-card {
        min-width: 96px;
        max-width: 96px;
        height: 96px;
        border-radius: 18px;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        padding: 12px 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        text-align: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: all 0.2s ease;
    }

    .date-card:hover:not(.disabled) {
        border-color: #14b8a6;
        background: #f0fdfa;
        transform: translateY(-1px);
    }

    .date-card.selected {
        border: 2px solid #14b8a6;
        box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.10);
        background: #f0fdfa;
    }

    .date-card.disabled {
        background: #f9fafb;
        color: #9ca3af;
        cursor: not-allowed;
        opacity: 0.9;
    }

    .date-day {
        font-size: 11px;
        font-weight: 700;
        color: #6b7280;
        line-height: 1.2;
    }

    .date-number {
        font-size: 28px;
        font-weight: 800;
        color: #1f2937;
        line-height: 1;
    }

    .date-card.disabled .date-number {
        color: #9ca3af;
    }

    .date-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-top: 4px;
    }

    .date-dot.available {
        background: #22c55e;
    }

    .date-dot.unavailable {
        background: #ef4444;
    }

    .date-dot.past {
        background: #9ca3af;
    }

    .schedule-content-grid {
        display: grid;
        grid-template-columns: 1fr 1.35fr;
        gap: 18px;
        align-items: start;
    }

    .schedule-day-panel,
    .schedule-hours-panel {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 16px;
        min-height: 250px;
    }

    .schedule-panel-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
        flex-wrap: wrap;
    }

    .schedule-panel-top-left {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .schedule-panel-chip {
        display: inline-flex;
        align-items: center;
        width: fit-content;
        padding: 6px 10px;
        border-radius: 999px;
        background: #ecfdf5;
        color: #047857;
        font-size: 12px;
        font-weight: 700;
    }

    .schedule-panel-heading {
        margin: 0;
        font-size: 15px;
        font-weight: 800;
        color: #374151;
    }

    .schedule-selected-date {
        margin-bottom: 14px;
        font-size: 14px;
        font-weight: 700;
        color: #374151;
    }

    .schedule-selected-date span {
        color: #374151;
    }

    .schedule-selected-date strong {
        color: #0f766e;
        margin-left: 4px;
    }

    .schedule-state-card {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        border-radius: 16px;
        padding: 18px;
        border: 1px solid #bbf7d0;
        background: #ecfdf5;
    }

    .schedule-state-card.unavailable {
        border-color: #fecaca;
        background: #fef2f2;
    }

    .schedule-state-card.waiting {
        border-color: #e5e7eb;
        background: #f9fafb;
    }

    .schedule-state-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.7);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        color: #0f766e;
        flex-shrink: 0;
    }

    .schedule-state-card.unavailable .schedule-state-icon {
        color: #dc2626;
    }

    .schedule-state-card.waiting .schedule-state-icon {
        color: #6b7280;
    }

    .schedule-state-content {
        flex: 1;
    }

    .schedule-state-title {
        font-size: 20px;
        font-weight: 800;
        color: #111827;
        margin-bottom: 6px;
    }

    .schedule-state-subtitle {
        font-size: 13px;
        line-height: 1.6;
        color: #6b7280;
    }

    .slots-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .slot-btn {
        width: 100%;
        min-height: 48px;
        border-radius: 12px;
        border: 2px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        padding: 0 14px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s ease;
    }

    .slot-btn:hover:not(.disabled) {
        border-color: #14b8a6;
        background: #f0fdfa;
    }

    .slot-btn.selected {
        border-color: #14b8a6;
        background: #ecfeff;
        color: #0f766e;
    }

    .slot-btn.disabled {
        background: #f9fafb;
        color: #9ca3af;
        border-color: #e5e7eb;
        cursor: not-allowed;
    }

    @media (max-width: 900px) {
        .schedule-content-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .slots-grid {
            grid-template-columns: 1fr;
        }

        .week-label {
            min-width: auto;
            text-align: left;
        }

        .schedule-header-row {
            align-items: flex-start;
        }
    }
</style>

<div class="booking-page">
    <div class="booking-container">
        <div class="booking-header">
            <div class="booking-badge">Appointment Booking</div>
            <h1 class="booking-title">Book Your Dental Appointment</h1>
            <p class="booking-subtitle">
                Complete your appointment details below. Select a date first, then choose a service and available time slot before continuing to review.
            </p>

            <div class="booking-stepper">
                <div class="booking-step">
                    <span class="booking-step-circle active">1</span>
                    <span class="booking-step-label">Form</span>
                </div>
                <div class="booking-step-line"></div>
                <div class="booking-step">
                    <span class="booking-step-circle">2</span>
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
            <form method="POST" action="/DentalClinic/public/book/review" id="bookingForm" novalidate>
                <?= Csrf::inputField(); ?>

                <div class="booking-section">
                    <div class="booking-section-head">
                        <div class="booking-section-title-wrap">
                            <div class="booking-section-icon">1</div>
                            <div>
                                <h2 class="booking-section-title">Patient Information</h2>
                                <p class="booking-section-subtitle">Provide the patient details for this appointment.</p>
                            </div>
                        </div>
                        <div class="booking-section-note"><?= $isGuest ? 'Guest Booking' : 'Patient Booking' ?></div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">First Name</label>
                            <input class="form-control" type="text" name="first_name" value="<?= htmlspecialchars((string) ($old['first_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
                            <?php if (!empty($errors['first_name'])): ?>
                                <div class="error"><?= htmlspecialchars((string) $errors['first_name'][0], ENT_QUOTES, 'UTF-8') ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Last Name</label>
                            <input class="form-control" type="text" name="last_name" value="<?= htmlspecialchars((string) ($old['last_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
                            <?php if (!empty($errors['last_name'])): ?>
                                <div class="error"><?= htmlspecialchars((string) $errors['last_name'][0], ENT_QUOTES, 'UTF-8') ?></div>
                            <?php endif; ?>
                        </div>


                        <div class="form-group">
    <label class="form-label">Birthdate</label>
    <input
        class="form-control"
        type="date"
        name="birth_date"
        id="birth_date"
        value="<?= htmlspecialchars((string) ($old['birth_date'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
        required
    >
    <?php if (!empty($errors['birth_date'])): ?>
        <div class="error"><?= htmlspecialchars((string) $errors['birth_date'][0], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
</div>

<div class="form-group">
    <label class="form-label">Age</label>
    <input
        class="form-control"
        type="text"
        name="age_display"
        id="age_display"
        value=""
        readonly
        placeholder="Auto-computed from birthdate"
    >
    <div class="helper-text">Age is automatically computed from the selected birthdate.</div>
</div>

<div class="form-group">
    <label class="form-label">Sex</label>
    <select class="form-select" name="sex" required>
        <option value="">Select sex</option>
        <option value="male" <?= (($old['sex'] ?? '') === 'male') ? 'selected' : '' ?>>Male</option>
        <option value="female" <?= (($old['sex'] ?? '') === 'female') ? 'selected' : '' ?>>Female</option>
    </select>
    <?php if (!empty($errors['sex'])): ?>
        <div class="error"><?= htmlspecialchars((string) $errors['sex'][0], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
</div>

<div class="form-group">
    <label class="form-label">Civil Status</label>
    <select class="form-select" name="civil_status" required>
        <option value="">Select civil status</option>
        <option value="single" <?= (($old['civil_status'] ?? '') === 'single') ? 'selected' : '' ?>>Single</option>
        <option value="married" <?= (($old['civil_status'] ?? '') === 'married') ? 'selected' : '' ?>>Married</option>
        <option value="widowed" <?= (($old['civil_status'] ?? '') === 'widowed') ? 'selected' : '' ?>>Widowed</option>
        <option value="separated" <?= (($old['civil_status'] ?? '') === 'separated') ? 'selected' : '' ?>>Separated</option>
    </select>
    <?php if (!empty($errors['civil_status'])): ?>
        <div class="error"><?= htmlspecialchars((string) $errors['civil_status'][0], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
</div>

<div class="form-group full">
    <label class="form-label">Occupation <span style="font-weight:400;color:#6b7280;">(Optional)</span></label>
    <input
        class="form-control"
        type="text"
        name="occupation"
        value="<?= htmlspecialchars((string) ($old['occupation'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
        placeholder="Enter occupation"
    >
    <?php if (!empty($errors['occupation'])): ?>
        <div class="error"><?= htmlspecialchars((string) $errors['occupation'][0], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
</div>

                        <div class="form-group">
                            <label class="form-label">Contact Number</label>
                            <input class="form-control" type="text" name="contact_number" value="<?= htmlspecialchars((string) $prefillContact, ENT_QUOTES, 'UTF-8') ?>" required>
                            <?php if (!empty($errors['contact_number'])): ?>
                                <div class="error"><?= htmlspecialchars((string) $errors['contact_number'][0], ENT_QUOTES, 'UTF-8') ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input class="form-control" type="email" name="email" value="<?= htmlspecialchars((string) ($old['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                            <?php if (!empty($errors['email'])): ?>
                                <div class="error"><?= htmlspecialchars((string) $errors['email'][0], ENT_QUOTES, 'UTF-8') ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Region</label>
                            <select class="form-select" name="region_id" id="region_id" required>
                                <option value="">Select region</option>
                                <?php foreach ($regions as $region): ?>
                                    <option value="<?= (int) $region['region_id'] ?>" <?= ((string) ($old['region_id'] ?? '') === (string) $region['region_id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars((string) $region['region_name'], ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Province</label>
                            <select class="form-select" name="province_id" id="province_id" required>
                                <option value="">Select province</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">City / Municipality</label>
                            <select class="form-select" name="city_id" id="city_id" required>
                                <option value="">Select city / municipality</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Barangay</label>
                            <select class="form-select" name="barangay_id" id="barangay_id" required>
                                <option value="">Select barangay</option>
                            </select>
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Street / House No. / Purok</label>
                            <input
                                class="form-control"
                                type="text"
                                name="address_line"
                                id="address_line"
                                value="<?= htmlspecialchars((string) ($old['address_line'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                placeholder="House no., street, purok, subdivision"
                            >
                            <div class="helper-text">Select your area, then add your detailed address.</div>
                        </div>
                    </div>
                </div>

                <div class="booking-section">
                    <div class="booking-section-head">
                        <div class="booking-section-title-wrap">
                            <div class="booking-section-icon">2</div>
                            <div>
                                <h2 class="booking-section-title">Appointment Details</h2>
                                <p class="booking-section-subtitle">Choose the service, then select an available time slot for your chosen date.</p>
                            </div>
                        </div>
                        <div class="booking-section-note">Required</div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group full">
                            <label class="form-label">Service</label>
                            <select class="form-select" name="service_id" id="service_id" required>
                                <option value="">Select a service</option>
                                <?php foreach ($services as $service): ?>
                                    <?php
                                        $id = is_array($service) ? ($service['service_id'] ?? '') : ($service->service_id ?? '');
                                        $name = is_array($service) ? ($service['service_name'] ?? '') : ($service->service_name ?? '');
                                    ?>
                                    <option value="<?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?>" <?= ((string) ($old['service_id'] ?? '') === (string) $id) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars((string) $name, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (!empty($errors['service_id'])): ?>
                                <div class="error"><?= htmlspecialchars((string) $errors['service_id'][0], ENT_QUOTES, 'UTF-8') ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div id="dynamicQuestionsWrap" class="dynamic-questions">
                        <div class="booking-panel" style="margin-top: 14px;">
                            <h3 class="booking-panel-title">Service Questions</h3>
                            <div class="booking-panel-text">Answer the service-specific questions below.</div>
                            <div id="dynamicQuestionsGrid" class="form-grid" style="margin-top: 14px;"></div>
                        </div>
                    </div>

                    <input type="hidden" name="preferred_dentist_id" id="preferred_dentist_id" value="">
                </div>

                <div class="booking-section">
                    <div class="booking-section-head">
                        <div class="booking-section-title-wrap">
                            <div class="booking-section-icon">3</div>
                            <div>
                                <h2 class="booking-section-title">Schedule Selection</h2>
                                <p class="booking-section-subtitle">Browse the working days and choose an available time.</p>
                            </div>
                        </div>
                        <div class="booking-section-note">Live Availability</div>
                    </div>

                    <div class="schedule-shell">
                        <div class="schedule-header-row">
                            <div class="schedule-header-left">
                                <div class="schedule-mini-badge" id="scheduleSavedTag">Available dates</div>
                            </div>

                            <div class="schedule-header-right">
                                <button type="button" class="week-nav-btn" id="prevWeekBtn">‹</button>
                                <div class="week-label" id="weekLabel">Loading weekly schedule...</div>
                                <button type="button" class="week-nav-btn" id="nextWeekBtn">›</button>
                            </div>
                        </div>

                        <div class="schedule-date-strip-wrap">
                            <div class="schedule-date-strip" id="dateRow">
                                <div class="loading-box">Loading weekly schedule...</div>
                            </div>
                        </div>

                        <?php if (!empty($errors['preferred_date'])): ?>
                            <div class="error"><?= htmlspecialchars((string) $errors['preferred_date'][0], ENT_QUOTES, 'UTF-8') ?></div>
                        <?php endif; ?>

                        <div class="schedule-content-grid">
                            <div class="schedule-day-panel">
                                <div class="schedule-panel-top">
                                    <div class="schedule-panel-top-left">
                                        <div class="schedule-panel-chip">Day status</div>
                                        <h3 class="schedule-panel-heading">Selected date details</h3>
                                    </div>
                                </div>

                                <div class="schedule-selected-date">
                                    <span>Specific day status:</span>
                                    <strong id="selectedDateStatusText">No date selected</strong>
                                </div>

                                <div class="schedule-state-card waiting" id="selectedDateStateBox">
                                    <div class="schedule-state-icon">○</div>
                                    <div class="schedule-state-content">
                                        <div class="schedule-state-title" id="selectedDateStateTitle">Waiting for selection</div>
                                        <div class="schedule-state-subtitle" id="selectedDateStateSubtitle">
                                            Choose a date from the list above.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="schedule-hours-panel">
                                <div class="schedule-panel-top">
                                    <div class="schedule-panel-top-left">
                                        <div class="schedule-panel-chip" id="hoursCountBadge">Available hours</div>
                                        <h3 class="schedule-panel-heading">Available hours</h3>
                                    </div>
                                </div>

                                <div id="slotsBox">
                                    <div class="empty-box">Select a date and service to load available time slots.</div>
                                </div>

                                <?php if (!empty($errors['preferred_start_time'])): ?>
                                    <div class="error"><?= htmlspecialchars((string) $errors['preferred_start_time'][0], ENT_QUOTES, 'UTF-8') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <input type="hidden" name="preferred_date" id="preferred_date" value="<?= htmlspecialchars((string) ($old['preferred_date'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="preferred_start_time" id="preferred_start_time" value="<?= htmlspecialchars((string) ($old['preferred_start_time'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <div class="booking-section">
                    <div class="booking-section-head">
                        <div class="booking-section-title-wrap">
                            <div class="booking-section-icon">4</div>
                            <div>
                                <h2 class="booking-section-title">Notes</h2>
                                <p class="booking-section-subtitle">Tell the clinic if you have any concern or additional request.</p>
                            </div>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group full">
                            <label class="form-label">Notes / Concern</label>
                            <textarea class="form-control" name="notes" placeholder="Additional request or concern..."><?= htmlspecialchars((string) ($old['notes'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="booking-section">
                    <div class="booking-section-head">
                        <div class="booking-section-title-wrap">
                            <div class="booking-section-icon">i</div>
                            <div>
                                <h2 class="booking-section-title">Important Reminder</h2>
                                <p class="booking-section-subtitle">Your request will still be reviewed by the clinic before confirmation.</p>
                            </div>
                        </div>
                    </div>

                    <div class="booking-panel">
                        <h3 class="booking-panel-title">Booking Notice</h3>
                        <div class="booking-panel-text">
                            Dates are shown based on clinic schedule. Time slots are shown after selecting a date and service. The clinic will assign the dentist during request review and confirmation.
                        </div>
                    </div>
                </div>

                <div class="booking-actions">
                    <a href="/DentalClinic/public/book" class="btn-secondary">Back</a>
                    <button type="submit" class="btn-primary">Continue to Review</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    const serviceSelect = document.getElementById('service_id');
    const dateRow = document.getElementById('dateRow');
    const slotsBox = document.getElementById('slotsBox');
    const preferredDateInput = document.getElementById('preferred_date');
    const preferredStartTimeInput = document.getElementById('preferred_start_time');
    const weekLabel = document.getElementById('weekLabel');
    const prevWeekBtn = document.getElementById('prevWeekBtn');
    const nextWeekBtn = document.getElementById('nextWeekBtn');
    const dynamicQuestionsWrap = document.getElementById('dynamicQuestionsWrap');
    const dynamicQuestionsGrid = document.getElementById('dynamicQuestionsGrid');
    const bookingForm = document.getElementById('bookingForm');

    let selectedDate = preferredDateInput.value || '';
    let selectedTime = preferredStartTimeInput.value || '';
    let currentWeekStart = getStartOfWeek(new Date());

    function formatDate(date) {
        return date.toISOString().split('T')[0];
    }

    function getStartOfWeek(date) {
        const cloned = new Date(date);
        const day = cloned.getDay();
        const diff = cloned.getDate() - day + (day === 0 ? -6 : 1);
        cloned.setDate(diff);
        cloned.setHours(0, 0, 0, 0);
        return cloned;
    }

    function formatWeekLabel(startDate) {
        const endDate = new Date(startDate);
        endDate.setDate(endDate.getDate() + 6);

        return startDate.toLocaleDateString(undefined, {
            month: 'short',
            day: 'numeric',
            year: 'numeric'
        }) + ' - ' + endDate.toLocaleDateString(undefined, {
            month: 'short',
            day: 'numeric',
            year: 'numeric'
        });
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str ?? '';
        return div.innerHTML;
    }

    function showEmptyDates(message) {
        dateRow.innerHTML = '<div class="empty-box">' + escapeHtml(message) + '</div>';
    }

    function showEmptySlots(message) {
        slotsBox.innerHTML = '<div class="empty-box">' + escapeHtml(message) + '</div>';
        const countBadge = document.getElementById('hoursCountBadge');
        if (countBadge) {
            countBadge.textContent = 'Available hours';
        }
    }

    function showLoadingDates(message) {
        dateRow.innerHTML = '<div class="loading-box">' + escapeHtml(message) + '</div>';
    }

    function showLoadingSlots(message) {
        slotsBox.innerHTML = '<div class="loading-box">' + escapeHtml(message) + '</div>';
        const countBadge = document.getElementById('hoursCountBadge');
        if (countBadge) {
            countBadge.textContent = 'Loading hours...';
        }
    }

    function syncHiddenFields() {
        preferredDateInput.value = selectedDate;
        preferredStartTimeInput.value = selectedTime;
    }

    function scrollSelectedDateIntoView() {
        const selectedCard = dateRow.querySelector('.date-card.selected');
        if (!selectedCard) {
            return;
        }

        selectedCard.scrollIntoView({
            behavior: 'smooth',
            inline: 'center',
            block: 'nearest'
        });
    }

    async function loadDynamicQuestions() {
        dynamicQuestionsGrid.innerHTML = '';
        dynamicQuestionsWrap.classList.remove('active');

        const serviceId = serviceSelect.value;
        if (!serviceId) {
            showEmptySlots('Select a date and service to load available time slots.');
            return;
        }

        try {
            const response = await fetch('/DentalClinic/public/booking/service-questions?service_id=' + encodeURIComponent(serviceId), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error('Failed to load service questions.');
            }

            const data = await response.json();
            const questions = Array.isArray(data.questions) ? data.questions : [];

            if (questions.length === 0) {
                if (selectedDate) {
                    loadSlots(selectedDate);
                }
                return;
            }

            dynamicQuestionsWrap.classList.add('active');

            questions.forEach(function (question) {
                const wrapper = document.createElement('div');
                wrapper.className = 'form-group' + ((question.option_type === 'textarea') ? ' full' : '');

                const label = document.createElement('label');
                label.className = 'form-label';
                label.textContent = question.option_name + (question.is_required ? ' *' : '');
                wrapper.appendChild(label);

                const fieldName = 'option_' + question.option_id;
                const optionType = String(question.option_type || 'text').toLowerCase();

                if (optionType === 'textarea') {
                    const textarea = document.createElement('textarea');
                    textarea.className = 'form-control';
                    textarea.name = fieldName;
                    textarea.rows = 4;
                    if (question.is_required) {
                        textarea.required = true;
                    }
                    wrapper.appendChild(textarea);
                } else if (optionType === 'select' || optionType === 'radio') {
                    const select = document.createElement('select');
                    select.className = 'form-select';
                    select.name = fieldName;

                    const defaultOption = document.createElement('option');
                    defaultOption.value = '';
                    defaultOption.textContent = 'Select';
                    select.appendChild(defaultOption);

                    (question.values || []).forEach(function (value) {
                        const option = document.createElement('option');
                        option.value = value.value_id;
                        option.textContent = value.value_label;
                        select.appendChild(option);
                    });

                    if (question.is_required) {
                        select.required = true;
                    }

                    wrapper.appendChild(select);
                } else {
                    const input = document.createElement('input');
                    input.className = 'form-control';
                    input.type = (optionType === 'number') ? 'number' : 'text';
                    input.name = fieldName;
                    if (question.is_required) {
                        input.required = true;
                    }
                    wrapper.appendChild(input);
                }

                dynamicQuestionsGrid.appendChild(wrapper);
            });

            if (selectedDate) {
                loadSlots(selectedDate);
            }
        } catch (error) {
            dynamicQuestionsGrid.innerHTML = '<div class="error">Unable to load service questions.</div>';
            dynamicQuestionsWrap.classList.add('active');
        }
    }



    (function () {
    const birthDateInput = document.getElementById('birth_date');
    const ageDisplayInput = document.getElementById('age_display');

    function updateAgeDisplay() {
        if (!birthDateInput || !ageDisplayInput) {
            return;
        }

        const value = birthDateInput.value;
        if (!value) {
            ageDisplayInput.value = '';
            return;
        }

        const birthDate = new Date(value + 'T00:00:00');
        const today = new Date();

        let age = today.getFullYear() - birthDate.getFullYear();
        const monthDiff = today.getMonth() - birthDate.getMonth();

        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }

        ageDisplayInput.value = age >= 0 ? String(age) : '';
    }

    if (birthDateInput) {
        birthDateInput.addEventListener('change', updateAgeDisplay);
        updateAgeDisplay();
    }
})();

    async function loadWeekAvailability() {
        selectedTime = '';
        syncHiddenFields();
        showEmptySlots('Select a date and service to load available time slots.');

        weekLabel.textContent = formatWeekLabel(currentWeekStart);
        showLoadingDates('Loading weekly schedule...');

        const params = new URLSearchParams({
            week_start: formatDate(currentWeekStart)
        });

        try {
            const response = await fetch('/DentalClinic/public/booking/calendar-availability?' + params.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error('Failed to load weekly availability.');
            }

            const data = await response.json();
            const week = Array.isArray(data.week) ? data.week : [];

            if (week.length === 0) {
                showEmptyDates('No schedule data available for this week.');
                resetSelectedDayStatus();
                return;
            }

            dateRow.innerHTML = '';

            let matchedSelectedDay = null;

            week.forEach(function (day) {
                const button = document.createElement('button');
                button.type = 'button';

                const isPast = !!day.is_past;
                const isAvailable = !!day.is_available;
                const isDisabled = isPast || !isAvailable;

                button.className = 'date-card' + (isDisabled ? ' disabled' : '');
                button.dataset.date = day.date;

                const parts = String(day.label || '').split(' ');
                const dayName = parts[0] || '';
                const dayNumber = parts.slice(1).join(' ') || '';
                const tagClass = isPast ? 'past' : (isAvailable ? 'available' : 'unavailable');

                button.innerHTML = ''
                    + '<span class="date-day">' + escapeHtml(dayName) + '</span>'
                    + '<span class="date-number">' + escapeHtml(dayNumber) + '</span>'
                    + '<span class="date-dot ' + tagClass + '"></span>';

                if (selectedDate && selectedDate === day.date && !isDisabled) {
                    button.classList.add('selected');
                    matchedSelectedDay = day;
                }

                if (isDisabled) {
                    button.disabled = true;
                } else {
                    button.addEventListener('click', function () {
                        document.querySelectorAll('.date-card').forEach(function (card) {
                            card.classList.remove('selected');
                        });

                        button.classList.add('selected');
                        selectedDate = day.date;
                        selectedTime = '';
                        syncHiddenFields();
                        updateSelectedDayStatus(day);
                        scrollSelectedDateIntoView();

                        if (serviceSelect.value) {
                            loadSlots(day.date);
                        } else {
                            showEmptySlots('Select a service to load available time slots for this date.');
                        }
                    });
                }

                dateRow.appendChild(button);
            });

            if (matchedSelectedDay) {
                updateSelectedDayStatus(matchedSelectedDay);
                setTimeout(scrollSelectedDateIntoView, 100);
            } else if (!selectedDate) {
                resetSelectedDayStatus();
            } else {
                resetSelectedDayStatus();
            }
        } catch (error) {
            showEmptyDates('Unable to load weekly schedule right now.');
            resetSelectedDayStatus();
        }
    }

    async function loadSlots(date) {
        const serviceId = serviceSelect.value;

        if (!date) {
            showEmptySlots('Select an available date first.');
            return;
        }

        if (!serviceId) {
            showEmptySlots('Select a service to load available time slots.');
            return;
        }

        showLoadingSlots('Loading available time slots...');

        const params = new URLSearchParams({
            date: date,
            service_id: serviceId
        });

        try {
            const response = await fetch('/DentalClinic/public/booking/available-slots?' + params.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error('Failed to load time slots.');
            }

            const data = await response.json();
            const slots = Array.isArray(data.slots) ? data.slots : (Array.isArray(data.available_slots) ? data.available_slots : []);

            if (slots.length === 0) {
                showEmptySlots('No available time slots for the selected date and service.');
                return;
            }

            const grid = document.createElement('div');
            grid.className = 'slots-grid';

            slots.forEach(function (slot) {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'slot-btn';
                button.dataset.startTime = slot.start_time || '';
                button.textContent = slot.label || slot.start_time || 'Time Slot';

                if (selectedTime && selectedTime === (slot.start_time || '')) {
                    button.classList.add('selected');
                }

                button.addEventListener('click', function () {
                    document.querySelectorAll('.slot-btn').forEach(function (btn) {
                        btn.classList.remove('selected');
                    });

                    button.classList.add('selected');
                    selectedTime = slot.start_time || '';
                    syncHiddenFields();
                });

                grid.appendChild(button);
            });

            slotsBox.innerHTML = '';
            slotsBox.appendChild(grid);

            const countBadge = document.getElementById('hoursCountBadge');
            if (countBadge) {
                countBadge.textContent = 'Available hours ' + slots.length;
            }
        } catch (error) {
            showEmptySlots('Unable to load time slots right now.');
        }
    }

    serviceSelect.addEventListener('change', function () {
        loadDynamicQuestions();

        if (selectedDate) {
            loadSlots(selectedDate);
        } else {
            showEmptySlots('Select a date and service to load available time slots.');
        }
    });

    prevWeekBtn.addEventListener('click', function () {
        currentWeekStart.setDate(currentWeekStart.getDate() - 7);
        loadWeekAvailability();
    });

    nextWeekBtn.addEventListener('click', function () {
        currentWeekStart.setDate(currentWeekStart.getDate() + 7);
        loadWeekAvailability();
    });

    bookingForm.addEventListener('submit', function (event) {
        if (!preferredDateInput.value) {
            event.preventDefault();
            alert('Please select an available date.');
            return;
        }

        if (!serviceSelect.value) {
            event.preventDefault();
            alert('Please select a service.');
            return;
        }

        if (!preferredStartTimeInput.value) {
            event.preventDefault();
            alert('Please select an available time slot.');
        }
    });

    if (serviceSelect.value) {
        loadDynamicQuestions();
    }

    loadWeekAvailability();

    if (selectedDate && serviceSelect.value) {
        loadSlots(selectedDate);
    }
})();

function updateSelectedDayStatus(day) {
    const text = document.getElementById('selectedDateStatusText');
    const box = document.getElementById('selectedDateStateBox');
    const title = document.getElementById('selectedDateStateTitle');
    const subtitle = document.getElementById('selectedDateStateSubtitle');

    if (!text || !box || !title || !subtitle) {
        return;
    }

    text.textContent = day.date || 'No date selected';

    box.classList.remove('unavailable', 'waiting');

    if (day.is_available) {
        title.textContent = 'Available for reservation';
        subtitle.textContent = 'This day is open. Select a service to load the available hours.';
    } else {
        box.classList.add('unavailable');
        title.textContent = 'Unavailable';
        subtitle.textContent = 'This day cannot be booked based on the clinic schedule.';
    }
}

function resetSelectedDayStatus() {
    const text = document.getElementById('selectedDateStatusText');
    const box = document.getElementById('selectedDateStateBox');
    const title = document.getElementById('selectedDateStateTitle');
    const subtitle = document.getElementById('selectedDateStateSubtitle');

    if (!text || !box || !title || !subtitle) {
        return;
    }

    text.textContent = 'No date selected';
    box.classList.remove('unavailable');
    box.classList.add('waiting');
    title.textContent = 'Waiting for selection';
    subtitle.textContent = 'Choose a date from the list above.';
}

(function () {
    const regionSelect = document.getElementById('region_id');
    const provinceSelect = document.getElementById('province_id');
    const citySelect = document.getElementById('city_id');
    const barangaySelect = document.getElementById('barangay_id');

    if (!regionSelect || !provinceSelect || !citySelect || !barangaySelect) {
        console.error('Address hierarchy selects not found.');
        return;
    }

    const oldProvinceId = '<?= htmlspecialchars((string) ($old['province_id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>';
    const oldCityId = '<?= htmlspecialchars((string) ($old['city_id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>';
    const oldBarangayId = '<?= htmlspecialchars((string) ($old['barangay_id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>';

    function resetSelect(select, placeholder) {
        select.innerHTML = '';

        const option = document.createElement('option');
        option.value = '';
        option.textContent = placeholder;

        select.appendChild(option);
    }

    function populateSelect(select, items, valueKey, labelKey, placeholder, selectedValue = '') {
        resetSelect(select, placeholder);

        (items || []).forEach(function (item) {
            const option = document.createElement('option');
            option.value = String(item[valueKey]);
            option.textContent = item[labelKey];

            if (String(item[valueKey]) === String(selectedValue)) {
                option.selected = true;
            }

            select.appendChild(option);
        });
    }

    async function loadProvinces(regionId, selectedProvinceId = '') {
        populateSelect(provinceSelect, [], 'province_id', 'province_name', 'Select province');
        populateSelect(citySelect, [], 'city_id', 'city_name', 'Select city / municipality');
        populateSelect(barangaySelect, [], 'barangay_id', 'barangay_name', 'Select barangay');

        if (!regionId) {
            return;
        }

        try {
            const response = await fetch('/DentalClinic/public/booking/provinces?region_id=' + encodeURIComponent(regionId), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            if (!response.ok) {
                throw new Error('Failed to load provinces');
            }

            const data = await response.json();

            populateSelect(
                provinceSelect,
                data.provinces || [],
                'province_id',
                'province_name',
                'Select province',
                selectedProvinceId
            );

            if (selectedProvinceId) {
                await loadCities(selectedProvinceId, oldCityId);
            }
        } catch (error) {
            console.error('loadProvinces error:', error);
        }
    }

    async function loadCities(provinceId, selectedCityId = '') {
        populateSelect(citySelect, [], 'city_id', 'city_name', 'Select city / municipality');
        populateSelect(barangaySelect, [], 'barangay_id', 'barangay_name', 'Select barangay');

        if (!provinceId) {
            return;
        }

        try {
            const response = await fetch('/DentalClinic/public/booking/cities?province_id=' + encodeURIComponent(provinceId), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            if (!response.ok) {
                throw new Error('Failed to load cities');
            }

            const data = await response.json();

            populateSelect(
                citySelect,
                data.cities || [],
                'city_id',
                'city_name',
                'Select city / municipality',
                selectedCityId
            );

            if (selectedCityId) {
                await loadBarangays(selectedCityId, oldBarangayId);
            }
        } catch (error) {
            console.error('loadCities error:', error);
        }
    }

    async function loadBarangays(cityId, selectedBarangayId = '') {
        populateSelect(barangaySelect, [], 'barangay_id', 'barangay_name', 'Select barangay');

        if (!cityId) {
            return;
        }

        try {
            const response = await fetch('/DentalClinic/public/booking/barangays?city_id=' + encodeURIComponent(cityId), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            if (!response.ok) {
                throw new Error('Failed to load barangays');
            }

            const data = await response.json();

            populateSelect(
                barangaySelect,
                data.barangays || [],
                'barangay_id',
                'barangay_name',
                'Select barangay',
                selectedBarangayId
            );
        } catch (error) {
            console.error('loadBarangays error:', error);
        }
    }

    regionSelect.addEventListener('change', function () {
        loadProvinces(this.value);
    });

    provinceSelect.addEventListener('change', function () {
        loadCities(this.value);
    });

    citySelect.addEventListener('change', function () {
        loadBarangays(this.value);
    });

    if (regionSelect.value) {
        loadProvinces(regionSelect.value, oldProvinceId);
    }
})();
</script>

<?php
$content = ob_get_clean();
$title = 'Booking Form';
require __DIR__ . '/../../layouts/main.php';