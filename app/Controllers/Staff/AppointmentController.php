<?php

namespace App\Controllers\Staff;

use RuntimeException;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Repositories\AppointmentRepository;
use App\Repositories\PatientRepository;
use App\Repositories\ScheduleRepository;
use App\Repositories\ServiceRepository;
use App\Services\AppointmentStatusService;
use App\Services\BookingAvailabilityService;
use App\Services\PatientConversionService;
use DateInterval;
use DateTime;
use App\Repositories\AppointmentRequestRepository;



class AppointmentController
{
    private AppointmentRepository $appointments;
    private PatientRepository $patients;
    private ServiceRepository $services;
    private ScheduleRepository $schedules;
    private BookingAvailabilityService $availability;
    private AppointmentStatusService $statusService;
    private PatientConversionService $patientConversion;

private AppointmentRequestRepository $requests;


    public function __construct()
    {
        $this->appointments = new AppointmentRepository();
        $this->patients = new PatientRepository();
        $this->services = new ServiceRepository();
        $this->schedules = new ScheduleRepository();
        $this->availability = new BookingAvailabilityService();
        $this->statusService = new AppointmentStatusService();
        $this->patientConversion = new PatientConversionService();
        $this->requests = new AppointmentRequestRepository();
    }

    public function index(): void
{
    Auth::requireRole('staff');

    $date = trim((string) ($_GET['date'] ?? date('Y-m-d')));
    $status = trim((string) ($_GET['status'] ?? ''));
    $page = max(1, (int) ($_GET['page'] ?? 1));
    $perPage = 20;
    $offset = ($page - 1) * $perPage;

    $appointments = $this->appointments->paginateByDate(
        $date,
        $status !== '' ? $status : null,
        $perPage,
        $offset
    );

    $total = $this->appointments->countByDate(
        $date,
        $status !== '' ? $status : null
    );

    $waitingQueue = $this->appointments->getByDateAndStatus($date, ['checked_in']);
    $inProgress = $this->appointments->getByDateAndStatus($date, ['in_progress']);
    $completed = $this->appointments->getByDateAndStatus($date, ['completed']);

    $nextPatient = !empty($waitingQueue) ? $waitingQueue[0] : null;

    $statusCounts = [
        '' => $this->appointments->countByDate($date, null),
        'rescheduled' => $this->appointments->countByDate($date, 'rescheduled'),
        'completed' => $this->appointments->countByDate($date, 'completed'),
        'no_show' => $this->appointments->countByDate($date, 'no_show'),
        'cancelled' => $this->appointments->countByDate($date, 'cancelled'),
    ];

    View::render('staff.appointments.index', [
        'appointments' => $appointments,
        'date' => $date,
        'status' => $status,
        'page' => $page,
        'perPage' => $perPage,
        'total' => $total,
        'statusCounts' => $statusCounts,

        'waitingQueue' => $waitingQueue,
        'inProgress' => $inProgress,
        'completed' => $completed,
        'nextPatient' => $nextPatient,

        'flash_success' => Session::get('flash_success'),
        'flash_error' => Session::get('flash_error'),
    ]);

    Session::remove('flash_success');
    Session::remove('flash_error');
}

public function queue(): void
{
    Auth::requireRole('staff');

    $today = date('Y-m-d');

    // Waiting = checked_in
    $waitingQueue = $this->appointments->getByDateAndStatus($today, ['checked_in']);

    // In Progress
    $inProgress = $this->appointments->getByDateAndStatus($today, ['in_progress']);

    // Completed today
    $completed = $this->appointments->getByDateAndStatus($today, ['completed']);

    // Next patient (first checked_in)
    $nextPatient = !empty($waitingQueue) ? $waitingQueue[0] : null;

    View::render('staff/appointments/queue', [
        'waitingQueue' => $waitingQueue,
        'inProgress' => $inProgress,
        'completed' => $completed,
        'nextPatient' => $nextPatient,
    ]);
}



    public function create(): void
    {
        Auth::requireRole('staff');

        View::render('staff.appointments.create', [
            'patients' => $this->patients->getAll(),
            'services' => $this->services->getActiveServices(),
            'dentists' => $this->schedules->getActiveDentists(),
            'flash_error' => Session::get('flash_error'),
        ]);

        Session::remove('flash_error');
    }

    public function store(): void
    {
        Auth::requireRole('staff');

        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            http_response_code(419);
            exit('Invalid CSRF token.');
        }

        $staffUser = Auth::user();

        $patientId = (int) ($_POST['patient_id'] ?? 0);
        $serviceId = (int) ($_POST['service_id'] ?? 0);
        $dentistId = (int) ($_POST['dentist_id'] ?? 0);
        $appointmentDate = trim((string) ($_POST['appointment_date'] ?? ''));
        $startTime = trim((string) ($_POST['start_time'] ?? ''));
        $remarks = trim((string) ($_POST['remarks'] ?? ''));

        try {
            $service = $this->services->findById($serviceId);

            if (!$service) {
                throw new \RuntimeException('Service not found.');
            }

            if ($patientId <= 0 || $dentistId <= 0 || $appointmentDate === '' || $startTime === '') {
                throw new \RuntimeException('Please complete all required appointment fields.');
            }

            $normalizedStart = $this->normalizeTime($startTime);

            $this->availability->ensureSlotStillAvailable(
                $appointmentDate,
                $normalizedStart,
                $serviceId,
                $dentistId
            );

            $start = new DateTime($appointmentDate . ' ' . $normalizedStart);
            $duration = max(1, (int) ($service['estimated_duration_minutes'] ?? 30));
            $end = clone $start;
            $end->add(new DateInterval('PT' . $duration . 'M'));

            $this->appointments->create([
                'appointment_code' => 'APT-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(3))),
                'request_id' => null,
                'patient_id' => $patientId,
                'dentist_id' => $dentistId,
                'service_id' => $serviceId,
                'appointment_date' => $appointmentDate,
                'start_time' => $start->format('H:i:s'),
                'end_time' => $end->format('H:i:s'),
                'estimated_duration_minutes' => $duration,
                'estimated_price' => (float) ($service['estimated_price'] ?? 0),
                'status' => 'confirmed',
                'arrival_status' => 'pending',
                'grace_period_minutes' => 30,
                'booked_by' => (int) $staffUser['user_id'],
                'confirmed_by' => (int) $staffUser['user_id'],
                'remarks' => $remarks !== '' ? $remarks : null,
            ]);

            Session::set('flash_success', 'Appointment created successfully.');
            header('Location: ' . $this->url('/staff/appointments?date=' . urlencode($appointmentDate)));
            exit;
        } catch (\Throwable $e) {
            Session::set('flash_error', $e->getMessage());
            header('Location: ' . $this->url('/staff/appointments/create'));
            exit;
        }
    }

    public function show(): void
    {
        Auth::requireRole('staff');

        $appointmentId = (int) ($_GET['id'] ?? 0);
        $appointment = $this->appointments->findDetailedById($appointmentId);

        if (!$appointment) {
            http_response_code(404);
            exit('Appointment not found.');
        }

        View::render('staff.appointments.show', [
            'appointment' => $appointment,
            'flash_success' => Session::get('flash_success'),
            'flash_error' => Session::get('flash_error'),
        ]);

        Session::remove('flash_success');
        Session::remove('flash_error');
    }

    public function availableSlots(): void
    {
        Auth::requireRole('staff');

        $date = trim((string) ($_GET['date'] ?? ''));
        $serviceId = (int) ($_GET['service_id'] ?? 0);
        $dentistId = (int) ($_GET['dentist_id'] ?? 0);

        header('Content-Type: application/json');
        echo json_encode([
            'available_slots' => $this->availability->getAvailableSlots($date, $serviceId, $dentistId),
        ]);
    }

    public function markArrived(): void
    {
        $this->handleStatusAction('markArrived');
    }

    public function checkIn(): void
{
    Auth::requireRole('staff');

    if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
        http_response_code(419);
        exit('Invalid CSRF token.');
    }

    $staffUser = Auth::user();
    $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
    $remarks = trim((string) ($_POST['remarks'] ?? ''));
    $redirectTo = $this->sanitizeRedirect((string) ($_POST['redirect_to'] ?? ''));

    $appointment = $this->appointments->findDetailedById($appointmentId);

    if (!$appointment) {
        Session::set('flash_error', 'Appointment not found.');
        header('Location: ' . $this->url('/staff/appointments'));
        exit;
    }

    try {
        if (!in_array((string) ($appointment['status'] ?? ''), ['confirmed', 'rescheduled'], true)) {
            throw new \RuntimeException('Only confirmed or rescheduled appointments can be checked-in.');
        }

        // If guest appointment has no patient yet, create patient now
        if (empty($appointment['patient_id']) && !empty($appointment['request_id'])) {
            $request = $this->requests->findDetailedById((int) $appointment['request_id']);

            if ($request) {
                $existingPatient = null;

                $guestContact = trim((string) ($request['guest_contact_number'] ?? ''));
                if ($guestContact !== '') {
                    $existingPatient = $this->patients->findByContactNumber($guestContact);
                }

                if ($existingPatient) {
                    $patientId = (int) $existingPatient['patient_id'];
                } else {
                    $patientId = $this->patients->create([
                        'user_id' => null,
                        'patient_code' => 'PAT-' . date('YmdHis') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)),
                        'first_name' => (string) ($request['guest_first_name'] ?? ''),
                        'middle_name' => (string) ($request['guest_middle_name'] ?? ''),
                        'last_name' => (string) ($request['guest_last_name'] ?? ''),
                        'sex' => $request['sex'] ?? null,
                        'birth_date' => $request['birth_date'] ?? null,
                        'civil_status' => $request['civil_status'] ?? null,
                        'address' => $request['address'] ?? null,
                        'occupation' => $request['occupation'] ?? null,
                        'contact_number' => (string) ($request['guest_contact_number'] ?? ''),
                        'email' => $request['guest_email'] ?? null,
                        'emergency_contact_name' => $request['emergency_contact_name'] ?? null,
                        'emergency_contact_number' => $request['emergency_contact_number'] ?? null,
                        'notes' => 'Auto-created on patient check-in from appointment request #' . (int) ($request['request_id'] ?? 0),
                        'profile_status' => 'active',
                        'created_by' => (int) $staffUser['user_id'],
                    ]);
                }

                $this->appointments->assignPatient($appointmentId, $patientId);

                if (method_exists($this->requests, 'assignPatient')) {
                    $this->requests->assignPatient((int) $request['request_id'], $patientId);
                }
            }
        }

        $this->appointments->updateStatus(
            $appointmentId,
            'checked_in',
            $remarks !== '' ? $remarks : null,
            ['checked_in_at' => date('Y-m-d H:i:s')]
        );

        Session::set('flash_success', 'Patient checked in successfully.');
    } catch (\Throwable $e) {
        Session::set('flash_error', $e->getMessage());
    }

    if ($redirectTo !== '') {
        header('Location: ' . $redirectTo);
        exit;
    }

    header('Location: ' . $this->url('/staff/appointments?date=' . urlencode((string) ($appointment['appointment_date'] ?? date('Y-m-d')))));
    exit;
}



public function inProgress(): void
{
    Auth::requireRole('staff');

    if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
        http_response_code(419);
        exit('Invalid CSRF token.');
    }

    $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
    $remarks = trim((string) ($_POST['remarks'] ?? ''));
    $redirectTo = trim((string) ($_POST['redirect_to'] ?? ''));

    if ($redirectTo === '') {
        $redirectTo = '/DentalClinic/public/staff/appointments?date=' . urlencode(date('Y-m-d'));
    }

    try {
        $appointment = $this->appointments->findDetailedById($appointmentId);

        if (!$appointment) {
            throw new RuntimeException('Appointment not found.');
        }

        if ((string) ($appointment['status'] ?? '') !== 'checked_in') {
            throw new RuntimeException('Only checked-in patients can be marked as in progress.');
        }

        $this->appointments->updateStatus(
            $appointmentId,
            'in_progress',
            $remarks !== '' ? $remarks : null,
            [
                'started_at' => date('Y-m-d H:i:s'),
            ]
        );

        Session::set('flash_success', 'Appointment moved to in-progress.');
    } catch (\Throwable $e) {
        Session::set('flash_error', $e->getMessage());
    }

    header('Location: ' . $redirectTo);
    exit;
}

    public function complete(): void
    {
        Auth::requireRole('staff');

        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            http_response_code(419);
            exit('Invalid CSRF token.');
        }

        $staffUser = Auth::user();
        $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
        $remarks = trim((string) ($_POST['remarks'] ?? ''));
        $redirectTo = $this->sanitizeRedirect((string) ($_POST['redirect_to'] ?? ''));

        $appointment = $this->appointments->findDetailedById($appointmentId);

        if (!$appointment) {
            Session::set('flash_error', 'Appointment not found.');
            header('Location: ' . $this->url('/staff/appointments'));
            exit;
        }

        try {
            $this->statusService->complete(
                $appointment,
                (int) $staffUser['user_id'],
                $remarks !== '' ? $remarks : null
            );

            $freshAppointment = $this->appointments->findDetailedById($appointmentId);

            if ($freshAppointment && empty($freshAppointment['patient_id'])) {
                $this->patientConversion->convertCompletedAppointment(
                    $appointmentId,
                    (int) $staffUser['user_id']
                );
            }

            Session::set('flash_success', 'Appointment completed successfully.');
        } catch (\Throwable $e) {
            Session::set('flash_error', $e->getMessage());
        }

        if ($redirectTo !== '') {
            header('Location: ' . $redirectTo);
            exit;
        }

        header('Location: ' . $this->url('/staff/appointments?date=' . urlencode((string) ($appointment['appointment_date'] ?? date('Y-m-d')))));
        exit;
    }

    public function markNoShow(): void
    {
        $this->handleStatusAction('markNoShow');
    }

    public function cancel(): void
    {
        $this->handleStatusAction('cancel');
    }

    private function handleStatusAction(string $method): void
    {
        Auth::requireRole('staff');

        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            http_response_code(419);
            exit('Invalid CSRF token.');
        }

        $staffUser = Auth::user();
        $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
        $remarks = trim((string) ($_POST['remarks'] ?? ''));
        $redirectTo = $this->sanitizeRedirect((string) ($_POST['redirect_to'] ?? ''));

        $appointment = $this->appointments->findDetailedById($appointmentId);

        if (!$appointment) {
            Session::set('flash_error', 'Appointment not found.');
            header('Location: ' . $this->url('/staff/appointments'));
            exit;
        }

        try {
            $this->statusService->{$method}(
                $appointment,
                (int) $staffUser['user_id'],
                $remarks !== '' ? $remarks : null
            );

            Session::set('flash_success', 'Appointment updated successfully.');
        } catch (\Throwable $e) {
            Session::set('flash_error', $e->getMessage());
        }

        if ($redirectTo !== '') {
            header('Location: ' . $redirectTo);
            exit;
        }

        header('Location: ' . $this->url('/staff/appointments?date=' . urlencode((string) ($appointment['appointment_date'] ?? date('Y-m-d')))));
        exit;
    }

    private function normalizeTime(string $time): string
    {
        return strlen($time) === 5 ? $time . ':00' : $time;
    }

    private function sanitizeRedirect(string $redirect): string
    {
        $redirect = trim($redirect);

        if ($redirect === '') {
            return '';
        }

        if (!str_starts_with($redirect, '/DentalClinic/public/')) {
            return '';
        }

        return $redirect;
    }

    private function url(string $path): string
    {
        return '/DentalClinic/public' . $path;
    }
}