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
    <title>Assign Projects - SPMS</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="dashboard-container">

    <header>
        <h1>Project Assignment</h1>
        <p>Administrator: <?= htmlspecialchars($_SESSION['username']) ?></p>

        <a href="index.php?route=admin-dashboard">
            Back to Dashboard
        </a>
    </header>

    <main>

        <h2>Assign Projects to Supervisors</h2>

        <?php if ($success): ?>
            <p><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <?php if (empty($projects)): ?>

            <p>No projects are available.</p>

        <?php elseif (empty($supervisors)): ?>

            <p>No supervisors are registered.</p>

        <?php else: ?>

            <form method="POST" action="index.php?route=admin-assign-submit">
                <?= \App\Support\Csrf::field() ?>

                <label for="project_id">Select Project:</label>

                <select name="project_id" id="project_id" required>
                    <option value="">Choose a project</option>

                    <?php foreach ($projects as $project): ?>
                        <option value="<?= (int) $project['project_id'] ?>">
                            <?= htmlspecialchars($project['title']) ?>
                            <?= $project['supervisor_id'] !== null
                                ? ' (Already assigned)'
                                : ' (Unassigned)' ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <br><br>

                <label for="supervisor_id">Select Supervisor:</label>

                <select name="supervisor_id" id="supervisor_id" required>
                    <option value="">Choose a supervisor</option>

                    <?php foreach ($supervisors as $supervisor): ?>
                        <option value="<?= (int) $supervisor['supervisor_id'] ?>">
                            <?= htmlspecialchars(
                                $supervisor['first_name'] . ' ' .
                                $supervisor['last_name']
                            ) ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <br><br>

                <button type="submit">Assign Project</button>

            </form>

        <?php endif; ?>

    </main>

</div>

</body>
</html>