<?php
$patients = $patients ?? [];
$keyword = $keyword ?? '';
$flash_success = $flash_success ?? null;
$flash_error = $flash_error ?? null;

ob_start();
?>

<style>
    .patients-page {
        display: grid;
        gap: 16px;
    }

    .patients-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
    }

    .patients-header {
        padding: 20px 22px 16px;
        border-bottom: 1px solid #eef2f7;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 14px;
        flex-wrap: wrap;
    }

    .patients-title {
        margin: 0;
        font-size: 26px;
        font-weight: 800;
        color: #111827;
    }

    .patients-subtitle {
        margin: 6px 0 0;
        color: #6b7280;
        font-size: 14px;
        line-height: 1.6;
    }

    .patients-tools {
        padding: 16px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        border-bottom: 1px solid #eef2f7;
        background: #fafafa;
    }

    .patients-search-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .patients-input {
        min-width: 260px;
        height: 42px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 0 14px;
        font-size: 14px;
        color: #111827;
        background: #ffffff;
        outline: none;
        box-sizing: border-box;
    }

    .patients-input:focus {
        border-color: #0f766e;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.10);
    }

    .patients-btn,
    .patients-btn-outline,
    .patients-action-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 42px;
        padding: 0 16px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s ease;
        border: 1px solid transparent;
        box-sizing: border-box;
    }

    .patients-btn {
        background: #0f766e;
        color: #ffffff;
        border-color: #0f766e;
    }

    .patients-btn:hover {
        background: #0b5f59;
        border-color: #0b5f59;
    }

    .patients-btn-outline {
        background: #ffffff;
        color: #374151;
        border-color: #d1d5db;
    }

    .patients-btn-outline:hover {
        background: #f9fafb;
    }

    .patients-flash-wrap {
        padding: 16px 22px 0;
        display: grid;
        gap: 10px;
    }

    .patients-flash {
        border-radius: 12px;
        padding: 12px 14px;
        font-size: 14px;
        font-weight: 700;
        border: 1px solid transparent;
    }

    .patients-flash.success {
        background: #ecfdf5;
        border-color: #a7f3d0;
        color: #065f46;
    }

    .patients-flash.error {
        background: #fef2f2;
        border-color: #fecaca;
        color: #b91c1c;
    }

    .patients-table-wrap {
        padding: 16px 22px 22px;
        overflow-x: auto;
    }

    .patients-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 920px;
    }

    .patients-table thead th {
        text-align: left;
        font-size: 12px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 12px 14px;
        border-bottom: 1px solid #e5e7eb;
        background: #f8fafc;
        white-space: nowrap;
    }

    .patients-table tbody td {
        padding: 14px;
        border-bottom: 1px solid #eef2f7;
        font-size: 14px;
        color: #111827;
        vertical-align: middle;
    }

    .patients-table tbody tr:hover {
        background: #fafafa;
    }

    .patients-id {
        font-weight: 800;
        color: #0f766e;
    }

    .patients-name {
        font-weight: 700;
        color: #111827;
    }

    .patients-muted {
        color: #6b7280;
    }

    .patients-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 28px;
        padding: 0 10px;
        border-radius: 999px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 12px;
        font-weight: 800;
    }

    .patients-action-link {
        min-height: 36px;
        padding: 0 14px;
        background: #ffffff;
        color: #374151;
        border-color: #d1d5db;
        font-size: 13px;
    }

    .patients-action-link:hover {
        background: #f9fafb;
    }

    .patients-empty {
        text-align: center;
        padding: 36px 20px;
        color: #6b7280;
        font-size: 14px;
    }

    .patients-empty-title {
        font-size: 16px;
        font-weight: 800;
        color: #111827;
        margin-bottom: 6px;
    }

    @media (max-width: 700px) {
        .patients-header,
        .patients-tools,
        .patients-flash-wrap,
        .patients-table-wrap {
            padding-left: 16px;
            padding-right: 16px;
        }

        .patients-input {
            min-width: 100%;
            width: 100%;
        }

        .patients-search-form {
            width: 100%;
        }
    }
</style>

<div class="patients-page">
    <section class="patients-card">
        <div class="patients-header">
            <div>
                <h1 class="patients-title">Patient Records</h1>
                <p class="patients-subtitle">
                    Manage patient information, review appointment history, and open individual patient records.
                </p>
            </div>
        </div>

        <?php if ($flash_success || $flash_error): ?>
            <div class="patients-flash-wrap">
                <?php if ($flash_success): ?>
                    <div class="patients-flash success">
                        <?= htmlspecialchars($flash_success, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <?php if ($flash_error): ?>
                    <div class="patients-flash error">
                        <?= htmlspecialchars($flash_error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="patients-tools">
            <form method="get" action="/DentalClinic/public/staff/patients" class="patients-search-form">
                <input
                    type="text"
                    name="keyword"
                    value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Search patient name, contact, or email"
                    class="patients-input"
                >
                <button type="submit" class="patients-btn">Search</button>
            </form>

            <a href="/DentalClinic/public/staff/patients/create" class="patients-btn-outline">
                Add Patient
            </a>
        </div>

        <div class="patients-table-wrap">
            <?php if (!$patients): ?>
                <div class="patients-empty">
                    <div class="patients-empty-title">No patient records found</div>
                    <div>Try a different search keyword or add a new patient record.</div>
                </div>
            <?php else: ?>
                <table class="patients-table">
                    <thead>
                        <tr>
                            <th>Patient ID</th>
                            <th>Full Name</th>
                            <th>Contact Number</th>
                            <th>Email</th>
                            <th>Appointments</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($patients as $patient): ?>
                            <?php
                                $fullName = trim(
                                    ($patient['first_name'] ?? '') . ' ' .
                                    ($patient['middle_name'] ?? '') . ' ' .
                                    ($patient['last_name'] ?? '')
                                );
                            ?>
                            <tr>
                                <td class="patients-id">
                                    #<?= (int) $patient['patient_id'] ?>
                                </td>
                                <td class="patients-name">
                                    <?= htmlspecialchars($fullName !== '' ? $fullName : 'Unnamed Patient', ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars((string) ($patient['contact_number'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td class="patients-muted">
                                    <?= htmlspecialchars((string) ($patient['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td>
                                    <span class="patients-badge">
                                        <?= (int) ($patient['appointment_count'] ?? 0) ?>
                                    </span>
                                </td>
                                <td class="patients-muted">
                                    <?= htmlspecialchars((string) ($patient['created_at'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td>
                                    <a
                                        href="/DentalClinic/public/staff/patients/show?id=<?= (int) $patient['patient_id'] ?>"
                                        class="patients-action-link"
                                    >
                                        View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php
$staffContent = ob_get_clean();
$pageTitle = 'Patient Records';
require __DIR__ . '/../layouts/app.php';