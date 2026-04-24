<?php

use App\Core\Csrf;

$errors = $errors ?? [];
$old = $old ?? [];

ob_start();
?>
<div class="auth-page">
    <div class="auth-hero">
        <div class="auth-hero-inner">
            <div class="auth-badge">Patient Registration</div>
            <h2 class="auth-title">Create your clinic account</h2>
            <p class="auth-copy">
                Register once to book appointments faster, manage your dental records, and stay connected with the clinic.
            </p>
        </div>
    </div>

    <div class="auth-panel">
        <div class="auth-card">
            <h1>Register</h1>
            <p class="auth-subtitle">
                Fill in your patient account details below.
            </p>

            <?php if (!empty($errors['register'])): ?>
                <div class="error-box"><?= htmlspecialchars((string) $errors['register'][0], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="POST" action="/DentalClinic/public/register">
                <?= Csrf::inputField(); ?>

                <div class="form-grid two">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="first_name" value="<?= htmlspecialchars((string) ($old['first_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Middle Name</label>
                        <input type="text" name="middle_name" value="<?= htmlspecialchars((string) ($old['middle_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <div class="form-grid two">
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name" value="<?= htmlspecialchars((string) ($old['last_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Sex</label>
                        <select name="sex" required>
                            <option value="">Select</option>
                            <option value="female" <?= (($old['sex'] ?? '') === 'female') ? 'selected' : '' ?>>Female</option>
                            <option value="male" <?= (($old['sex'] ?? '') === 'male') ? 'selected' : '' ?>>Male</option>
                        </select>
                    </div>
                </div>

                <div class="form-grid two">
                    <div class="form-group">
                        <label>Birth Date</label>
                        <input type="date" name="birth_date" value="<?= htmlspecialchars((string) ($old['birth_date'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Civil Status</label>
                        <input type="text" name="civil_status" value="<?= htmlspecialchars((string) ($old['civil_status'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <div class="form-grid two">
                    <div class="form-group">
                        <label>Contact Number</label>
                        <input type="text" name="contact_number" value="<?= htmlspecialchars((string) ($old['contact_number'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Occupation</label>
                        <input type="text" name="occupation" value="<?= htmlspecialchars((string) ($old['occupation'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address"><?= htmlspecialchars((string) ($old['address'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div class="form-grid two">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars((string) ($old['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" value="<?= htmlspecialchars((string) ($old['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                </div>

                <div class="form-grid two">
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" required>
                    </div>
                </div>

                <div class="form-grid two">
                    <div class="form-group">
                        <label>Emergency Contact Name</label>
                        <input type="text" name="emergency_contact_name" value="<?= htmlspecialchars((string) ($old['emergency_contact_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label>Emergency Contact Number</label>
                        <input type="text" name="emergency_contact_number" value="<?= htmlspecialchars((string) ($old['emergency_contact_number'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <button type="submit">Create Account</button>
            </form>

            <div class="form-footer">
                Already have an account?
                <a class="muted-link" href="/DentalClinic/public/login">Login here</a>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = 'Register';
require __DIR__ . '/../layouts/main.php';