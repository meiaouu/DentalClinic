<?php

namespace App\Services;

use App\Core\Database;
use App\Repositories\PatientRepository;
use App\Repositories\RoleRepository;
use App\Repositories\UserRepository;
use RuntimeException;

class AuthService
{
    private UserRepository $users;
    private RoleRepository $roles;
    private PatientRepository $patients;

    public function __construct()
    {
        $this->users = new UserRepository();
        $this->roles = new RoleRepository();
        $this->patients = new PatientRepository();
    }

    public function attemptLogin(string $login, string $password): array
    {
        $login = trim($login);

        if ($login === '' || $password === '') {
            throw new RuntimeException('Username/email and password are required.');
        }

        $user = $this->users->findByUsernameOrEmail($login);

        if (!$user) {
            throw new RuntimeException('Invalid username/email or password.');
        }

        if ((int) ($user['is_active'] ?? 0) !== 1) {
            throw new RuntimeException('Your account is inactive.');
        }

        $storedHash = (string) ($user['password'] ?? '');

        if ($storedHash === '') {
            throw new RuntimeException('Password hash is missing for this user.');
        }

        if (!password_verify($password, $storedHash)) {
            throw new RuntimeException('Invalid username/email or password.');
        }

        unset($user['password']);

        return $user;
    }

    public function registerPatient(array $data): int
    {
        $email = trim((string) ($data['email'] ?? ''));
        $username = trim((string) ($data['username'] ?? ''));

        if ($email === '' || $username === '') {
            throw new RuntimeException('Email and username are required.');
        }

        if ($this->users->findByEmail($email)) {
            throw new RuntimeException('Email already exists.');
        }

        if ($this->users->findByUsername($username)) {
            throw new RuntimeException('Username already exists.');
        }

        $patientRole = $this->roles->findByRoleName('patient');

        if (!$patientRole) {
            throw new RuntimeException('Patient role not found in database.');
        }

        $password = (string) ($data['password'] ?? '');
        $confirmPassword = (string) ($data['password_confirmation'] ?? '');

        if ($password === '' || $confirmPassword === '') {
            throw new RuntimeException('Password and confirmation are required.');
        }

        if ($password !== $confirmPassword) {
            throw new RuntimeException('Passwords do not match.');
        }

        if (strlen($password) < 8) {
            throw new RuntimeException('Password must be at least 8 characters.');
        }

        $firstName = trim((string) ($data['first_name'] ?? ''));
        $lastName = trim((string) ($data['last_name'] ?? ''));
        $contactNumber = trim((string) ($data['contact_number'] ?? ''));

        if ($firstName === '' || $lastName === '' || $contactNumber === '') {
            throw new RuntimeException('First name, last name, and contact number are required.');
        }

        $db = Database::getConnection();
        $db->beginTransaction();

        try {
            $userId = $this->users->create([
                'role_id' => (int) $patientRole['role_id'],
                'first_name' => $firstName,
                'middle_name' => trim((string) ($data['middle_name'] ?? '')) ?: null,
                'last_name' => $lastName,
                'sex' => trim((string) ($data['sex'] ?? '')) ?: null,
                'birth_date' => trim((string) ($data['birth_date'] ?? '')) ?: null,
                'contact_number' => $contactNumber,
                'email' => $email,
                'username' => $username,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'is_active' => 1,
            ]);

            $patientCode = 'PAT-' . date('Ymd') . '-' . str_pad((string) $userId, 5, '0', STR_PAD_LEFT);

            $this->patients->create([
                'user_id' => $userId,
                'patient_code' => $patientCode,
                'first_name' => $firstName,
                'middle_name' => trim((string) ($data['middle_name'] ?? '')) ?: null,
                'last_name' => $lastName,
                'sex' => trim((string) ($data['sex'] ?? '')) ?: null,
                'birth_date' => trim((string) ($data['birth_date'] ?? '')) ?: null,
                'civil_status' => trim((string) ($data['civil_status'] ?? '')) ?: null,
                'address' => trim((string) ($data['address'] ?? '')) ?: null,
                'occupation' => trim((string) ($data['occupation'] ?? '')) ?: null,
                'contact_number' => $contactNumber,
                'email' => $email,
                'emergency_contact_name' => trim((string) ($data['emergency_contact_name'] ?? '')) ?: null,
                'emergency_contact_number' => trim((string) ($data['emergency_contact_number'] ?? '')) ?: null,
                'notes' => null,
                'profile_status' => 'active',
                'created_by' => null,
            ]);

            $db->commit();

            return $userId;
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public function resolveRedirectByRole(array $user): string
    {
        return match ($user['role_name'] ?? '') {
            'admin' => '/staff/dashboard',
            'staff' => '/staff/dashboard',
            'dentist' => '/dentist/dashboard',
            'patient' => '/patient/dashboard',
            default => '/staff/dashboard',
        };
    }
}