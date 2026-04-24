<?php

use App\Core\Csrf;

$snapshot = $snapshot ?? [];
$treatment = $snapshot['treatment'] ?? [];
$payments = $snapshot['payments'] ?? [];
$receipts = $snapshot['receipts'] ?? [];
$totalPaid = $snapshot['total_paid'] ?? 0;
$balance = $snapshot['balance'] ?? 0;
$paymentStatus = $snapshot['payment_status'] ?? 'unpaid';
$flash_success = $flash_success ?? null;
$flash_error = $flash_error ?? null;

ob_start();
?>
<div class="card">
    <h1 style="margin-top:0;">Billing</h1>

    <?php if ($flash_success): ?>
        <p style="color:green;"><?= htmlspecialchars($flash_success, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($flash_error): ?>
        <p style="color:#b91c1c;"><?= htmlspecialchars($flash_error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <h2>Treatment Information</h2>
    <p><strong>Treatment ID:</strong> <?= (int) ($treatment['treatment_id'] ?? 0) ?></p>
    <p><strong>Appointment Code:</strong> <?= htmlspecialchars((string) ($treatment['appointment_code'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Patient:</strong> <?= htmlspecialchars(trim(($treatment['patient_first_name'] ?? '') . ' ' . ($treatment['patient_middle_name'] ?? '') . ' ' . ($treatment['patient_last_name'] ?? '')), ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Dentist:</strong> Dr. <?= htmlspecialchars(trim(($treatment['dentist_first_name'] ?? '') . ' ' . ($treatment['dentist_last_name'] ?? '')), ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Procedure:</strong> <?= htmlspecialchars((string) ($treatment['procedure_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Actual Charge:</strong> <?= number_format((float) ($treatment['actual_charge'] ?? 0), 2) ?></p>
    <p><strong>Total Paid:</strong> <?= number_format((float) $totalPaid, 2) ?></p>
    <p><strong>Balance:</strong> <?= number_format((float) $balance, 2) ?></p>
    <p><strong>Payment Status:</strong> <?= htmlspecialchars((string) $paymentStatus, ENT_QUOTES, 'UTF-8') ?></p>

    <hr>

    <h2>Record Payment</h2>
    <form method="POST" action="/staff/billing/record-payment">
        <?= Csrf::inputField(); ?>
        <input type="hidden" name="treatment_id" value="<?= (int) ($treatment['treatment_id'] ?? 0) ?>">

        <div class="form-group">
            <label>Amount Paid</label>
            <input type="number" step="0.01" name="amount_paid" required>
        </div>

        <div class="form-group">
            <label>Payment Method</label>
            <select name="payment_method" required>
                <option value="">Select payment method</option>
                <option value="cash">Cash</option>
                <option value="gcash">GCash</option>
                <option value="bank_transfer">Bank Transfer</option>
                <option value="card">Card</option>
            </select>
        </div>

        <div class="form-group">
            <label>Reference Number</label>
            <input type="text" name="reference_number">
        </div>

        <div class="form-group">
            <label>Payment Date</label>
            <input type="date" name="payment_date" value="<?= htmlspecialchars(date('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="form-group">
            <label>Remarks</label>
            <textarea name="remarks" rows="3"></textarea>
        </div>

        <div class="form-group">
            <label>Issue Receipt</label>
            <select name="issue_receipt">
                <option value="1">Yes</option>
                <option value="0">No</option>
            </select>
        </div>

        <button type="submit">Record Payment</button>
    </form>


    <hr>

<h2>Create Follow-up</h2>
<form method="POST" action="/staff/followups/create-from-treatment">
    <?= Csrf::inputField(); ?>
    <input type="hidden" name="treatment_id" value="<?= (int) ($treatment['treatment_id'] ?? 0) ?>">

    <div class="form-group">
        <label>Recommended Date</label>
        <input type="date" name="recommended_date" required>
    </div>

    <div class="form-group">
        <label>Reason</label>
        <input type="text" name="reason" required>
    </div>

    <div class="form-group">
        <label>Remarks</label>
        <textarea name="remarks" rows="3"></textarea>
    </div>

    <button type="submit">Create Follow-up</button>
</form>



    <hr>

    <h2>Payment History</h2>
    <?php if (empty($payments)): ?>
        <p>No payments recorded yet.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($payments as $payment): ?>
                <li>
                    <?= htmlspecialchars((string) ($payment['payment_date'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                    |
                    <?= number_format((float) ($payment['amount_paid'] ?? 0), 2) ?>
                    |
                    <?= htmlspecialchars((string) ($payment['payment_method'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                    <?php if (!empty($payment['reference_number'])): ?>
                        | Ref: <?= htmlspecialchars((string) $payment['reference_number'], ENT_QUOTES, 'UTF-8') ?>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <hr>

    <h2>Receipts</h2>
    <?php if (empty($receipts)): ?>
        <p>No receipts issued yet.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($receipts as $receipt): ?>
                <li>
                    <?= htmlspecialchars((string) ($receipt['receipt_number'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                    |
                    <?= htmlspecialchars((string) ($receipt['issued_at'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <p style="margin-top:20px;">
        <a href="/staff/appointments">Back to appointments</a>
    </p>
</div>
<?php
$content = ob_get_clean();
$title = 'Billing';
require __DIR__ . '/../../layouts/main.php';