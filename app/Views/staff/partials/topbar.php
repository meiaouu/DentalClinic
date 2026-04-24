<?php
$authUser = $authUser ?? (\App\Core\Auth::user() ?? null);

$displayName = trim((string) (
    ($authUser['first_name'] ?? '') . ' ' . ($authUser['last_name'] ?? '')
));

$roleName = (string) ($authUser['role_name'] ?? 'staff');
?>
<header class="staff-topbar">
    <div>
        <h2 class="staff-topbar-title"><?= htmlspecialchars((string) $pageTitle, ENT_QUOTES, 'UTF-8') ?></h2>
    </div>

    <div class="staff-topbar-user">
        <div class="staff-user-pill">
            <?= htmlspecialchars($displayName !== '' ? $displayName : 'Staff User', ENT_QUOTES, 'UTF-8') ?>
            ·
            <?= htmlspecialchars(ucfirst($roleName), ENT_QUOTES, 'UTF-8') ?>
        </div>

        <form method="POST" action="/DentalClinic/public/logout" style="margin:0;">
            <?= \App\Core\Csrf::inputField(); ?>
            <button type="submit" class="staff-logout-btn">Logout</button>
        </form>
    </div>
</header>