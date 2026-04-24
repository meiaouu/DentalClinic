<div class="card">
    <h1 style="margin-top:0;">Add Patient</h1>
    <form method="post" action="/DentalClinic/public/staff/patients/store">
        <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars(\App\Core\Csrf::token()) ?>">
        <input type="text" name="first_name" placeholder="First Name" required>
        <input type="text" name="middle_name" placeholder="Middle Name">
        <input type="text" name="last_name" placeholder="Last Name" required>
        <input type="text" name="sex" placeholder="Sex">
        <input type="date" name="birth_date">
        <input type="text" name="civil_status" placeholder="Civil Status">
        <textarea name="address" placeholder="Address"></textarea>
        <input type="text" name="occupation" placeholder="Occupation">
        <input type="text" name="contact_number" placeholder="09XXXXXXXXX or +639XXXXXXXXX" required>
        <input type="email" name="email" placeholder="Email">
        <input type="text" name="emergency_contact_name" placeholder="Emergency Contact Name">
        <input type="text" name="emergency_contact_number" placeholder="Emergency Contact Number">
        <textarea name="notes" placeholder="Notes"></textarea>
        <button type="submit">Save Patient</button>
    </form>
</div>