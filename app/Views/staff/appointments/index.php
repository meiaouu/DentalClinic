<?php
use App\Core\Csrf;

$appointments = $appointments ?? [];
$date = $date ?? date('Y-m-d');
$status = $status ?? '';
$page = $page ?? 1;
$perPage = $perPage ?? 20;
$total = $total ?? 0;
$flash_success = $flash_success ?? null;
$flash_error = $flash_error ?? null;

$waitingQueue = $waitingQueue ?? [];
$inProgress = $inProgress ?? [];
$completed = $completed ?? [];
$nextPatient = $nextPatient ?? null;

$totalPages = max(1, (int) ceil($total / $perPage));
$baseUrl = '/DentalClinic/public';

$statuses = [
    '' => 'All',
    'rescheduled' => 'Rescheduled',
    'completed' => 'Completed',
    'no_show' => 'No Show',
    'cancelled' => 'Cancelled',
];

$statusCounts = array_merge([
    '' => 0,
    'rescheduled' => 0,
    'completed' => 0,
    'no_show' => 0,
    'cancelled' => 0,
], isset($statusCounts) && is_array($statusCounts) ? $statusCounts : []);

$currentUrl = $baseUrl . '/staff/appointments?date=' . urlencode($date) . ($status !== '' ? '&status=' . urlencode($status) : '') . '&page=' . $page;
$hasFlash = !empty($flash_success) || !empty($flash_error);

ob_start();
?>

<style>
    html,
    body {
        height: 100%;
        overflow: hidden;
    }

    .staff-main,
    .main-content,
    .staff-content {
        height: 100vh;
        overflow: hidden;
    }

    .appointments-page {
        height: calc(100vh - 76px);
        overflow-y: auto;
        overflow-x: hidden;
        display: grid;
        gap: 14px;
        padding-right: 6px;
    }

    .appointments-page::-webkit-scrollbar,
    .queue-scroll-area::-webkit-scrollbar {
        width: 8px;
    }

    .appointments-page::-webkit-scrollbar-thumb,
    .queue-scroll-area::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }

    .outside-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .outside-toolbar-left {
        display: flex;
        gap: 10px;
        align-items: end;
        flex-wrap: wrap;
    }

    .form-group {
        display: grid;
        gap: 4px;
    }

    .form-group label {
        font-size: 12px;
        font-weight: 600;
        color: #4b5563;
    }

    .form-control,
    .form-textarea {
        width: 100%;
        min-height: 36px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 13px;
        padding: 8px 10px;
        outline: none;
        background: #ffffff;
        box-sizing: border-box;
    }

    .form-textarea {
        min-height: 58px;
        resize: vertical;
    }

    .form-control:focus,
    .form-textarea:focus {
        border-color: #0f766e;
        box-shadow: 0 0 0 2px rgba(15, 118, 110, 0.08);
    }

    .date-input {
        min-width: 180px;
    }

    .btn-secondary,
    .btn-complete,
    .btn-no-show,
    .btn-cancel,
    .page-link,
    .queue-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 34px;
        padding: 0 12px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        border: 1px solid transparent;
    }

    .btn-secondary {
        background: #ffffff;
        color: #374151;
        border-color: #d1d5db;
    }

    .btn-complete {
        background: #0f9d8a;
        color: #ffffff;
        border-color: #0f9d8a;
    }

    .btn-no-show {
        background: #f59e0b;
        color: #ffffff;
        border-color: #f59e0b;
    }

    .btn-cancel {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }

    .queue-btn.start {
        background: #2563eb;
        color: #ffffff;
        border-color: #2563eb;
    }

    .queue-btn.complete {
        background: #0f9d8a;
        color: #ffffff;
        border-color: #0f9d8a;
    }

    .appointments-split {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 390px;
        gap: 16px;
        align-items: stretch;
        transition: grid-template-columns 0.28s ease;
    }

    .appointments-split.queue-hidden {
        grid-template-columns: minmax(0, 1fr) 34px;
    }

    .left-column,
    .right-column {
        min-width: 0;
    }

    .right-column {
        position: relative;
        min-height: calc(100vh - 180px);
    }

    .page-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        overflow: hidden;
    }

    .status-topbar-wrap {
        padding: 14px 16px 0;
        border-bottom: 1px solid #eef2f7;
        background: #ffffff;
    }

    .status-topbar {
    display: flex;
    gap: 6px;
    padding-bottom: 0;
    overflow: visible;
    flex-wrap: wrap;
}

    .status-tab {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 38px;
        padding: 0 14px;
        border: 1px solid #d1d5db;
        border-bottom: none;
        border-radius: 12px 12px 0 0;
        background: #f9fafb;
        color: #6b7280;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        position: relative;
    }

    .status-tab.active {
        background: #ffffff;
        color: #111827;
    }

    .status-tab.active::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: -1px;
        height: 2px;
        background: #14b8a6;
    }

    .status-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 22px;
        height: 22px;
        padding: 0 6px;
        border-radius: 999px;
        background: #e5e7eb;
        color: #4b5563;
        font-size: 11px;
        font-weight: 700;
    }

    .page-header {
        padding: 16px 18px;
        border-bottom: 1px solid #eef2f7;
        background: #ffffff;
    }

    .page-title {
        margin: 0;
        font-size: 18px;
        font-weight: 800;
        color: #111827;
    }

    .content-wrap {
        position: relative;
        padding: 12px 16px 16px;
        display: grid;
        gap: 10px;
    }

    .content-wrap.has-flash {
        padding-top: 76px;
    }

    .flash-wrap {
        position: absolute;
        top: 12px;
        left: 16px;
        right: 16px;
        z-index: 50;
        display: grid;
        gap: 8px;
        pointer-events: none;
    }

    .flash-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 13px;
        font-weight: 700;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
        pointer-events: auto;
    }

    .flash-box.success {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
    }

    .flash-box.error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
    }

    .flash-message {
        flex: 1;
    }

    .flash-close {
        border: none;
        background: transparent;
        color: inherit;
        font-size: 20px;
        cursor: pointer;
    }

    .list-wrap {
        display: grid;
        gap: 10px;
    }

    .appointment-card {
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #ffffff;
        overflow: hidden;
    }

    .appointment-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 16px;
        cursor: pointer;
    }

    .appointment-summary:hover {
        background: #f8fafc;
    }

    .appointment-summary-left {
        min-width: 0;
        flex: 1;
    }

    .appointment-code {
        font-size: 16px;
        font-weight: 800;
        color: #0f766e;
        text-transform: uppercase;
        margin-bottom: 2px;
    }

    .person-name {
        font-size: 16px;
        font-weight: 800;
        color: #111827;
        margin-bottom: 2px;
    }

    .person-sub {
        font-size: 12px;
        color: #6b7280;
    }

    .appointment-summary-right {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 22px;
        padding: 0 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .status-pill.confirmed {
        background: #d1fae5;
        color: #065f46;
    }

    .status-pill.checked_in {
        background: #e0f2fe;
        color: #0369a1;
    }

    .status-pill.in_progress,
    .status-pill.rescheduled,
    .status-pill.pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-pill.completed {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status-pill.cancelled,
    .status-pill.no_show {
        background: #fee2e2;
        color: #b91c1c;
    }

    .appointment-toggle {
        border: none;
        background: #f3f4f6;
        color: #374151;
        width: 28px;
        height: 28px;
        border-radius: 999px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: transform 0.2s ease;
    }

    .appointment-card.is-open .appointment-toggle {
        transform: rotate(180deg);
    }

    .appointment-details {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.28s ease;
    }

    .appointment-card.is-open .appointment-details {
        border-top: 1px solid #eef2f7;
    }

    .appointment-details-inner {
        padding: 14px 16px 16px;
        display: grid;
        gap: 12px;
    }

    .appointment-meta {
        display: grid;
        gap: 6px;
        font-size: 13px;
        color: #374151;
    }

    .appointment-meta-row {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        line-height: 1.5;
    }

    .appointment-meta-label {
        color: #6b7280;
        min-width: 70px;
    }

    .appointment-meta-value {
        color: #111827;
        font-weight: 600;
    }

    .action-strip {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 10px;
        align-items: start;
        border-top: 1px solid #f1f5f9;
        padding-top: 10px;
    }

    .remarks-box {
        display: grid;
        gap: 4px;
    }

    .remarks-label {
        font-size: 11px;
        font-weight: 700;
        color: #6b7280;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .empty-state {
        padding: 14px;
        font-size: 13px;
        color: #6b7280;
    }

    .pagination {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        padding-top: 4px;
    }

    .page-link {
        background: #ffffff;
        border-color: #d1d5db;
        color: #374151;
        min-width: 36px;
    }

    .page-link.active {
        background: #111827;
        border-color: #111827;
        color: #ffffff;
    }

    .queue-panel.future-queue {
        height: 100%;
        min-height: calc(100vh - 180px);
        background: #ffffff;
        color: #111827;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        transition: opacity 0.22s ease, transform 0.22s ease;
    }

    .appointments-split.queue-hidden .queue-panel.future-queue {
        opacity: 0;
        transform: translateX(16px);
        pointer-events: none;
        display: none;
    }

    .queue-poke-btn {
        position: absolute;
        top: 0;
        right: 0;
        width: 34px;
        height: 100%;
        min-height: calc(100vh - 180px);
        border: none;
        border-radius: 14px;
        background: #0f172a;
        color: #ffffff;
        font-size: 30px;
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .appointments-split.queue-hidden .queue-poke-btn {
        display: flex;
    }

    .queue-poke-btn:hover {
        background: #ffffff;
        color: #0f172a;
        border: 1px solid #e5e7eb;
    }

    .future-queue-header {
        padding: 18px 20px;
        border-bottom: 1px solid #eef2f7;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .future-queue-title {
        margin: 0;
        font-size: 22px;
        font-weight: 900;
        color: #111827;
    }

    .future-queue-subtitle {
        margin-top: 4px;
        font-size: 13px;
        color: #6b7280;
    }

    .queue-hide-btn {
        width: 34px;
        height: 34px;
        border-radius: 999px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #111827;
        cursor: pointer;
        font-size: 18px;
    }

    .queue-hide-btn:hover {
        background: #111827;
        color: #ffffff;
    }

    .queue-scroll-area {
        max-height: calc(100vh - 260px);
        overflow-y: auto;
        overflow-x: hidden;
    }

    .future-queue-body {
        padding: 20px;
        display: grid;
        gap: 18px;
    }

   .queue-main-card {
    min-height: 300px;
    border-radius: 16px;
    padding: 16px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
    }

    .queue-label {
        font-size: 12px;
        font-weight: 900;
        color: #0f766e;
        text-transform: uppercase;
        letter-spacing: .1em;
        margin-bottom: 10px;
    }

    .queue-person {
        font-size: 22px;
        font-weight: 900;
        color: #111827;
        line-height: 1.15;
    }

    .queue-meta,
    .queue-empty-dark {
        margin-top: 8px;
        font-size: 14px;
        color: #6b7280;
        line-height: 1.6;
    }

    .queue-next-card {
        min-height: 130px;
    border-radius: 16px;
    padding: 16px;
        background: #111827;
        color: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
    }

    .queue-next-title {
        font-size: 12px;
        font-weight: 900;
        color: #5eead4;
        text-transform: uppercase;
        letter-spacing: .1em;
        margin-bottom: 10px;
    }

    .queue-next-name {
        font-size: 26px;
        font-weight: 900;
        color: #ffffff;
    }

    .queue-next-meta {
        margin-top: 8px;
        font-size: 14px;
        color: #d1d5db;
        line-height: 1.5;
    }

    .queue-compact-list {
        display: grid;
        gap: 10px;
    }

    .queue-compact-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 12px;
        background: #ffffff;
    }

    .queue-compact-name {
        font-size: 13px;
        font-weight: 800;
        color: #111827;
    }

    .queue-compact-time {
        margin-top: 3px;
        font-size: 12px;
        color: #6b7280;
    }

    @media (max-width: 1100px) {
        html,
        body {
            overflow: auto;
        }

        .appointments-page {
            height: auto;
            overflow: visible;
        }

        .appointments-split,
        .appointments-split.queue-hidden {
            grid-template-columns: 1fr;
        }

        .right-column {
            min-height: auto;
        }

        .queue-panel.future-queue {
            min-height: auto;
        }

        .queue-poke-btn {
            display: none !important;
        }

        .queue-scroll-area {
            max-height: none;
            overflow: visible;
        }
    }

    @media (max-width: 700px) {
        .outside-toolbar,
        .outside-toolbar-left {
            width: 100%;
            align-items: stretch;
        }

        .date-input {
            min-width: 100%;
        }

        .action-strip {
            grid-template-columns: 1fr;
        }

        .action-buttons {
            justify-content: flex-start;
        }

        .queue-mini-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="appointments-page">
    <div class="outside-toolbar">
        <div class="outside-toolbar-left">
            <form method="GET" action="<?= $baseUrl ?>/staff/appointments" id="appointmentFilterForm">
                <input type="hidden" name="status" value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>">
                <div class="form-group">
                    <label for="date">Date</label>
                    <input
                        class="form-control date-input"
                        id="date"
                        type="date"
                        name="date"
                        value="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>"
                        data-auto-submit="1"
                    >
                </div>
            </form>
        </div>

        <div>
            <a class="btn-secondary" href="<?= $baseUrl ?>/staff/appointments?date=<?= urlencode(date('Y-m-d')) ?><?= $status !== '' ? '&status=' . urlencode($status) : '' ?>">Today</a>
        </div>
    </div>

    <div class="appointments-split" id="appointmentsSplit">
        <div class="left-column">
            <section class="page-card">
                <div class="status-topbar-wrap">
                    <div class="status-topbar">
                        <?php foreach ($statuses as $statusValue => $statusLabel): ?>
                            <a
                                href="<?= $baseUrl ?>/staff/appointments?date=<?= urlencode($date) ?><?= $statusValue !== '' ? '&status=' . urlencode($statusValue) : '' ?>"
                                class="status-tab <?= $status === $statusValue ? 'active' : '' ?>"
                            >
                                <span><?= htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="status-count"><?= (int) ($statusCounts[$statusValue] ?? 0) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="page-header">
                    <h1 class="page-title">
                        <?= $status === '' ? "Today's Appointment Schedule" : htmlspecialchars($statuses[$status] ?? 'Appointment', ENT_QUOTES, 'UTF-8') . ' Appointment Schedule' ?>
                    </h1>
                </div>

                <div class="content-wrap <?= $hasFlash ? 'has-flash' : '' ?>">
                    <div class="flash-wrap" id="flashWrap">
                        <?php if ($flash_success): ?>
                            <div class="flash-box success" data-flash-box>
                                <div class="flash-message"><?= htmlspecialchars($flash_success, ENT_QUOTES, 'UTF-8') ?></div>
                                <button type="button" class="flash-close" data-flash-close>&times;</button>
                            </div>
                        <?php endif; ?>

                        <?php if ($flash_error): ?>
                            <div class="flash-box error" data-flash-box>
                                <div class="flash-message"><?= htmlspecialchars($flash_error, ENT_QUOTES, 'UTF-8') ?></div>
                                <button type="button" class="flash-close" data-flash-close>&times;</button>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (empty($appointments)): ?>
                        <div class="empty-state">No appointments found for this selected date<?= $status !== '' ? ' and status' : '' ?>.</div>
                    <?php else: ?>
                        <?php
                            $sortedAppointments = $appointments;

                            usort($sortedAppointments, function ($a, $b) {
                                $finalStatuses = ['completed', 'no_show', 'cancelled'];
                                $groupA = in_array((string) ($a['status'] ?? ''), $finalStatuses, true) ? 1 : 0;
                                $groupB = in_array((string) ($b['status'] ?? ''), $finalStatuses, true) ? 1 : 0;

                                if ($groupA !== $groupB) {
                                    return $groupA <=> $groupB;
                                }

                                $timeCompare = strcmp((string) ($a['start_time'] ?? ''), (string) ($b['start_time'] ?? ''));

                                if ($timeCompare !== 0) {
                                    return $timeCompare;
                                }

                                return ((int) ($a['appointment_id'] ?? 0)) <=> ((int) ($b['appointment_id'] ?? 0));
                            });
                        ?>

                        <div class="list-wrap">
                            <?php foreach ($sortedAppointments as $appointment): ?>
                                <?php
                                    $appointmentId = (int) ($appointment['appointment_id'] ?? 0);
                                    $patientName = trim((string) (($appointment['patient_first_name'] ?? '') . ' ' . ($appointment['patient_last_name'] ?? '')));
                                    $dentistName = trim((string) (($appointment['dentist_first_name'] ?? '') . ' ' . ($appointment['dentist_last_name'] ?? '')));
                                    $appointmentStatus = (string) ($appointment['status'] ?? 'confirmed');

                                    $finalStatuses = ['completed', 'cancelled', 'no_show'];

                                    $canCheckIn = in_array($appointmentStatus, ['confirmed', 'rescheduled'], true);
                                    $canStart = $appointmentStatus === 'checked_in';
                                    $canComplete = $appointmentStatus === 'in_progress';
                                    $canNoShow = in_array($appointmentStatus, ['confirmed', 'rescheduled', 'checked_in'], true);
                                    $canCancel = in_array($appointmentStatus, ['pending', 'confirmed', 'rescheduled'], true);
                                    $showActionButtons = !in_array($appointmentStatus, $finalStatuses, true);
                                ?>

                                <article class="appointment-card" data-appointment-card>
                                    <div class="appointment-summary" data-appointment-toggle>
                                        <div class="appointment-summary-left">
                                            <div class="appointment-code"><?= htmlspecialchars((string) ($appointment['appointment_code'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
                                            <div class="person-name"><?= htmlspecialchars($patientName !== '' ? $patientName : 'Unknown Patient', ENT_QUOTES, 'UTF-8') ?></div>
                                            <div class="person-sub">
                                                Dentist: <?= htmlspecialchars($dentistName !== '' ? ('Dr. ' . $dentistName) : 'Unassigned', ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                        </div>

                                        <div class="appointment-summary-right">
                                            <span class="status-pill <?= htmlspecialchars($appointmentStatus, ENT_QUOTES, 'UTF-8') ?>">
                                                <?= htmlspecialchars(str_replace('_', ' ', $appointmentStatus), ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                            <button type="button" class="appointment-toggle">⌄</button>
                                        </div>
                                    </div>

                                    <div class="appointment-details">
                                        <div class="appointment-details-inner">
                                            <div class="appointment-meta">
                                                <div class="appointment-meta-row">
                                                    <span class="appointment-meta-label">Service:</span>
                                                    <span class="appointment-meta-value"><?= htmlspecialchars((string) ($appointment['service_name'] ?? 'N/A'), ENT_QUOTES, 'UTF-8') ?></span>
                                                </div>

                                                <div class="appointment-meta-row">
                                                    <span class="appointment-meta-label">Time:</span>
                                                    <span class="appointment-meta-value">
                                                        <?= htmlspecialchars((string) ($appointment['start_time'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                                        -
                                                        <?= htmlspecialchars((string) ($appointment['end_time'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                                    </span>
                                                </div>

                                                <div class="appointment-meta-row">
                                                    <span class="appointment-meta-label">Price:</span>
                                                    <span class="appointment-meta-value">
                                                        <?= isset($appointment['estimated_price']) ? number_format((float) $appointment['estimated_price'], 2) : '0.00' ?>
                                                    </span>
                                                </div>

                                                <?php if (!empty($appointment['remarks'])): ?>
                                                    <div class="appointment-meta-row">
                                                        <span class="appointment-meta-label">Remarks:</span>
                                                        <span class="appointment-meta-value"><?= htmlspecialchars((string) $appointment['remarks'], ENT_QUOTES, 'UTF-8') ?></span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>

                                            <div class="action-strip">
                                                <div class="remarks-box">
                                                    <div class="remarks-label">Note</div>
                                                    <textarea class="form-textarea action-remarks" placeholder="Optional note"></textarea>
                                                </div>

                                                <div class="action-buttons">
                                                    <?php if ($showActionButtons): ?>
                                                        <?php if ($canCheckIn): ?>
                                                            <form method="POST" action="<?= $baseUrl ?>/staff/appointments/check-in" class="quick-action-form" data-action-type="check_in">
                                                                <?= Csrf::inputField(); ?>
                                                                <input type="hidden" name="appointment_id" value="<?= $appointmentId ?>">
                                                                <input type="hidden" name="remarks" value="">
                                                                <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($currentUrl, ENT_QUOTES, 'UTF-8') ?>">
                                                                <button type="submit" class="btn-secondary">Check-In</button>
                                                            </form>
                                                        <?php endif; ?>

                                                        <?php if ($canStart): ?>
                                                            <form method="POST" action="<?= $baseUrl ?>/staff/appointments/in-progress" class="quick-action-form" data-action-type="in_progress">
                                                                <?= Csrf::inputField(); ?>
                                                                <input type="hidden" name="appointment_id" value="<?= $appointmentId ?>">
                                                                <input type="hidden" name="remarks" value="">
                                                                <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($currentUrl, ENT_QUOTES, 'UTF-8') ?>">
                                                                <button type="submit" class="btn-secondary">In Progress</button>
                                                            </form>
                                                        <?php endif; ?>

                                                        <?php if ($canComplete): ?>
                                                            <form method="POST" action="<?= $baseUrl ?>/staff/appointments/complete" class="quick-action-form" data-action-type="complete">
                                                                <?= Csrf::inputField(); ?>
                                                                <input type="hidden" name="appointment_id" value="<?= $appointmentId ?>">
                                                                <input type="hidden" name="remarks" value="">
                                                                <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($currentUrl, ENT_QUOTES, 'UTF-8') ?>">
                                                                <button type="submit" class="btn-complete">Complete</button>
                                                            </form>
                                                        <?php endif; ?>

                                                        <?php if ($canNoShow): ?>
                                                            <form method="POST" action="<?= $baseUrl ?>/staff/appointments/no-show" class="quick-action-form" data-action-type="no_show">
                                                                <?= Csrf::inputField(); ?>
                                                                <input type="hidden" name="appointment_id" value="<?= $appointmentId ?>">
                                                                <input type="hidden" name="remarks" value="">
                                                                <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($currentUrl, ENT_QUOTES, 'UTF-8') ?>">
                                                                <button type="submit" class="btn-no-show">No Show</button>
                                                            </form>
                                                        <?php endif; ?>

                                                        <?php if ($canCancel): ?>
                                                            <form method="POST" action="<?= $baseUrl ?>/staff/appointments/cancel" class="quick-action-form" data-action-type="cancel">
                                                                <?= Csrf::inputField(); ?>
                                                                <input type="hidden" name="appointment_id" value="<?= $appointmentId ?>">
                                                                <input type="hidden" name="remarks" value="">
                                                                <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($currentUrl, ENT_QUOTES, 'UTF-8') ?>">
                                                                <button type="submit" class="btn-cancel">Cancel</button>
                                                            </form>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>

                        <?php if ($totalPages > 1): ?>
                            <div class="pagination">
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <a
                                        class="page-link <?= $i === $page ? 'active' : '' ?>"
                                        href="<?= $baseUrl ?>/staff/appointments?page=<?= $i ?>&date=<?= urlencode($date) ?><?= $status !== '' ? '&status=' . urlencode($status) : '' ?>"
                                    >
                                        <?= $i ?>
                                    </a>
                                <?php endfor; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </section>
        </div>

        <div class="right-column">
            <button type="button" class="queue-poke-btn" id="queuePokeBtn">‹</button>

            <section class="queue-panel future-queue" id="futureQueuePanel">
                <div class="future-queue-header">
                    <div>
                        <h2 class="future-queue-title">Clinic Queue</h2>
                        <div class="future-queue-subtitle">Live patient flow for today</div>
                    </div>

                    <button type="button" class="queue-hide-btn" id="queueHideBtn">›</button>
                </div>

                <div class="queue-scroll-area">
                    <div class="future-queue-body">
                        <div class="queue-main-card">
                            <div class="queue-label">In Progress</div>

                            <?php if (!empty($inProgress)): ?>
                                <?php $activePatient = $inProgress[0]; ?>
                                <div class="queue-person">
                                    <?= htmlspecialchars(trim((string) (($activePatient['patient_first_name'] ?? '') . ' ' . ($activePatient['patient_last_name'] ?? ''))), ENT_QUOTES, 'UTF-8') ?>
                                </div>
                                <div class="queue-meta">
                                    <?= htmlspecialchars((string) ($activePatient['start_time'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                    <?php if (!empty($activePatient['service_name'])): ?>
                                        · <?= htmlspecialchars((string) $activePatient['service_name'], ENT_QUOTES, 'UTF-8') ?>
                                    <?php endif; ?>

                                    <?php if (!empty($activePatient['dentist_first_name']) || !empty($activePatient['dentist_last_name'])): ?>
                                        <br>
                                        Dr. <?= htmlspecialchars(trim((string) (($activePatient['dentist_first_name'] ?? '') . ' ' . ($activePatient['dentist_last_name'] ?? ''))), ENT_QUOTES, 'UTF-8') ?>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <div class="queue-empty-dark">No active treatment right now.</div>
                            <?php endif; ?>
                        </div>

                        

                        <div class="queue-next-card">
                            <div class="queue-next-title">Next Patient</div>

                            <?php if ($nextPatient): ?>
                                <div class="queue-next-name">
                                    <?= htmlspecialchars(trim((string) (($nextPatient['patient_first_name'] ?? '') . ' ' . ($nextPatient['patient_last_name'] ?? ''))), ENT_QUOTES, 'UTF-8') ?>
                                </div>
                                <div class="queue-next-meta">
                                    <?= htmlspecialchars((string) ($nextPatient['start_time'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                    <?php if (!empty($nextPatient['service_name'])): ?>
                                        · <?= htmlspecialchars((string) $nextPatient['service_name'], ENT_QUOTES, 'UTF-8') ?>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <div class="queue-next-meta">No next patient in queue.</div>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($waitingQueue)): ?>
                            <div class="queue-compact-list">
                                <?php foreach ($waitingQueue as $index => $appt): ?>
                                    <div class="queue-compact-row">
                                        <div>
                                            <div class="queue-compact-name">
                                                #<?= $index + 1 ?>
                                                <?= htmlspecialchars(trim((string) (($appt['patient_first_name'] ?? '') . ' ' . ($appt['patient_last_name'] ?? ''))), ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                            <div class="queue-compact-time">
                                                <?= htmlspecialchars((string) ($appt['start_time'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                        </div>

                                        <form method="POST" action="<?= $baseUrl ?>/staff/appointments/in-progress" class="quick-action-form" data-action-type="in_progress">
                                            <?= Csrf::inputField(); ?>
                                            <input type="hidden" name="appointment_id" value="<?= (int) ($appt['appointment_id'] ?? 0) ?>">
                                            <input type="hidden" name="remarks" value="">
                                            <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($currentUrl, ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="queue-btn start">Start</button>
                                        </form>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($inProgress)): ?>
                            <?php foreach ($inProgress as $appt): ?>
                                <form method="POST" action="<?= $baseUrl ?>/staff/appointments/complete" class="quick-action-form" data-action-type="complete">
                                    <?= Csrf::inputField(); ?>
                                    <input type="hidden" name="appointment_id" value="<?= (int) ($appt['appointment_id'] ?? 0) ?>">
                                    <input type="hidden" name="remarks" value="">
                                    <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($currentUrl, ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit" class="queue-btn complete" style="width:100%;">Complete Current Treatment</button>
                                </form>
                                <?php break; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('appointmentFilterForm');
    const autoSubmitFields = document.querySelectorAll('[data-auto-submit="1"]');
    const quickActionForms = document.querySelectorAll('.quick-action-form');
    const flashBoxes = document.querySelectorAll('[data-flash-box]');
    const appointmentCards = document.querySelectorAll('[data-appointment-card]');
    const appointmentsSplit = document.getElementById('appointmentsSplit');
    const queueHideBtn = document.getElementById('queueHideBtn');
    const queuePokeBtn = document.getElementById('queuePokeBtn');

    autoSubmitFields.forEach(function (field) {
        field.addEventListener('change', function () {
            if (filterForm) {
                filterForm.submit();
            }
        });
    });

    appointmentCards.forEach(function (card) {
        const toggleArea = card.querySelector('[data-appointment-toggle]');
        const details = card.querySelector('.appointment-details');

        if (!toggleArea || !details) {
            return;
        }

        toggleArea.addEventListener('click', function (event) {
            if (event.target.closest('button') && !event.target.classList.contains('appointment-toggle')) {
                return;
            }

            const isOpen = card.classList.contains('is-open');

            if (isOpen) {
                details.style.maxHeight = details.scrollHeight + 'px';
                window.requestAnimationFrame(function () {
                    details.style.maxHeight = '0px';
                });
                card.classList.remove('is-open');
                return;
            }

            card.classList.add('is-open');
            details.style.maxHeight = details.scrollHeight + 'px';
        });
    });

    quickActionForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const card = form.closest('.appointment-card, .queue-compact-row');
            const textarea = card ? card.querySelector('.action-remarks') : null;
            const hiddenRemarks = form.querySelector('input[name="remarks"]');
            const actionType = form.getAttribute('data-action-type');

            if (textarea && hiddenRemarks) {
                hiddenRemarks.value = textarea.value.trim();
            }

            const messages = {
                check_in: 'Mark this patient as Checked-In?',
                in_progress: 'Start treatment for this patient?',
                complete: 'Are you sure you want to mark this appointment as Completed?',
                no_show: 'Are you sure you want to mark this appointment as No Show?',
                cancel: 'Are you sure you want to cancel this appointment?'
            };

            if (messages[actionType] && !window.confirm(messages[actionType])) {
                event.preventDefault();
            }
        });
    });

    flashBoxes.forEach(function (box) {
        const closeBtn = box.querySelector('[data-flash-close]');

        function hideFlash() {
            if (box.parentNode) {
                box.parentNode.removeChild(box);
            }
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', hideFlash);
        }

        window.setTimeout(hideFlash, 4500);
    });

    if (appointmentsSplit && queueHideBtn && queuePokeBtn) {
        queueHideBtn.addEventListener('click', function () {
            appointmentsSplit.classList.add('queue-hidden');
        });

        queuePokeBtn.addEventListener('click', function () {
            appointmentsSplit.classList.remove('queue-hidden');
        });
    }
});
</script>

<?php
$staffContent = ob_get_clean();
$pageTitle = 'Appointments';
require __DIR__ . '/../layouts/app.php';