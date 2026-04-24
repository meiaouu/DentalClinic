<?php

namespace App\Repositories;

use App\Core\Database;
use PDO;

class AppointmentRequestRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO appointment_requests (
                request_code,
                patient_id,
                is_guest,
                source_channel,
                guest_first_name,
                guest_middle_name,
                guest_last_name,
                guest_contact_number,
                guest_email,
                sex,
                birth_date,
                civil_status,
                address,
                occupation,
                emergency_contact_name,
                emergency_contact_number,
                preferred_dentist_id,
                service_id,
                preferred_date,
                preferred_start_time,
                notes,
                request_status,
                reviewed_by_user_id,
                reviewed_at,
                converted_appointment_id,
                staff_notes,
                created_at,
                updated_at
            ) VALUES (
                :request_code,
                :patient_id,
                :is_guest,
                :source_channel,
                :guest_first_name,
                :guest_middle_name,
                :guest_last_name,
                :guest_contact_number,
                :guest_email,
                :sex,
                :birth_date,
                :civil_status,
                :address,
                :occupation,
                :emergency_contact_name,
                :emergency_contact_number,
                :preferred_dentist_id,
                :service_id,
                :preferred_date,
                :preferred_start_time,
                :notes,
                :request_status,
                :reviewed_by_user_id,
                :reviewed_at,
                :converted_appointment_id,
                :staff_notes,
                NOW(),
                NOW()
            )
        ");
        $stmt->execute($data);

        return (int) $this->db->lastInsertId();
    }

    public function paginateForStaff(?int $serviceId, string $sort, int $limit, int $offset): array
{
    $conditions = [];
    $params = [];

    if ($serviceId !== null && $serviceId > 0) {
        $conditions[] = 'ar.service_id = :service_id';
        $params['service_id'] = $serviceId;
    }

    $whereSql = '';
    if (!empty($conditions)) {
        $whereSql = 'WHERE ' . implode(' AND ', $conditions);
    }

    $orderSql = $sort === 'oldest'
        ? 'ORDER BY ar.created_at ASC, ar.request_id ASC'
        : 'ORDER BY ar.created_at DESC, ar.request_id DESC';

    $sql = "
        SELECT
            ar.request_id,
            ar.request_code,
            ar.patient_id,
            ar.is_guest,
            ar.guest_first_name,
            ar.guest_middle_name,
            ar.guest_last_name,
            ar.guest_contact_number,
            ar.guest_email,
            ar.preferred_date,
            ar.preferred_start_time,
            ar.notes,
            ar.request_status,
            ar.created_at,
            s.service_name,
            p.first_name AS patient_first_name,
            p.last_name AS patient_last_name
        FROM appointment_requests ar
        LEFT JOIN services s ON s.service_id = ar.service_id
        LEFT JOIN patients p ON p.patient_id = ar.patient_id
        $whereSql
        $orderSql
        LIMIT :limit OFFSET :offset
    ";

    $stmt = $this->db->prepare($sql);

    foreach ($params as $key => $value) {
        $stmt->bindValue(':' . $key, $value, \PDO::PARAM_INT);
    }

    $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll();
}

public function countForStaff(?int $serviceId): int
{
    $conditions = [];
    $params = [];

    if ($serviceId !== null && $serviceId > 0) {
        $conditions[] = 'service_id = :service_id';
        $params['service_id'] = $serviceId;
    }

    $whereSql = '';
    if (!empty($conditions)) {
        $whereSql = 'WHERE ' . implode(' AND ', $conditions);
    }

    $sql = "SELECT COUNT(*) FROM appointment_requests $whereSql";
    $stmt = $this->db->prepare($sql);

    foreach ($params as $key => $value) {
        $stmt->bindValue(':' . $key, $value, \PDO::PARAM_INT);
    }

    $stmt->execute();

    return (int) $stmt->fetchColumn();
}

    public function findDetailedById(int $requestId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                ar.*,
                s.service_name,
                p.first_name AS patient_first_name,
                p.middle_name AS patient_middle_name,
                p.last_name AS patient_last_name,
                d.dentist_id,
                du.first_name AS dentist_first_name,
                du.last_name AS dentist_last_name
            FROM appointment_requests ar
            LEFT JOIN services s ON s.service_id = ar.service_id
            LEFT JOIN patients p ON p.patient_id = ar.patient_id
            LEFT JOIN dentists d ON d.dentist_id = ar.preferred_dentist_id
            LEFT JOIN users du ON du.user_id = d.user_id
            WHERE ar.request_id = :request_id
            LIMIT 1
        ");
        $stmt->execute([
            'request_id' => $requestId,
        ]);

        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getAnswersByRequestId(int $requestId): array
    {
        $stmt = $this->db->prepare("
            SELECT
                ara.*,
                so.option_name,
                sov.value_label
            FROM appointment_request_answers ara
            LEFT JOIN service_options so ON so.option_id = ara.option_id
            LEFT JOIN service_option_values sov ON sov.value_id = ara.selected_value_id
            WHERE ara.request_id = :request_id
            ORDER BY ara.request_answer_id ASC
        ");
        $stmt->execute([
            'request_id' => $requestId,
        ]);

        return $stmt->fetchAll();
    }

    public function updateAfterConfirmation(
        int $requestId,
        int $appointmentId,
        int $staffUserId,
        ?string $staffNotes = null
    ): void {
        $stmt = $this->db->prepare("
            UPDATE appointment_requests
            SET request_status = 'confirmed',
                reviewed_by_user_id = :reviewed_by_user_id,
                reviewed_at = NOW(),
                converted_appointment_id = :converted_appointment_id,
                staff_notes = :staff_notes,
                updated_at = NOW()
            WHERE request_id = :request_id
        ");
        $stmt->execute([
            'reviewed_by_user_id' => $staffUserId,
            'converted_appointment_id' => $appointmentId,
            'staff_notes' => $staffNotes,
            'request_id' => $requestId,
        ]);
    }

    public function updateStatus(
        int $requestId,
        string $status,
        int $staffUserId,
        ?string $staffNotes = null
    ): void {
        $stmt = $this->db->prepare("
            UPDATE appointment_requests
            SET request_status = :request_status,
                reviewed_by_user_id = :reviewed_by_user_id,
                reviewed_at = NOW(),
                staff_notes = :staff_notes,
                updated_at = NOW()
            WHERE request_id = :request_id
        ");
        $stmt->execute([
            'request_status' => $status,
            'reviewed_by_user_id' => $staffUserId,
            'staff_notes' => $staffNotes,
            'request_id' => $requestId,
        ]);
    }

    public function updateReschedule(
        int $requestId,
        string $preferredDate,
        string $preferredStartTime,
        int $staffUserId,
        ?string $staffNotes = null
    ): void {
        $stmt = $this->db->prepare("
            UPDATE appointment_requests
            SET preferred_date = :preferred_date,
                preferred_start_time = :preferred_start_time,
                request_status = 'rescheduled',
                reviewed_by_user_id = :reviewed_by_user_id,
                reviewed_at = NOW(),
                staff_notes = :staff_notes,
                updated_at = NOW()
            WHERE request_id = :request_id
        ");
        $stmt->execute([
            'preferred_date' => $preferredDate,
            'preferred_start_time' => $preferredStartTime,
            'reviewed_by_user_id' => $staffUserId,
            'staff_notes' => $staffNotes,
            'request_id' => $requestId,
        ]);
    }


public function findByRequestCodeAndContact(string $requestCode, string $contactNumber): ?array
{
    $stmt = $this->db->prepare("
        SELECT
            ar.*,
            s.service_name,
            p.first_name AS patient_first_name,
            p.middle_name AS patient_middle_name,
            p.last_name AS patient_last_name,
            d.dentist_id,
            du.first_name AS dentist_first_name,
            du.last_name AS dentist_last_name
        FROM appointment_requests ar
        LEFT JOIN services s ON s.service_id = ar.service_id
        LEFT JOIN patients p ON p.patient_id = ar.patient_id
        LEFT JOIN dentists d ON d.dentist_id = ar.preferred_dentist_id
        LEFT JOIN users du ON du.user_id = d.user_id
        WHERE ar.request_code = :request_code
          AND (
                ar.guest_contact_number = :contact_number
                OR EXISTS (
                    SELECT 1
                    FROM patients px
                    WHERE px.patient_id = ar.patient_id
                      AND px.contact_number = :contact_number
                )
              )
        LIMIT 1
    ");
    $stmt->execute([
        'request_code' => $requestCode,
        'contact_number' => $contactNumber,
    ]);

    $row = $stmt->fetch();
    return $row ?: null;
}

public function cancelPendingByGuest(int $requestId, ?string $notes = null): void
{
    $stmt = $this->db->prepare("
        UPDATE appointment_requests
        SET request_status = 'cancelled_by_patient',
            staff_notes = CASE
                WHEN :notes IS NOT NULL AND :notes <> ''
                THEN :notes
                ELSE staff_notes
            END,
            updated_at = NOW()
        WHERE request_id = :request_id
          AND request_status IN ('pending', 'under_review', 'rescheduled')
    ");
    $stmt->execute([
        'request_id' => $requestId,
        'notes' => $notes,
    ]);

    if ($stmt->rowCount() < 1) {
        throw new \RuntimeException('This appointment request can no longer be cancelled.');
    }
}



public function createForPatient(int $patientId, array $data): int
{
    $stmt = $this->db->prepare("
        INSERT INTO appointment_requests (
            request_code,
            patient_id,
            is_guest,
            source_channel,
            guest_first_name,
            guest_middle_name,
            guest_last_name,
            guest_contact_number,
            guest_email,
            sex,
            birth_date,
            civil_status,
            address,
            occupation,
            emergency_contact_name,
            emergency_contact_number,
            preferred_dentist_id,
            service_id,
            preferred_date,
            preferred_start_time,
            notes,
            request_status,
            reviewed_by_user_id,
            reviewed_at,
            converted_appointment_id,
            staff_notes,
            created_at,
            updated_at
        ) VALUES (
            :request_code,
            :patient_id,
            :is_guest,
            :source_channel,
            :guest_first_name,
            :guest_middle_name,
            :guest_last_name,
            :guest_contact_number,
            :guest_email,
            :sex,
            :birth_date,
            :civil_status,
            :address,
            :occupation,
            :emergency_contact_name,
            :emergency_contact_number,
            :preferred_dentist_id,
            :service_id,
            :preferred_date,
            :preferred_start_time,
            :notes,
            :request_status,
            :reviewed_by_user_id,
            :reviewed_at,
            :converted_appointment_id,
            :staff_notes,
            NOW(),
            NOW()
        )
    ");

    $stmt->execute([
        'request_code' => $data['request_code'],
        'patient_id' => $patientId,
        'is_guest' => 0,
        'source_channel' => $data['source_channel'] ?? 'patient_portal',
        'guest_first_name' => null,
        'guest_middle_name' => null,
        'guest_last_name' => null,
        'guest_contact_number' => null,
        'guest_email' => null,
        'sex' => $data['sex'] ?? null,
        'birth_date' => $data['birth_date'] ?? null,
        'civil_status' => $data['civil_status'] ?? null,
        'address' => $data['address'] ?? null,
        'occupation' => $data['occupation'] ?? null,
        'emergency_contact_name' => $data['emergency_contact_name'] ?? null,
        'emergency_contact_number' => $data['emergency_contact_number'] ?? null,
        'preferred_dentist_id' => $data['preferred_dentist_id'],
        'service_id' => $data['service_id'],
        'preferred_date' => $data['preferred_date'],
        'preferred_start_time' => $data['preferred_start_time'],
        'notes' => $data['notes'] ?? null,
        'request_status' => $data['request_status'] ?? 'pending',
        'reviewed_by_user_id' => null,
        'reviewed_at' => null,
        'converted_appointment_id' => null,
        'staff_notes' => null,
    ]);

    return (int) $this->db->lastInsertId();
}

public function getByPatientId(int $patientId, int $limit = 10, int $offset = 0): array
{
    $stmt = $this->db->prepare("
        SELECT
            ar.*,
            s.service_name,
            du.first_name AS dentist_first_name,
            du.last_name AS dentist_last_name
        FROM appointment_requests ar
        LEFT JOIN services s ON s.service_id = ar.service_id
        LEFT JOIN dentists d ON d.dentist_id = ar.preferred_dentist_id
        LEFT JOIN users du ON du.user_id = d.user_id
        WHERE ar.patient_id = :patient_id
        ORDER BY ar.created_at DESC, ar.request_id DESC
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
        FROM appointment_requests
        WHERE patient_id = :patient_id
    ");
    $stmt->execute([
        'patient_id' => $patientId,
    ]);

    return (int) $stmt->fetchColumn();
}

public function findByIdAndPatientId(int $requestId, int $patientId): ?array
{
    $stmt = $this->db->prepare("
        SELECT
            ar.*,
            s.service_name,
            du.first_name AS dentist_first_name,
            du.last_name AS dentist_last_name
        FROM appointment_requests ar
        LEFT JOIN services s ON s.service_id = ar.service_id
        LEFT JOIN dentists d ON d.dentist_id = ar.preferred_dentist_id
        LEFT JOIN users du ON du.user_id = d.user_id
        WHERE ar.request_id = :request_id
          AND ar.patient_id = :patient_id
        LIMIT 1
    ");
    $stmt->execute([
        'request_id' => $requestId,
        'patient_id' => $patientId,
    ]);

    $row = $stmt->fetch();
    return $row ?: null;
}

public function cancelPendingByPatient(int $requestId, int $patientId, ?string $notes = null): void
{
    $stmt = $this->db->prepare("
        UPDATE appointment_requests
        SET request_status = 'cancelled_by_patient',
            staff_notes = CASE
                WHEN :notes IS NOT NULL AND :notes <> ''
                THEN :notes
                ELSE staff_notes
            END,
            updated_at = NOW()
        WHERE request_id = :request_id
          AND patient_id = :patient_id
          AND request_status IN ('pending', 'under_review', 'rescheduled')
    ");
    $stmt->execute([
        'request_id' => $requestId,
        'patient_id' => $patientId,
        'notes' => $notes,
    ]);

    if ($stmt->rowCount() < 1) {
        throw new \RuntimeException('This appointment request can no longer be cancelled.');
    }
}

public function countPendingRequests(): int
{
    $sql = "
        SELECT COUNT(*)
        FROM appointment_requests
        WHERE request_status = 'pending'
    ";

    $stmt = $this->db->query($sql);

    return (int) $stmt->fetchColumn();
}

public function getPendingRequests(int $limit = 10, int $offset = 0): array
{
    $sql = "
        SELECT
            ar.*,
            s.service_name,
            p.first_name AS patient_first_name,
            p.last_name AS patient_last_name
        FROM appointment_requests ar
        LEFT JOIN services s ON s.service_id = ar.service_id
        LEFT JOIN patients p ON p.patient_id = ar.patient_id
        WHERE ar.request_status = 'pending'
        ORDER BY ar.preferred_date ASC, ar.preferred_start_time ASC
        LIMIT :limit OFFSET :offset
    ";

    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(\PDO::FETCH_ASSOC) ?: [];
}

public function assignPatient(int $requestId, int $patientId): void
{
    $stmt = $this->db->prepare("
        UPDATE appointment_requests
        SET patient_id = :patient_id,
            updated_at = NOW()
        WHERE request_id = :request_id
    ");

    $stmt->execute([
        ':patient_id' => $patientId,
        ':request_id' => $requestId,
    ]);
}
}