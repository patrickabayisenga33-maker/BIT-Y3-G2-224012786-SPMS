<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Project;
use App\Models\ProgressReport;
use PDO;

class ProjectController
{
    private Project $project;
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->project = new Project($db);
    }

    // Display projects
    public function index(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?route=login');
            exit;
        }

        $role = $_SESSION['role'] ?? '';

        if ($role === 'student') {
            $stmt = $this->db->prepare(
                "SELECT student_id FROM students WHERE user_id = :user_id"
            );
            $stmt->execute(['user_id' => $_SESSION['user_id']]);
            $student = $stmt->fetch();

            $projects = $student
                ? $this->project->getByStudent((int) $student['student_id'])
                : [];
        } elseif ($role === 'supervisor') {
            $stmt = $this->db->prepare(
                "SELECT supervisor_id FROM supervisors WHERE user_id = :user_id"
            );
            $stmt->execute(['user_id' => $_SESSION['user_id']]);
            $supervisor = $stmt->fetch();

            $projects = $supervisor
                ? $this->project->getBySupervisor((int) $supervisor['supervisor_id'])
                : [];
        } elseif ($role === 'admin') {
            $projects = $this->project->getAll();
        } else {
            http_response_code(403);
            exit('Access denied.');
        }

        require dirname(__DIR__) . '/Views/projects.php';
    }
    // Display student dashboard with project statistics
public function dashboard(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?route=login');
        exit;
    }

    if (($_SESSION['role'] ?? '') !== 'student') {
        http_response_code(403);
        exit('Access denied.');
    }

    // Find the logged-in student's profile
    $stmt = $this->db->prepare(
        "SELECT student_id FROM students WHERE user_id = :user_id"
    );

    $stmt->execute(['user_id' => $_SESSION['user_id']]);
    $student = $stmt->fetch();

    $stats = [
        'total' => 0,
        'pending' => 0,
        'active' => 0,
        'completed' => 0
    ];

    $recentProjects = [];

    if ($student) {
        $studentId = (int) $student['student_id'];

        // Calculate project statistics
        $stmt = $this->db->prepare(
            "SELECT
                COUNT(*) AS total,
                SUM(status = 'pending') AS pending,
                SUM(status = 'active') AS active,
                SUM(status = 'completed') AS completed
             FROM projects
             WHERE student_id = :student_id"
        );

        $stmt->execute(['student_id' => $studentId]);
        $stats = $stmt->fetch();

        // Get the five most recent projects
        $stmt = $this->db->prepare(
            "SELECT project_id, title, status, created_at
             FROM projects
             WHERE student_id = :student_id
             ORDER BY created_at DESC
             LIMIT 5"
        );

        $stmt->execute(['student_id' => $studentId]);
        $recentProjects = $stmt->fetchAll();
    }

    require dirname(__DIR__) . '/Views/dashboard.php';
}

    // Display project creation form
    public function create(): void
    {
        if (!$this->isStudent()) {
            http_response_code(403);
            exit('Only students can submit projects.');
        }

        $categories = $this->db->query(
            "SELECT * FROM categories ORDER BY category_name"
        )->fetchAll();

        require dirname(__DIR__) . '/Views/project_create.php';
    }

    // Save new project
    public function store(): void
    {
        if (!$this->isStudent() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(403);
            exit('You are not allowed to perform this action.');
        }

        $stmt = $this->db->prepare(
            "SELECT student_id FROM students WHERE user_id = :user_id"
        );
        $stmt->execute(['user_id' => $_SESSION['user_id']]);
        $student = $stmt->fetch();

        if (!$student) {
            exit('Student profile not found.');
        }

        $data = [
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'student_id' => (int) $student['student_id'],
            'category_id' => (int) ($_POST['category_id'] ?? 0)
        ];

        if (
            $data['title'] === '' ||
            $data['description'] === '' ||
            $data['category_id'] <= 0
        ) {
            $_SESSION['error'] = 'Please complete all project fields.';
            header('Location: index.php?route=project-create');
            exit;
        }

        $this->project->create($data);

        $_SESSION['success'] = 'Project submitted successfully.';
        header('Location: index.php?route=projects');
        exit;
    }

    // Check student account
    private function isStudent(): bool
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?route=login');
            exit;
        }

        return ($_SESSION['role'] ?? '') === 'student';
    }
// Display the project editing form
public function edit(): void
{
    if (!$this->isStudent()) {
        http_response_code(403);
        exit('Only students can edit projects.');
    }

    $projectId = (int) ($_GET['id'] ?? 0);

    $stmt = $this->db->prepare(
        "SELECT student_id FROM students WHERE user_id = :user_id"
    );
    $stmt->execute(['user_id' => $_SESSION['user_id']]);
    $student = $stmt->fetch();

    $project = $this->project->findById($projectId);

    if (!$student || !$project ||
        (int) $project['student_id'] !== (int) $student['student_id']) {
        http_response_code(404);
        exit('Project not found.');
    }

    $categories = $this->db->query(
        "SELECT * FROM categories ORDER BY category_name"
    )->fetchAll();

    require dirname(__DIR__) . '/Views/project_edit.php';
}

// Save updated project information
public function update(): void
{
    if (!$this->isStudent() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(403);
        exit('You are not allowed to perform this action.');
    }

    $projectId = (int) ($_POST['project_id'] ?? 0);

    $stmt = $this->db->prepare(
        "SELECT student_id FROM students WHERE user_id = :user_id"
    );
    $stmt->execute(['user_id' => $_SESSION['user_id']]);
    $student = $stmt->fetch();

    $project = $this->project->findById($projectId);

    if (!$student || !$project ||
        (int) $project['student_id'] !== (int) $student['student_id']) {
        http_response_code(404);
        exit('Project not found.');
    }

    $data = [
        'title' => trim($_POST['title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'category_id' => (int) ($_POST['category_id'] ?? 0)
    ];

    if ($data['title'] === '' ||
        $data['description'] === '' ||
        $data['category_id'] <= 0) {
        $_SESSION['error'] = 'Please complete all project fields.';
        header('Location: index.php?route=project-edit&id=' . $projectId);
        exit;
    }

    $this->project->update($projectId, $data);

    $_SESSION['success'] = 'Project updated successfully.';
    header('Location: index.php?route=projects');
    exit;
}
// Delete a student's project
public function delete(): void
{
    if (!$this->isStudent() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(403);
        exit('You are not allowed to perform this action.');
    }

    $projectId = (int) ($_POST['project_id'] ?? 0);

    $stmt = $this->db->prepare(
        "SELECT student_id FROM students WHERE user_id = :user_id"
    );
    $stmt->execute(['user_id' => $_SESSION['user_id']]);
    $student = $stmt->fetch();

    $project = $this->project->findById($projectId);

    if (
        !$student ||
        !$project ||
        (int) $project['student_id'] !== (int) $student['student_id']
    ) {
        http_response_code(404);
        exit('Project not found.');
    }

    $this->project->delete($projectId);

    $_SESSION['success'] = 'Project deleted successfully.';

    header('Location: index.php?route=projects');
    exit;
}
// Display supervisor dashboard
public function supervisorDashboard(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?route=login');
        exit;
    }

    if (($_SESSION['role'] ?? '') !== 'supervisor') {
        http_response_code(403);
        exit('Access denied.');
    }

    // Find the logged-in supervisor
    $stmt = $this->db->prepare(
        "SELECT supervisor_id
         FROM supervisors
         WHERE user_id = :user_id"
    );

    $stmt->execute([
        'user_id' => $_SESSION['user_id']
    ]);

    $supervisor = $stmt->fetch();

    if (!$supervisor) {
        exit('Supervisor profile not found.');
    }

    $supervisorId = (int) $supervisor['supervisor_id'];

    // Get projects assigned to this supervisor
    $stmt = $this->db->prepare(
        "SELECT project_id, title, description, status, created_at
         FROM projects
         WHERE supervisor_id = :supervisor_id
         ORDER BY created_at DESC"
    );

    $stmt->execute([
        'supervisor_id' => $supervisorId
    ]);

    $projects = $stmt->fetchAll();

    // Get progress reports for assigned projects
    $stmt = $this->db->prepare(
        "SELECT p.title, pr.report_description, pr.submission_date
         FROM progress_reports pr
         INNER JOIN projects p
         ON pr.project_id = p.project_id
         WHERE p.supervisor_id = :supervisor_id
         ORDER BY pr.submission_date DESC"
    );

    $stmt->execute([
        'supervisor_id' => $supervisorId
    ]);

    $progressReports = $stmt->fetchAll();

    require dirname(__DIR__) . '/Views/supervisor_dashboard.php';
}

// Allow supervisors to update assigned project status
public function updateProjectStatus(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?route=login');
        exit;
    }

    if (
        ($_SESSION['role'] ?? '') !== 'supervisor' ||
        $_SERVER['REQUEST_METHOD'] !== 'POST'
    ) {
        http_response_code(403);
        exit('Access denied.');
    }

    // Find supervisor profile
    $stmt = $this->db->prepare(
        "SELECT supervisor_id FROM supervisors
         WHERE user_id = :user_id"
    );

    $stmt->execute(['user_id' => $_SESSION['user_id']]);
    $supervisor = $stmt->fetch();

    if (!$supervisor) {
        exit('Supervisor profile not found.');
    }

    $projectId = (int) ($_POST['project_id'] ?? 0);
    $status = $_POST['status'] ?? '';

    // Confirm project belongs to this supervisor
    $stmt = $this->db->prepare(
        "SELECT project_id FROM projects
         WHERE project_id = :project_id
         AND supervisor_id = :supervisor_id"
    );

    $stmt->execute([
        'project_id' => $projectId,
        'supervisor_id' => $supervisor['supervisor_id']
    ]);

    if (!$stmt->fetch()) {
        exit('Project not found or not assigned to you.');
    }

if (!$this->project->updateStatus($projectId, $status)) {
    exit('Invalid project status.');
}

$_SESSION['success'] = 'Project status updated successfully.';

header('Location: index.php?route=supervisor-dashboard');
exit;
}
// Submit student progress report
public function submitProgressReport(): void
{
    if (!$this->isStudent() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(403);
        exit('Access denied.');
    }

    $projectId = (int) ($_POST['project_id'] ?? 0);
    $description = trim($_POST['report_description'] ?? '');

    if ($projectId <= 0 || $description === '') {
        $_SESSION['error'] = 'Please enter your progress report.';
        header('Location: index.php?route=projects');
        exit;
    }

    // Confirm that the project belongs to this student
    $stmt = $this->db->prepare(
        "SELECT p.project_id
         FROM projects p
         JOIN students s ON p.student_id = s.student_id
         WHERE p.project_id = :project_id
         AND s.user_id = :user_id"
    );

    $stmt->execute([
        'project_id' => $projectId,
        'user_id' => $_SESSION['user_id']
    ]);

    if (!$stmt->fetch()) {
        exit('Project not found.');
    }

    $report = new ProgressReport($this->db);

    $report->create([
        'project_id' => $projectId,
        'report_description' => $description
    ]);

    $_SESSION['success'] = 'Progress report submitted successfully.';

    header('Location: index.php?route=projects');
    exit;
}
}