<?php
use App\Core\Csrf;

$pendingRequestsCount = $pendingRequestsCount ?? 0;
$todayAppointmentsCount = $todayAppointmentsCount ?? 0;
$patientsCount = $patientsCount ?? 0;
$pendingFollowUpsCount = $pendingFollowUpsCount ?? 0;
$todayAppointments = $todayAppointments ?? [];
$recentRequests = $recentRequests ?? [];
$upcomingAppointmentsCount = $upcomingAppointmentsCount ?? 0;
$authUser = $authUser ?? null;

$displayName = trim((string) (($authUser['first_name'] ?? '') . ' ' . ($authUser['last_name'] ?? '')));

ob_start();
?>
<style>
    .dashboard-page {
        display: grid;
        gap: 20px;
    }

    .welcome-panel {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 22px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .welcome-label {
        font-size: 13px;
        font-weight: 700;
        color: #0f766e;
        text-transform: uppercase;
        letter-spacing: .04em;
        margin-bottom: 6px;
    }

    .welcome-title {
        margin: 0 0 6px;
        font-size: 30px;
        font-weight: 800;
        color: #111827;
    }

    .welcome-subtitle {
        margin: 0;
        font-size: 14px;
        color: #6b7280;
        line-height: 1.6;
    }

    .welcome-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .welcome-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        padding: 0 14px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        cursor: pointer;
    }

    .welcome-btn.primary {
        background: #0f9d8a;
        border-color: #0f9d8a;
        color: #ffffff;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .summary-card {
        position: relative;
        overflow: hidden;
        border-radius: 14px;
        padding: 18px 20px;
        min-height: 115px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        color: #ffffff;
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.08);
    }

    .summary-card * {
        position: relative;
        z-index: 2;
    }

    .summary-card::before,
    .summary-card::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        z-index: 1;
    }

    .summary-card::before {
        width: 140px;
        height: 140px;
        top: -50px;
        right: -40px;
        background: rgba(255, 255, 255, 0.08);
    }

    .summary-card::after {
        width: 90px;
        height: 90px;
        bottom: -35px;
        right: 10px;
        background: rgba(0, 0, 0, 0.18);
    }

    .summary-card.one {
        background: linear-gradient(135deg, #111827, #1f2937);
    }

    .summary-card.two {
        background: linear-gradient(135deg, #374151, #4b5563);
    }

    .summary-card.three {
        background: linear-gradient(135deg, #0f9d8a, #06b6d4);
    }

    .summary-card.four {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
    }

    .summary-number {
        font-size: 30px;
        font-weight: 800;
        margin-bottom: 8px;
        line-height: 1;
        color: #ffffff;
    }

    .summary-title {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 4px;
        color: #ffffff;
    }

    .summary-text {
        font-size: 12px;
        color: rgba(255, 255, 255, 0.88);
        line-height: 1.5;
    }

    .top-tabs {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 2px;
}

.top-tab {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    min-height: 44px;
    padding: 0 18px;
    border-radius: 14px 14px 0 0;
    border: 1px solid #d1d5db;
    border-bottom: none;
    background: #f8fafc;
    color: #64748b;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.18s ease;
}

.top-tab:hover {
    background: #f1f5f9;
    color: #111827;
}

.top-tab.active {
    background: #ffffff;
    color: #111827;
    box-shadow: inset 0 -3px 0 #0f9d8a;
}

.top-tab-label {
    font-weight: 700;
    line-height: 1;
}

.top-tab-count {
    font-weight: 800;
    color: inherit;
    line-height: 1;
}

    .top-tab.active {
        background: #ffffff;
        color: #111827;
        box-shadow: inset 0 -2px 0 #0f9d8a;
    }

    .tab-panel {
        display: none;
    }

    .tab-panel.active {
        display: block;
    }

    .section-box {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 0 14px 14px 14px;
        overflow: hidden;
    }

    .section-header {
        padding: 18px 20px 14px;
        border-bottom: 1px solid #eef2f7;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .section-header h2 {
        margin: 0 0 4px;
        font-size: 20px;
        font-weight: 800;
        color: #111827;
    }

    .section-header p {
        margin: 0;
        font-size: 13px;
        color: #6b7280;
    }

    .section-note {
        font-size: 12px;
        font-weight: 700;
        color: #0f766e;
        background: #ecfeff;
        border: 1px solid #bae6fd;
        border-radius: 999px;
        padding: 6px 10px;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .dashboard-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 760px;
    }

    .dashboard-table th {
        text-align: left;
        font-size: 12px;
        font-weight: 700;
        color: #6b7280;
        padding: 14px 20px;
        border-bottom: 1px solid #eef2f7;
        background: #fafafa;
    }

    .dashboard-table td {
        font-size: 13px;
        color: #374151;
        padding: 14px 20px;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: top;
    }

    .dashboard-table tr:last-child td {
        border-bottom: none;
    }

    .person-name {
        font-weight: 700;
        color: #111827;
        margin-bottom: 3px;
    }

    .person-sub {
        font-size: 12px;
        color: #6b7280;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 28px;
        padding: 0 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .status-pill.pending,
    .status-pill.under_review,
    .status-pill.rescheduled {
        background: #fef3c7;
        color: #92400e;
    }

    .status-pill.confirmed,
    .status-pill.checked_in,
    .status-pill.in_progress {
        background: #d1fae5;
        color: #065f46;
    }

    .status-pill.completed {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status-pill.cancelled,
    .status-pill.rejected,
    .status-pill.no_show {
        background: #fee2e2;
        color: #b91c1c;
    }

    .mini-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 700;
        color: #0f766e;
        text-decoration: none;
    }

    .empty-state {
        padding: 22px 20px;
        font-size: 14px;
        color: #6b7280;
        background: #ffffff;
    }

    .overview-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        padding: 20px;
    }

    .overview-card {
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 18px;
        background: #fcfcfd;
    }

    .overview-card h3 {
        margin: 0 0 6px;
        font-size: 18px;
        font-weight: 800;
        color: #111827;
    }

    .overview-card p {
        margin: 0;
        font-size: 13px;
        line-height: 1.7;
        color: #6b7280;
    }

    .overview-card strong {
        color: #0f172a;
    }

    @media (max-width: 1100px) {
        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 760px) {
        .summary-grid,
        .overview-grid {
            grid-template-columns: 1fr;
        }

        .welcome-panel {
            padding: 18px;
        }

        .welcome-title {
            font-size: 24px;
        }

        .section-box {
            border-radius: 14px;
        }
    }

.queue-layout {
    display: grid;
    gap: 16px;
}

.queue-next {
    background: linear-gradient(135deg, #0f9d8a, #14b8a6);
    color: #ffffff;
    border-radius: 16px;
    padding: 18px 20px;
    box-shadow: 0 10px 24px rgba(15, 118, 110, 0.18);
}

.queue-next h3 {
    margin: 0 0 10px;
    font-size: 18px;
    font-weight: 800;
}

.next-card {
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.16);
    border-radius: 12px;
    padding: 14px 16px;
    font-size: 15px;
    font-weight: 700;
    line-height: 1.6;
}

.queue-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
}

.queue-section {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    overflow: hidden;
}

.queue-section-header {
    padding: 16px 18px;
    border-bottom: 1px solid #eef2f7;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    background: #fafafa;
}

.queue-section-title {
    margin: 0;
    font-size: 17px;
    font-weight: 800;
    color: #111827;
}

.queue-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 28px;
    height: 28px;
    padding: 0 10px;
    border-radius: 999px;
    background: #e5e7eb;
    color: #374151;
    font-size: 12px;
    font-weight: 800;
}

.queue-list {
    padding: 14px;
    display: grid;
    gap: 12px;
}

.queue-card {
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: 14px;
    background: #ffffff;
    display: grid;
    gap: 10px;
}

.queue-card.active {
    border-color: #0f9d8a;
    background: #ecfdf5;
}

.queue-card.done {
    background: #f8fafc;
    opacity: 0.9;
}

.queue-card-top {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    align-items: flex-start;
}

.queue-number {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 28px;
    height: 28px;
    padding: 0 10px;
    border-radius: 999px;
    background: #111827;
    color: #ffffff;
    font-size: 12px;
    font-weight: 800;
}

.queue-patient-name {
    margin: 0 0 4px;
    font-size: 15px;
    font-weight: 800;
    color: #111827;
}

.queue-subtext {
    font-size: 12px;
    color: #6b7280;
    line-height: 1.5;
}

.queue-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.queue-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 36px;
    padding: 0 14px;
    border-radius: 10px;
    border: 1px solid transparent;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    text-decoration: none;
}

.queue-btn.start {
    background: #2563eb;
    border-color: #2563eb;
    color: #ffffff;
}

.queue-btn.complete {
    background: #0f9d8a;
    border-color: #0f9d8a;
    color: #ffffff;
}

.queue-empty {
    padding: 16px;
    font-size: 13px;
    color: #6b7280;
}

@media (max-width: 1100px) {
    .queue-grid {
        grid-template-columns: 1fr;
    }
}


</style>

<div class="dashboard-page">
    <section class="summary-grid">
        <article class="summary-card one">
            <div class="summary-number"><?= (int) $pendingRequestsCount ?></div>
            <div class="summary-title">Pending Requests</div>
            
        </article>

        <article class="summary-card two">
            <div class="summary-number"><?= (int) $todayAppointmentsCount ?></div>
            <div class="summary-title">Today’s Appointments</div>
            
        </article>

        <article class="summary-card three">
            <div class="summary-number"><?= (int) $patientsCount ?></div>
            <div class="summary-title">Registered Patients</div>
            
        </article>

        <article class="summary-card four">
            <div class="summary-number"><?= (int) $pendingFollowUpsCount ?></div>
            <div class="summary-title">Follow-up Queue</div>
            
        </article>
    </section>






    <div>
        <div class="top-tabs">
            <button type="button" class="top-tab active" data-tab-target="overview">
        <span class="top-tab-label">Today's Appointments</span>
        <span class="top-tab-count">(<?= (int) $todayAppointmentsCount ?>)</span>
    </button>

    <button type="button" class="top-tab" data-tab-target="appointment-requests">
        <span class="top-tab-label">Appointment Requests</span>
        <span class="top-tab-count">(<?= (int) $pendingRequestsCount ?>)</span>
    </button>

    <button type="button" class="top-tab" data-tab-target="appointment-overview">
    <span class="top-tab-label">Upcoming Appointments</span>
    <span class="top-tab-count">(<?= (int) $upcomingAppointmentsCount ?>)</span>
</button>
        </div>

        <div id="tab-overview" class="tab-panel active">
            <section class="section-box">
                <div class="section-header">
                  
                    <div>
                        <h2>Today’s Appointment Schedule</h2>
                       
                    </div>

                </div>

                <?php if (empty($todayAppointments)): ?>
                    <div class="empty-state">No appointments scheduled for today.</div>
                <?php else: ?>
                    <div class="table-wrap">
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
                                <?php foreach ($todayAppointments as $appointment): ?>
                                    <tr>
                                        <td>
                                            <div class="person-name">
                                                <?= htmlspecialchars(trim((string) (($appointment['patient_first_name'] ?? '') . ' ' . ($appointment['patient_last_name'] ?? ''))), ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                            <div class="person-sub">
                                                <?= htmlspecialchars((string) ($appointment['appointment_code'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="person-name">
                                                <?= htmlspecialchars((string) ($appointment['appointment_date'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                            <div class="person-sub">
                                                <?= htmlspecialchars((string) ($appointment['start_time'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                                -
                                                <?= htmlspecialchars((string) ($appointment['end_time'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="person-name"><?= htmlspecialchars((string) ($appointment['service_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
                                        </td>
                                        <td>
                                            <div class="person-name">
                                                Dr. <?= htmlspecialchars(trim((string) (($appointment['dentist_first_name'] ?? '') . ' ' . ($appointment['dentist_last_name'] ?? ''))), ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php $status = (string) ($appointment['status'] ?? 'pending'); ?>
                                            <span class="status-pill <?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>">
                                                <?= htmlspecialchars(str_replace('_', ' ', $status), ENT_QUOTES, 'UTF-8') ?>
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

        
        <div id="tab-appointment-requests" class="tab-panel">
            <section class="section-box">
                <div class="section-header">
                    <div>
                        <h2>Recent Appointment Requests</h2>
                       
                    </div>
                    <div class="section-note">Dashboard view only</div>
                </div>

                <?php if (empty($recentRequests)): ?>
                    <div class="empty-state">No recent appointment requests found.</div>
                <?php else: ?>
                    <div class="table-wrap">
                        <table class="dashboard-table">
                            <thead>
                                <tr>
                                    <th>Requester</th>
                                    <th>Requested Schedule</th>
                                    <th>Service</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentRequests as $request): ?>
                                    <?php
                                        $requestName = trim((string) (
                                            (!empty($request['patient_first_name']) ? $request['patient_first_name'] : ($request['guest_first_name'] ?? ''))
                                            . ' ' .
                                            (!empty($request['patient_last_name']) ? $request['patient_last_name'] : ($request['guest_last_name'] ?? ''))
                                        ));
                                        $requestStatus = (string) ($request['request_status'] ?? 'pending');
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="person-name"><?= htmlspecialchars($requestName, ENT_QUOTES, 'UTF-8') ?></div>
                                            <div class="person-sub"><?= htmlspecialchars((string) ($request['request_code'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
                                        </td>
                                        <td>
                                            <div class="person-name"><?= htmlspecialchars((string) ($request['preferred_date'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
                                            <div class="person-sub"><?= htmlspecialchars((string) ($request['preferred_start_time'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
                                        </td>
                                        <td>
                                            <div class="person-name"><?= htmlspecialchars((string) ($request['service_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
                                        </td>
                                        <td>
                                            <span class="status-pill <?= htmlspecialchars($requestStatus, ENT_QUOTES, 'UTF-8') ?>">
                                                <?= htmlspecialchars(str_replace('_', ' ', $requestStatus), ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a class="mini-link" href="/DentalClinic/public/staff/appointment-requests/show?id=<?= (int) ($request['request_id'] ?? 0) ?>">
                                                Review
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
        </div>

        <div id="tab-appointment-overview" class="tab-panel">
            <section class="section-box">
                <div class="section-header">
                    <div>
                        <h2>Appointment Overview</h2>
                       
                    </div>
                    <div class="section-note">Overview tab</div>
                </div>

                <div class="overview-grid">
                    <div class="overview-card">
                        <h3>Total Today</h3>
                        <p>
                            <strong><?= (int) $todayAppointmentsCount ?></strong> active appointment(s) are visible in today’s schedule.
                        </p>
                    </div>

                    <div class="overview-card">
                        <h3>Requests to Process</h3>
                        <p>
                            <strong><?= (int) $pendingRequestsCount ?></strong> booking request(s) still need staff action.
                        </p>
                    </div>

                    <div class="overview-card">
                        <h3>Patients in System</h3>
                        <p>
                            <strong><?= (int) $patientsCount ?></strong> patient record(s) are available for scheduling and treatment flow.
                        </p>
                    </div>

                    <div class="overview-card">
                        <h3>Staff Workflow</h3>
                        <p>
                            Use this dashboard to monitor appointments first, then open the full modules only when needed.
                        </p>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabButtons = document.querySelectorAll('[data-tab-target]');
    const tabPanels = document.querySelectorAll('.tab-panel');

    function activateTab(target) {
        tabButtons.forEach(function (button) {
            const isActive = button.getAttribute('data-tab-target') === target;
            button.classList.toggle('active', isActive);
        });

        tabPanels.forEach(function (panel) {
            panel.classList.toggle('active', panel.id === 'tab-' + target);
        });
    }

    tabButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const target = button.getAttribute('data-tab-target');
            activateTab(target);
        });
    });

    activateTab('overview');
});
</script>

<?php
$staffContent = ob_get_clean();
$pageTitle = 'Staff Dashboard';
require __DIR__ . '/layouts/app.php';