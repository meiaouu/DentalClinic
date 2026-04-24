<?php

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Repositories\AddressHierarchyRepository;
use App\Repositories\AppointmentRequestRepository;
use App\Repositories\DentistLookupRepository;
use App\Repositories\ServiceOptionRepository;
use App\Repositories\ServiceRepository;
use App\Services\BookingAvailabilityService;

class BookingController
{
    private ServiceRepository $services;
    private AppointmentRequestRepository $appointmentRequests;
    private BookingAvailabilityService $availability;
    private DentistLookupRepository $dentists;
    private ServiceOptionRepository $serviceOptions;
    private AddressHierarchyRepository $addressHierarchy;

    public function __construct()
{
    $this->services = new ServiceRepository();
    $this->appointmentRequests = new AppointmentRequestRepository();
    $this->availability = new BookingAvailabilityService();
    $this->dentists = new DentistLookupRepository();
    $this->serviceOptions = new ServiceOptionRepository();
    $this->addressHierarchy = new AddressHierarchyRepository();
}

    public function entry(): void
    {
        View::render('public.booking.entry', [
            'errors' => Session::get('errors', []),
            'old' => Session::get('old', []),
        ]);

        Session::remove('errors');
        Session::remove('old');
    }

    public function guestForm(): void
    {
        $contact = trim($_GET['contact_number'] ?? '');

        if ($contact === '') {
            Session::set('errors', [
                'contact_number' => ['Mobile number is required.']
            ]);
            Session::set('old', [
                'contact_number' => $contact
            ]);

            header('Location: ' . $this->url('/book'));
            exit;
        }

        View::render('public.booking.form', [
    'isGuest' => true,
    'prefillContact' => $contact,
    'services' => $this->services->getActiveServices(),
    'regions' => $this->addressHierarchy->getRegions(),
    'errors' => Session::get('errors', []),
    'old' => Session::get('old', []),
]);

        Session::remove('errors');
        Session::remove('old');
    }

    public function calendarAvailability(): void
    {
        $weekStart = trim((string) ($_GET['week_start'] ?? date('Y-m-d')));

        header('Content-Type: application/json');
        echo json_encode([
            'week' => $this->availability->getWeekCalendarAvailability($weekStart),
        ]);
    }

    public function availableSlots(): void
    {
        $date = trim((string) ($_GET['date'] ?? ''));
        $serviceId = (int) ($_GET['service_id'] ?? 0);

        header('Content-Type: application/json');

        if ($date === '' || $serviceId <= 0) {
            echo json_encode([
                'available_slots' => [],
            ]);
            return;
        }

        $allSlots = [];

        foreach ($this->dentists->getActiveDentists() as $dentist) {
            $dentistId = (int) $dentist['dentist_id'];

            $slots = $this->availability->getAvailableSlots($date, $serviceId, $dentistId);

            foreach ($slots as $slot) {
                $key = $slot['start_time'] ?? '';

                if ($key !== '' && !isset($allSlots[$key])) {
                    $allSlots[$key] = [
                        'start_time' => $slot['start_time'],
                        'end_time' => $slot['end_time'] ?? null,
                        'label' => $slot['label'] ?? $slot['start_time'],
                    ];
                }
            }
        }

        ksort($allSlots);

        echo json_encode([
            'available_slots' => array_values($allSlots),
        ]);
    }

    public function serviceQuestions(): void
    {
        $serviceId = (int) ($_GET['service_id'] ?? 0);

        header('Content-Type: application/json');

        if ($serviceId <= 0) {
            echo json_encode([
                'questions' => [],
            ]);
            return;
        }

        echo json_encode([
            'questions' => $this->serviceOptions->getByServiceId($serviceId),
        ]);
    }

    public function serviceMeta(): void
    {
        $serviceId = (int) ($_GET['service_id'] ?? 0);
        $service = $this->services->findById($serviceId);

        header('Content-Type: application/json');
        echo json_encode([
            'service' => $service ?: null,
        ]);
    }

    public function availableDentists(): void
    {
        header('Content-Type: application/json');
        echo json_encode([
            'dentists' => $this->dentists->getActiveDentists(),
        ]);
    }

    public function provinces(): void
{
    $regionId = (int) ($_GET['region_id'] ?? 0);

    header('Content-Type: application/json');

    if ($regionId <= 0) {
        echo json_encode(['provinces' => []]);
        return;
    }

    echo json_encode([
        'provinces' => $this->addressHierarchy->getProvincesByRegion($regionId),
    ]);
}

public function cities(): void
{
    $provinceId = (int) ($_GET['province_id'] ?? 0);

    header('Content-Type: application/json');

    if ($provinceId <= 0) {
        echo json_encode(['cities' => []]);
        return;
    }

    echo json_encode([
        'cities' => $this->addressHierarchy->getCitiesByProvince($provinceId),
    ]);
}

public function barangays(): void
{
    $cityId = (int) ($_GET['city_id'] ?? 0);

    header('Content-Type: application/json');

    if ($cityId <= 0) {
        echo json_encode(['barangays' => []]);
        return;
    }

    echo json_encode([
        'barangays' => $this->addressHierarchy->getBarangaysByCity($cityId),
    ]);
}

    public function review(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            http_response_code(419);
            exit('Invalid CSRF token.');
        }

        $booking = [
    'first_name' => trim($_POST['first_name'] ?? ''),
    'last_name' => trim($_POST['last_name'] ?? ''),
    'contact_number' => trim($_POST['contact_number'] ?? ''),
    'email' => trim($_POST['email'] ?? ''),
    'birth_date' => trim($_POST['birth_date'] ?? ''),
    'sex' => trim($_POST['sex'] ?? ''),
    'civil_status' => trim($_POST['civil_status'] ?? ''),
    'occupation' => trim($_POST['occupation'] ?? ''),
    'region_id' => trim($_POST['region_id'] ?? ''),
    'province_id' => trim($_POST['province_id'] ?? ''),
    'city_id' => trim($_POST['city_id'] ?? ''),
    'barangay_id' => trim($_POST['barangay_id'] ?? ''),
    'address_line' => trim($_POST['address_line'] ?? ''),
    'service_id' => trim($_POST['service_id'] ?? ''),
    'preferred_date' => trim($_POST['preferred_date'] ?? ''),
    'preferred_start_time' => trim($_POST['preferred_start_time'] ?? ''),
    'notes' => trim($_POST['notes'] ?? ''),
];

        $errors = [];

        if ($booking['first_name'] === '') {
            $errors['first_name'][] = 'First name is required.';
        }

        if ($booking['last_name'] === '') {
            $errors['last_name'][] = 'Last name is required.';
        }

        if ($booking['contact_number'] === '') {
            $errors['contact_number'][] = 'Contact number is required.';
        }
        if ($booking['birth_date'] === '') {
    $errors['birth_date'][] = 'Birthdate is required.';
}

if ($booking['sex'] === '') {
    $errors['sex'][] = 'Sex is required.';
}

if ($booking['civil_status'] === '') {
    $errors['civil_status'][] = 'Civil status is required.';
}

if ($booking['birth_date'] !== '') {
    $birthTimestamp = strtotime($booking['birth_date']);
    if ($birthTimestamp === false) {
        $errors['birth_date'][] = 'Birthdate is invalid.';
    } elseif ($birthTimestamp > time()) {
        $errors['birth_date'][] = 'Birthdate cannot be in the future.';
    }
}

        if ($booking['region_id'] === '') {
            $errors['region_id'][] = 'Please select a region.';
        }

        if ($booking['province_id'] === '') {
            $errors['province_id'][] = 'Please select a province.';
        }

        if ($booking['city_id'] === '') {
            $errors['city_id'][] = 'Please select a city or municipality.';
        }

        if ($booking['barangay_id'] === '') {
            $errors['barangay_id'][] = 'Please select a barangay.';
        }

        if ($booking['service_id'] === '') {
            $errors['service_id'][] = 'Please select a service.';
        }

        if ($booking['preferred_date'] === '') {
            $errors['preferred_date'][] = 'Preferred date is required.';
        }

        if ($booking['preferred_start_time'] === '') {
            $errors['preferred_start_time'][] = 'Preferred time is required.';
        }

        if (!empty($errors)) {
            Session::set('errors', $errors);
            Session::set('old', $booking);
            header('Location: ' . $this->url('/book/guest?contact_number=' . urlencode($booking['contact_number'])));
            exit;
        }

        $service = $this->services->findById((int) $booking['service_id']);
        $serviceName = $service['service_name'] ?? 'Selected Service';

        View::render('public.booking.review', [
            'booking' => $booking,
            'serviceName' => $serviceName,
        ]);
    }

    public function store(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            http_response_code(419);
            exit('Invalid CSRF token.');
        }

        $serviceId = (int) ($_POST['service_id'] ?? 0);
        $service = $this->services->findById($serviceId);

        if (!$service) {
            Session::set('errors', [
                'service_id' => ['Selected service is invalid.']
            ]);
            Session::set('old', $_POST);
            header('Location: ' . $this->url('/book'));
            exit;
        }

        $requestCode = 'REQ-' . date('YmdHis') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

        $address = trim(
            implode(', ', array_filter([
                trim($_POST['address_line'] ?? ''),
                trim($_POST['barangay_id'] ?? ''),
                trim($_POST['city_id'] ?? ''),
                trim($_POST['province_id'] ?? ''),
                trim($_POST['region_id'] ?? ''),
            ]))
        );

        $this->appointmentRequests->create([
            'request_code' => $requestCode,
            'patient_id' => null,
            'is_guest' => 1,
            'source_channel' => 'web',
            'guest_first_name' => trim($_POST['first_name'] ?? ''),
            'guest_middle_name' => null,
            'guest_last_name' => trim($_POST['last_name'] ?? ''),
            'guest_contact_number' => trim($_POST['contact_number'] ?? ''),
            'guest_email' => trim($_POST['email'] ?? ''),
            'sex' => trim($_POST['sex'] ?? '') !== '' ? trim($_POST['sex'] ?? '') : null,
'birth_date' => trim($_POST['birth_date'] ?? '') !== '' ? trim($_POST['birth_date'] ?? '') : null,
'civil_status' => trim($_POST['civil_status'] ?? '') !== '' ? trim($_POST['civil_status'] ?? '') : null,
'occupation' => trim($_POST['occupation'] ?? '') !== '' ? trim($_POST['occupation'] ?? '') : null,
            'address' => $address,
            'emergency_contact_name' => null,
            'emergency_contact_number' => null,
            'preferred_dentist_id' => null,
            'service_id' => $serviceId,
            'preferred_date' => trim($_POST['preferred_date'] ?? ''),
            'preferred_start_time' => trim($_POST['preferred_start_time'] ?? ''),
            'notes' => trim($_POST['notes'] ?? ''),
            'request_status' => 'pending',
            'reviewed_by_user_id' => null,
            'reviewed_at' => null,
            'converted_appointment_id' => null,
            'staff_notes' => null,
        ]);

        header('Location: ' . $this->url('/book/success?request_code=' . urlencode($requestCode)));
        exit;
    }

    public function success(): void
    {
        $requestCode = trim($_GET['request_code'] ?? '');

        View::render('public.booking.success', [
            'requestCode' => $requestCode,
        ]);
    }

    private function url(string $path): string
    {
        return '/DentalClinic/public' . $path;
    }
}