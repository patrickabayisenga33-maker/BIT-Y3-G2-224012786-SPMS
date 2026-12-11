<?php
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: index.php?route=login');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Supervisors - SPMS</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="main-content">

    <h1>Manage Supervisors</h1>
    <p>View all registered supervisors.</p>

    <div class="stat-card">

        <?php if (!empty($supervisors)): ?>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($supervisors as $supervisor): ?>
                        <tr>
                            <td><?= htmlspecialchars((string) $supervisor['supervisor_id']) ?></td>
                            <td><?= htmlspecialchars($supervisor['first_name']) ?></td>
                            <td><?= htmlspecialchars($supervisor['last_name']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else: ?>

            <p>No supervisors registered yet.</p>

        <?php endif; ?>

    </div>

    <br>

    <a href="index.php?route=admin-dashboard">Back to Admin Dashboard</a>

</div>

</body>
</html>