<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?route=login');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Projects - SPMS</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="main-content">
    <header class="dashboard-header">
        <h1>My Projects</h1>
        <a href="index.php?route=project-create" class="btn">
            + Submit New Project
        </a>
    </header>

    <?php if (!empty($_SESSION['success'])): ?>
        <p class="success-message">
            <?= htmlspecialchars($_SESSION['success']) ?>
        </p>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
        <p class="error-message">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </p>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <section class="recent-projects">
        <h2>Project List</h2>

        <?php if (empty($projects)): ?>
            <p>You have not submitted any projects yet.</p>
        <?php else: ?>

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Project Title</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Date Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($projects as $index => $project): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($project['title']) ?></td>
                            <td><?= htmlspecialchars($project['description']) ?></td>
                            <td><?= htmlspecialchars($project['status']) ?></td>
                            <td><?= htmlspecialchars($project['created_at']) ?></td>
                            <td>
    <a href="index.php?route=project-edit&id=<?= (int) $project['project_id'] ?>">
        Edit
    </a>
    <form action="index.php?route=project-delete" method="POST"
      onsubmit="return confirm('Are you sure you want to delete this project?');">

    <?= \App\Support\Csrf::field() ?>
    <input type="hidden" name="project_id"
           value="<?= (int) $project['project_id'] ?>">

    <button type="submit" class="delete-btn">Delete</button>

</form>
<br>

<form action="index.php?route=progress-report-submit" method="POST">

    <?= \App\Support\Csrf::field() ?>
    <input type="hidden"
           name="project_id"
           value="<?= (int) $project['project_id'] ?>">

    <label>Progress Report:</label>

    <textarea name="report_description"
              placeholder="Describe your project progress..."
              required></textarea>

    <button type="submit">Submit Report</button>

</form>
</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>
    </section>

    <p>
        <a href="index.php?route=dashboard">Back to Dashboard</a>
    </p>
</div>

</body>
</html>