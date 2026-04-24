<?php

use App\Core\Csrf;

$errors = $errors ?? [];
$old = $old ?? [];

ob_start();
?>
<div class="auth-page">
    <div class="auth-hero">
        <div class="auth-hero-inner">
            <div class="auth-badge">Dental Clinic Appointment System</div>
            <h2 class="auth-title">Welcome back to your clinic portal</h2>
            <p class="auth-copy">
                Access appointments, patient records, clinic messages, and daily workflow tools in one secure system.
            </p>
        </div>
    </div>

    <div class="auth-panel">
        <div class="auth-card">
            <h1>Login</h1>
            <p class="auth-subtitle">
                Sign in using your username or email and continue to your clinic dashboard.
            </p>

            <?php if (!empty($errors['login'])): ?>
                <div class="error-box"><?= htmlspecialchars((string) $errors['login'][0], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="POST" action="/DentalClinic/public/login">
                <?= Csrf::inputField(); ?>

                <div class="form-group">
                    <label for="login">Username or Email</label>
                    <input
                        type="text"
                        id="login"
                        name="login"
                        value="<?= htmlspecialchars((string) ($old['login'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                    >
                </div>

                <button type="submit">Login</button>
            </form>

            <div class="form-footer">
                Don’t have an account?
                <a class="muted-link" href="/DentalClinic/public/register">Create one here</a>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = 'Login';
require __DIR__ . '/../layouts/main.php';