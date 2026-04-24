<?php

namespace App\Repositories;

use App\Core\Database;
use PDO;

class PatientRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare("
            SELECT
                patient_id,
                patient_code,
                first_name,
                middle_name,
                last_name,
                contact_number,
                email,
                created_at
            FROM patients
            ORDER BY last_name ASC, first_name ASC
        ");
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function paginateForStaff(?string $keyword, int $limit, int $offset): array
    {
        $sql = "
            SELECT
                p.patient_id,
                p.patient_code,
                p.first_name,
                p.middle_name,
                p.last_name,
                p.contact_number,
                p.email,
                p.created_at,
                COUNT(a.appointment_id) AS appointment_count
            FROM patients p
            LEFT JOIN appointments a
                ON a.patient_id = p.patient_id
            WHERE
                :keyword = ''
                OR p.patient_code LIKE :like_keyword
                OR p.first_name LIKE :like_keyword
                OR p.middle_name LIKE :like_keyword
                OR p.last_name LIKE :like_keyword
                OR p.contact_number LIKE :like_keyword
                OR p.email LIKE :like_keyword
            GROUP BY
                p.patient_id, p.patient_code, p.first_name, p.middle_name, p.last_name,
                p.contact_number, p.email, p.created_at
            ORDER BY p.created_at DESC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->db->prepare($sql);
        $like = '%' . ($keyword ?? '') . '%';
        $stmt->bindValue(':keyword', $keyword ?? '');
        $stmt->bindValue(':like_keyword', $like);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function countForStaff(?string $keyword): int
    {
        $sql = "
            SELECT COUNT(*) 
            FROM patients p
            WHERE
                :keyword = ''
                OR p.patient_code LIKE :like_keyword
                OR p.first_name LIKE :like_keyword
                OR p.middle_name LIKE :like_keyword
                OR p.last_name LIKE :like_keyword
                OR p.contact_number LIKE :like_keyword
                OR p.email LIKE :like_keyword
        ";

        $stmt = $this->db->prepare($sql);
        $like = '%' . ($keyword ?? '') . '%';
        $stmt->bindValue(':keyword', $keyword ?? '');
        $stmt->bindValue(':like_keyword', $like);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public function findById(int $patientId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM patients
            WHERE patient_id = :patient_id
            LIMIT 1
        ");
        $stmt->execute([':patient_id' => $patientId]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM patients
            WHERE user_id = :user_id
            LIMIT 1
        ");
        $stmt->execute([
            ':user_id' => $userId,
        ]);

        $patient = $stmt->fetch(PDO::FETCH_ASSOC);
        return $patient ?: null;
    }

    public function findMedicalHistory(int $patientId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM patient_medical_histories
            WHERE patient_id = :patient_id
            ORDER BY medical_history_id DESC
            LIMIT 1
        ");
        $stmt->execute([':patient_id' => $patientId]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findDentalHistory(int $patientId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM patient_dental_histories
            WHERE patient_id = :patient_id
            ORDER BY dental_history_id DESC
            LIMIT 1
        ");
        $stmt->execute([':patient_id' => $patientId]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function getAppointmentHistory(int $patientId): array
    {
        $stmt = $this->db->prepare("
            SELECT
                a.appointment_id,
                a.appointment_code,
                a.appointment_date,
                a.start_time,
                a.end_time,
                a.status,
                a.created_at,
                s.service_name,
                d.dentist_id,
                u.first_name AS dentist_first_name,
                u.last_name AS dentist_last_name
            FROM appointments a
            LEFT JOIN services s ON s.service_id = a.service_id
            LEFT JOIN dentists d ON d.dentist_id = a.dentist_id
            LEFT JOIN users u ON u.user_id = d.user_id
            WHERE a.patient_id = :patient_id
            ORDER BY a.appointment_date DESC, a.start_time DESC
        ");
        $stmt->execute([':patient_id' => $patientId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function findDuplicateByContact(string $contactNumber): ?array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM patients
            WHERE contact_number = :contact_number
            LIMIT 1
        ");
        $stmt->execute([':contact_number' => $contactNumber]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findByContactNumber(string $contactNumber): ?array
    {
        return $this->findDuplicateByContact($contactNumber);
    }

    public function findDuplicateByEmail(string $email): ?array
    {
        if ($email === '') {
            return null;
        }

        $stmt = $this->db->prepare("
            SELECT *
            FROM patients
            WHERE LOWER(email) = LOWER(:email)
            LIMIT 1
        ");
        $stmt->execute([':email' => $email]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findDuplicateByNameAndBirthDate(
        string $firstName,
        string $middleName,
        string $lastName,
        ?string $birthDate
    ): ?array {
        if (!$birthDate) {
            return null;
        }

        $stmt = $this->db->prepare("
            SELECT *
            FROM patients
            WHERE
                LOWER(first_name) = LOWER(:first_name)
                AND LOWER(COALESCE(middle_name, '')) = LOWER(:middle_name)
                AND LOWER(last_name) = LOWER(:last_name)
                AND birth_date = :birth_date
            LIMIT 1
        ");
        $stmt->execute([
            ':first_name' => $firstName,
            ':middle_name' => $middleName,
            ':last_name' => $lastName,
            ':birth_date' => $birthDate,
        ]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

   public function create(array $data): int
{
    $stmt = $this->db->prepare("
        INSERT INTO patients (
            user_id,
            patient_code,
            first_name,
            middle_name,
            last_name,
            sex,
            birth_date,
            civil_status,
            address,
            occupation,
            contact_number,
            email,
            emergency_contact_name,
            emergency_contact_number,
            notes,
            profile_status,
            created_by,
            created_at,
            updated_at
        ) VALUES (
            :user_id,
            :patient_code,
            :first_name,
            :middle_name,
            :last_name,
            :sex,
            :birth_date,
            :civil_status,
            :address,
            :occupation,
            :contact_number,
            :email,
            :emergency_contact_name,
            :emergency_contact_number,
            :notes,
            :profile_status,
            :created_by,
            NOW(),
            NOW()
        )
    ");

    $stmt->execute([
        'user_id' => $data['user_id'],
        'patient_code' => $data['patient_code'],
        'first_name' => $data['first_name'],
        'middle_name' => $data['middle_name'],
        'last_name' => $data['last_name'],
        'sex' => $data['sex'],
        'birth_date' => $data['birth_date'],
        'civil_status' => $data['civil_status'],
        'address' => $data['address'],
        'occupation' => $data['occupation'],
        'contact_number' => $data['contact_number'],
        'email' => $data['email'],
        'emergency_contact_name' => $data['emergency_contact_name'],
        'emergency_contact_number' => $data['emergency_contact_number'],
        'notes' => $data['notes'],
        'profile_status' => $data['profile_status'],
        'created_by' => $data['created_by'],
    ]);

    return (int) $this->db->lastInsertId();
}
public function countAll(): int
{
    $stmt = $this->db->prepare("
        SELECT COUNT(*)
        FROM patients
    ");
    $stmt->execute();

    return (int) $stmt->fetchColumn();
}



    public function update(int $patientId, array $data): void
    {
        $stmt = $this->db->prepare("
            UPDATE patients SET
                first_name = :first_name,
                middle_name = :middle_name,
                last_name = :last_name,
                sex = :sex,
                birth_date = :birth_date,
                civil_status = :civil_status,
                address = :address,
                occupation = :occupation,
                contact_number = :contact_number,
                email = :email,
                emergency_contact_name = :emergency_contact_name,
                emergency_contact_number = :emergency_contact_number,
                notes = :notes,
                profile_status = :profile_status
            WHERE patient_id = :patient_id
        ");

        $stmt->execute([
            ':patient_id' => $patientId,
            ':first_name' => $data['first_name'],
            ':middle_name' => $data['middle_name'] ?? null,
            ':last_name' => $data['last_name'],
            ':sex' => $data['sex'] ?? null,
            ':birth_date' => $data['birth_date'] ?? null,
            ':civil_status' => $data['civil_status'] ?? null,
            ':address' => $data['address'] ?? null,
            ':occupation' => $data['occupation'] ?? null,
            ':contact_number' => $data['contact_number'] ?? null,
            ':email' => $data['email'] ?? null,
            ':emergency_contact_name' => $data['emergency_contact_name'] ?? null,
            ':emergency_contact_number' => $data['emergency_contact_number'] ?? null,
            ':notes' => $data['notes'] ?? null,
            ':profile_status' => $data['profile_status'] ?? 'active',
        ]);
    }

    public function upsertMedicalHistory(int $patientId, array $data): void
    {
        $existing = $this->findMedicalHistory($patientId);

        if ($existing) {
            $stmt = $this->db->prepare("
                UPDATE patient_medical_histories SET
                    physician_name = :physician_name,
                    physician_contact = :physician_contact,
                    allergies = :allergies,
                    medications = :medications,
                    blood_pressure = :blood_pressure,
                    diabetes = :diabetes,
                    pregnancy_status = :pregnancy_status,
                    bleeding_disorder = :bleeding_disorder,
                    notes = :notes,
                    updated_by = :updated_by
                WHERE patient_id = :patient_id
            ");
        } else {
            $stmt = $this->db->prepare("
                INSERT INTO patient_medical_histories (
                    patient_id, physician_name, physician_contact, allergies,
                    medications, blood_pressure, diabetes, pregnancy_status,
                    bleeding_disorder, notes, updated_by
                ) VALUES (
                    :patient_id, :physician_name, :physician_contact, :allergies,
                    :medications, :blood_pressure, :diabetes, :pregnancy_status,
                    :bleeding_disorder, :notes, :updated_by
                )
            ");
        }

        $stmt->execute([
            ':patient_id' => $patientId,
            ':physician_name' => $data['physician_name'] ?? null,
            ':physician_contact' => $data['physician_contact'] ?? null,
            ':allergies' => $data['allergies'] ?? null,
            ':medications' => $data['medications'] ?? null,
            ':blood_pressure' => $data['blood_pressure'] ?? null,
            ':diabetes' => $data['diabetes'] ?? null,
            ':pregnancy_status' => $data['pregnancy_status'] ?? null,
            ':bleeding_disorder' => $data['bleeding_disorder'] ?? null,
            ':notes' => $data['notes'] ?? null,
            ':updated_by' => $data['updated_by'],
        ]);
    }

public function createFromAppointmentRequest(array $request): int
{
    $stmt = $this->db->prepare("
        INSERT INTO patients (
            first_name,
            middle_name,
            last_name,
            contact_number,
            email,
            created_at,
            updated_at
        ) VALUES (
            :first_name,
            :middle_name,
            :last_name,
            :contact_number,
            :email,
            NOW(),
            NOW()
        )
    ");

    $stmt->execute([
        'first_name' => $request['guest_first_name'] ?? '',
        'middle_name' => $request['guest_middle_name'] ?? null,
        'last_name' => $request['guest_last_name'] ?? '',
        'contact_number' => $request['guest_contact_number'] ?? null,
        'email' => $request['guest_email'] ?? null,
    ]);

    return (int) $this->db->lastInsertId();
}




    public function upsertDentalHistory(int $patientId, array $data): void
    {
        $existing = $this->findDentalHistory($patientId);

        if ($existing) {
            $stmt = $this->db->prepare("
                UPDATE patient_dental_histories SET
                    previous_dentist = :previous_dentist,
                    last_dental_visit = :last_dental_visit,
                    gums_bleed = :gums_bleed,
                    bad_breath = :bad_breath,
                    loose_teeth = :loose_teeth,
                    sensitive_teeth = :sensitive_teeth,
                    clicking_jaw = :clicking_jaw,
                    notes = :notes,
                    updated_by = :updated_by,
                    updated_at = NOW()
                WHERE patient_id = :patient_id
            ");
        } else {
            $stmt = $this->db->prepare("
                INSERT INTO patient_dental_histories (
                    patient_id, previous_dentist, last_dental_visit, gums_bleed,
                    bad_breath, loose_teeth, sensitive_teeth, clicking_jaw,
                    notes, updated_by, created_at, updated_at
                ) VALUES (
                    :patient_id, :previous_dentist, :last_dental_visit, :gums_bleed,
                    :bad_breath, :loose_teeth, :sensitive_teeth, :clicking_jaw,
                    :notes, :updated_by, NOW(), NOW()
                )
            ");
        }

        $stmt->execute([
            ':patient_id' => $patientId,
            ':previous_dentist' => $data['previous_dentist'] ?? null,
            ':last_dental_visit' => $data['last_dental_visit'] ?? null,
            ':gums_bleed' => $data['gums_bleed'] ?? null,
            ':bad_breath' => $data['bad_breath'] ?? null,
            ':loose_teeth' => $data['loose_teeth'] ?? null,
            ':sensitive_teeth' => $data['sensitive_teeth'] ?? null,
            ':clicking_jaw' => $data['clicking_jaw'] ?? null,
            ':notes' => $data['notes'] ?? null,
            ':updated_by' => $data['updated_by'],
        ]);
    }
}