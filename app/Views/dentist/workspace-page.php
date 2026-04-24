<?php
use App\Core\Auth;
use App\Core\Csrf;

$pageTitle = $pageTitle ?? 'Dentist Dashboard';

$stats = $stats ?? [
    'today_appointments' => 0,
    'completed_today' => 0,
    'my_patients' => 0,
    'followup_queue' => 0,
];

$todayAppointments = $todayAppointments ?? [];
$upcomingAppointments = $upcomingAppointments ?? [];
$completedAppointments = $completedAppointments ?? [];

$authUser = Auth::user();
$displayName = trim((string) (($authUser['first_name'] ?? '') . ' ' . ($authUser['last_name'] ?? '')));
$roleName = (string) ($authUser['role_name'] ?? 'dentist');

$tabs = [
    'today' => [
        'label' => "Today's Appointments (" . count($todayAppointments) . ")",
        'rows' => $todayAppointments,
        'title' => "Today's Appointment Schedule",
    ],
    'upcoming' => [
        'label' => 'Upcoming Appointments (' . count($upcomingAppointments) . ')',
        'rows' => $upcomingAppointments,
        'title' => 'Upcoming Appointments',
    ],
    'completed' => [
        'label' => 'Completed Appointments (' . count($completedAppointments) . ')',
        'rows' => $completedAppointments,
        'title' => 'Completed Appointments',
    ],
];

$activeTab = $_GET['tab'] ?? 'today';
if (!isset($tabs[$activeTab])) {
    $activeTab = 'today';
}

$activeRows = $tabs[$activeTab]['rows'];
$activeTitle = $tabs[$activeTab]['title'];

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function badgeClass(string $status): string
{
    $status = strtolower(trim($status));

    return match ($status) {
        'completed' => 'badge-completed',
        'rescheduled' => 'badge-rescheduled',
        'cancelled', 'rejected', 'no_show', 'no show' => 'badge-cancelled',
        'confirmed', 'checked_in', 'checked in', 'in_progress', 'in progress' => 'badge-confirmed',
        default => 'badge-default',
    };
}

ob_start();
?>

<style>
    .dentist-dashboard-page {
        display: grid;
        gap: 18px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .stat-card {
        position: relative;
        overflow: hidden;
        min-height: 108px;
        border-radius: 18px;
        padding: 22px 20px;
        color: #ffffff;
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.08);
    }

    .stat-card::before,
    .stat-card::after {
        content: "";
        position: absolute;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        pointer-events: none;
    }

    .stat-card::before {
        width: 128px;
        height: 128px;
        right: -18px;
        top: -48px;
    }

    .stat-card::after {
        width: 82px;
        height: 82px;
        right: 26px;
        bottom: -30px;
        background: rgba(15, 23, 42, 0.12);
    }

    .stat-card.dark {
        background: linear-gradient(90deg, #101a2e 0%, #18243d 100%);
    }

    .stat-card.gray {
        background: linear-gradient(90deg, #4a586d 0%, #556379 100%);
    }

    .stat-card.teal {
        background: linear-gradient(90deg, #1aaeaa 0%, #27b7c8 100%);
    }

    .stat-card.blue {
        background: linear-gradient(90deg, #2d63ea 0%, #3a67da 100%);
    }

    .stat-value {
        position: relative;
        z-index: 1;
        margin: 0 0 4px;
        font-size: 22px;
        font-weight: 800;
        line-height: 1;
    }

    .stat-label {
        position: relative;
        z-index: 1;
        margin: 0;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.4;
        color: rgba(255, 255, 255, 0.95);
    }

    .dashboard-panel {
        background: #ffffff;
        border: 1px solid #dbe3ee;
        border-radius: 18px;
        overflow: hidden;
    }

    .dashboard-tabs {
        display: flex;
        align-items: flex-end;
        gap: 8px;
        border-bottom: 1px solid #e5ebf3;
        background: #ffffff;
        overflow-x: auto;
        padding-left: 0;
    }

    .dashboard-tab {
        display: inline-flex;
        align-items: center;
        min-height: 42px;
        padding: 0 18px;
        border: 1px solid #d7dfea;
        border-bottom: none;
        border-radius: 14px 14px 0 0;
        background: #f8fafc;
        color: #64748b;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
        margin-top: 8px;
        transition: 0.2s ease;
    }

    .dashboard-tab:hover {
        color: #334155;
    }

    .dashboard-tab.active {
        background: #ffffff;
        color: #0f172a;
        position: relative;
    }

    .dashboard-tab.active::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: -1px;
        height: 3px;
        background: #18b8b3;
        border-radius: 999px;
    }

    .dashboard-section-header {
        padding: 16px 20px;
        border-bottom: 1px solid #e8edf5;
    }

    .dashboard-section-title {
        margin: 0;
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }

    .dashboard-table-wrap {
        overflow-x: auto;
        width: 100%;
    }

    .dashboard-table {
        width: 100%;
        min-width: 980px;
        border-collapse: collapse;
    }

    .dashboard-table th {
        text-align: left;
        padding: 14px 20px;
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        background: #f8fafc;
        border-bottom: 1px solid #e8edf5;
        white-space: nowrap;
    }

    .dashboard-table td {
        padding: 14px 20px;
        font-size: 14px;
        color: #0f172a;
        border-bottom: 1px solid #edf2f7;
        vertical-align: top;
        background: #ffffff;
    }

    .dashboard-table tr:last-child td {
        border-bottom: none;
    }

    .patient-name,
    .service-name,
    .dentist-name {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.4;
    }

    .sub-text {
        font-size: 12px;
        color: #64748b;
        line-height: 1.4;
    }

    .schedule-date {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 3px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 28px;
        padding: 0 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-completed {
        background: #dbeafe;
        color: #2563eb;
    }

    .badge-rescheduled {
        background: #fef3c7;
        color: #b45309;
    }

    .badge-cancelled {
        background: #fee2e2;
        color: #dc2626;
    }

    .badge-confirmed {
        background: #dcfce7;
        color: #15803d;
    }

    .badge-default {
        background: #e5e7eb;
        color: #374151;
    }

    .dashboard-empty {
        padding: 32px 20px;
        text-align: center;
        color: #6b7280;
        font-size: 14px;
        background: #ffffff;
    }

    @media (max-width: 1200px) {
        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-section-title {
            font-size: 20px;
        }
    }
</style>

<div class="dentist-dashboard-page">
    <section class="stats-grid">
        <div class="stat-card dark">
            <div class="stat-value"><?= (int) ($stats['today_appointments'] ?? 0) ?></div>
            <div class="stat-label">Today's Appointments</div>
        </div>

        <div class="stat-card gray">
            <div class="stat-value"><?= (int) ($stats['completed_today'] ?? 0) ?></div>
            <div class="stat-label">Completed Today</div>
        </div>

        <div class="stat-card teal">
            <div class="stat-value"><?= (int) ($stats['my_patients'] ?? 0) ?></div>
            <div class="stat-label">My Patients</div>
        </div>

        <div class="stat-card blue">
            <div class="stat-value"><?= (int) ($stats['followup_queue'] ?? 0) ?></div>
            <div class="stat-label">Follow-up Queue</div>
        </div>
    </section>

    <section class="dashboard-panel">
        <div class="dashboard-tabs">
            <?php foreach ($tabs as $key => $tab): ?>
                <a href="?tab=<?= e($key) ?>" class="dashboard-tab <?= $activeTab === $key ? 'active' : '' ?>">
                    <?= e($tab['label']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="dashboard-section-header">
            <h2 class="dashboard-section-title"><?= e($activeTitle) ?></h2>
        </div>

        <?php if (empty($activeRows)): ?>
            <div class="dashboard-empty">No records found for this section.</div>
        <?php else: ?>
            <div class="dashboard-table-wrap">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Schedule</th>
                            <th>Service</th>
                            <th>Dentist</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($activeRows as $row): ?>
                            <?php
                                $patientFullName = trim((string) (($row['patient_first_name'] ?? '') . ' ' . ($row['patient_last_name'] ?? '')));
                                $dentistFullName = trim((string) (($row['dentist_first_name'] ?? '') . ' ' . ($row['dentist_last_name'] ?? '')));
                                $status = (string) ($row['status'] ?? '');
                                $date = (string) ($row['appointment_date'] ?? '');
                                $start = (string) ($row['start_time'] ?? '');
                                $end = (string) ($row['end_time'] ?? '');
                                $code = (string) ($row['appointment_code'] ?? '');
                            ?>
                            <tr>
                                <td>
                                    <div class="patient-name"><?= e($patientFullName !== '' ? $patientFullName : 'Unknown Patient') ?></div>
                                    <div class="sub-text"><?= e($code) ?></div>
                                </td>
                                <td>
                                    <div class="schedule-date"><?= e($date) ?></div>
                                    <div class="sub-text"><?= e($start) ?><?= $end !== '' ? ' - ' . e($end) : '' ?></div>
                                </td>
                                <td>
                                    <div class="service-name"><?= e((string) ($row['service_name'] ?? 'N/A')) ?></div>
                                </td>
                                <td>
                                    <div class="dentist-name"><?= e($dentistFullName !== '' ? ('Dr. ' . $dentistFullName) : 'Unassigned') ?></div>
                                </td>
                                <td>
                                    <span class="status-badge <?= badgeClass($status) ?>">
                                        <?= e(str_replace('_', ' ', $status !== '' ? $status : 'N/A')) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/layouts/app.php';