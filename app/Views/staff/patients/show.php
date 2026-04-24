<?php
$patient = $patient ?? [];
$medicalHistory = $medicalHistory ?? null;
$dentalHistory = $dentalHistory ?? null;
$appointments = $appointments ?? [];
$flash_success = $flash_success ?? null;
$flash_error = $flash_error ?? null;

$fullName = trim(
    (string) (($patient['first_name'] ?? '') . ' ' . ($patient['middle_name'] ?? '') . ' ' . ($patient['last_name'] ?? ''))
);

$patientSince = '';
if (!empty($patient['created_at'])) {
    $timestamp = strtotime((string) $patient['created_at']);
    if ($timestamp !== false) {
        $patientSince = date('F Y', $timestamp);
    }
}

$patientAge = '—';
if (!empty($patient['birth_date'])) {
    $birthTimestamp = strtotime((string) $patient['birth_date']);
    if ($birthTimestamp !== false) {
        $today = new DateTime();
        $birth = new DateTime((string) $patient['birth_date']);
        $patientAge = (string) $today->diff($birth)->y;
    }
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function displayValue($value, string $fallback = '—'): string
{
    $text = trim((string) $value);
    return $text !== '' ? e($text) : $fallback;
}

ob_start();
?>

<style>
    .patient-profile-page {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
        background: #ffffff;
        padding: 20px;
        color: #111827;
    }

    .patient-profile-shell {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        margin: 0;
        box-sizing: border-box;
    }

    .patient-profile-header {
        padding: 0 0 14px;
        margin-bottom: 10px;
    }

    .patient-profile-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #374151;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .patient-profile-back:hover {
        color: #111827;
    }

    .patient-profile-title {
        margin: 0;
        font-size: 24px;
        line-height: 1.1;
        font-weight: 800;
        color: #111827;
    }

    .patient-profile-subtitle {
        margin-top: 5px;
        font-size: 14px;
        color: #6b7280;
    }

    .patient-profile-tabs {
        display: flex;
        align-items: center;
        gap: 22px;
        padding: 0;
        border-bottom: 1px solid #e5e7eb;
        margin-bottom: 16px;
        overflow-x: auto;
        overflow-y: hidden;
        width: 100%;
        min-width: 0;
        scrollbar-width: thin;
    }

    .patient-profile-tab {
        position: relative;
        display: inline-flex;
        align-items: center;
        min-height: 42px;
        color: #6b7280;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        background: transparent;
        border: none;
        padding: 0;
        flex-shrink: 0;
    }

    .patient-profile-tab:hover {
        color: #111827;
    }

    .patient-profile-tab.active {
        color: #111827;
    }

    .patient-profile-tab.active::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: -1px;
        height: 3px;
        border-radius: 999px;
        background: #2dd4bf;
    }

    .patient-profile-flash-wrap {
        display: grid;
        gap: 10px;
        margin-bottom: 16px;
        width: 100%;
    }

    .patient-profile-flash {
        border-radius: 12px;
        padding: 12px 14px;
        font-size: 14px;
        font-weight: 700;
        border: 1px solid transparent;
    }

    .patient-profile-flash.success {
        background: #ecfdf5;
        color: #065f46;
        border-color: #a7f3d0;
    }

    .patient-profile-flash.error {
        background: #fef2f2;
        color: #b91c1c;
        border-color: #fecaca;
    }

    .patient-profile-panel {
        display: none;
        width: 100%;
        min-width: 0;
    }

    .patient-profile-panel.active {
        display: block;
    }

    .patient-white-card {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
        background: #ffffff;
        color: #111827;
        border-radius: 14px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .patient-card-header {
        padding: 16px 18px;
        border-bottom: 1px solid #edf2f7;
        background: #ffffff;
    }

    .patient-card-title {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
        color: #1f2937;
    }

    .patient-card-body {
        padding: 8px 18px 18px;
        background: #ffffff;
        min-width: 0;
    }

    .patient-overview-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0;
        border-top: 1px solid #edf2f7;
        background: #ffffff;
        width: 100%;
        min-width: 0;
    }

    .patient-overview-item {
        padding: 14px 14px 12px 0;
        border-bottom: 1px solid #edf2f7;
        min-height: 72px;
        background: #ffffff;
        min-width: 0;
        box-sizing: border-box;
    }

    .patient-overview-grid .patient-overview-item:nth-child(3n + 2),
    .patient-overview-grid .patient-overview-item:nth-child(3n + 3) {
        padding-left: 18px;
    }

    .patient-overview-grid .patient-overview-item:nth-child(3n + 1),
    .patient-overview-grid .patient-overview-item:nth-child(3n + 2) {
        border-right: 1px solid #edf2f7;
    }

    .patient-field-label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        margin-bottom: 7px;
    }

    .patient-field-value {
        display: block;
        font-size: 15px;
        font-weight: 700;
        color: #1f2937;
        line-height: 1.4;
        word-break: break-word;
        overflow-wrap: anywhere;
    }

    .patient-field-value.light {
        font-weight: 600;
    }

    .patient-wide {
        grid-column: span 3;
        padding-right: 0 !important;
        border-right: none !important;
    }

    .patient-simple-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px 18px;
        width: 100%;
        min-width: 0;
    }

    .patient-simple-item {
        border: 1px solid #edf2f7;
        border-radius: 12px;
        padding: 14px;
        background: #ffffff;
        min-width: 0;
        box-sizing: border-box;
    }

    .patient-history-notes {
        margin-top: 14px;
        border: 1px solid #edf2f7;
        border-radius: 12px;
        padding: 14px;
        background: #ffffff;
        min-width: 0;
        box-sizing: border-box;
    }

    .patient-appointment-wrap {
        overflow-x: auto;
        width: 100%;
        min-width: 0;
    }

    .patient-appointment-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .patient-appointment-table th {
        text-align: left;
        padding: 12px 14px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
    }

    .patient-appointment-table td {
        padding: 14px;
        font-size: 14px;
        color: #1f2937;
        border-bottom: 1px solid #eef2f7;
        vertical-align: middle;
        background: #ffffff;
    }

    .patient-status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 28px;
        padding: 0 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        text-transform: capitalize;
        white-space: nowrap;
        background: #eef2ff;
        color: #4338ca;
    }

    .patient-status-badge.confirmed,
    .patient-status-badge.checked_in,
    .patient-status-badge.in_progress,
    .patient-status-badge.completed {
        background: #ecfdf5;
        color: #047857;
    }

    .patient-status-badge.no_show,
    .patient-status-badge.cancelled,
    .patient-status-badge.rejected {
        background: #fef2f2;
        color: #b91c1c;
    }

    .patient-status-badge.rescheduled,
    .patient-status-badge.pending {
        background: #fffbeb;
        color: #b45309;
    }

    .patient-empty-state {
        padding: 34px 20px;
        text-align: center;
        color: #6b7280;
        font-size: 14px;
    }

    .patient-chart-placeholder {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        min-height: 520px;
        padding: 20px;
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        box-sizing: border-box;
    }

    .patient-chart-box {
        width: 100%;
        min-height: 460px;
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
        font-size: 18px;
        font-weight: 700;
        text-align: center;
        padding: 30px;
        box-sizing: border-box;
    }

    @media (max-width: 1100px) {
        .patient-overview-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .patient-overview-grid .patient-overview-item {
            padding-left: 0 !important;
            padding-right: 0 !important;
            border-right: none !important;
        }

        .patient-overview-grid .patient-overview-item:nth-child(odd) {
            padding-right: 14px !important;
            border-right: 1px solid #edf2f7 !important;
        }

        .patient-overview-grid .patient-overview-item:nth-child(even) {
            padding-left: 14px !important;
        }

        .patient-wide {
            grid-column: span 2;
            border-right: none !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
    }

    @media (max-width: 700px) {
        .patient-profile-page {
            padding: 14px;
        }

        .patient-profile-title {
            font-size: 22px;
        }

        .patient-overview-grid,
        .patient-simple-grid {
            grid-template-columns: 1fr;
        }

        .patient-overview-grid .patient-overview-item,
        .patient-wide {
            grid-column: span 1;
            padding-left: 0 !important;
            padding-right: 0 !important;
            border-right: none !important;
        }

        .patient-card-header,
        .patient-card-body {
            padding-left: 14px;
            padding-right: 14px;
        }
    }
</style>

<div class="patient-profile-page">
    <div class="patient-profile-shell">
        <div class="patient-profile-header">
            <a href="/DentalClinic/public/staff/patients" class="patient-profile-back">← Back to Patients</a>
            <h1 class="patient-profile-title"><?= e($fullName !== '' ? $fullName : 'Unnamed Patient') ?></h1>
            <div class="patient-profile-subtitle">
                Patient<?= $patientSince !== '' ? ' since ' . e($patientSince) : '' ?>
            </div>
        </div>

        <div class="patient-profile-tabs" id="patientProfileTabs">
            <button type="button" class="patient-profile-tab active" data-tab="overview">Overview</button>
            <button type="button" class="patient-profile-tab" data-tab="dental-chart">Dental Chart</button>
            <button type="button" class="patient-profile-tab" data-tab="medical-history">Medical History</button>
            <button type="button" class="patient-profile-tab" data-tab="dental-history">Dental History</button>
            <button type="button" class="patient-profile-tab" data-tab="appointment-history">Appointment History</button>
        </div>

        <?php if ($flash_success || $flash_error): ?>
            <div class="patient-profile-flash-wrap">
                <?php if ($flash_success): ?>
                    <div class="patient-profile-flash success"><?= e($flash_success) ?></div>
                <?php endif; ?>
                <?php if ($flash_error): ?>
                    <div class="patient-profile-flash error"><?= e($flash_error) ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="patient-profile-panel active" data-panel="overview">
            <div class="patient-white-card">
                <div class="patient-card-header">
                    <h2 class="patient-card-title">Patient Information</h2>
                </div>
                <div class="patient-card-body">
                    <div class="patient-overview-grid">
                        <div class="patient-overview-item">
                            <span class="patient-field-label">Patient ID</span>
                            <span class="patient-field-value">#<?= (int) ($patient['patient_id'] ?? 0) ?></span>
                        </div>

                        <div class="patient-overview-item">
                            <span class="patient-field-label">Contact Number</span>
                            <span class="patient-field-value"><?= displayValue($patient['contact_number'] ?? '') ?></span>
                        </div>

                        <div class="patient-overview-item">
                            <span class="patient-field-label">Email</span>
                            <span class="patient-field-value light"><?= displayValue($patient['email'] ?? '') ?></span>
                        </div>

                        <div class="patient-overview-item">
                            <span class="patient-field-label">Full Name</span>
                            <span class="patient-field-value"><?= displayValue($fullName) ?></span>
                        </div>

                        <div class="patient-overview-item">
                            <span class="patient-field-label">Birth Date</span>
                            <span class="patient-field-value"><?= displayValue($patient['birth_date'] ?? '') ?></span>
                        </div>

                        <div class="patient-overview-item">
                            <span class="patient-field-label">Age</span>
                            <span class="patient-field-value"><?= e($patientAge) ?></span>
                        </div>

                        <div class="patient-overview-item">
                            <span class="patient-field-label">Civil Status</span>
                            <span class="patient-field-value"><?= displayValue($patient['civil_status'] ?? '') ?></span>
                        </div>

                        <div class="patient-overview-item">
                            <span class="patient-field-label">Sex</span>
                            <span class="patient-field-value"><?= displayValue($patient['sex'] ?? '') ?></span>
                        </div>

                        <div class="patient-overview-item">
                            <span class="patient-field-label">Occupation</span>
                            <span class="patient-field-value"><?= displayValue($patient['occupation'] ?? '') ?></span>
                        </div>

                        <div class="patient-overview-item">
                            <span class="patient-field-label">Emergency Contact</span>
                            <span class="patient-field-value">
                                <?= displayValue($patient['emergency_contact_name'] ?? '') ?>
                                <?php if (!empty($patient['emergency_contact_number'])): ?>
                                    <br><span class="patient-field-value light"><?= e((string) $patient['emergency_contact_number']) ?></span>
                                <?php endif; ?>
                            </span>
                        </div>

                        <div class="patient-overview-item patient-wide">
                            <span class="patient-field-label">Address</span>
                            <span class="patient-field-value light"><?= displayValue($patient['address'] ?? '') ?></span>
                        </div>

                        <div class="patient-overview-item patient-wide" style="border-bottom:none;">
                            <span class="patient-field-label">Notes</span>
                            <span class="patient-field-value light">
                                <?= trim((string) ($patient['notes'] ?? '')) !== '' ? nl2br(e((string) $patient['notes'])) : '—' ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="patient-profile-panel" data-panel="dental-chart">
            <div class="patient-chart-placeholder">
                <div class="patient-chart-box">
                    Dental Chart Area<br>
                    Place your odontogram / chart UI here
                </div>
            </div>
        </div>

        <div class="patient-profile-panel" data-panel="medical-history">
            <div class="patient-white-card">
                <div class="patient-card-header">
                    <h2 class="patient-card-title">Medical History</h2>
                </div>

                <div class="patient-card-body">
                    <div class="patient-simple-grid">
                        <div class="patient-simple-item">
                            <span class="patient-field-label">Physician Name</span>
                            <span class="patient-field-value"><?= displayValue($medicalHistory['physician_name'] ?? '') ?></span>
                        </div>

                        <div class="patient-simple-item">
                            <span class="patient-field-label">Physician Contact</span>
                            <span class="patient-field-value"><?= displayValue($medicalHistory['physician_contact'] ?? '') ?></span>
                        </div>

                        <div class="patient-simple-item">
                            <span class="patient-field-label">Allergies</span>
                            <span class="patient-field-value"><?= displayValue($medicalHistory['allergies'] ?? '') ?></span>
                        </div>

                        <div class="patient-simple-item">
                            <span class="patient-field-label">Medications</span>
                            <span class="patient-field-value"><?= displayValue($medicalHistory['medications'] ?? '') ?></span>
                        </div>

                        <div class="patient-simple-item">
                            <span class="patient-field-label">Blood Pressure</span>
                            <span class="patient-field-value"><?= displayValue($medicalHistory['blood_pressure'] ?? '') ?></span>
                        </div>

                        <div class="patient-simple-item">
                            <span class="patient-field-label">Diabetes</span>
                            <span class="patient-field-value"><?= displayValue($medicalHistory['diabetes'] ?? '') ?></span>
                        </div>

                        <div class="patient-simple-item">
                            <span class="patient-field-label">Pregnancy Status</span>
                            <span class="patient-field-value"><?= displayValue($medicalHistory['pregnancy_status'] ?? '') ?></span>
                        </div>

                        <div class="patient-simple-item">
                            <span class="patient-field-label">Bleeding Disorder</span>
                            <span class="patient-field-value"><?= displayValue($medicalHistory['bleeding_disorder'] ?? '') ?></span>
                        </div>
                    </div>

                    <div class="patient-history-notes">
                        <span class="patient-field-label">Notes</span>
                        <span class="patient-field-value light">
                            <?= trim((string) ($medicalHistory['notes'] ?? '')) !== '' ? nl2br(e((string) $medicalHistory['notes'])) : '—' ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="patient-profile-panel" data-panel="dental-history">
            <div class="patient-white-card">
                <div class="patient-card-header">
                    <h2 class="patient-card-title">Dental History</h2>
                </div>

                <div class="patient-card-body">
                    <div class="patient-simple-grid">
                        <div class="patient-simple-item">
                            <span class="patient-field-label">Previous Dentist</span>
                            <span class="patient-field-value"><?= displayValue($dentalHistory['previous_dentist'] ?? '') ?></span>
                        </div>

                        <div class="patient-simple-item">
                            <span class="patient-field-label">Last Dental Visit</span>
                            <span class="patient-field-value"><?= displayValue($dentalHistory['last_dental_visit'] ?? '') ?></span>
                        </div>

                        <div class="patient-simple-item">
                            <span class="patient-field-label">Gums Bleed</span>
                            <span class="patient-field-value"><?= displayValue($dentalHistory['gums_bleed'] ?? '') ?></span>
                        </div>

                        <div class="patient-simple-item">
                            <span class="patient-field-label">Bad Breath</span>
                            <span class="patient-field-value"><?= displayValue($dentalHistory['bad_breath'] ?? '') ?></span>
                        </div>

                        <div class="patient-simple-item">
                            <span class="patient-field-label">Loose Teeth</span>
                            <span class="patient-field-value"><?= displayValue($dentalHistory['loose_teeth'] ?? '') ?></span>
                        </div>

                        <div class="patient-simple-item">
                            <span class="patient-field-label">Sensitive Teeth</span>
                            <span class="patient-field-value"><?= displayValue($dentalHistory['sensitive_teeth'] ?? '') ?></span>
                        </div>

                        <div class="patient-simple-item">
                            <span class="patient-field-label">Clicking Jaw</span>
                            <span class="patient-field-value"><?= displayValue($dentalHistory['clicking_jaw'] ?? '') ?></span>
                        </div>
                    </div>

                    <div class="patient-history-notes">
                        <span class="patient-field-label">Notes</span>
                        <span class="patient-field-value light">
                            <?= trim((string) ($dentalHistory['notes'] ?? '')) !== '' ? nl2br(e((string) $dentalHistory['notes'])) : '—' ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="patient-profile-panel" data-panel="appointment-history">
            <div class="patient-white-card">
                <div class="patient-card-header">
                    <h2 class="patient-card-title">Appointment History</h2>
                </div>

                <div class="patient-card-body">
                    <?php if (!$appointments): ?>
                        <div class="patient-empty-state">No appointment history found.</div>
                    <?php else: ?>
                        <div class="patient-appointment-wrap">
                            <table class="patient-appointment-table">
                                <thead>
                                    <tr>
                                        <th>Appointment Code</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Service</th>
                                        <th>Dentist</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($appointments as $appointment): ?>
                                        <?php
                                            $status = (string) ($appointment['status'] ?? '');
                                            $dentistName = trim((string) (($appointment['dentist_first_name'] ?? '') . ' ' . ($appointment['dentist_last_name'] ?? '')));
                                        ?>
                                        <tr>
                                            <td><?= displayValue($appointment['appointment_code'] ?? '') ?></td>
                                            <td><?= displayValue($appointment['appointment_date'] ?? '') ?></td>
                                            <td>
                                                <?= displayValue(trim((string) (($appointment['start_time'] ?? '') . ' - ' . ($appointment['end_time'] ?? '')))) ?>
                                            </td>
                                            <td><?= displayValue($appointment['service_name'] ?? '') ?></td>
                                            <td><?= displayValue($dentistName) ?></td>
                                            <td>
                                                <span class="patient-status-badge <?= e($status) ?>">
                                                    <?= displayValue(str_replace('_', ' ', $status)) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const tabs = document.querySelectorAll('[data-tab]');
    const panels = document.querySelectorAll('[data-panel]');

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            const target = tab.getAttribute('data-tab');

            tabs.forEach(function (item) {
                item.classList.remove('active');
            });

            panels.forEach(function (panel) {
                panel.classList.remove('active');
            });

            tab.classList.add('active');

            const panel = document.querySelector('[data-panel="' + target + '"]');
            if (panel) {
                panel.classList.add('active');
            }
        });
    });
})();
</script>

<?php
$staffContent = ob_get_clean();
$pageTitle = 'Patient Details';
require __DIR__ . '/../layouts/app.php';