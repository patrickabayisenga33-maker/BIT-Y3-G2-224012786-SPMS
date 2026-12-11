<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class Project
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Add a new project
    public function create(array $data): bool
    {
        $sql = "INSERT INTO projects
                (title, description, status, student_id, category_id)
                VALUES
                (:title, :description, 'pending', :student_id, :category_id)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'title' => $data['title'],
            'description' => $data['description'],
            'student_id' => $data['student_id'],
            'category_id' => $data['category_id']
        ]);
    }

    // Get all projects
    public function getAll(): array
    {
        $sql = "SELECT * FROM projects ORDER BY created_at DESC";

        return $this->db->query($sql)->fetchAll();
    }

    // Get projects belonging to one student
    public function getByStudent(int $studentId): array
    {
        $sql = "SELECT * FROM projects
                WHERE student_id = :student_id
                ORDER BY created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['student_id' => $studentId]);

        return $stmt->fetchAll();
    }

    // Get projects assigned to one supervisor
    public function getBySupervisor(int $supervisorId): array
    {
        $sql = "SELECT * FROM projects
                WHERE supervisor_id = :supervisor_id
                ORDER BY created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['supervisor_id' => $supervisorId]);

        return $stmt->fetchAll();
    }

    // Find one project
    public function findById(int $projectId): array|false
    {
        $sql = "SELECT * FROM projects
                WHERE project_id = :project_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['project_id' => $projectId]);

        return $stmt->fetch();
    }

    // Update project information
    public function update(int $projectId, array $data): bool
    {
        $sql = "UPDATE projects
                SET title = :title,
                    description = :description,
                    category_id = :category_id
                WHERE project_id = :project_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'title' => $data['title'],
            'description' => $data['description'],
            'category_id' => $data['category_id'],
            'project_id' => $projectId
        ]);
    }

    // Assign a supervisor to a project
    public function assignSupervisor(int $projectId, int $supervisorId): bool
    {
        $sql = "UPDATE projects
                SET supervisor_id = :supervisor_id
                WHERE project_id = :project_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'supervisor_id' => $supervisorId,
            'project_id' => $projectId
        ]);
    }

    // Update project status
    public function updateStatus(int $projectId, string $status): bool
    {
        $allowedStatuses = ['pending', 'active', 'completed'];

        if (!in_array($status, $allowedStatuses, true)) {
            return false;
        }

        $sql = "UPDATE projects
                SET status = :status
                WHERE project_id = :project_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'status' => $status,
            'project_id' => $projectId
        ]);
    }

    // Delete a project
    public function delete(int $projectId): bool
    {
        $sql = "DELETE FROM projects
                WHERE project_id = :project_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'project_id' => $projectId
        ]);
    }
}