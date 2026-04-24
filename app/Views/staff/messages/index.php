<?php
$conversations = $conversations ?? [];
$total = $total ?? 0;
$page = $page ?? 1;
$perPage = $perPage ?? 15;
$flash_success = $flash_success ?? null;
$flash_error = $flash_error ?? null;
$totalPages = max(1, (int) ceil($total / $perPage));

ob_start();
?>
<div class="card">
    <h1 style="margin-top:0;">Messages</h1>

    <?php if ($flash_success): ?>
        <p style="color:green;"><?= htmlspecialchars($flash_success, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($flash_error): ?>
        <p style="color:#b91c1c;"><?= htmlspecialchars($flash_error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if (empty($conversations)): ?>
        <p>No conversations found.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($conversations as $conversation): ?>
                <li>
                    <a href="/staff/messages/show?id=<?= (int) $conversation['conversation_id'] ?>">
                        <?= htmlspecialchars(trim(($conversation['patient_first_name'] ?? '') . ' ' . ($conversation['patient_last_name'] ?? '')), ENT_QUOTES, 'UTF-8') ?>
                    </a>
                    |
                    <?= htmlspecialchars((string) ($conversation['conversation_status'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                    |
                    Updated: <?= htmlspecialchars((string) ($conversation['updated_at'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                </li>
            <?php endforeach; ?>
        </ul>

        <div style="margin-top:20px;">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="/staff/messages?page=<?= $i ?>" style="margin-right:8px;<?= $i === $page ? 'font-weight:bold;' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
$title = 'Messages';
require __DIR__ . '/../../layouts/main.php';