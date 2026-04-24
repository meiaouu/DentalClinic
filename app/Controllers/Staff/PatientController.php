<?php

namespace App\Controllers\Staff;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Repositories\PatientRepository;
use App\Services\PatientConversionService;
use RuntimeException;

class PatientController
{
    private PatientRepository $patients;
    private PatientConversionService $conversion;

    public function __construct()
    {
        $this->patients = new PatientRepository();
        $this->conversion = new PatientConversionService();
    }

    public function index(): void
    {
        Auth::requireRole('staff');

        $keyword = trim((string) ($_GET['keyword'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 15;
        $offset = ($page - 1) * $perPage;

        View::render('staff.patients.index', [
            'patients' => $this->patients->paginateForStaff($keyword, $perPage, $offset),
            'keyword' => $keyword,
            'page' => $page,
            'perPage' => $perPage,
            'total' => $this->patients->countForStaff($keyword),
            'flash_success' => Session::get('flash_success'),
            'flash_error' => Session::get('flash_error'),
        ]);

        Session::remove('flash_success');
        Session::remove('flash_error');
    }

    public function show(): void
    {
        Auth::requireRole('staff');

        $patientId = (int) ($_GET['id'] ?? 0);
        $patient = $this->patients->findById($patientId);

        if (!$patient) {
            http_response_code(404);
            exit('Patient not found.');
        }

        View::render('staff.patients.show', [
            'patient' => $patient,
            'medicalHistory' => $this->patients->findMedicalHistory($patientId),
            'dentalHistory' => $this->patients->findDentalHistory($patientId),
            'appointments' => $this->patients->getAppointmentHistory($patientId),
            'flash_success' => Session::get('flash_success'),
            'flash_error' => Session::get('flash_error'),
        ]);

        Session::remove('flash_success');
        Session::remove('flash_error');
    }

    public function create(): void
    {
        Auth::requireRole('staff');

        View::render('staff.patients.create', [
            'old' => Session::get('old', []),
            'errors' => Session::get('errors', []),
            'flash_error' => Session::get('flash_error'),
        ]);

        Session::remove('old');
        Session::remove('errors');
        Session::remove('flash_error');
    }

    public function store(): void
    {
        Auth::requireRole('staff');

        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            http_response_code(419);
            exit('Invalid CSRF token.');
        }

        $staff = Auth::user();

        try {
            $data = $this->validatedPatientInput($_POST);

            $patientId = $this->conversion->createOrUseExistingPatient(
                $data,
                (int) $staff['user_id']
            );

            Session::set('flash_success', 'Patient saved successfully.');
            header('Location: ' . $this->url('/staff/patients/show?id=' . $patientId));
            exit;
        } catch (\Throwable $e) {
            Session::set('flash_error', $e->getMessage());
            Session::set('old', $_POST);
            header('Location: ' . $this->url('/staff/patients/create'));
            exit;
        }
    }

    public function convertFromAppointment(): void
    {
        Auth::requireRole('staff');

        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            http_response_code(419);
            exit('Invalid CSRF token.');
        }

        $staff = Auth::user();
        $appointmentId = (int) ($_POST['appointment_id'] ?? 0);

        try {
            $patientId = $this->conversion->convertCompletedAppointment(
                $appointmentId,
                (int) $staff['user_id']
            );

            Session::set('flash_success', 'Guest converted to patient successfully.');
            header('Location: ' . $this->url('/staff/patients/show?id=' . $patientId));
            exit;
        } catch (\Throwable $e) {
            Session::set('flash_error', $e->getMessage());
            header('Location: ' . $this->url('/staff/appointments/show?id=' . $appointmentId));
            exit;
        }
    }

    private function validatedPatientInput(array $input): array
    {
        $firstName = trim((string) ($input['first_name'] ?? ''));
        $middleName = trim((string) ($input['middle_name'] ?? ''));
        $lastName = trim((string) ($input['last_name'] ?? ''));
        $contactNumber = trim((string) ($input['contact_number'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));

        if ($firstName === '' || $lastName === '') {
            throw new RuntimeException('First name and last name are required.');
        }

        if ($contactNumber === '') {
            throw new RuntimeException('Contact number is required.');
        }

        if (!preg_match('/^(09\d{9}|\+639\d{9})$/', $contactNumber)) {
            throw new RuntimeException('Invalid Philippine contact number format.');
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Invalid email address.');
        }

        return [
            'first_name' => $firstName,
            'middle_name' => $middleName !== '' ? $middleName : null,
            'last_name' => $lastName,
            'sex' => trim((string) ($input['sex'] ?? '')) ?: null,
            'birth_date' => trim((string) ($input['birth_date'] ?? '')) ?: null,
            'civil_status' => trim((string) ($input['civil_status'] ?? '')) ?: null,
            'address' => trim((string) ($input['address'] ?? '')) ?: null,
            'occupation' => trim((string) ($input['occupation'] ?? '')) ?: null,
            'contact_number' => $contactNumber,
            'email' => $email,
            'emergency_contact_name' => trim((string) ($input['emergency_contact_name'] ?? '')) ?: null,
            'emergency_contact_number' => trim((string) ($input['emergency_contact_number'] ?? '')) ?: null,
            'notes' => trim((string) ($input['notes'] ?? '')) ?: null,
            'profile_status' => 'active',
        ];
    }

    private function url(string $path): string
    {
        return '/DentalClinic/public' . $path;
    }
}