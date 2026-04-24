<?php

namespace App\Controllers\Staff;

use App\Core\Auth;
use App\Core\View;
use App\Repositories\AppointmentRepository;
use App\Repositories\AppointmentRequestRepository;
use App\Repositories\PatientRepository;

class DashboardController
{
    private AppointmentRepository $appointments;
    private AppointmentRequestRepository $requests;
    private PatientRepository $patients;

    public function __construct()
    {
        $this->appointments = new AppointmentRepository();
        $this->requests = new AppointmentRequestRepository();
        $this->patients = new PatientRepository();
    }

    public function index(): void
{
    Auth::requireRole('staff');

    $today = date('Y-m-d');

    // EXISTING DATA (keep this)
    $todayAppointments = $this->appointments->paginateByDate($today, null, 50, 0);
    $todayAppointmentsCount = count($todayAppointments);

    $recentRequests = $this->requests->getPendingRequests(10, 0);
    $pendingRequestsCount = count($recentRequests);

    $upcomingAppointmentsCount = $this->appointments->countUpcomingFromDate($today);
    $patientsCount = $this->patients->countAll();

    // =========================
    // QUEUE LOGIC (NEW)
    // =========================

    $waitingQueue = [];
    $inProgress = [];
    $completed = [];

    foreach ($todayAppointments as $appt) {
        $status = (string) ($appt['status'] ?? '');

        if ($status === 'checked_in') {
            $waitingQueue[] = $appt;
        } elseif ($status === 'in_progress') {
            $inProgress[] = $appt;
        } elseif (in_array($status, ['completed', 'no_show', 'cancelled'], true)) {
            $completed[] = $appt;
        }
    }

    // SORT waiting queue (IMPORTANT: queue order)
    usort($waitingQueue, function ($a, $b) {
        return strcmp(
            (string) ($a['checked_in_at'] ?? $a['start_time']),
            (string) ($b['checked_in_at'] ?? $b['start_time'])
        );
    });

    // NEXT PATIENT
    $nextPatient = $waitingQueue[0] ?? null;

    // =========================
    // SEND TO VIEW
    // =========================

    View::render('staff.dashboard', [
        // existing
        'pendingRequestsCount' => $pendingRequestsCount,
        'todayAppointmentsCount' => $todayAppointmentsCount,
        'patientsCount' => $patientsCount,
        'pendingFollowUpsCount' => 0,
        'todayAppointments' => $todayAppointments,
        'recentRequests' => $recentRequests,
        'upcomingAppointmentsCount' => $upcomingAppointmentsCount,
        'authUser' => Auth::user(),

        // NEW QUEUE DATA
        'waitingQueue' => $waitingQueue,
        'inProgress' => $inProgress,
        'completed' => $completed,
        'nextPatient' => $nextPatient,
    ]);
}
}