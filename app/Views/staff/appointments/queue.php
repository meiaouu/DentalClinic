<?php
use App\Core\Csrf;

ob_start();
?>

<div class="queue-page">

    <?php if ($nextPatient): ?>
        <div class="queue-next">
            <h3>Next Patient</h3>
            <div><?= htmlspecialchars($nextPatient['patient_first_name'] . ' ' . $nextPatient['patient_last_name']) ?></div>
        </div>
    <?php endif; ?>

    <h3>Waiting Queue</h3>
    <?php foreach ($waitingQueue as $appt): ?>
        <div>
            <?= htmlspecialchars($appt['patient_first_name']) ?>
            <form method="POST" action="/DentalClinic/public/staff/appointments/in-progress">
                <?= Csrf::inputField(); ?>
                <input type="hidden" name="appointment_id" value="<?= $appt['appointment_id'] ?>">
                <button>Start</button>
            </form>
        </div>
    <?php endforeach; ?>

    <h3>In Progress</h3>
    <?php foreach ($inProgress as $appt): ?>
        <div>
            <?= htmlspecialchars($appt['patient_first_name']) ?>
            <form method="POST" action="/DentalClinic/public/staff/appointments/complete">
                <?= Csrf::inputField(); ?>
                <input type="hidden" name="appointment_id" value="<?= $appt['appointment_id'] ?>">
                <button>Complete</button>
            </form>
        </div>
    <?php endforeach; ?>

</div>

<?php
$staffContent = ob_get_clean();
$pageTitle = 'Queue';
require __DIR__ . '/../layouts/app.php';