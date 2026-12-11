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
    <title>Manage Students - SPMS</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="main-content">

    <h1>Manage Students</h1>
    <p>View all registered students in the system.</p>

    <div class="stat-card">

        <?php if (!empty($students)): ?>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Registration Number</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?= htmlspecialchars((string) $student['student_id']) ?></td>
                            <td><?= htmlspecialchars($student['reg_number']) ?></td>
                            <td><?= htmlspecialchars($student['first_name']) ?></td>
                            <td><?= htmlspecialchars($student['last_name']) ?></td>
                            <td><?= htmlspecialchars($student['email']) ?></td>
                            <td><?= htmlspecialchars($student['phone'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else: ?>

            <p>No students have registered yet.</p>

        <?php endif; ?>

    </div>

    <br>

    <a href="index.php?route=admin-dashboard">Back to Admin Dashboard</a>

</div>

</body>
</html>