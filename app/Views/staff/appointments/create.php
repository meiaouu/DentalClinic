<?php

use App\Core\Csrf;

$patients = $patients ?? [];
$services = $services ?? [];
$dentists = $dentists ?? [];
$flash_error = $flash_error ?? null;

ob_start();
?>
<div class="card">
    <h1 style="margin-top:0;">Create Appointment</h1>

    <?php if ($flash_error): ?>
        <p style="color:#b91c1c;"><?= htmlspecialchars($flash_error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST" action="/staff/appointments/store">
        <?= Csrf::inputField(); ?>

        <div class="form-group">
            <label>Patient</label>
            <select name="patient_id" required>
                <option value="">Select patient</option>
                <?php foreach ($patients as $patient): ?>
                    <option value="<?= (int) $patient['patient_id'] ?>">
                        <?= htmlspecialchars(trim(($patient['last_name'] ?? '') . ', ' . ($patient['first_name'] ?? '')), ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Service</label>
            <select name="service_id" id="service_id" required>
                <option value="">Select service</option>
                <?php foreach ($services as $service): ?>
                    <option value="<?= (int) $service['service_id'] ?>">
                        <?= htmlspecialchars($service['service_name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Dentist</label>
            <select name="dentist_id" id="dentist_id" required>
                <option value="">Select dentist</option>
                <?php foreach ($dentists as $dentist): ?>
                    <option value="<?= (int) $dentist['dentist_id'] ?>">
                        <?= htmlspecialchars(trim(($dentist['first_name'] ?? '') . ' ' . ($dentist['last_name'] ?? '')), ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Appointment Date</label>
            <input type="date" name="appointment_date" id="appointment_date" required>
        </div>

        <div class="form-group">
            <label>Start Time</label>
            <select name="start_time" id="start_time" required>
                <option value="">Select available time</option>
            </select>
        </div>

        <div class="form-group">
            <label>Remarks</label>
            <textarea name="remarks" rows="4"></textarea>
        </div>

        <button type="submit">Create Appointment</button>
    </form>

    <p style="margin-top:20px;">
        <a href="/staff/appointments">Back to appointments</a>
    </p>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const serviceInput = document.getElementById('service_id');
    const dentistInput = document.getElementById('dentist_id');
    const dateInput = document.getElementById('appointment_date');
    const timeSelect = document.getElementById('start_time');

    async function loadSlots() {
        const serviceId = serviceInput.value;
        const dentistId = dentistInput.value;
        const date = dateInput.value;

        timeSelect.innerHTML = '<option value="">Select available time</option>';

        if (!serviceId || !dentistId || !date) {
            return;
        }

        try {
            const response = await fetch(`/staff/appointments/available-slots?service_id=${encodeURIComponent(serviceId)}&dentist_id=${encodeURIComponent(dentistId)}&date=${encodeURIComponent(date)}`);
            const data = await response.json();
            const slots = data.available_slots || [];

            if (!slots.length) {
                const option = document.createElement('option');
                option.value = '';
                option.textContent = 'No available slots';
                timeSelect.appendChild(option);
                return;
            }

            slots.forEach(slot => {
                const option = document.createElement('option');
                option.value = slot.start_time;
                option.textContent = slot.label;
                timeSelect.appendChild(option);
            });
        } catch (error) {
            console.error(error);
        }
    }

    serviceInput.addEventListener('change', loadSlots);
    dentistInput.addEventListener('change', loadSlots);
    dateInput.addEventListener('change', loadSlots);
});
</script>
<?php
$content = ob_get_clean();
$title = 'Create Appointment';
require __DIR__ . '/../../layouts/main.php';