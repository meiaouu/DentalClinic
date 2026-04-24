<?php

namespace App\Controllers\Dentist;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Repositories\AppointmentRepository;
use App\Repositories\DentistRepository;
use App\Repositories\ExaminationRepository;
use App\Repositories\OdontogramRepository;
use App\Repositories\TreatmentRepository;

class ClinicalRecordController
{
    private AppointmentRepository $appointments;
    private DentistRepository $dentists;
    private ExaminationRepository $examinations;
    private OdontogramRepository $odontograms;
    private TreatmentRepository $treatments;

    public function __construct()
    {
        $this->appointments = new AppointmentRepository();
        $this->dentists = new DentistRepository();
        $this->examinations = new ExaminationRepository();
        $this->odontograms = new OdontogramRepository();
        $this->treatments = new TreatmentRepository();
    }

    public function show(): void
    {
        Auth::requireRole('dentist');

        $user = Auth::user();
        $dentist = $this->dentists->findByUserId((int) $user['user_id']);
        $appointmentId = (int) ($_GET['appointment_id'] ?? 0);

        if (!$dentist) {
            http_response_code(403);
            exit('Dentist profile not found.');
        }

        $appointment = $this->appointments->findDetailedById($appointmentId);

        if (!$appointment) {
            http_response_code(404);
            exit('Appointment not found.');
        }

        if ((int) $appointment['dentist_id'] !== (int) $dentist['dentist_id']) {
            http_response_code(403);
            exit('You are not allowed to access this appointment.');
        }

        $examination = $this->examinations->findByAppointmentId($appointmentId);
        $odontogramEntries = $examination
            ? $this->odontograms->getByExaminationId((int) $examination['examination_id'])
            : [];
        $treatment = $this->treatments->findByAppointmentId($appointmentId);

        View::render('dentist.clinical.show', [
            'dentist' => $dentist,
            'appointment' => $appointment,
            'examination' => $examination,
            'odontogramEntries' => $odontogramEntries,
            'treatment' => $treatment,
            'flash_success' => Session::get('flash_success'),
            'flash_error' => Session::get('flash_error'),
        ]);

        Session::remove('flash_success');
        Session::remove('flash_error');
    }

    public function saveExamination(): void
    {
        Auth::requireRole('dentist');
        $this->ensureCsrf();

        $user = Auth::user();
        $dentist = $this->dentists->findByUserId((int) $user['user_id']);
        $appointmentId = (int) ($_POST['appointment_id'] ?? 0);

        try {
            $appointment = $this->appointments->findDetailedById($appointmentId);

            if (!$dentist || !$appointment) {
                throw new \RuntimeException('Appointment or dentist not found.');
            }

            if ((int) $appointment['dentist_id'] !== (int) $dentist['dentist_id']) {
                throw new \RuntimeException('You are not allowed to update this record.');
            }

            $this->examinations->updateOrCreateByAppointment($appointmentId, [
                'patient_id' => (int) $appointment['patient_id'],
                'dentist_id' => (int) $dentist['dentist_id'],
                'examination_date' => trim($_POST['examination_date'] ?? date('Y-m-d')),
                'chief_complaint' => trim($_POST['chief_complaint'] ?? ''),
                'intraoral_exam_notes' => trim($_POST['intraoral_exam_notes'] ?? ''),
                'clinical_findings' => trim($_POST['clinical_findings'] ?? ''),
                'diagnosis' => trim($_POST['diagnosis'] ?? ''),
                'treatment_plan' => trim($_POST['treatment_plan'] ?? ''),
                'recommendations' => trim($_POST['recommendations'] ?? ''),
                'notes' => trim($_POST['notes'] ?? ''),
            ]);

            Session::set('flash_success', 'Examination saved successfully.');
        } catch (\Throwable $e) {
            Session::set('flash_error', $e->getMessage());
        }

        header('Location: /dentist/clinical-record?appointment_id=' . urlencode((string) $appointmentId));
        exit;
    }

    public function saveOdontogram(): void
    {
        Auth::requireRole('dentist');
        $this->ensureCsrf();

        $user = Auth::user();
        $dentist = $this->dentists->findByUserId((int) $user['user_id']);
        $appointmentId = (int) ($_POST['appointment_id'] ?? 0);

        try {
            $appointment = $this->appointments->findDetailedById($appointmentId);

            if (!$dentist || !$appointment) {
                throw new \RuntimeException('Appointment or dentist not found.');
            }

            if ((int) $appointment['dentist_id'] !== (int) $dentist['dentist_id']) {
                throw new \RuntimeException('You are not allowed to update this record.');
            }

            $examinationId = $this->examinations->updateOrCreateByAppointment($appointmentId, [
                'patient_id' => (int) $appointment['patient_id'],
                'dentist_id' => (int) $dentist['dentist_id'],
                'examination_date' => date('Y-m-d'),
                'chief_complaint' => '',
                'intraoral_exam_notes' => '',
                'clinical_findings' => '',
                'diagnosis' => '',
                'treatment_plan' => '',
                'recommendations' => '',
                'notes' => '',
            ]);

            $entries = $_POST['odontogram'] ?? [];
            $this->odontograms->replaceByExaminationId($examinationId, is_array($entries) ? $entries : []);

            Session::set('flash_success', 'Odontogram saved successfully.');
        } catch (\Throwable $e) {
            Session::set('flash_error', $e->getMessage());
        }

        header('Location: /dentist/clinical-record?appointment_id=' . urlencode((string) $appointmentId));
        exit;
    }

    public function saveTreatment(): void
    {
        Auth::requireRole('dentist');
        $this->ensureCsrf();

        $user = Auth::user();
        $dentist = $this->dentists->findByUserId((int) $user['user_id']);
        $appointmentId = (int) ($_POST['appointment_id'] ?? 0);

        try {
            $appointment = $this->appointments->findDetailedById($appointmentId);

            if (!$dentist || !$appointment) {
                throw new \RuntimeException('Appointment or dentist not found.');
            }

            if ((int) $appointment['dentist_id'] !== (int) $dentist['dentist_id']) {
                throw new \RuntimeException('You are not allowed to update this record.');
            }

            $examination = $this->examinations->findByAppointmentId($appointmentId);
            $actualCharge = (float) ($_POST['actual_charge'] ?? 0);
            $amountPaid = (float) ($_POST['amount_paid'] ?? 0);
            $balance = $actualCharge - $amountPaid;

            if ($balance < 0) {
                $balance = 0;
            }

            $this->treatments->updateOrCreateByAppointment($appointmentId, [
                'examination_id' => $examination ? (int) $examination['examination_id'] : null,
                'patient_id' => (int) $appointment['patient_id'],
                'dentist_id' => (int) $dentist['dentist_id'],
                'treatment_date' => trim($_POST['treatment_date'] ?? date('Y-m-d')),
                'procedure_name' => trim($_POST['procedure_name'] ?? ''),
                'treated_tooth' => trim($_POST['treated_tooth'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'prescription' => trim($_POST['prescription'] ?? ''),
                'recommendation' => trim($_POST['recommendation'] ?? ''),
                'estimated_price' => (float) ($_POST['estimated_price'] ?? 0),
                'actual_charge' => $actualCharge,
                'amount_paid' => $amountPaid,
                'balance' => $balance,
                'treatment_status' => trim($_POST['treatment_status'] ?? 'completed'),
                'remarks' => trim($_POST['remarks'] ?? ''),
            ]);

            Session::set('flash_success', 'Treatment saved successfully.');
        } catch (\Throwable $e) {
            Session::set('flash_error', $e->getMessage());
        }

        header('Location: /dentist/clinical-record?appointment_id=' . urlencode((string) $appointmentId));
        exit;
    }

    private function ensureCsrf(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            http_response_code(419);
            exit('Invalid CSRF token.');
        }
    }
}