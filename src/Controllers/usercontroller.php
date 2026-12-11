<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use PDO;
use Throwable;

class UserController
{
    private User $user;

    public function __construct(PDO $db)
    {
        $this->user = new User($db);
    }

    public function showRegister(): void
    {
        require __DIR__ . '/../Views/register.php';
    }

    public function showLogin(): void
    {
        require __DIR__ . '/../Views/login.php';
    }

    // Process registration form
    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?route=register');
            exit;
        }

        $data = [
            'first_name' => trim($_POST['first_name'] ?? ''),
            'last_name' => trim($_POST['last_name'] ?? ''),
            'username' => trim($_POST['username'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'role' => $_POST['role'] ?? '',
            'reg_number' => trim($_POST['reg_number'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'department' => trim($_POST['department'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'confirm_password' => $_POST['confirm_password'] ?? ''
        ];

        // Validate required information
        if (
            $data['first_name'] === '' ||
            $data['last_name'] === '' ||
            $data['username'] === '' ||
            !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
        ) {
            $_SESSION['error'] = 'Please enter all required personal details correctly.';
            header('Location: index.php?route=register');
            exit;
        }

        // Only students and supervisors can register
        if (!in_array($data['role'], ['student', 'supervisor'], true)) {
            $_SESSION['error'] = 'Please select a valid account type.';
            header('Location: index.php?route=register');
            exit;
        }

        if (
            strlen($data['password']) < 8 ||
            $data['password'] !== $data['confirm_password']
        ) {
            $_SESSION['error'] = 'Passwords must match and contain at least 8 characters.';
            header('Location: index.php?route=register');
            exit;
        }

        if (
            ($data['role'] === 'student' &&
                ($data['reg_number'] === '' || $data['phone'] === '')) ||
            ($data['role'] === 'supervisor' &&
                $data['department'] === '')
        ) {
            $_SESSION['error'] = 'Please complete all fields for your account type.';
            header('Location: index.php?route=register');
            exit;
        }

        try {
            $this->user->register($data);

            $_SESSION['success'] = 'Registration successful! You can now log in.';
            header('Location: index.php?route=login');
            exit;

        } catch (Throwable $exception) {
            error_log('SPMS registration error: ' . $exception->getMessage());

            $_SESSION['error'] = 'Registration failed. Your email, username or registration number may already exist.';
            header('Location: index.php?route=register');
            exit;
        }
    }

    // Process login form
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?route=login');
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            $_SESSION['error'] = 'Please enter valid login details.';
            header('Location: index.php?route=login');
            exit;
        }

        $user = $this->user->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $_SESSION['error'] = 'Incorrect email or password.';
            header('Location: index.php?route=login');
            exit;
        }

        session_regenerate_id(true);
        \App\Support\Csrf::regenerate();

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        header('Location: index.php?route=dashboard');
        exit;
    }
}