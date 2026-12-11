<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?route=login');
    exit;
}

$username = htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8');
$role = htmlspecialchars($_SESSION['role'], ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPMS Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
.status-badge {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 20px;
    font-weight: bold;
}

.status-pending {
    background-color: #fff3cd;
    color: #856404;
}

.status-active {
    background-color: #cfe2ff;
    color: #084298;
}

.status-completed {
    background-color: #d1e7dd;
    color: #0f5132;
}
</style>
</head>
<body>

<div class="dashboard">

    <aside class="sidebar">
        <h2>SPMS</h2>
        <p class="sidebar-subtitle">Project Management</p>

        <nav>
            <a href="index.php?route=dashboard" class="active">Dashboard</a>
            <a href="index.php?route=projects">My Projects</a>
            <a href="index.php?route=categories">Categories</a>
            <a href="index.php?route=profile">My Profile</a>
            <form action="index.php?route=logout" method="POST">
                <?= \App\Support\Csrf::field() ?>
                <button type="submit" class="logout-link">Logout</button>
            </form>
        </nav>
    </aside>

    <main class="main-content">

        <header class="dashboard-header">
            <div>
                <h1>Dashboard</h1>
                <p>Welcome to your SPMS workspace.</p>
            </div>

            <div class="user-info">
                <strong><?= $username ?></strong>
                <span><?= ucfirst($role) ?></span>
            </div>
        </header>

        <section class="welcome-section">
            <h2>Welcome, <?= $username ?>!</h2>
            <p>Manage and monitor your academic projects efficiently.</p>
        </section>

     <section class="stats-grid">

    <div class="stat-card">
        <h3>Total Projects</h3>
        <p><?= (int) ($stats['total'] ?? 0) ?></p>
    </div>

    <div class="stat-card pending-card">
        <h3>Pending Projects</h3>
        <p><?= (int) ($stats['pending'] ?? 0) ?></p>
    </div>

    <div class="stat-card active-card">
        <h3>Active Projects</h3>
        <p><?= (int) ($stats['active'] ?? 0) ?></p>
    </div>

    <div class="stat-card completed-card">
        <h3>Completed Projects</h3>
        <p><?= (int) ($stats['completed'] ?? 0) ?></p>
    </div>

</section>

       <section class="recent-projects">
    <h2>Recent Projects</h2>

    <?php if (empty($recentProjects)): ?>

        <p>No projects available yet.</p>

    <?php else: ?>

        <table>
            <thead>
                <tr>
                    <th>Project Title</th>
                    <th>Status</th>
                    <th>Date Submitted</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($recentProjects as $project): ?>
                    <tr>
                        <td><?= htmlspecialchars($project['title']) ?></td>
                       <td>
    <span class="status-badge status-<?= htmlspecialchars(strtolower($project['status'])) ?>">
        <?= htmlspecialchars(ucfirst($project['status'])) ?>
    </span>
</td>
                        <td><?= htmlspecialchars($project['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>
</section>

        <footer>
            <p>&copy; 2026 Student Project Management System</p>
        </footer>

    </main>

</div>

</body>
</html>
