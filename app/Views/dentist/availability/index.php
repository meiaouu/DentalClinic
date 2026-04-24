<?php
use App\Core\Csrf;

$dentist = $dentist ?? [];
$schedules = $schedules ?? [];
$unavailableDates = $unavailableDates ?? [];
$dateOverrides = $dateOverrides ?? [];
$monthlyUnavailableDates = $monthlyUnavailableDates ?? [];
$monthlyDateOverrides = $monthlyDateOverrides ?? [];
$dayLabels = $dayLabels ?? [];
$summary = $summary ?? [];
$calendarMonth = $calendarMonth ?? date('Y-m');
$flash_success = $flash_success ?? null;
$flash_error = $flash_error ?? null;

$base = '/DentalClinic/public';

$currentMonthDate = DateTime::createFromFormat('Y-m', $calendarMonth) ?: new DateTime(date('Y-m-01'));
$monthTitle = $currentMonthDate->format('F Y');

$prevMonth = (clone $currentMonthDate)->modify('-1 month')->format('Y-m');
$nextMonth = (clone $currentMonthDate)->modify('+1 month')->format('Y-m');

$startOfMonth = (clone $currentMonthDate)->modify('first day of this month');
$endOfMonth = (clone $currentMonthDate)->modify('last day of this month');

$calendarStart = clone $startOfMonth;
$dayOfWeekIndex = (int) $calendarStart->format('w');
if ($dayOfWeekIndex > 0) {
    $calendarStart->modify('-' . $dayOfWeekIndex . ' day');
}

$calendarEnd = clone $endOfMonth;
$endDayIndex = (int) $calendarEnd->format('w');
if ($endDayIndex < 6) {
    $calendarEnd->modify('+' . (6 - $endDayIndex) . ' day');
}

$today = date('Y-m-d');
$weeks = [];
$cursor = clone $calendarStart;

while ($cursor <= $calendarEnd) {
    $week = [];

    for ($i = 0; $i < 7; $i++) {
        $week[] = clone $cursor;
        $cursor->modify('+1 day');
    }

    $weeks[] = $week;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function scheduleRowValue(array $row, string $key, $default = '')
{
    return $row[$key] ?? $default;
}

function getCalendarStatus(string $date, array $weeklySchedules, array $overrideMap, array $unavailableMap, string $today): array
{
    if ($date < $today) {
        return [
            'status' => 'past',
            'label' => 'Past Date',
            'class' => 'is-past',
            'start_time' => null,
            'end_time' => null,
        ];
    }

    if (isset($overrideMap[$date])) {
        $override = $overrideMap[$date];
        $isAvailable = (int) ($override['is_available'] ?? 0) === 1;
        $start = $override['start_time'] ?? null;
        $end = $override['end_time'] ?? null;

        if (!$isAvailable) {
            return [
                'status' => 'unavailable',
                'label' => 'Unavailable',
                'class' => 'is-unavailable',
                'start_time' => null,
                'end_time' => null,
            ];
        }

        if (!empty($start) && !empty($end)) {
            $duration = strtotime($date . ' ' . $end) - strtotime($date . ' ' . $start);
            $hours = $duration / 3600;

            if ($hours > 0 && $hours <= 5) {
                return [
                    'status' => 'half_day',
                    'label' => 'Half Day',
                    'class' => 'is-half',
                    'start_time' => $start,
                    'end_time' => $end,
                ];
            }
        }

        return [
            'status' => 'available',
            'label' => 'Available',
            'class' => 'is-available',
            'start_time' => $start,
            'end_time' => $end,
        ];
    }

    if (isset($unavailableMap[$date])) {
        $block = $unavailableMap[$date];
        $start = $block['start_time'] ?? null;
        $end = $block['end_time'] ?? null;

        if (!empty($start) && !empty($end)) {
            return [
                'status' => 'half_day',
                'label' => 'Half Day',
                'class' => 'is-half',
                'start_time' => $start,
                'end_time' => $end,
            ];
        }

        return [
            'status' => 'unavailable',
            'label' => 'Unavailable',
            'class' => 'is-unavailable',
            'start_time' => null,
            'end_time' => null,
        ];
    }

    $dayOfWeek = (int) date('w', strtotime($date));
    $weekly = $weeklySchedules[$dayOfWeek] ?? null;

    if ($weekly && (int) ($weekly['is_available'] ?? 0) === 1) {
        $start = $weekly['start_time'] ?? null;
        $end = $weekly['end_time'] ?? null;

        if (!empty($start) && !empty($end)) {
            $duration = strtotime($date . ' ' . $end) - strtotime($date . ' ' . $start);
            $hours = $duration / 3600;

            if ($hours > 0 && $hours <= 5) {
                return [
                    'status' => 'half_day',
                    'label' => 'Half Day',
                    'class' => 'is-half',
                    'start_time' => $start,
                    'end_time' => $end,
                ];
            }
        }

        return [
            'status' => 'available',
            'label' => 'Available',
            'class' => 'is-available',
            'start_time' => $start,
            'end_time' => $end,
        ];
    }

    return [
        'status' => 'unavailable',
        'label' => 'Unavailable',
        'class' => 'is-unavailable',
        'start_time' => null,
        'end_time' => null,
    ];
}

$availableDaysCount = 0;
$halfDaysCount = 0;
$unavailableDaysCount = 0;
$nextAvailableDate = null;

foreach ($weeks as $week) {
    foreach ($week as $dateObj) {
        $dateKey = $dateObj->format('Y-m-d');
        if ($dateObj->format('Y-m') !== $calendarMonth) {
            continue;
        }

        $status = getCalendarStatus($dateKey, $schedules, $monthlyDateOverrides, $monthlyUnavailableDates, $today);

        if ($status['status'] === 'available') {
            $availableDaysCount++;
            if ($nextAvailableDate === null && $dateKey >= $today) {
                $nextAvailableDate = $dateKey;
            }
        } elseif ($status['status'] === 'half_day') {
            $halfDaysCount++;
            if ($nextAvailableDate === null && $dateKey >= $today) {
                $nextAvailableDate = $dateKey;
            }
        } elseif ($status['status'] === 'unavailable') {
            $unavailableDaysCount++;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dentist Availability</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Inter, Arial, Helvetica, sans-serif;
            background: #f5f7fb;
            color: #243147;
        }

        .availability-layout {
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        .availability-main {
            flex: 1;
            min-width: 0;
            background: #f5f7fb;
        }

        .availability-topbar {
            height: 64px;
            background: #ffffff;
            border-bottom: 1px solid #e3e8ef;
            display: flex;
            align-items: center;
            padding: 0 18px;
        }

        .availability-topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .menu-icon {
            width: 24px;
            height: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #718096;
        }

        .menu-icon svg {
            width: 18px;
            height: 18px;
        }

        .page-title {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #2d3b50;
        }

        .availability-content {
            padding: 10px;
        }

        .flash-wrap {
            margin-bottom: 10px;
        }

        .flash {
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .flash.success {
            background: #edf8ee;
            color: #166534;
            border: 1px solid #cfe7d1;
        }

        .flash.error {
            background: #fceeee;
            color: #991b1b;
            border: 1px solid #efcdcd;
        }

        .shell-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 320px;
            gap: 12px;
            align-items: start;
        }

        .left-stack {
            display: grid;
            gap: 10px;
            min-width: 0;
        }

        .sidebar-stack {
            display: grid;
            gap: 10px;
            min-width: 0;
        }

        .card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
        }

        .summary-card {
            padding: 10px 12px;
        }

        .summary-title {
            margin: 0 0 10px;
            font-size: 13px;
            font-weight: 700;
            color: #22324a;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px;
        }

        .summary-box {
            border-radius: 10px;
            border: 1px solid #e4e8ef;
            padding: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
            min-height: 60px;
        }

        .summary-box.green {
            background: #eef8ee;
            border-color: #d6e8d7;
        }

        .summary-box.yellow {
            background: #fbf4de;
            border-color: #eadcae;
        }

        .summary-box.red {
            background: #fceeee;
            border-color: #f0d1d1;
        }

        .summary-box.blue {
            background: #eef5ff;
            border-color: #d6e4fb;
        }

        .summary-icon {
            width: 24px;
            height: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .summary-icon svg {
            width: 16px;
            height: 16px;
        }

        .summary-icon.green { color: #1ea34a; }
        .summary-icon.yellow { color: #d29a00; }
        .summary-icon.red { color: #e04343; }
        .summary-icon.blue { color: #2f6fdb; }

        .summary-number {
            font-size: 14px;
            font-weight: 800;
            color: #22324a;
            line-height: 1.1;
        }

        .summary-label-text {
            margin-top: 2px;
            font-size: 10px;
            color: #334155;
        }

        .calendar-card {
            padding: 10px;
            overflow: hidden;
        }

        .calendar-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 4px 4px 10px;
            border-bottom: 1px solid #edf2f7;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }

        .calendar-toolbar-left,
        .calendar-toolbar-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .nav-square {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid #d7dee8;
            background: #ffffff;
            color: #334155;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .nav-square svg {
            width: 15px;
            height: 15px;
        }

        .month-heading {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 700;
            color: #22324a;
            margin-left: 2px;
        }

        .month-heading svg {
            width: 16px;
            height: 16px;
            color: #8b97a8;
        }

        .toolbar-button,
        .toolbar-button-primary {
            min-height: 32px;
            padding: 0 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid #d7dee8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            cursor: pointer;
        }

        .toolbar-button {
            background: #ffffff;
            color: #334155;
        }

        .toolbar-button-primary {
            background: #2f6fdb;
            color: #ffffff;
            border-color: #2f6fdb;
            gap: 6px;
        }

        .toolbar-button-primary svg {
            width: 14px;
            height: 14px;
        }

        .calendar-wrap {
            width: 100%;
            overflow: hidden;
        }

        .calendar-inner {
            width: 100%;
            min-width: 0;
        }

        .calendar-weekdays,
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 5px;
        }

        .calendar-weekdays {
            margin-bottom: 6px;
            padding: 0 2px;
        }

        .weekday {
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            color: #1f2937;
            padding: 2px 0 4px;
        }

        .day-card {
            min-height: 66px;
            border-radius: 8px;
            border: 1px solid #dbe5dc;
            padding: 6px;
            cursor: pointer;
            transition: 0.16s ease;
            outline: none;
            text-align: left;
            position: relative;
            width: 100%;
            min-width: 0;
            background: #fff;
            overflow: visible;
        }

        .day-card:hover:not(.disabled-card) {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
        }

        .day-card.selected {
            border-color: #3b82f6;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.15);
        }

        .day-card.disabled-card {
            cursor: default;
        }

        .day-card.other-month {
            background: #f3f4f6;
            border-color: #dfe3e8;
            color: #9aa4b2;
        }

        .day-card.is-available {
            background: #edf8ee;
            border-color: #cfe7d1;
        }

        .day-card.is-half {
            background: #fbf3dd;
            border-color: #ead9a4;
        }

        .day-card.is-unavailable {
            background: #fdf0f0;
            border-color: #efcdcd;
        }

        .day-card.is-past {
            background: #f3f4f6;
            border-color: #e5e7eb;
            color: #9ca3af;
        }

        .day-number {
            font-size: 13px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 6px;
        }

        .day-card.other-month .day-number,
        .day-card.is-past .day-number {
            color: #8a94a3;
        }

        .day-status {
            font-size: 11px;
            font-weight: 600;
            line-height: 1.3;
        }

        .status-available { color: #138a3d; }
        .status-half { color: #c37f00; }
        .status-unavailable { color: #e04343; }
        .status-past { color: #9ca3af; }

        .day-icon {
            margin-top: 5px;
            display: flex;
            justify-content: center;
        }

        .day-icon svg {
            width: 12px;
            height: 12px;
        }

        .icon-half { color: #f0b90b; }
        .icon-unavailable { color: #ef4444; }

        .calendar-action-popup {
    position: fixed;
    z-index: 1000;
    width: 190px;
}

.calendar-action-popup-inner {
    background: #ffffff;
    border: 1px solid #dbe3ee;
    border-radius: 10px;
    box-shadow: 0 10px 22px rgba(15, 23, 42, 0.12);
    padding: 8px;
    display: grid;
    gap: 6px;
}

.calendar-action-popup-title {
    font-size: 11px;
    font-weight: 700;
    color: #334155;
    padding: 2px 2px 6px;
    border-bottom: 1px solid #edf2f7;
    margin-bottom: 2px;
}

.mini-action-form {
    margin: 0;
}

.mini-action-btn {
    width: 100%;
    min-height: 30px;
    border-radius: 8px;
    border: 1px solid transparent;
    padding: 0 10px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    text-align: left;
}

.mini-action-btn.available {
    background: #edf8ee;
    border-color: #8fce9a;
    color: #16853b;
}

.mini-action-btn.unavailable {
    background: #fceeee;
    border-color: #f0b6b6;
    color: #e13c3c;
}

.mini-action-btn.morning,
.mini-action-btn.afternoon {
    background: #fbf4de;
    border-color: #e2c767;
    color: #bf7f00;
}

        .mini-action-form {
            margin: 0;
        }

        .mini-action-btn {
            width: 100%;
            min-height: 30px;
            border-radius: 8px;
            border: 1px solid transparent;
            padding: 0 10px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            text-align: left;
        }

        .mini-action-btn.available {
            background: #edf8ee;
            border-color: #8fce9a;
            color: #16853b;
        }

        .mini-action-btn.unavailable {
            background: #fceeee;
            border-color: #f0b6b6;
            color: #e13c3c;
        }

        .mini-action-btn.morning,
        .mini-action-btn.afternoon {
            background: #fbf4de;
            border-color: #e2c767;
            color: #bf7f00;
        }

        .legend-row {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            padding: 10px 4px 2px;
        }

        .legend-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #667085;
            font-size: 11px;
        }

        .legend-dot {
            width: 9px;
            height: 9px;
            border-radius: 999px;
        }

        .dot-green { background: #73d27d; }
        .dot-yellow { background: #f0c529; }
        .dot-red { background: #ef5a54; }
        .dot-gray { background: #d1d5db; }

        .weekly-card {
            padding: 12px;
        }

        .weekly-form {
            margin: 0;
        }

        .weekly-title {
            margin: 0 0 10px;
            font-size: 13px;
            font-weight: 700;
            color: #22324a;
        }

        .weekly-table {
            width: 100%;
            border-collapse: collapse;
        }

        .weekly-table th,
        .weekly-table td {
            padding: 10px 0;
            border-bottom: 1px solid #edf2f7;
            text-align: left;
            font-size: 12px;
            vertical-align: middle;
        }

        .weekly-table th {
            font-size: 11px;
            font-weight: 700;
            color: #667085;
            text-transform: uppercase;
        }

        .weekly-day-name {
            color: #475467;
            font-weight: 600;
        }

        .switch-btn {
            position: relative;
            width: 34px;
            height: 20px;
            border-radius: 999px;
            border: none;
            cursor: pointer;
            background: #d1d5db;
            padding: 0;
            transition: background 0.18s ease;
            display: inline-block;
            vertical-align: middle;
        }

        .switch-btn::after {
            content: '';
            width: 14px;
            height: 14px;
            border-radius: 999px;
            background: #fff;
            position: absolute;
            top: 3px;
            left: 3px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.14);
            transition: left 0.18s ease;
        }

        .switch-btn.on {
            background: #2fb344;
        }

        .switch-btn.on::after {
            left: 17px;
        }

        .weekly-time-input {
            width: 82px;
            min-height: 32px;
            padding: 6px 8px;
            border: 1px solid #d6dde7;
            border-radius: 8px;
            background: #fff;
            font-size: 12px;
            color: #1f2937;
        }

        .weekly-time-text {
            color: #243147;
            font-weight: 500;
            font-size: 12px;
        }

        .weekly-time-dash {
            color: #98a2b3;
            font-size: 12px;
        }

        .weekly-row .weekly-status-select,
        .weekly-row .weekly-time-input {
            display: none;
        }

        .weekly-row .weekly-time-text,
        .weekly-row .weekly-time-dash {
            display: inline;
        }

        .weekly-row.editing .weekly-status-select,
        .weekly-row.editing .weekly-time-input {
            display: inline-block;
        }

        .weekly-row.editing .weekly-time-text,
        .weekly-row.editing .weekly-time-dash {
            display: none;
        }

        .weekly-row .weekly-inline-save {
            display: none;
        }

        .weekly-row.editing .weekly-inline-save {
            display: inline-block;
        }

        .weekly-row.editing .weekly-inline-edit {
            display: none;
        }

        .weekly-status-select {
            min-height: 32px;
            padding: 6px 8px;
            border: 1px solid #d6dde7;
            border-radius: 8px;
            background: #fff;
            font-size: 12px;
            color: #1f2937;
            width: 90px;
        }

        .weekly-action-btn {
            min-height: 28px;
            padding: 0 10px;
            border-radius: 8px;
            border: 1px solid #d6dde7;
            background: #ffffff;
            color: #2f6fdb;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .weekly-action-btn.save {
            background: #2f6fdb;
            border-color: #2f6fdb;
            color: #ffffff;
        }

        .weekly-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 10px;
        }

        .edit-schedule-btn {
            min-height: 34px;
            padding: 0 12px;
            border-radius: 8px;
            border: 1px solid #d6dde7;
            background: #ffffff;
            color: #2f6fdb;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .edit-schedule-btn svg {
            width: 13px;
            height: 13px;
        }

        .save-weekly-btn {
            min-height: 34px;
            padding: 0 12px;
            border-radius: 8px;
            border: none;
            background: #2f6fdb;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: none;
        }

        .save-weekly-btn.show {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 1280px) {
            .shell-grid {
                grid-template-columns: 1fr;
            }

            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 900px) {
            .availability-layout {
                flex-direction: column;
            }

            .availability-topbar {
                padding: 0 16px;
            }

            .availability-content {
                padding: 10px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .weekly-time-input,
            .weekly-status-select {
                width: 100%;
            }
        }
    </style>
</head>
<body>
<div class="availability-layout">
    <?php require __DIR__ . '/../partials/sidebar.php'; ?>


    <div class="availability-main">
        <?php
$pageTitle = 'Dentist Availability';
include __DIR__ . '/../partials/topbar.php';
?>


        <div class="availability-content">
            <div class="flash-wrap">
                <?php if ($flash_success): ?>
                    <div class="flash success"><?= e($flash_success) ?></div>
                <?php endif; ?>

                <?php if ($flash_error): ?>
                    <div class="flash error"><?= e($flash_error) ?></div>
                <?php endif; ?>
            </div>

            <div class="shell-grid">
                <div class="left-stack">
                    <section class="card summary-card">
                        <h2 class="summary-title">Availability Summary</h2>

                        <div class="summary-grid">
                            <div class="summary-box green">
                                <div class="summary-icon green">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="5" width="18" height="16" rx="2"></rect>
                                        <path d="M16 3v4M8 3v4M3 10h18M9 15l2 2 4-4"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="summary-number"><?= (int) $availableDaysCount ?></div>
                                    <div class="summary-label-text">Available Days</div>
                                </div>
                            </div>

                            <div class="summary-box yellow">
                                <div class="summary-icon yellow">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="4"></circle>
                                        <path d="M12 2v3M12 19v3M4.93 4.93l2.12 2.12M16.95 16.95l2.12 2.12M2 12h3M19 12h3M4.93 19.07l2.12-2.12M16.95 7.05l2.12-2.12"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="summary-number"><?= (int) $halfDaysCount ?></div>
                                    <div class="summary-label-text">Half Day(s)</div>
                                </div>
                            </div>

                            <div class="summary-box red">
                                <div class="summary-icon red">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="9"></circle>
                                        <path d="M15 9l-6 6M9 9l6 6"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="summary-number"><?= (int) $unavailableDaysCount ?></div>
                                    <div class="summary-label-text">Unavailable Days</div>
                                </div>
                            </div>

                            <div class="summary-box blue">
                                <div class="summary-icon blue">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="5" width="18" height="16" rx="2"></rect>
                                        <path d="M16 3v4M8 3v4M3 10h18"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="summary-number" style="font-size:14px;line-height:1.3;">
                                        <?= $nextAvailableDate ? e(date('F j, Y', strtotime($nextAvailableDate))) : '—' ?>
                                    </div>
                                    <div class="summary-label-text">Next Available Date</div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="card calendar-card">
                        <div class="calendar-toolbar">
                            <div class="calendar-toolbar-left">
                                <a class="nav-square" href="<?= e($base . '/dentist/availability?month=' . $prevMonth) ?>">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M15 18l-6-6 6-6"></path>
                                    </svg>
                                </a>

                                <a class="nav-square" href="<?= e($base . '/dentist/availability?month=' . $nextMonth) ?>">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M9 18l6-6-6-6"></path>
                                    </svg>
                                </a>

                                <div class="month-heading">
                                    <span><?= e($monthTitle) ?></span>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="5" width="18" height="16" rx="2"></rect>
                                        <path d="M16 3v4M8 3v4M3 10h18"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="calendar-wrap">
                            <div class="calendar-inner">
                                <div class="calendar-weekdays">
                                    <?php foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $dayHead): ?>
                                        <div class="weekday"><?= e($dayHead) ?></div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="calendar-grid">
                                    <?php foreach ($weeks as $week): ?>
                                        <?php foreach ($week as $dateObj): ?>
                                            <?php
                                                $dateKey = $dateObj->format('Y-m-d');
                                                $isOtherMonth = $dateObj->format('Y-m') !== $calendarMonth;
                                                $status = getCalendarStatus($dateKey, $schedules, $monthlyDateOverrides, $monthlyUnavailableDates, $today);
                                                $statusClass = match ($status['status']) {
                                                    'available' => 'status-available',
                                                    'half_day' => 'status-half',
                                                    'unavailable' => 'status-unavailable',
                                                    default => 'status-past',
                                                };
                                                $isDisabled = ($dateKey < $today || $isOtherMonth);
                                            ?>
                                            <div
                                                class="day-card <?= e($status['class']) ?><?= $isOtherMonth ? ' other-month' : '' ?><?= $isDisabled ? ' disabled-card' : '' ?>"
                                                data-date="<?= e($dateKey) ?>"
                                                <?= $isDisabled ? 'data-disabled="1"' : '' ?>
                                            >
                                                <div class="day-number"><?= e($dateObj->format('j')) ?></div>
                                                <div class="day-status <?= e($statusClass) ?>"><?= e($status['label']) ?></div>

                                                <?php if ($status['status'] === 'half_day'): ?>
                                                    <div class="day-icon">
                                                        <svg class="icon-half" viewBox="0 0 24 24" fill="currentColor">
                                                            <path d="M12 18a6 6 0 1 0 0-12 6 6 0 0 0 0 12Zm0-16v3m0 14v3m10-10h-3M5 12H2m16.95 6.95-2.12-2.12M7.17 7.17 5.05 5.05m0 13.9 2.12-2.12m9.66-9.66 2.12-2.12"></path>
                                                        </svg>
                                                    </div>
                                                <?php elseif ($status['status'] === 'unavailable'): ?>
                                                    <div class="day-icon">
                                                        <svg class="icon-unavailable" viewBox="0 0 24 24" fill="currentColor">
                                                            <path d="M12 22C6.48 22 2 17.52 2 12S6.48 2 12 2s10 4.48 10 10-4.48 10-10 10Zm-3.7-6.3 7.4-7.4-1.4-1.4-7.4 7.4 1.4 1.4Zm7.4 0 1.4-1.4-7.4-7.4-1.4 1.4 7.4 7.4Z"></path>
                                                        </svg>
                                                    </div>
                                                <?php elseif ($status['status'] === 'past'): ?>
                                                    <div class="day-icon">
                                                        <span style="color:#98a2b3;font-size:14px;">—</span>
                                                    </div>
                                                <?php endif; ?>

                                                
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <div class="legend-row">
                            <div class="legend-item"><span class="legend-dot dot-green"></span> Available</div>
                            <div class="legend-item"><span class="legend-dot dot-yellow"></span> Half Day</div>
                            <div class="legend-item"><span class="legend-dot dot-red"></span> Unavailable</div>
                            <div class="legend-item"><span class="legend-dot dot-gray"></span> Past Date</div>
                        </div>

                        <div id="calendarActionPopup" class="calendar-action-popup" hidden>
    <div class="calendar-action-popup-inner">
        <div class="calendar-action-popup-title" id="calendarActionPopupTitle">Set availability</div>

        <form method="POST" action="<?= e($base . '/dentist/availability/override/store') ?>" class="mini-action-form">
            <input type="hidden" name="_csrf_token" value="<?= e(Csrf::token()) ?>">
            <input type="hidden" name="month" value="<?= e($calendarMonth) ?>">
            <input type="hidden" name="override_date" class="popup-override-date">
            <input type="hidden" name="is_available" value="1">
            <input type="hidden" name="availability_mode" value="full_day">
            <input type="hidden" name="start_time" value="">
            <input type="hidden" name="end_time" value="">
            <input type="hidden" name="reason" value="Marked as available from calendar popup">
            <button type="submit" class="mini-action-btn available">Mark Available</button>
        </form>

        <form method="POST" action="<?= e($base . '/dentist/availability/override/store') ?>" class="mini-action-form">
            <input type="hidden" name="_csrf_token" value="<?= e(Csrf::token()) ?>">
            <input type="hidden" name="month" value="<?= e($calendarMonth) ?>">
            <input type="hidden" name="override_date" class="popup-override-date">
            <input type="hidden" name="is_available" value="0">
            <input type="hidden" name="availability_mode" value="full_day">
            <input type="hidden" name="start_time" value="">
            <input type="hidden" name="end_time" value="">
            <input type="hidden" name="reason" value="Marked as unavailable from calendar popup">
            <button type="submit" class="mini-action-btn unavailable">Mark Unavailable</button>
        </form>

        <form method="POST" action="<?= e($base . '/dentist/availability/override/store') ?>" class="mini-action-form">
            <input type="hidden" name="_csrf_token" value="<?= e(Csrf::token()) ?>">
            <input type="hidden" name="month" value="<?= e($calendarMonth) ?>">
            <input type="hidden" name="override_date" class="popup-override-date">
            <input type="hidden" name="is_available" value="1">
            <input type="hidden" name="availability_mode" value="morning">
            <input type="hidden" name="start_time" value="">
            <input type="hidden" name="end_time" value="">
            <input type="hidden" name="reason" value="Marked as morning half day from calendar popup">
            <button type="submit" class="mini-action-btn morning">Half Day Morning</button>
        </form>

        <form method="POST" action="<?= e($base . '/dentist/availability/override/store') ?>" class="mini-action-form">
            <input type="hidden" name="_csrf_token" value="<?= e(Csrf::token()) ?>">
            <input type="hidden" name="month" value="<?= e($calendarMonth) ?>">
            <input type="hidden" name="override_date" class="popup-override-date">
            <input type="hidden" name="is_available" value="1">
            <input type="hidden" name="availability_mode" value="afternoon">
            <input type="hidden" name="start_time" value="">
            <input type="hidden" name="end_time" value="">
            <input type="hidden" name="reason" value="Marked as afternoon half day from calendar popup">
            <button type="submit" class="mini-action-btn afternoon">Half Day Afternoon</button>
        </form>
    </div>
</div>
                    </section>
                </div>

                <div class="sidebar-stack">
                    <section class="card weekly-card">
                        <h2 class="weekly-title">Weekly Schedule (Default)</h2>

                        <form method="POST" action="<?= e($base . '/dentist/availability/weekly') ?>" class="weekly-form" id="weeklyForm">
                            <input type="hidden" name="_csrf_token" value="<?= e(Csrf::token()) ?>">
                            <input type="hidden" name="month" value="<?= e($calendarMonth) ?>">

                            <table class="weekly-table">
                                <thead>
                                    <tr>
                                        <th>Day</th>
                                        <th>Status</th>
                                        <th>Start</th>
                                        <th>End</th>
                                        <th style="text-align:right;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($dayLabels as $dayIndex => $dayLabel): ?>
                                        <?php
                                            $row = $schedules[$dayIndex] ?? [];
                                            $isAvailable = (int) scheduleRowValue($row, 'is_available', 0) === 1;
                                            $startValue = substr((string) scheduleRowValue($row, 'start_time', ''), 0, 5);
                                            $endValue = substr((string) scheduleRowValue($row, 'end_time', ''), 0, 5);
                                            $displayStart = $startValue !== '' ? date('g:i A', strtotime($startValue)) : '—';
                                            $displayEnd = $endValue !== '' ? date('g:i A', strtotime($endValue)) : '—';
                                            $switchClass = $isAvailable ? 'switch-btn on' : 'switch-btn';
                                        ?>
                                        <tr class="weekly-row" data-day="<?= (int) $dayIndex ?>">
                                            <td class="weekly-day-name"><?= e($dayLabel) ?></td>

                                            <td>
                                                <button
                                                    type="button"
                                                    class="<?= e($switchClass) ?> weekly-switch"
                                                    data-day="<?= (int) $dayIndex ?>"
                                                    aria-label="Toggle <?= e($dayLabel) ?>"
                                                ></button>

                                                <input
                                                    type="hidden"
                                                    name="days[<?= (int) $dayIndex ?>][is_available]"
                                                    value="<?= $isAvailable ? '1' : '0' ?>"
                                                    class="weekly-hidden-status"
                                                    data-day="<?= (int) $dayIndex ?>"
                                                >

                                                <select class="weekly-status-select" data-day="<?= (int) $dayIndex ?>">
                                                    <option value="0" <?= !$isAvailable ? 'selected' : '' ?>>Off</option>
                                                    <option value="1" <?= $isAvailable ? 'selected' : '' ?>>Available</option>
                                                </select>
                                            </td>

                                            <td>
                                                <span class="weekly-time-text"><?= e($displayStart) ?></span>
                                                <span class="weekly-time-dash"><?= $startValue === '' ? '—' : '' ?></span>
                                                <input
                                                    type="time"
                                                    class="weekly-time-input"
                                                    name="days[<?= (int) $dayIndex ?>][start_time]"
                                                    value="<?= e($startValue) ?>"
                                                >
                                            </td>

                                            <td>
                                                <span class="weekly-time-text"><?= e($displayEnd) ?></span>
                                                <span class="weekly-time-dash"><?= $endValue === '' ? '—' : '' ?></span>
                                                <input
                                                    type="time"
                                                    class="weekly-time-input"
                                                    name="days[<?= (int) $dayIndex ?>][end_time]"
                                                    value="<?= e($endValue) ?>"
                                                >
                                            </td>

                                            <td style="text-align:right;">
                                                <button type="button" class="weekly-action-btn weekly-inline-edit">Edit</button>
                                                <button type="button" class="weekly-action-btn save weekly-inline-save">Done</button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                            <div class="weekly-actions">
                                <button type="button" class="edit-schedule-btn" id="toggleWeeklyEditBtn">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M12 20h9"></path>
                                        <path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"></path>
                                    </svg>
                                    Edit Schedule
                                </button>

                                <button type="submit" class="save-weekly-btn" id="saveWeeklyBtn">Save Weekly Schedule</button>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var dayCards = document.querySelectorAll('.day-card[data-date]');
    var toggleWeeklyEditBtn = document.getElementById('toggleWeeklyEditBtn');
    var saveWeeklyBtn = document.getElementById('saveWeeklyBtn');
    var weeklyRows = document.querySelectorAll('.weekly-row');
    var weeklySwitches = document.querySelectorAll('.weekly-switch');

    var calendarActionPopup = document.getElementById('calendarActionPopup');
    var calendarActionPopupTitle = document.getElementById('calendarActionPopupTitle');
    var popupOverrideInputs = document.querySelectorAll('.popup-override-date');

    function closePopup() {
        if (calendarActionPopup) {
            calendarActionPopup.hidden = true;
        }
        dayCards.forEach(function (card) {
            card.classList.remove('selected');
        });
    }

    function openPopupForCard(card) {
        if (!calendarActionPopup) {
            return;
        }

        var date = card.getAttribute('data-date') || '';
        var rect = card.getBoundingClientRect();
var popupWidth = 190;
var popupHeight = 170;
var popupTop = rect.top + window.scrollY + (rect.height / 2) - (popupHeight / 2);
var popupLeft = rect.right + window.scrollX + 10;
var minTop = window.scrollY + 12;
var maxTop = window.scrollY + window.innerHeight - popupHeight - 12;

if (popupTop < minTop) {
    popupTop = minTop;
}

if (popupTop > maxTop) {
    popupTop = maxTop;
}

        if ((popupLeft + popupWidth) > (window.scrollX + window.innerWidth - 12)) {
            popupLeft = rect.left + window.scrollX - popupWidth - 10;
        }

        if (popupLeft < 12) {
            popupLeft = 12;
        }

        popupOverrideInputs.forEach(function (input) {
            input.value = date;
        });

        calendarActionPopupTitle.textContent = '' + date;
        calendarActionPopup.style.top = popupTop + 'px';
        calendarActionPopup.style.left = popupLeft + 'px';
        calendarActionPopup.hidden = false;
    }

    function setRowEditing(row, editing) {
        row.classList.toggle('editing', editing);
    }

    function enableAllRows() {
        weeklyRows.forEach(function (row) {
            setRowEditing(row, true);
        });

        if (saveWeeklyBtn) {
            saveWeeklyBtn.classList.add('show');
        }
    }

    function syncSwitchToHidden(day, value) {
        var hidden = document.querySelector('.weekly-hidden-status[data-day="' + day + '"]');
        var select = document.querySelector('.weekly-status-select[data-day="' + day + '"]');
        var button = document.querySelector('.weekly-switch[data-day="' + day + '"]');

        if (hidden) {
            hidden.value = value;
        }

        if (select) {
            select.value = value;
        }

        if (button) {
            button.classList.toggle('on', value === '1');
        }
    }

    dayCards.forEach(function (card) {
        if (card.getAttribute('data-disabled') === '1') {
            return;
        }

        card.addEventListener('click', function (event) {
            event.stopPropagation();

            var alreadySelected = card.classList.contains('selected');
            closePopup();

            if (!alreadySelected) {
                card.classList.add('selected');
                openPopupForCard(card);
            }
        });
    });

    document.addEventListener('click', function (event) {
        if (calendarActionPopup && !event.target.closest('#calendarActionPopup') && !event.target.closest('.day-card')) {
            closePopup();
        }
    });

    window.addEventListener('resize', function () {
        closePopup();
    });

    window.addEventListener('scroll', function () {
        closePopup();
    });

    if (toggleWeeklyEditBtn) {
        toggleWeeklyEditBtn.addEventListener('click', function () {
            enableAllRows();
        });
    }

    weeklyRows.forEach(function (row) {
        var editBtn = row.querySelector('.weekly-inline-edit');
        var doneBtn = row.querySelector('.weekly-inline-save');
        var select = row.querySelector('.weekly-status-select');

        if (editBtn) {
            editBtn.addEventListener('click', function () {
                setRowEditing(row, true);
                if (saveWeeklyBtn) {
                    saveWeeklyBtn.classList.add('show');
                }
            });
        }

        if (doneBtn) {
            doneBtn.addEventListener('click', function () {
                if (select) {
                    var day = select.getAttribute('data-day');
                    syncSwitchToHidden(day, select.value);
                }
                row.classList.remove('editing');
            });
        }

        if (select) {
            select.addEventListener('change', function () {
                var day = select.getAttribute('data-day');
                syncSwitchToHidden(day, select.value);
            });
        }
    });

    weeklySwitches.forEach(function (switchBtn) {
        switchBtn.addEventListener('click', function () {
            var day = switchBtn.getAttribute('data-day');
            var row = document.querySelector('.weekly-row[data-day="' + day + '"]');
            var hidden = document.querySelector('.weekly-hidden-status[data-day="' + day + '"]');
            var currentValue = hidden ? hidden.value : '0';
            var nextValue = currentValue === '1' ? '0' : '1';

            syncSwitchToHidden(day, nextValue);

            if (row) {
                setRowEditing(row, true);
            }

            if (saveWeeklyBtn) {
                saveWeeklyBtn.classList.add('show');
            }
        });
    });
})();
</script>
</body>
</html>