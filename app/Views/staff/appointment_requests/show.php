<?php

use App\Core\Csrf;

$requestItem = $requestItem ?? ($request ?? []);
$dentists = $dentists ?? [];
$answers = $answers ?? [];
$flash_success = $flash_success ?? null;
$flash_error = $flash_error ?? null;

$requestName = trim((string) (
    ($requestItem['guest_first_name'] ?? $requestItem['first_name'] ?? '') . ' ' .
    ($requestItem['guest_middle_name'] ?? $requestItem['middle_name'] ?? '') . ' ' .
    ($requestItem['guest_last_name'] ?? $requestItem['last_name'] ?? '')
));

if ($requestName === '') {
    $requestName = trim((string) (
        ($requestItem['patient_first_name'] ?? $requestItem['first_name'] ?? '') . ' ' .
        ($requestItem['patient_middle_name'] ?? $requestItem['middle_name'] ?? '') . ' ' .
        ($requestItem['patient_last_name'] ?? $requestItem['last_name'] ?? '')
    ));
}

$requestStatus = (string) ($requestItem['request_status'] ?? 'pending');
$isNew = empty($requestItem['patient_id']) || !empty($requestItem['is_guest']);

$preferredDate = (string) ($requestItem['preferred_date'] ?? '');
$preferredStartTime = (string) ($requestItem['preferred_start_time'] ?? '');

$serviceName = (string) (
    $requestItem['service_name']
    ?? $requestItem['name']
    ?? $requestItem['service']
    ?? ''
);

$contactNumber = (string) (
    $requestItem['guest_contact_number']
    ?? $requestItem['contact_number']
    ?? $requestItem['patient_contact_number']
    ?? ''
);

$requestNotes = (string) (
    $requestItem['notes']
    ?? $requestItem['request_notes']
    ?? ''
);

$requestSex = (string) (
    $requestItem['sex']
    ?? $requestItem['patient_sex']
    ?? ''
);

$requestBirthDate = (string) (
    $requestItem['birth_date']
    ?? $requestItem['patient_birth_date']
    ?? ''
);

$requestCivilStatus = (string) (
    $requestItem['civil_status']
    ?? $requestItem['patient_civil_status']
    ?? ''
);

$requestOccupation = (string) (
    $requestItem['occupation']
    ?? $requestItem['patient_occupation']
    ?? ''
);

$requestAge = 'N/A';
if ($requestBirthDate !== '') {
    $birthTimestamp = strtotime($requestBirthDate);
    if ($birthTimestamp !== false) {
        $today = new DateTime();
        $birth = new DateTime($requestBirthDate);
        $requestAge = (string) $today->diff($birth)->y;
    }
}

ob_start();
?>
<style>
    .request-show-page {
        display: grid;
        gap: 16px;
    }

    .request-show-header,
    .request-box,
    .action-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
    }

    .request-show-header {
        padding: 20px;
    }

    .request-show-title {
        margin: 0 0 6px;
        font-size: 26px;
        font-weight: 800;
        color: #111827;
    }

    .request-show-subtitle {
        margin: 0;
        font-size: 14px;
        color: #6b7280;
        line-height: 1.7;
    }

    .flash-box {
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 14px;
        font-weight: 600;
        border: 1px solid transparent;
    }

    .flash-box.success {
        background: #ecfdf5;
        border-color: #a7f3d0;
        color: #065f46;
    }

    .flash-box.error {
        background: #fef2f2;
        border-color: #fecaca;
        color: #b91c1c;
    }

    .request-box-head {
        padding: 16px 18px;
        border-bottom: 1px solid #eef2f7;
        display: flex;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .request-box-title {
        margin: 0;
        font-size: 18px;
        font-weight: 800;
        color: #111827;
    }

    .request-box-copy {
        margin: 4px 0 0;
        font-size: 13px;
        color: #6b7280;
    }

    .request-box-body {
        padding: 18px;
    }

    .request-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .request-item {
        border: 1px solid #eef2f7;
        border-radius: 12px;
        padding: 12px;
        background: #fafafa;
    }

    .request-item-label {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .05em;
        margin-bottom: 6px;
    }

    .request-item-value {
        font-size: 14px;
        font-weight: 700;
        color: #111827;
        line-height: 1.6;
    }

    .status-pill,
    .badge-new {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 28px;
        padding: 0 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pill.pending,
    .status-pill.under_review,
    .status-pill.rescheduled {
        background: #fef3c7;
        color: #92400e;
    }

    .status-pill.confirmed {
        background: #d1fae5;
        color: #065f46;
    }

    .status-pill.rejected,
    .status-pill.cancelled,
    .status-pill.cancelled_by_patient {
        background: #fee2e2;
        color: #b91c1c;
    }

    .badge-new {
        background: #dcfce7;
        color: #166534;
    }

    .schedule-summary {
        border: 1px solid #bfdbfe;
        background: #eff6ff;
        border-radius: 12px;
        padding: 14px;
        margin-bottom: 14px;
    }

    .schedule-summary-title {
        margin: 0 0 6px;
        font-size: 13px;
        font-weight: 800;
        color: #1d4ed8;
        text-transform: uppercase;
        letter-spacing: .05em;
    }

    .schedule-summary-value {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
        color: #111827;
    }

    .action-grid {
        display: grid;
        grid-template-columns: 1.4fr 1fr 1fr;
        gap: 16px;
    }

    .action-card {
        padding: 16px;
    }

    .action-title {
        margin: 0 0 6px;
        font-size: 16px;
        font-weight: 800;
        color: #111827;
    }

    .action-copy {
        margin: 0 0 14px;
        font-size: 13px;
        color: #6b7280;
        line-height: 1.7;
    }

    .form-group {
        display: grid;
        gap: 6px;
        margin-bottom: 12px;
    }

    .form-group label {
        font-size: 13px;
        font-weight: 700;
        color: #374151;
    }

    .form-group select,
    .form-group textarea,
    .form-group input {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        padding: 10px 12px;
        background: #fff;
        outline: none;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 90px;
    }

    .form-group select:focus,
    .form-group textarea:focus,
    .form-group input:focus {
        border-color: #0f766e;
        box-shadow: 0 0 0 3px rgba(15,118,110,0.10);
    }

    .btn-primary,
    .btn-danger,
    .btn-secondary,
    .back-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        padding: 0 14px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        border: none;
        cursor: pointer;
    }

    .btn-primary {
        background: #0f9d8a;
        color: #fff;
    }

    .btn-danger {
        background: #dc2626;
        color: #fff;
    }

    .btn-secondary {
        background: #111827;
        color: #fff;
    }

    .btn-primary[disabled] {
        opacity: .6;
        cursor: not-allowed;
    }

    .back-link {
        background: #fff;
        color: #374151;
        border: 1px solid #d1d5db;
    }

    .footer-actions {
        display: flex;
        justify-content: flex-start;
        margin-top: 4px;
    }

    .empty-note {
        font-size: 13px;
        color: #b91c1c;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .answers-list {
        margin: 0;
        padding-left: 18px;
        display: grid;
        gap: 8px;
        color: #374151;
        font-size: 14px;
        line-height: 1.7;
    }

    @media (max-width: 980px) {
        .action-grid,
        .request-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="request-show-page">


 <div class="footer-actions">
        <a href="/DentalClinic/public/staff/appointment-requests">Back to List</a>
    </div>
    <?php if ($flash_success): ?>
        <div class="flash-box success"><?= htmlspecialchars($flash_success, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($flash_error): ?>
        <div class="flash-box error"><?= htmlspecialchars($flash_error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <section class="request-box">
        <div class="request-box-head">
            <div>
                <h2 class="request-box-title">
    <?= htmlspecialchars($requestName !== '' ? $requestName : 'Unnamed Request', ENT_QUOTES, 'UTF-8') ?>
</h2>
                <p class="request-box-copy"><?= htmlspecialchars((string) ($requestItem['request_code'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
            </div>

            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <span class="status-pill <?= htmlspecialchars($requestStatus, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars(str_replace('_', ' ', $requestStatus), ENT_QUOTES, 'UTF-8') ?>
                </span>
                <?php if ($isNew): ?>
                    <span class="badge-new">Guest</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="request-box-body">
            <div class="request-grid">
               <div class="request-item">
    <div class="request-item-label">Service</div>
    <div class="request-item-value">
        <?= htmlspecialchars($serviceName !== '' ? $serviceName : 'N/A', ENT_QUOTES, 'UTF-8') ?>
    </div>
</div>

<div class="request-item">
    <div class="request-item-label">Contact Number</div>
    <div class="request-item-value">
        <?= htmlspecialchars($contactNumber !== '' ? $contactNumber : 'N/A', ENT_QUOTES, 'UTF-8') ?>
    </div>
</div>

<div class="request-item">
    <div class="request-item-label">Sex</div>
    <div class="request-item-value">
        <?= htmlspecialchars($requestSex !== '' ? $requestSex : 'N/A', ENT_QUOTES, 'UTF-8') ?>
    </div>
</div>

<div class="request-item">
    <div class="request-item-label">Birthdate</div>
    <div class="request-item-value">
        <?= htmlspecialchars($requestBirthDate !== '' ? $requestBirthDate : 'N/A', ENT_QUOTES, 'UTF-8') ?>
    </div>
</div>

<div class="request-item">
    <div class="request-item-label">Age</div>
    <div class="request-item-value">
        <?= htmlspecialchars($requestAge, ENT_QUOTES, 'UTF-8') ?>
    </div>
</div>

<div class="request-item">
    <div class="request-item-label">Civil Status</div>
    <div class="request-item-value">
        <?= htmlspecialchars($requestCivilStatus !== '' ? $requestCivilStatus : 'N/A', ENT_QUOTES, 'UTF-8') ?>
    </div>
</div>

<div class="request-item">
    <div class="request-item-label">Occupation</div>
    <div class="request-item-value">
        <?= htmlspecialchars($requestOccupation !== '' ? $requestOccupation : 'N/A', ENT_QUOTES, 'UTF-8') ?>
    </div>
</div>



                <div class="request-item">
    <div class="request-item-label">Preferred Date</div>
    <div class="request-item-value">
        <?= htmlspecialchars($preferredDate !== '' ? $preferredDate : 'N/A', ENT_QUOTES, 'UTF-8') ?>
    </div>
</div>

<div class="request-item">
    <div class="request-item-label">Preferred Time</div>
    <div class="request-item-value">
        <?= htmlspecialchars($preferredStartTime !== '' ? $preferredStartTime : 'N/A', ENT_QUOTES, 'UTF-8') ?>
    </div>
</div>

<div class="request-item" style="grid-column: 1 / -1;">
    <div class="request-item-label">Notes</div>
    <div class="request-item-value">
        <?= nl2br(htmlspecialchars($requestNotes !== '' ? $requestNotes : 'No notes provided.', ENT_QUOTES, 'UTF-8')) ?>
    </div>
</div>
            </div>
        </div>
    </section>

    <?php if (!empty($answers)): ?>
        <section class="request-box">
            <div class="request-box-head">
                <div>
                    <h2 class="request-box-title">Additional Answers</h2>
                    <p class="request-box-copy">Service-specific answers submitted with the request.</p>
                </div>
            </div>

            <div class="request-box-body">
                <ul class="answers-list">
                    <?php foreach ($answers as $answer): ?>
                        <li>
                            <strong><?= htmlspecialchars((string) ($answer['option_name'] ?? 'Question'), ENT_QUOTES, 'UTF-8') ?>:</strong>
                            <?= htmlspecialchars((string) (($answer['value_label'] ?? '') ?: ($answer['answer_text'] ?? '')), ENT_QUOTES, 'UTF-8') ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>
    <?php endif; ?>

    <section class="action-grid">
        <div class="action-card">
            <h3 class="action-title">Confirm Request</h3>

            <div class="schedule-summary">
                <p class="schedule-summary-title">Schedule to Confirm</p>
                <p class="schedule-summary-value">
                    <?= htmlspecialchars($preferredDate, ENT_QUOTES, 'UTF-8') ?>
                    <?php if ($preferredStartTime !== ''): ?>
                        at <?= htmlspecialchars($preferredStartTime, ENT_QUOTES, 'UTF-8') ?>
                    <?php endif; ?>
                </p>
            </div>

            <form method="POST" action="/DentalClinic/public/staff/appointment-requests/confirm">
                <?= Csrf::inputField(); ?>
                <input type="hidden" name="request_id" value="<?= (int) ($requestItem['request_id'] ?? 0) ?>">

                <div class="form-group">
                    <label>Available Dentist</label>
                    <select name="dentist_id" required>
                        <option value="">Select available dentist</option>
                        <?php foreach ($dentists as $dentist): ?>
                            <option value="<?= (int) $dentist['dentist_id'] ?>">
                                <?= htmlspecialchars((string) ($dentist['label'] ?? trim(($dentist['first_name'] ?? '') . ' ' . ($dentist['last_name'] ?? ''))), ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <?php if (empty($dentists)): ?>
                    <div class="empty-note">No available dentists found for this requested schedule.</div>
                <?php endif; ?>

                <div class="form-group">
                    <label>Staff Notes</label>
                    <textarea name="staff_notes" placeholder="Optional internal note"></textarea>
                </div>

                <button type="submit" class="btn-primary" <?= empty($dentists) ? 'disabled' : '' ?>>
                    Confirm Request
                </button>
            </form>
        </div>

        <!-- RESCHEDULE -->
<div class="action-card">
    <h3 class="action-title">Reschedule</h3>
    <p class="action-copy">Use this only if the requested schedule cannot be confirmed.</p>

    <button type="button" class="btn-secondary" onclick="toggleAction('rescheduleBox')">
        Reschedule Request
    </button>

    <div id="rescheduleBox" style="display:none; margin-top:12px;">
        <form method="POST" action="/DentalClinic/public/staff/appointment-requests/reschedule">
            <?= Csrf::inputField(); ?>
            <input type="hidden" name="request_id" value="<?= (int) ($requestItem['request_id'] ?? 0) ?>">


            <div class="form-group">
    <label>Assign Dentist</label>
    <select name="dentist_id">
        <option value="">Keep current / use preferred dentist if available</option>
        <?php foreach ($dentists as $dentist): ?>
            <option value="<?= (int) $dentist['dentist_id'] ?>">
                <?= htmlspecialchars((string) ($dentist['label'] ?? trim(($dentist['first_name'] ?? '') . ' ' . ($dentist['last_name'] ?? ''))), ENT_QUOTES, 'UTF-8') ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>
            <div class="form-group">
                <label>New Preferred Date</label>
                <input type="date" name="preferred_date" required>
            </div>

            <div class="form-group">
                <label>New Preferred Start Time</label>
                <input type="time" name="preferred_start_time" required>
            </div>

            <div class="form-group">
                <label>Remarks</label>
                <textarea name="staff_notes" placeholder="Reason for reschedule"></textarea>
            </div>

            <button type="submit" class="btn-secondary">Submit Reschedule</button>
        </form>
    </div>
</div>

<!-- REJECT -->
<div class="action-card">
    <h3 class="action-title">Reject</h3>
    <p class="action-copy">Reject this request with a reason.</p>

    <button type="button" class="btn-danger" onclick="toggleAction('rejectBox')">
        Reject Request
    </button>

    <div id="rejectBox" style="display:none; margin-top:12px;">
        <form method="POST" action="/DentalClinic/public/staff/appointment-requests/reject">
            <?= Csrf::inputField(); ?>
            <input type="hidden" name="request_id" value="<?= (int) ($requestItem['request_id'] ?? 0) ?>">

            <div class="form-group">
                <label>Reason</label>
                <textarea name="staff_notes" placeholder="Reason for rejection"></textarea>
            </div>

            <button type="submit" class="btn-danger">Confirm Reject</button>
        </form>
    </div>
</div>
    </section>

   
</div>
<script>
function toggleAction(id) {
    const boxes = ['rescheduleBox', 'rejectBox'];

    boxes.forEach(boxId => {
        const el = document.getElementById(boxId);
        if (!el) return;

        if (boxId === id) {
            el.style.display = (el.style.display === 'block') ? 'none' : 'block';
        } else {
            el.style.display = 'none';
        }
    });
}
</script>
<?php
$staffContent = ob_get_clean();
$pageTitle = 'Appointment Request Details';
require __DIR__ . '/../layouts/app.php';