<?php

use App\Core\Csrf;

$dentist = $dentist ?? [];
$appointment = $appointment ?? [];
$examination = $examination ?? null;
$odontogramEntries = $odontogramEntries ?? [];
$treatment = $treatment ?? null;
$flash_success = $flash_success ?? null;
$flash_error = $flash_error ?? null;

ob_start();
?>
<div class="card">
    <h1 style="margin-top:0;">Clinical Record</h1>

    <?php if ($flash_success): ?>
        <p style="color:green;"><?= htmlspecialchars($flash_success, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($flash_error): ?>
        <p style="color:#b91c1c;"><?= htmlspecialchars($flash_error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <h2>Appointment Information</h2>
    <p><strong>Appointment Code:</strong> <?= htmlspecialchars((string) ($appointment['appointment_code'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Patient:</strong> <?= htmlspecialchars(trim(($appointment['patient_first_name'] ?? '') . ' ' . ($appointment['patient_middle_name'] ?? '') . ' ' . ($appointment['patient_last_name'] ?? '')), ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Service:</strong> <?= htmlspecialchars((string) ($appointment['service_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Date:</strong> <?= htmlspecialchars((string) ($appointment['appointment_date'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Status:</strong> <?= htmlspecialchars((string) ($appointment['status'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>

    <hr>

    <h2>Examination</h2>
    <form method="POST" action="/dentist/clinical-record/save-examination">
        <?= Csrf::inputField(); ?>
        <input type="hidden" name="appointment_id" value="<?= (int) $appointment['appointment_id'] ?>">

        <div class="form-group">
            <label>Examination Date</label>
            <input type="date" name="examination_date" value="<?= htmlspecialchars((string) ($examination['examination_date'] ?? date('Y-m-d')), ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label>Chief Complaint</label>
            <textarea name="chief_complaint" rows="2"><?= htmlspecialchars((string) ($examination['chief_complaint'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="form-group">
            <label>Intraoral Exam Notes</label>
            <textarea name="intraoral_exam_notes" rows="3"><?= htmlspecialchars((string) ($examination['intraoral_exam_notes'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="form-group">
            <label>Clinical Findings</label>
            <textarea name="clinical_findings" rows="3"><?= htmlspecialchars((string) ($examination['clinical_findings'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="form-group">
            <label>Diagnosis</label>
            <textarea name="diagnosis" rows="3"><?= htmlspecialchars((string) ($examination['diagnosis'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="form-group">
            <label>Treatment Plan</label>
            <textarea name="treatment_plan" rows="3"><?= htmlspecialchars((string) ($examination['treatment_plan'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="form-group">
            <label>Recommendations</label>
            <textarea name="recommendations" rows="3"><?= htmlspecialchars((string) ($examination['recommendations'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="form-group">
            <label>Notes</label>
            <textarea name="notes" rows="3"><?= htmlspecialchars((string) ($examination['notes'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <button type="submit">Save Examination</button>
    </form>

    <hr>

    <h2>Odontogram Entries</h2>
    <form method="POST" action="/dentist/clinical-record/save-odontogram">
        <?= Csrf::inputField(); ?>
        <input type="hidden" name="appointment_id" value="<?= (int) $appointment['appointment_id'] ?>">

        <?php for ($i = 0; $i < 8; $i++): ?>
            <?php $entry = $odontogramEntries[$i] ?? []; ?>
            <div style="border:1px solid #e5e7eb; border-radius:12px; padding:12px; margin-bottom:10px;">
                <div class="form-group">
                    <label>Tooth Number</label>
                    <input type="text" name="odontogram[<?= $i ?>][tooth_number]" value="<?= htmlspecialchars((string) ($entry['tooth_number'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="form-group">
                    <label>Condition Code</label>
                    <input type="text" name="odontogram[<?= $i ?>][condition_code]" value="<?= htmlspecialchars((string) ($entry['condition_code'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="form-group">
                    <label>Surface</label>
                    <input type="text" name="odontogram[<?= $i ?>][surface]" value="<?= htmlspecialchars((string) ($entry['surface'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="form-group">
                    <label>Remarks</label>
                    <input type="text" name="odontogram[<?= $i ?>][remarks]" value="<?= htmlspecialchars((string) ($entry['remarks'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>
        <?php endfor; ?>

        <button type="submit">Save Odontogram</button>
    </form>

    <hr>

    <h2>Treatment Record</h2>
    <form method="POST" action="/dentist/clinical-record/save-treatment">
        <?= Csrf::inputField(); ?>
        <input type="hidden" name="appointment_id" value="<?= (int) $appointment['appointment_id'] ?>">

        <div class="form-group">
            <label>Treatment Date</label>
            <input type="date" name="treatment_date" value="<?= htmlspecialchars((string) ($treatment['treatment_date'] ?? date('Y-m-d')), ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label>Procedure Name</label>
            <input type="text" name="procedure_name" value="<?= htmlspecialchars((string) ($treatment['procedure_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label>Treated Tooth</label>
            <input type="text" name="treated_tooth" value="<?= htmlspecialchars((string) ($treatment['treated_tooth'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="3"><?= htmlspecialchars((string) ($treatment['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="form-group">
            <label>Prescription</label>
            <textarea name="prescription" rows="3"><?= htmlspecialchars((string) ($treatment['prescription'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="form-group">
            <label>Recommendation</label>
            <textarea name="recommendation" rows="3"><?= htmlspecialchars((string) ($treatment['recommendation'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="form-group">
            <label>Estimated Price</label>
            <input type="number" step="0.01" name="estimated_price" value="<?= htmlspecialchars((string) ($treatment['estimated_price'] ?? '0'), ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label>Actual Charge</label>
            <input type="number" step="0.01" name="actual_charge" value="<?= htmlspecialchars((string) ($treatment['actual_charge'] ?? '0'), ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label>Amount Paid</label>
            <input type="number" step="0.01" name="amount_paid" value="<?= htmlspecialchars((string) ($treatment['amount_paid'] ?? '0'), ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label>Treatment Status</label>
            <select name="treatment_status">
                <?php
                $treatmentStatus = (string) ($treatment['treatment_status'] ?? 'completed');
                foreach (['planned', 'in_progress', 'completed'] as $statusOption):
                ?>
                    <option value="<?= htmlspecialchars($statusOption, ENT_QUOTES, 'UTF-8') ?>" <?= $treatmentStatus === $statusOption ? 'selected' : '' ?>>
                        <?= htmlspecialchars($statusOption, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Remarks</label>
            <textarea name="remarks" rows="3"><?= htmlspecialchars((string) ($treatment['remarks'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <button type="submit">Save Treatment</button>
    </form>

    <p style="margin-top:20px;">
        <a href="/dentist/dashboard">Back to dentist dashboard</a>
    </p>
</div>
<?php
$content = ob_get_clean();
$title = 'Clinical Record';
require __DIR__ . '/../../layouts/main.php';