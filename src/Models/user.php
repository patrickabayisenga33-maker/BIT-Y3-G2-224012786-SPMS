<?php
declare(strict_types=1);

namespace App\Models;

use PDO;
use Throwable;

class User
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function register(array $data): void
    {
        try {
            $this->db->beginTransaction();

            // Create the user account
            $sql = "INSERT INTO users
                    (username, email, password_hash, role)
                    VALUES (:username, :email, :password_hash, :role)";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'username' => $data['username'],
                'email' => $data['email'],
                'password_hash' => password_hash(
                    $data['password'],
                    PASSWORD_DEFAULT
                ),
                'role' => $data['role']
            ]);

            $userId = (int) $this->db->lastInsertId();

            // Create the appropriate profile
            if ($data['role'] === 'student') {
                $sql = "INSERT INTO students
                        (reg_number, first_name, last_name, email, phone, user_id)
                        VALUES (:reg_number, :first_name, :last_name, :email, :phone, :user_id)";

                $stmt = $this->db->prepare($sql);

                $stmt->execute([
                    'reg_number' => $data['reg_number'],
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'user_id' => $userId
                ]);

            } elseif ($data['role'] === 'supervisor') {
                $sql = "INSERT INTO supervisors
                        (first_name, last_name, department, user_id)
                        VALUES (:first_name, :last_name, :department, :user_id)";

                $stmt = $this->db->prepare($sql);

                $stmt->execute([
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'department' => $data['department'],
                    'user_id' => $userId
                ]);
            }

            $this->db->commit();

        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $exception;
        }
    }

    public function findByEmail(string $email): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM users WHERE email = :email"
        );

        $stmt->execute(['email' => $email]);

        return $stmt->fetch();
    }
}
