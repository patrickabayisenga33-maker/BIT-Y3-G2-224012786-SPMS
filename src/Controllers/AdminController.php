<?php
declare(strict_types=1);

namespace App\Controllers;

use PDO;

class AdminController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Check administrator access
    private function isAdmin(): bool
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?route=login');
            exit;
        }

        if (($_SESSION['role'] ?? '') !== 'admin') {
            http_response_code(403);
            exit('Access denied. Administrators only.');
        }

        return true;
    }

    // Display administrator dashboard
    public function dashboard(): void
    {
        $this->isAdmin();

        $students = (int) $this->db
            ->query("SELECT COUNT(*) FROM students")
            ->fetchColumn();

        $supervisors = (int) $this->db
            ->query("SELECT COUNT(*) FROM supervisors")
            ->fetchColumn();

        $projects = (int) $this->db
            ->query("SELECT COUNT(*) FROM projects")
            ->fetchColumn();

        $unassigned = (int) $this->db
            ->query("SELECT COUNT(*) FROM projects WHERE supervisor_id IS NULL")
            ->fetchColumn();

        require dirname(__DIR__) . '/Views/admin_dashboard.php';
    }

    // Display project assignment page
    public function assignmentPage(): void
    {
        $this->isAdmin();

        $projects = $this->db->query(
            "SELECT project_id, title, supervisor_id
             FROM projects
             ORDER BY created_at DESC"
        )->fetchAll();

        $supervisors = $this->db->query(
            "SELECT supervisor_id, first_name, last_name
             FROM supervisors
             ORDER BY first_name"
        )->fetchAll();

        require dirname(__DIR__) . '/Views/admin_assign.php';
    }

    // Assign a project to a supervisor
    public function assignProject(): void
    {
        $this->isAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed.');
        }

        $projectId = (int) ($_POST['project_id'] ?? 0);
        $supervisorId = (int) ($_POST['supervisor_id'] ?? 0);

        if ($projectId <= 0 || $supervisorId <= 0) {
            $_SESSION['error'] = 'Please select a project and supervisor.';
            header('Location: index.php?route=admin-assign');
            exit;
        }

        // Verify project exists
        $stmt = $this->db->prepare(
            "SELECT project_id FROM projects WHERE project_id = :project_id"
        );
        $stmt->execute(['project_id' => $projectId]);

        if (!$stmt->fetch()) {
            $_SESSION['error'] = 'Project not found.';
            header('Location: index.php?route=admin-assign');
            exit;
        }

        // Verify supervisor exists
        $stmt = $this->db->prepare(
            "SELECT supervisor_id FROM supervisors
             WHERE supervisor_id = :supervisor_id"
        );
        $stmt->execute(['supervisor_id' => $supervisorId]);

        if (!$stmt->fetch()) {
            $_SESSION['error'] = 'Supervisor not found.';
            header('Location: index.php?route=admin-assign');
            exit;
        }

        // Save assignment
        $stmt = $this->db->prepare(
            "UPDATE projects
             SET supervisor_id = :supervisor_id
             WHERE project_id = :project_id"
        );

        $stmt->execute([
            'supervisor_id' => $supervisorId,
            'project_id' => $projectId
        ]);

        $_SESSION['success'] = 'Project assigned successfully.';

        header('Location: index.php?route=admin-assign');
        exit;
    }
    // Display all registered students
    public function manageStudents(): void
    {
        $this->isAdmin();

        $stmt = $this->db->query(
            "SELECT student_id, reg_number, first_name,
                    last_name, email, phone
             FROM students
             ORDER BY first_name ASC"
        );

        $students = $stmt->fetchAll();

        require dirname(__DIR__) . '/Views/admin_students.php';
    }
    // Display all registered supervisors
public function manageSupervisors(): void
{
    $this->isAdmin();

    $stmt = $this->db->query(
        "SELECT supervisor_id, first_name, last_name
         FROM supervisors
         ORDER BY first_name ASC"
    );

    $supervisors = $stmt->fetchAll();

    require dirname(__DIR__) . '/Views/admin_supervisors.php';
}
}