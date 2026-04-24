<?php

use App\Core\Router;
use App\Core\View;
use App\Controllers\AuthController;
use App\Controllers\BookingController;
use App\Core\Auth;
use App\Controllers\Staff\AppointmentRequestController as StaffAppointmentRequestController;
use App\Controllers\Staff\AppointmentController as StaffAppointmentController;
use App\Controllers\Dentist\AvailabilityController as DentistAvailabilityController;
use App\Controllers\Staff\PatientController as StaffPatientController;
use App\Controllers\Dentist\ClinicalRecordController as DentistClinicalRecordController;
use App\Controllers\Staff\BillingController as StaffBillingController;
use App\Controllers\Staff\FollowUpController as StaffFollowUpController;
use App\Controllers\Staff\MessageController as StaffMessageController;
use App\Controllers\Staff\AttachmentController as StaffAttachmentController;
use App\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Controllers\AppointmentTrackingController;
use App\Controllers\Patient\AppointmentController as PatientAppointmentController;
use App\Controllers\HomeController;
use App\Controllers\Dentist\WorkspaceController as DentistWorkspaceController;



$router = new Router();

$router->get('/', [HomeController::class, 'index']);

$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);

$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);

$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/book', [BookingController::class, 'entry']);
$router->get('/book/guest', [BookingController::class, 'guestForm']);
$router->post('/book/review', [BookingController::class, 'review']);
$router->post('/book/store', [BookingController::class, 'store']);
$router->get('/book/success', [BookingController::class, 'success']);

$router->get('/booking/service-meta', [BookingController::class, 'serviceMeta']);
$router->get('/booking/service-questions', [BookingController::class, 'serviceQuestions']);
$router->get('/booking/available-dentists', [BookingController::class, 'availableDentists']);
$router->get('/booking/available-slots', [BookingController::class, 'availableSlots']);
$router->get('/booking/calendar-availability', [BookingController::class, 'calendarAvailability']);



$router->get('/staff/appointment-requests', [StaffAppointmentRequestController::class, 'index']);
$router->get('/staff/appointment-requests/show', [StaffAppointmentRequestController::class, 'show']);
$router->post('/staff/appointment-requests/confirm', [StaffAppointmentRequestController::class, 'confirm']);
$router->post('/staff/appointment-requests/reject', [StaffAppointmentRequestController::class, 'reject']);
$router->post('/staff/appointment-requests/reschedule', [StaffAppointmentRequestController::class, 'reschedule']);


$router->get('/staff/appointments', [StaffAppointmentController::class, 'index']);
$router->get('/staff/appointments/create', [StaffAppointmentController::class, 'create']);
$router->post('/staff/appointments/store', [StaffAppointmentController::class, 'store']);
$router->get('/staff/appointments/show', [StaffAppointmentController::class, 'show']);
$router->get('/staff/appointments/available-slots', [StaffAppointmentController::class, 'availableSlots']);
$router->get('/staff/appointments/queue', [StaffAppointmentController::class, 'queue']);
$router->post('/staff/appointments/check-in', [App\Controllers\Staff\AppointmentController::class, 'checkIn']);
$router->post('/staff/appointments/in-progress', [App\Controllers\Staff\AppointmentController::class, 'inProgress']);
$router->post('/staff/appointments/complete', [App\Controllers\Staff\AppointmentController::class, 'complete']);
$router->post('/staff/appointments/no-show', [App\Controllers\Staff\AppointmentController::class, 'noShow']);
$router->post('/staff/appointments/cancel', [App\Controllers\Staff\AppointmentController::class, 'cancel']);

$router->get('/dentist/availability', [DentistAvailabilityController::class, 'index']);
$router->post('/dentist/availability/weekly', [DentistAvailabilityController::class, 'storeWeekly']);
$router->post('/dentist/availability/unavailable/store', [DentistAvailabilityController::class, 'storeUnavailableDate']);
$router->post('/dentist/availability/unavailable/delete', [DentistAvailabilityController::class, 'deleteUnavailableDate']);
$router->post('/dentist/availability/override/store', [DentistAvailabilityController::class, 'storeDateOverride']);
$router->post('/dentist/availability/override/delete', [DentistAvailabilityController::class, 'deleteDateOverride']);

$router->get('/staff/patients', [StaffPatientController::class, 'index']);
$router->get('/staff/patients/show', [StaffPatientController::class, 'show']);
$router->get('/staff/patients/create', [StaffPatientController::class, 'create']);
$router->post('/staff/patients/store', [StaffPatientController::class, 'store']);
$router->post('/staff/patients/convert-from-appointment', [StaffPatientController::class, 'convertFromAppointment']);


$router->get('/dentist/clinical-record', [DentistClinicalRecordController::class, 'show']);
$router->post('/dentist/clinical-record/save-examination', [DentistClinicalRecordController::class, 'saveExamination']);
$router->post('/dentist/clinical-record/save-odontogram', [DentistClinicalRecordController::class, 'saveOdontogram']);
$router->post('/dentist/clinical-record/save-treatment', [DentistClinicalRecordController::class, 'saveTreatment']);

$router->get('/staff/billing/show', [StaffBillingController::class, 'show']);
$router->post('/staff/billing/record-payment', [StaffBillingController::class, 'recordPayment']);

$router->get('/staff/followups', [StaffFollowUpController::class, 'index']);
$router->get('/staff/followups/show', [StaffFollowUpController::class, 'show']);
$router->post('/staff/followups/create-from-treatment', [StaffFollowUpController::class, 'createFromTreatment']);
$router->post('/staff/followups/update-status', [StaffFollowUpController::class, 'updateStatus']);

$router->get('/staff/messages', [StaffMessageController::class, 'index']);
$router->get('/staff/messages/show', [StaffMessageController::class, 'show']);
$router->post('/staff/messages/reply', [StaffMessageController::class, 'reply']);

$router->get('/staff/attachments/show', [StaffAttachmentController::class, 'show']);
$router->post('/staff/attachments/upload', [StaffAttachmentController::class, 'upload']);



$router->get('/track-request', [AppointmentTrackingController::class, 'form']);
$router->post('/track-request/search', [AppointmentTrackingController::class, 'search']);
$router->post('/track-request/cancel', [AppointmentTrackingController::class, 'cancel']);


$router->get('/patient/appointments', [PatientAppointmentController::class, 'index']);
$router->get('/patient/appointments/request', [PatientAppointmentController::class, 'showRequest']);
$router->get('/patient/appointments/show', [PatientAppointmentController::class, 'showAppointment']);
$router->post('/patient/appointments/request/cancel', [PatientAppointmentController::class, 'cancelRequest']);


$router->get('/booking/provinces', [BookingController::class, 'provinces']);
$router->get('/booking/cities', [BookingController::class, 'cities']);
$router->get('/booking/barangays', [BookingController::class, 'barangays']);



$router->get('/booking/address-suggestions', [BookingController::class, 'addressSuggestions']);

$router->get('/staff/dashboard', [StaffDashboardController::class, 'index']);

$router->get('/dentist/dashboard', [DentistWorkspaceController::class, 'dashboard']);
$router->get('/dentist/patients', [DentistWorkspaceController::class, 'patients']);
$router->get('/dentist/appointments', [DentistWorkspaceController::class, 'appointments']);
$router->get('/dentist/dental-records', [DentistWorkspaceController::class, 'dentalRecords']);
$router->get('/dentist/treatments', [DentistWorkspaceController::class, 'treatments']);
$router->get('/dentist/followups', [DentistWorkspaceController::class, 'followUps']);
$router->get('/dentist/messages', [DentistWorkspaceController::class, 'messages']);

$router->get('/patient/dashboard', function () {
    Auth::requireRole('patient');
    echo '<h1>Patient Dashboard</h1>';
});

$router->get('/admin/dashboard', function () {
    Auth::requireRole('admin');
    echo '<h1>Admin Dashboard</h1>';
});