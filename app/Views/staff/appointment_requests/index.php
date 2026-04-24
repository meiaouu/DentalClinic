<?php
$requests = $requests ?? [];
$services = $services ?? [];
$selectedServiceId = $selectedServiceId ?? null;
$sort = $sort ?? 'latest';
$page = $page ?? 1;
$perPage = $perPage ?? 10;
$total = $total ?? 0;
$flash_success = $flash_success ?? null;
$flash_error = $flash_error ?? null;

$totalPages = max(1, (int) ceil($total / $perPage));

ob_start();
?>
<style>



/* COMPLETED ROW STATE */
.request-row-completed td {
    background: #f3f4f6 !important;
    color: #9ca3af !important;
}

.request-row-completed .request-name {
    color: #6b7280 !important;
}

.request-row-completed:hover td {
    background: #f3f4f6 !important;
    box-shadow: none !important;
}

/* Optional: softer look */
.request-row-completed {
    opacity: 0.7;
    cursor: default;
}


.clickable-row {
    cursor: pointer;
    transition: background-color 0.18s ease, box-shadow 0.18s ease;
}

.clickable-row td {
    transition: background-color 0.18s ease;
}

.clickable-row:hover td {
    background: #f8fafc;
}

.clickable-row:focus td {
    background: #f0fdfa;
    outline: none;
}

.request-table tbody tr.clickable-row:hover {
    box-shadow: inset 3px 0 0 #0f766e;
}

.badge-new {
    margin-left: 8px;
    padding: 2px 8px;
    font-size: 11px;
    font-weight: 700;
    border-radius: 999px;
    background: #dcfce7;
    color: #166534;
}




    .request-page {
        display: grid;
        gap: 16px;
    }

    .request-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .request-title {
        margin: 0;
        font-size: 26px;
        font-weight: 800;
        color: #111827;
    }

    .request-subtitle {
        margin: 6px 0 0;
        font-size: 14px;
        color: #6b7280;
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

    .filter-box,
    .list-box {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        overflow: hidden;
    }

    .filter-box {
        padding: 16px;
    }

    .filter-grid {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 12px;
    align-items: end;
}

    .form-group {
        display: grid;
        gap: 6px;
    }

    .form-group label {
        font-size: 13px;
        font-weight: 700;
        color: #374151;
    }

    .form-group select {
        width: 100%;
        height: 42px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 0 12px;
        font-size: 14px;
        background: #ffffff;
        outline: none;
    }

    .filter-btn {
        height: 42px;
        border: none;
        border-radius: 10px;
        padding: 0 16px;
        background: #111827;
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
    }

    .request-table {
        width: 100%;
        border-collapse: collapse;
    }

    .request-table th {
        text-align: left;
        padding: 14px 16px;
        font-size: 12px;
        font-weight: 800;
        color: #6b7280;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        text-transform: uppercase;
        letter-spacing: .03em;
    }

    .request-table td {
        padding: 14px 16px;
        font-size: 14px;
        color: #374151;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
    }

    .request-table tr:last-child td {
        border-bottom: none;
    }

    .request-name {
        font-weight: 700;
        color: #111827;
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

    .status-pill.confirmed {
        background: #d1fae5;
        color: #065f46;
    }

    .status-pill.rejected,
    .status-pill.cancelled {
        background: #fee2e2;
        color: #b91c1c;
    }

    .view-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 34px;
        padding: 0 12px;
        border-radius: 8px;
        background: #0f9d8a;
        color: #ffffff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
    }

    .empty-box {
        padding: 24px 16px;
        font-size: 14px;
        color: #6b7280;
        text-align: center;
    }

    .pagination {
        display: flex;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 4px;
    }

    .pagination a,
    .pagination span {
        min-width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        padding: 0 10px;
    }

    .pagination .active {
        background: #111827;
        border-color: #111827;
        color: #ffffff;
    }

    @media (max-width: 900px) {
        .filter-grid {
            grid-template-columns: 1fr;
        }

        .list-box {
            overflow-x: auto;
        }

        .request-table {
            min-width: 760px;
        }
    }
</style>

<div class="request-page">

    <?php if ($flash_success): ?>
        <div class="flash-box success"><?= htmlspecialchars($flash_success, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($flash_error): ?>
        <div class="flash-box error"><?= htmlspecialchars($flash_error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

  <section class="filter-box">
    <form method="GET" action="/DentalClinic/public/staff/appointment-requests" id="requestFilterForm">
        <div class="filter-grid">
            <div class="form-group">
                <label for="service_id">Service</label>
                <select name="service_id" id="service_id" data-auto-filter="1">
                    <option value="">All Services</option>
                    <?php foreach ($services as $service): ?>
                        <option value="<?= (int) $service['service_id'] ?>" <?= ((int) $selectedServiceId === (int) $service['service_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($service['service_name'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="sort">Sort</label>
                <select name="sort" id="sort" data-auto-filter="1">
                    <option value="latest" <?= $sort === 'latest' ? 'selected' : '' ?>>Latest</option>
                    <option value="oldest" <?= $sort === 'oldest' ? 'selected' : '' ?>>Oldest</option>
                </select>
            </div>
        </div>
    </form>
</section>

    <section class="list-box">
    <?php if (empty($requests)): ?>
        <div class="empty-box">No appointment requests found.</div>
    <?php else: ?>
        <table class="request-table">
            <thead>
                <tr>
                    <th>Request Code</th>
                    <th>Patient</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $request): ?>
                    <?php
                        $requestName = trim((string) (
                            (!empty($request['patient_first_name']) ? $request['patient_first_name'] : ($request['guest_first_name'] ?? ''))
                            . ' ' .
                            (!empty($request['patient_last_name']) ? $request['patient_last_name'] : ($request['guest_last_name'] ?? ''))
                        ));

                        $requestStatus = (string) ($request['request_status'] ?? 'pending');
                        $isNew = empty($request['patient_id']) || !empty($request['is_guest']);
                    ?>
                   <tr
    class="clickable-row"
    data-href="/DentalClinic/public/staff/appointment-requests/show?id=<?= (int) $request['request_id'] ?>"
    tabindex="0"
    role="link"
>
                        <td><?= htmlspecialchars($request['request_code'], ENT_QUOTES, 'UTF-8') ?></td>

                        <td class="request-name">
                            <?= htmlspecialchars($requestName, ENT_QUOTES, 'UTF-8') ?>

                            <?php if ($isNew): ?>
                                <span class="badge-new">Guest</span>
                            <?php endif; ?>
                        </td>

                        <td><?= htmlspecialchars($request['service_name'] ?? 'Unknown', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($request['preferred_date'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($request['preferred_start_time'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <span class="status-pill <?= htmlspecialchars($requestStatus, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars(str_replace('_', ' ', $requestStatus), ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

    <?php if ($totalPages > 1): ?>
        <nav class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i === $page): ?>
                    <span class="active"><?= $i ?></span>
                <?php else: ?>
                    <a href="/DentalClinic/public/staff/appointment-requests?page=<?= $i ?>&sort=<?= urlencode($sort) ?><?= $selectedServiceId ? '&service_id=' . (int) $selectedServiceId : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endif; ?>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rows = document.querySelectorAll('.clickable-row');
    const filterForm = document.getElementById('requestFilterForm');
    const autoFilterFields = document.querySelectorAll('[data-auto-filter="1"]');

    rows.forEach(function (row) {
        row.addEventListener('click', function () {
            const href = row.getAttribute('data-href');
            if (href) {
                window.location.href = href;
            }
        });

        row.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                const href = row.getAttribute('data-href');
                if (href) {
                    window.location.href = href;
                }
            }
        });
    });

    autoFilterFields.forEach(function (field) {
        field.addEventListener('change', function () {
            if (filterForm) {
                filterForm.submit();
            }
        });
    });
});
</script>
<?php
$staffContent = ob_get_clean();
$pageTitle = 'Appointment Requests';
require __DIR__ . '/../layouts/app.php';