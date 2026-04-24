<?php

namespace App\Repositories;

use App\Core\Database;
use PDO;

class UserRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function findByUsernameOrEmail(string $login): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                u.user_id,
                u.role_id,
                u.first_name,
                u.middle_name,
                u.last_name,
                u.sex,
                u.birth_date,
                u.contact_number,
                u.email,
                u.username,
                u.password,
                u.is_active,
                r.role_name
            FROM users u
            INNER JOIN roles r ON r.role_id = u.role_id
            WHERE u.username = :login OR u.email = :login
            LIMIT 1
        ");
        $stmt->execute([
            'login' => $login,
        ]);

        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                user_id,
                email
            FROM users
            WHERE email = :email
            LIMIT 1
        ");
        $stmt->execute([
            'email' => $email,
        ]);

        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                user_id,
                username
            FROM users
            WHERE username = :username
            LIMIT 1
        ");
        $stmt->execute([
            'username' => $username,
        ]);

        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO users (
                role_id,
                first_name,
                middle_name,
                last_name,
                sex,
                birth_date,
                contact_number,
                email,
                username,
                password,
                is_active,
                created_at,
                updated_at
            ) VALUES (
                :role_id,
                :first_name,
                :middle_name,
                :last_name,
                :sex,
                :birth_date,
                :contact_number,
                :email,
                :username,
                :password,
                :is_active,
                NOW(),
                NOW()
            )
        ");

        $stmt->execute([
            'role_id' => $data['role_id'],
            'first_name' => $data['first_name'],
            'middle_name' => $data['middle_name'],
            'last_name' => $data['last_name'],
            'sex' => $data['sex'],
            'birth_date' => $data['birth_date'],
            'contact_number' => $data['contact_number'],
            'email' => $data['email'],
            'username' => $data['username'],
            'password' => $data['password'],
            'is_active' => $data['is_active'],
        ]);

        return (int) $this->db->lastInsertId();
    }


    public function findById(int $userId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                user_id,
                role_id,
                first_name,
                middle_name,
                last_name,
                contact_number,
                email,
                username,
                is_active
            FROM users
            WHERE user_id = :user_id
            LIMIT 1
        ");
        $stmt->execute([
            'user_id' => $userId,
        ]);

        $row = $stmt->fetch();
        return $row ?: null;
    }
}