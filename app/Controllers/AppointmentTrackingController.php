<?php

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Repositories\AppointmentRequestRepository;
use App\Repositories\AuditLogRepository;

class AppointmentTrackingController
{
    private AppointmentRequestRepository $requests;
    private AuditLogRepository $auditLogs;

    public function __construct()
    {
        $this->requests = new AppointmentRequestRepository();
        $this->auditLogs = new AuditLogRepository();
    }

    public function form(): void
    {
        View::render('public.booking.track', [
            'errors' => Session::get('errors', []),
            'old' => Session::get('old', []),
            'result' => Session::get('tracking_result'),
            'answers' => Session::get('tracking_answers', []),
            'flash_success' => Session::get('flash_success'),
            'flash_error' => Session::get('flash_error'),
        ]);

        Session::remove('errors');
        Session::remove('old');
        Session::remove('tracking_result');
        Session::remove('tracking_answers');
        Session::remove('flash_success');
        Session::remove('flash_error');
    }

    public function search(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            http_response_code(419);
            exit('Invalid CSRF token.');
        }

        $requestCode = strtoupper(trim((string) ($_POST['request_code'] ?? '')));
        $contactNumber = trim((string) ($_POST['contact_number'] ?? ''));

        $errors = [];

        if ($requestCode === '') {
            $errors['request_code'][] = 'Request code is required.';
        }

        if (!$this->isValidPhilippineMobile($contactNumber)) {
            $errors['contact_number'][] = 'Please enter a valid Philippine mobile number.';
        }

        if (!empty($errors)) {
            Session::set('errors', $errors);
            Session::set('old', [
                'request_code' => $requestCode,
                'contact_number' => $contactNumber,
            ]);
            header('Location: /track-request');
            exit;
        }

        $normalizedContact = $this->normalizeMobile($contactNumber);
        $request = $this->requests->findByRequestCodeAndContact($requestCode, $normalizedContact);

        if (!$request) {
            Session::set('flash_error', 'No matching appointment request was found.');
            Session::set('old', [
                'request_code' => $requestCode,
                'contact_number' => $contactNumber,
            ]);
            header('Location: /track-request');
            exit;
        }

        Session::set('tracking_result', $request);
        Session::set('tracking_answers', $this->requests->getAnswersByRequestId((int) $request['request_id']));

        header('Location: /track-request');
        exit;
    }

    public function cancel(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            http_response_code(419);
            exit('Invalid CSRF token.');
        }

        $requestCode = strtoupper(trim((string) ($_POST['request_code'] ?? '')));
        $contactNumber = trim((string) ($_POST['contact_number'] ?? ''));
        $reason = trim((string) ($_POST['reason'] ?? ''));

        if ($requestCode === '' || !$this->isValidPhilippineMobile($contactNumber)) {
            Session::set('flash_error', 'Invalid request cancellation attempt.');
            header('Location: /track-request');
            exit;
        }

        $normalizedContact = $this->normalizeMobile($contactNumber);
        $request = $this->requests->findByRequestCodeAndContact($requestCode, $normalizedContact);

        if (!$request) {
            Session::set('flash_error', 'Request not found.');
            header('Location: /track-request');
            exit;
        }

        try {
            $this->requests->cancelPendingByGuest(
                (int) $request['request_id'],
                $reason !== '' ? ('Cancelled by patient. Reason: ' . $reason) : 'Cancelled by patient.'
            );

            $this->auditLogs->create([
                'user_id' => null,
                'module_name' => 'appointment_requests',
                'action_name' => 'cancel_by_patient',
                'record_type' => 'appointment_request',
                'record_id' => (int) $request['request_id'],
                'description' => 'Guest/patient cancelled pending request via tracking page.',
            ]);

            Session::set('flash_success', 'Appointment request cancelled successfully.');
        } catch (\Throwable $e) {
            Session::set('flash_error', $e->getMessage());
        }

        header('Location: /track-request');
        exit;
    }

    private function isValidPhilippineMobile(string $value): bool
    {
        $normalized = preg_replace('/\D+/', '', $value ?? '');
        if ($normalized === null) {
            return false;
        }

        if (str_starts_with($normalized, '63')) {
            return strlen($normalized) === 12;
        }

        if (str_starts_with($normalized, '09')) {
            return strlen($normalized) === 11;
        }

        return false;
    }

    private function normalizeMobile(string $value): string
    {
        $normalized = preg_replace('/\D+/', '', $value ?? '') ?? '';

        if (str_starts_with($normalized, '09')) {
            return $normalized;
        }

        if (str_starts_with($normalized, '63')) {
            return $normalized;
        }

        return $normalized;
    }
}