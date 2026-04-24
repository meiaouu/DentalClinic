<?php
$authUser = $authUser ?? (\App\Core\Auth::user() ?? null);

$displayName = trim((string) (
    ($authUser['first_name'] ?? '') . ' ' . ($authUser['last_name'] ?? '')
));

$roleName = (string) ($authUser['role_name'] ?? 'dentist');
?>

<style>
    .dentist-topbar {
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        padding: 18px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    .dentist-topbar-title {
        margin: 0;
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }

    .dentist-topbar-copy {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .dentist-topbar-user {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .dentist-user-pill {
        padding: 10px 14px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #0f172a;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.2;
    }

    .dentist-logout-btn {
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .dentist-logout-btn:hover {
        background: #f8fafc;
    }

    @media (max-width: 768px) {
        .dentist-topbar {
            padding: 16px;
        }

        .dentist-topbar-title {
            font-size: 20px;
        }

        .dentist-topbar-user {
            width: 100%;
            justify-content: flex-start;
        }
    }
</style>

<header class="dentist-topbar">
    <div>
        <h2 class="dentist-topbar-title"><?= htmlspecialchars((string) $pageTitle, ENT_QUOTES, 'UTF-8') ?></h2>
    </div>

    <div class="dentist-topbar-user">
        <div class="dentist-user-pill">
            <?= htmlspecialchars($displayName !== '' ? $displayName : 'Dentist User', ENT_QUOTES, 'UTF-8') ?>
            ·
            <?= htmlspecialchars(ucfirst($roleName), ENT_QUOTES, 'UTF-8') ?>
        </div>

        <form method="POST" action="/DentalClinic/public/logout" style="margin:0;">
            <?= \App\Core\Csrf::inputField(); ?>
            <button type="submit" class="dentist-logout-btn">Logout</button>
        </form>
    </div>
</header>