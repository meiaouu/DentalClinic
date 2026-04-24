<?php

namespace App\Repositories;

use App\Core\Database;
use PDO;

class AppointmentRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function hasDentistConflict(
    int $dentistId,
    string $date,
    string $startTime,
    string $endTime
): bool {
    $stmt = $this->db->prepare("
        SELECT COUNT(*)
        FROM appointments
        WHERE dentist_id = :dentist_id
          AND appointment_date = :appointment_date
          AND status IN ('confirmed', 'checked_in', 'in_progress')
          AND start_time < :end_time
          AND end_time > :start_time
    ");
    $stmt->execute([
        'dentist_id' => $dentistId,
        'appointment_date' => $date,
        'start_time' => $startTime,
        'end_time' => $endTime,
    ]);

    return (int) $stmt->fetchColumn() > 0;
}

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO appointments (
                appointment_code,
                request_id,
                dentist_id,
                patient_id,
                service_id,
                appointment_date,
                start_time,
                end_time,
                estimated_duration_minutes,
                estimated_price,
                status,
                arrival_status,
                grace_period_minutes,
                booked_by,
                confirmed_by,
                remarks,
                created_at,
                updated_at
            ) VALUES (
                :appointment_code,
                :request_id,
                :dentist_id,
                :patient_id,
                :service_id,
                :appointment_date,
                :start_time,
                :end_time,
                :estimated_duration_minutes,
                :estimated_price,
                :status,
                :arrival_status,
                :grace_period_minutes,
                :booked_by,
                :confirmed_by,
                :remarks,
                NOW(),
                NOW()
            )
        ");

        $stmt->execute([
            'appointment_code' => $data['appointment_code'],
            'request_id' => $data['request_id'],
            'dentist_id' => $data['dentist_id'],
            'patient_id' => $data['patient_id'],
            'service_id' => $data['service_id'],
            'appointment_date' => $data['appointment_date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'estimated_duration_minutes' => $data['estimated_duration_minutes'],
            'estimated_price' => $data['estimated_price'],
            'status' => $data['status'],
            'arrival_status' => $data['arrival_status'],
            'grace_period_minutes' => $data['grace_period_minutes'],
            'booked_by' => $data['booked_by'],
            'confirmed_by' => $data['confirmed_by'],
            'remarks' => $data['remarks'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function paginateByDate(string $date, ?string $status = null, int $limit = 20, int $offset = 0): array
{
    $sql = "
        SELECT
            a.*,
            s.service_name,
            COALESCE(NULLIF(TRIM(p.first_name), ''), ar.guest_first_name) AS patient_first_name,
            COALESCE(NULLIF(TRIM(p.last_name), ''), ar.guest_last_name) AS patient_last_name,
            COALESCE(NULLIF(TRIM(p.contact_number), ''), ar.guest_contact_number) AS patient_contact_number,
            COALESCE(NULLIF(TRIM(p.email), ''), ar.guest_email) AS patient_email,
            du.first_name AS dentist_first_name,
            du.last_name AS dentist_last_name
        FROM appointments a
        LEFT JOIN appointment_requests ar ON ar.request_id = a.request_id
        LEFT JOIN services s ON s.service_id = a.service_id
        LEFT JOIN patients p ON p.patient_id = a.patient_id
        LEFT JOIN dentists d ON d.dentist_id = a.dentist_id
        LEFT JOIN users du ON du.user_id = d.user_id
        WHERE a.appointment_date = :appointment_date
    ";

    if ($status !== null && $status !== '') {
        $sql .= " AND a.status = :status";
    }

    $sql .= " ORDER BY a.start_time ASC LIMIT :limit OFFSET :offset";

    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':appointment_date', $date);

    if ($status !== null && $status !== '') {
        $stmt->bindValue(':status', $status);
    }

    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

    public function countByDate(string $date, ?string $status = null): int
{
    $sql = "
        SELECT COUNT(*)
        FROM appointments
        WHERE appointment_date = :appointment_date
    ";

    $params = [
        ':appointment_date' => $date,
    ];

    if ($status !== null && $status !== '') {
        $sql .= " AND status = :status";
        $params[':status'] = $status;
    }

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);

    return (int) $stmt->fetchColumn();
}

public function countUpcomingFromDate(string $date): int
{
    $sql = "
        SELECT COUNT(*)
        FROM appointments
        WHERE appointment_date > :today
          AND status NOT IN ('completed', 'cancelled', 'no_show')
    ";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':today' => $date,
    ]);

    return (int) $stmt->fetchColumn();
}

   public function findDetailedById(int $appointmentId): ?array
{
    $stmt = $this->db->prepare("
        SELECT
            a.*,
            s.service_name,
            s.description AS service_description,
            COALESCE(NULLIF(TRIM(p.first_name), ''), ar.guest_first_name) AS patient_first_name,
            COALESCE(NULLIF(TRIM(p.middle_name), ''), ar.guest_middle_name) AS patient_middle_name,
            COALESCE(NULLIF(TRIM(p.last_name), ''), ar.guest_last_name) AS patient_last_name,
            COALESCE(NULLIF(TRIM(p.contact_number), ''), ar.guest_contact_number) AS patient_contact_number,
            COALESCE(NULLIF(TRIM(p.email), ''), ar.guest_email) AS patient_email,
            du.first_name AS dentist_first_name,
            du.last_name AS dentist_last_name
        FROM appointments a
        LEFT JOIN appointment_requests ar ON ar.request_id = a.request_id
        LEFT JOIN services s ON s.service_id = a.service_id
        LEFT JOIN patients p ON p.patient_id = a.patient_id
        LEFT JOIN dentists d ON d.dentist_id = a.dentist_id
        LEFT JOIN users du ON du.user_id = d.user_id
        WHERE a.appointment_id = :appointment_id
        LIMIT 1
    ");
    $stmt->execute([
        'appointment_id' => $appointmentId,
    ]);

    $appointment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$appointment) {
        return null;
    }

    $logStmt = $this->db->prepare("
        SELECT *
        FROM appointment_status_logs
        WHERE appointment_id = :appointment_id
        ORDER BY changed_at DESC, log_id DESC
    ");
    $logStmt->execute([
        'appointment_id' => $appointmentId,
    ]);

    $appointment['status_logs'] = $logStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

    return $appointment;
}

    public function updateStatus(
        int $appointmentId,
        string $status,
        ?string $remarks = null,
        array $extraFields = []
    ): void {
        $allowedExtra = [
    'arrival_status',
    'checked_in_at',
    'started_at',
    'completed_at',
    'no_show_at',
    'cancelled_by',
];

        $sets = ["status = :status", "updated_at = NOW()"];
        $params = [
            'status' => $status,
            'appointment_id' => $appointmentId,
        ];

        if ($remarks !== null) {
            $sets[] = "remarks = :remarks";
            $params['remarks'] = $remarks;
        }

        foreach ($extraFields as $field => $value) {
            if (in_array($field, $allowedExtra, true)) {
                $sets[] = "{$field} = :{$field}";
                $params[$field] = $value;
            }
        }

        $sql = "UPDATE appointments SET " . implode(', ', $sets) . " WHERE appointment_id = :appointment_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
    }


    public function updateSchedule(
    int $appointmentId,
    string $appointmentDate,
    string $startTime,
    string $endTime,
    string $status = 'rescheduled',
    ?string $remarks = null
): void {
    $stmt = $this->db->prepare("
        UPDATE appointments
        SET appointment_date = :appointment_date,
            start_time = :start_time,
            end_time = :end_time,
            status = :status,
            remarks = :remarks,
            updated_at = NOW()
        WHERE appointment_id = :appointment_id
    ");

    $stmt->execute([
        'appointment_id' => $appointmentId,
        'appointment_date' => $appointmentDate,
        'start_time' => $startTime,
        'end_time' => $endTime,
        'status' => $status,
        'remarks' => $remarks,
    ]);
}

    public function updateArrivalStatus(int $appointmentId, string $arrivalStatus): void
    {
        $stmt = $this->db->prepare("
            UPDATE appointments
            SET arrival_status = :arrival_status,
                updated_at = NOW()
            WHERE appointment_id = :appointment_id
        ");
        $stmt->execute([
            'arrival_status' => $arrivalStatus,
            'appointment_id' => $appointmentId,
        ]);
    }



    public function getWaitingQueueByDate(string $date): array
{
    $sql = "
        SELECT
            a.*,
            s.service_name,
            p.first_name AS patient_first_name,
            p.last_name AS patient_last_name,
            du.first_name AS dentist_first_name,
            du.last_name AS dentist_last_name
        FROM appointments a
        LEFT JOIN services s ON s.service_id = a.service_id
        LEFT JOIN patients p ON p.patient_id = a.patient_id
        LEFT JOIN dentists d ON d.dentist_id = a.dentist_id
        LEFT JOIN users du ON du.user_id = d.user_id
        WHERE a.appointment_date = :appointment_date
          AND a.status = 'checked_in'
        ORDER BY
            CASE
                WHEN a.checked_in_at IS NOT NULL THEN 0
                ELSE 1
            END ASC,
            a.checked_in_at ASC,
            a.start_time ASC,
            a.appointment_id ASC
    ";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':appointment_date' => $date,
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

public function getInProgressQueueByDate(string $date): array
{
    $sql = "
        SELECT
            a.*,
            s.service_name,
            p.first_name AS patient_first_name,
            p.last_name AS patient_last_name,
            du.first_name AS dentist_first_name,
            du.last_name AS dentist_last_name
        FROM appointments a
        LEFT JOIN services s ON s.service_id = a.service_id
        LEFT JOIN patients p ON p.patient_id = a.patient_id
        LEFT JOIN dentists d ON d.dentist_id = a.dentist_id
        LEFT JOIN users du ON du.user_id = d.user_id
        WHERE a.appointment_date = :appointment_date
          AND a.status = 'in_progress'
        ORDER BY
            a.started_at ASC,
            a.start_time ASC,
            a.appointment_id ASC
    ";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':appointment_date' => $date,
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}


public function getByDateAndStatus(string $date, array $statuses): array
{
    if (empty($statuses)) {
        return [];
    }

    $placeholders = implode(',', array_fill(0, count($statuses), '?'));

    $sql = "
        SELECT
            a.*,
            p.first_name AS patient_first_name,
            p.last_name AS patient_last_name,
            du.first_name AS dentist_first_name,
            du.last_name AS dentist_last_name,
            s.service_name
        FROM appointments a
        LEFT JOIN patients p ON p.patient_id = a.patient_id
        LEFT JOIN dentists den ON den.dentist_id = a.dentist_id
        LEFT JOIN users du ON du.user_id = den.user_id
        LEFT JOIN services s ON s.service_id = a.service_id
        WHERE a.appointment_date = ?
          AND a.status IN ($placeholders)
        ORDER BY
            COALESCE(a.checked_in_at, a.start_time) ASC,
            a.start_time ASC,
            a.appointment_id ASC
    ";

    $stmt = $this->db->prepare($sql);
    $stmt->execute(array_merge([$date], $statuses));

    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}


public function getByDate(string $date): array
{
    $stmt = $this->db->prepare("
        SELECT a.*, p.first_name AS patient_first_name, p.last_name AS patient_last_name
        FROM appointments a
        LEFT JOIN patients p ON p.patient_id = a.patient_id
        WHERE a.appointment_date = :date
        ORDER BY a.start_time ASC
    ");

    $stmt->execute([':date' => $date]);
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}

public function getCompletedQueueByDate(string $date): array
{
    $sql = "
        SELECT
            a.*,
            s.service_name,
            p.first_name AS patient_first_name,
            p.last_name AS patient_last_name,
            du.first_name AS dentist_first_name,
            du.last_name AS dentist_last_name
        FROM appointments a
        LEFT JOIN services s ON s.service_id = a.service_id
        LEFT JOIN patients p ON p.patient_id = a.patient_id
        LEFT JOIN dentists d ON d.dentist_id = a.dentist_id
        LEFT JOIN users du ON du.user_id = d.user_id
        WHERE a.appointment_date = :appointment_date
          AND a.status = 'completed'
        ORDER BY
            a.completed_at DESC,
            a.start_time ASC,
            a.appointment_id ASC
    ";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':appointment_date' => $date,
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

public function getActiveScheduleByDate(string $date): array
{
    $sql = "
        SELECT
            a.*,
            s.service_name,
            p.first_name AS patient_first_name,
            p.last_name AS patient_last_name,
            du.first_name AS dentist_first_name,
            du.last_name AS dentist_last_name
        FROM appointments a
        LEFT JOIN services s ON s.service_id = a.service_id
        LEFT JOIN patients p ON p.patient_id = a.patient_id
        LEFT JOIN dentists d ON d.dentist_id = a.dentist_id
        LEFT JOIN users du ON du.user_id = d.user_id
        WHERE a.appointment_date = :appointment_date
        ORDER BY
            CASE
                WHEN a.status IN ('checked_in', 'in_progress') THEN 0
                WHEN a.status IN ('confirmed', 'rescheduled') THEN 1
                ELSE 2
            END ASC,
            a.start_time ASC,
            a.appointment_id ASC
    ";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':appointment_date' => $date,
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

public function paginateByPatientId(int $patientId, int $limit = 15, int $offset = 0): array
{
    $stmt = $this->db->prepare("
        SELECT
            a.*,
            s.service_name,
            du.first_name AS dentist_first_name,
            du.last_name AS dentist_last_name
        FROM appointments a
        LEFT JOIN services s ON s.service_id = a.service_id
        LEFT JOIN dentists d ON d.dentist_id = a.dentist_id
        LEFT JOIN users du ON du.user_id = d.user_id
        WHERE a.patient_id = :patient_id
        ORDER BY a.appointment_date DESC, a.start_time DESC, a.appointment_id DESC
        LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':patient_id', $patientId, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}




public function getByPatientId(int $patientId, int $limit = 10, int $offset = 0): array
{
    $stmt = $this->db->prepare("
        SELECT
            a.*,
            s.service_name,
            du.first_name AS dentist_first_name,
            du.last_name AS dentist_last_name
        FROM appointments a
        LEFT JOIN services s ON s.service_id = a.service_id
        LEFT JOIN dentists d ON d.dentist_id = a.dentist_id
        LEFT JOIN users du ON du.user_id = d.user_id
        WHERE a.patient_id = :patient_id
        ORDER BY a.appointment_date DESC, a.start_time DESC, a.appointment_id DESC
        LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':patient_id', $patientId, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

public function countByPatientId(int $patientId): int
{
    $stmt = $this->db->prepare("
        SELECT COUNT(*)
        FROM appointments
        WHERE patient_id = :patient_id
    ");
    $stmt->execute([':patient_id' => $patientId]);

    return (int) $stmt->fetchColumn();
}

public function findByIdAndPatientId(int $appointmentId, int $patientId): ?array
{
    $stmt = $this->db->prepare("
        SELECT
            a.*,
            s.service_name,
            s.description AS service_description,
            du.first_name AS dentist_first_name,
            du.last_name AS dentist_last_name
        FROM appointments a
        LEFT JOIN services s ON s.service_id = a.service_id
        LEFT JOIN dentists d ON d.dentist_id = a.dentist_id
        LEFT JOIN users du ON du.user_id = d.user_id
        WHERE a.appointment_id = :appointment_id
          AND a.patient_id = :patient_id
        LIMIT 1
    ");
    $stmt->execute([
        'appointment_id' => $appointmentId,
        'patient_id' => $patientId,
    ]);

    $row = $stmt->fetch();
    return $row ?: null;
}

public function cancelPendingByPatient(int $appointmentId, int $patientId, ?string $reason = null): void
{
    $stmt = $this->db->prepare("
        UPDATE appointments
        SET status = 'cancelled',
            cancellation_reason = :cancellation_reason,
            updated_at = NOW()
        WHERE appointment_id = :appointment_id
          AND patient_id = :patient_id
          AND status = 'pending'
    ");
    $stmt->execute([
        'appointment_id' => $appointmentId,
        'patient_id' => $patientId,
        'cancellation_reason' => $reason,
    ]);

    if ($stmt->rowCount() < 1) {
        throw new \RuntimeException('This appointment can no longer be cancelled by the patient.');
    }
}



public function countActiveByDate(string $date): int
{
    $sql = "
        SELECT COUNT(*)
        FROM appointments
        WHERE appointment_date = :appointment_date
          AND status NOT IN ('completed', 'cancelled', 'no_show')
    ";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':appointment_date' => $date,
    ]);

    return (int) $stmt->fetchColumn();
}

public function getActiveByDate(string $date, int $limit = 10): array
{
    $sql = "
        SELECT
            a.*,
            p.first_name AS patient_first_name,
            p.last_name AS patient_last_name,
            d.first_name AS dentist_first_name,
            d.last_name AS dentist_last_name,
            s.service_name
        FROM appointments a
        LEFT JOIN patients p ON p.patient_id = a.patient_id
        LEFT JOIN dentists den ON den.dentist_id = a.dentist_id
        LEFT JOIN users d ON d.user_id = den.user_id
        LEFT JOIN services s ON s.service_id = a.service_id
        WHERE a.appointment_date = :appointment_date
          AND a.status NOT IN ('completed', 'cancelled', 'no_show')
        ORDER BY a.start_time ASC
        LIMIT {$limit}
    ";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':appointment_date' => $date,
    ]);

    return $stmt->fetchAll(\PDO::FETCH_ASSOC) ?: [];
}

public function assignPatient(int $appointmentId, int $patientId): void
{
    $stmt = $this->db->prepare("
        UPDATE appointments
        SET patient_id = :patient_id
        WHERE appointment_id = :appointment_id
    ");
    $stmt->execute([
        ':patient_id' => $patientId,
        ':appointment_id' => $appointmentId,
    ]);
}






}