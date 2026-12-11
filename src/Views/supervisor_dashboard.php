<?php
$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';

unset($_SESSION['success'], $_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supervisor Dashboard - SPMS</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="dashboard-container">

    <header>
        <h1>Supervisor Dashboard</h1>
        <p>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</p>
        <form action="index.php?route=logout" method="POST">
            <?= \App\Support\Csrf::field() ?>
            <button type="submit">Logout</button>
        </form>
    </header>

    <main>

        <?php if ($success): ?>
            <p><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <h2>My Assigned Projects</h2>

        <?php if (empty($projects)): ?>

            <p>No projects have been assigned to you yet.</p>

        <?php else: ?>

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Project Title</th>
                        <th>Description</th>
                        <th>Current Status</th>
                        <th>Update Status</th>
                        <th>Date Submitted</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($projects as $index => $project): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($project['title']) ?></td>
                            <td><?= htmlspecialchars($project['description']) ?></td>
                         <td>
    <span class="status-badge status-<?= htmlspecialchars($project['status']) ?>">
        <?= htmlspecialchars($project['status']) ?>
    </span>
</td>

                            <td>
                                <form method="POST"
                                      action="index.php?route=update-project-status">
                                    <?= \App\Support\Csrf::field() ?>

                                    <input type="hidden"
                                           name="project_id"
                                           value="<?= (int) $project['project_id'] ?>">

                                    <select name="status" required>
                                        <?php foreach (['pending', 'active', 'completed'] as $status): ?>
                                            <option value="<?= $status ?>"
                                                <?= $project['status'] === $status ? 'selected' : '' ?>>
                                                <?= ucfirst($status) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <button type="submit">Update Status</button>
                                </form>
                            </td>

                            <td><?= htmlspecialchars($project['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>

        <hr>

        <h2>Student Progress Reports</h2>

        <?php if (empty($progressReports)): ?>

            <p>No progress reports have been submitted yet.</p>

        <?php else: ?>

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Project Title</th>
                        <th>Progress Description</th>
                        <th>Submission Date</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($progressReports as $index => $report): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($report['title']) ?></td>
                            <td><?= htmlspecialchars($report['report_description']) ?></td>
                            <td><?= htmlspecialchars($report['submission_date']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>

    </main>

</div>

</body>
</html>