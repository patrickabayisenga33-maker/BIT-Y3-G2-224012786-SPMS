<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class ProgressReport
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Submit a progress report
    public function create(array $data): bool
    {
        $sql = "INSERT INTO progress_reports
                (project_id, report_description)
                VALUES (:project_id, :report_description)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'project_id' => $data['project_id'],
            'report_description' => $data['report_description']
        ]);
    }

    // Get reports belonging to a project
    public function getByProject(int $projectId): array
    {
        $sql = "SELECT * FROM progress_reports
                WHERE project_id = :project_id
                ORDER BY submission_date DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['project_id' => $projectId]);

        return $stmt->fetchAll();
    }
}