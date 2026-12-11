<?php
declare(strict_types=1);

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require_once dirname(__DIR__) . '/src/Support/autoload.php';
require_once dirname(__DIR__) . '/config/database.php';

$route = $_GET['route'] ?? 'home';

$routes = [

    // Homepage
    'home' => static function (): void {
        require dirname(__DIR__) . '/src/Views/home.php';
    },

    // Database connection test
    'db-test' => static function (): void {
        try {
            db()->query('SELECT 1');
            echo 'Database connection successful.';
        } catch (RuntimeException $exception) {
            http_response_code(500);
            echo htmlspecialchars(
                $exception->getMessage(),
                ENT_QUOTES,
                'UTF-8'
            );
        }
    },

    // Display login page
    'login' => static function (): void {
        $controller = new \App\Controllers\UserController(db());
        $controller->showLogin();
    },

    // Process login
    'login-submit' => static function (): void {
        $controller = new \App\Controllers\UserController(db());
        $controller->login();
    },

    // Display registration page
    'register' => static function (): void {
        require dirname(__DIR__) . '/src/Views/register.php';
    },
    'register-submit' => static function (): void {
    $controller = new \App\Controllers\UserController(db());
    $controller->register();
},
'dashboard' => static function (): void {

    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?route=login');
        exit;
    }

    if (($_SESSION['role'] ?? '') === 'supervisor') {
        (new \App\Controllers\ProjectController(db()))->supervisorDashboard();
        return;
    }

    if (($_SESSION['role'] ?? '') === 'admin') {
        (new \App\Controllers\AdminController(db()))->dashboard();
        return;
    }

(new \App\Controllers\ProjectController(db()))->dashboard();
},

'logout' => static function (): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Method not allowed.');
    }

    session_unset();
    session_destroy();

    header('Location: index.php?route=login');
    exit;
},
'projects' => fn() =>
    (new \App\Controllers\ProjectController(db()))->index(),

'project-create' => fn() =>
    (new \App\Controllers\ProjectController(db()))->create(),

'project-store' => fn() =>
    (new \App\Controllers\ProjectController(db()))->store(),

'project-edit' => fn() =>
    (new \App\Controllers\ProjectController(db()))->edit(),

'project-update' => fn() =>
    (new \App\Controllers\ProjectController(db()))->update(),
  'project-delete' => fn() =>
    (new \App\Controllers\ProjectController(db()))->delete(),
  'supervisor-dashboard' => function () {
    (new \App\Controllers\ProjectController(db()))->supervisorDashboard();
}, 
   'admin-dashboard' => function () {
    (new \App\Controllers\AdminController(db()))->dashboard();
},
'admin-assign' => function () {
    (new \App\Controllers\AdminController(db()))->assignmentPage();
},

'admin-assign-submit' => function () {
    (new \App\Controllers\AdminController(db()))->assignProject();
},
'update-project-status' => function () {
    (new \App\Controllers\ProjectController(db()))->updateProjectStatus();
},
'progress-report-submit' => function () {
    (new \App\Controllers\ProjectController(db()))->submitProgressReport();
},
'categories' => function (): void {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?route=login');
        exit;
    }
        $stmt = db()->query(
        "SELECT category_id, category_name, description
         FROM categories
         ORDER BY category_name ASC"
    );

    $categories = $stmt->fetchAll();

    require dirname(__DIR__) . '/src/Views/categories.php';
},
'profile' => function (): void {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?route=login');
        exit;
    }

    $stmt = db()->prepare(
        "SELECT student_id, reg_number, first_name, last_name, email, phone
         FROM students
         WHERE user_id = :user_id"
    );

    $stmt->execute([
        'user_id' => $_SESSION['user_id']
    ]);

    $student = $stmt->fetch();

    require dirname(__DIR__) . '/src/Views/profile.php';
},
'profile-update' => function (): void {

    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?route=login');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?route=profile');
        exit;
    }

    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (
        $firstName === '' ||
        $lastName === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        header('Location: index.php?route=profile&error=invalid');
        exit;
    }

    $stmt = db()->prepare(
        "UPDATE students
         SET first_name = :first_name,
             last_name = :last_name,
             email = :email,
             phone = :phone
         WHERE user_id = :user_id"
    );

    db()->beginTransaction();
    try {
        $stmt->execute([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'phone' => $phone !== '' ? $phone : null,
            'user_id' => $_SESSION['user_id']
        ]);

        $userStmt = db()->prepare(
            "UPDATE users SET email = :email WHERE user_id = :user_id"
        );
        $userStmt->execute([
            'email' => $email,
            'user_id' => $_SESSION['user_id']
        ]);
        db()->commit();
    } catch (Throwable $exception) {
        if (db()->inTransaction()) {
            db()->rollBack();
        }
        throw $exception;
    }

    header('Location: index.php?route=profile&updated=1');
    exit;
},
'admin-students' => function (): void {
    (new \App\Controllers\AdminController(db()))->manageStudents();
},
'admin-supervisors' => function (): void {
    (new \App\Controllers\AdminController(db()))->manageSupervisors();
},
];

if (!isset($routes[$route])) {
    http_response_code(404);
    echo 'Page not found.';
    exit;
}

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && !\App\Support\Csrf::isValid($_POST['_csrf_token'] ?? null)
) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Invalid or missing CSRF token.');
}

try {
    $routes[$route]();
} catch (Throwable $exception) {
    error_log('SPMS request error: ' . $exception->getMessage());
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'The request could not be completed. Check the application server logs.';
}