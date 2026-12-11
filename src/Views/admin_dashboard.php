<?php
$adminUsername = htmlspecialchars($_SESSION['username'] ?? 'Administrator');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrator Dashboard - SPMS</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="dashboard-container">

    <header>
        <h1>Administrator Dashboard</h1>
        <p>Welcome, <?= $adminUsername ?>!</p>
        <form action="index.php?route=logout" method="POST">
            <?= \App\Support\Csrf::field() ?>
            <button type="submit">Logout</button>
        </form>
    </header>

    <main>
        <h2>System Overview</h2>

        <div class="dashboard-cards">

            <div class="card">
                <h3>Total Students</h3>
                <p><?= $students ?></p>
            </div>

            <div class="card">
                <h3>Total Supervisors</h3>
                <p><?= $supervisors ?></p>
            </div>

            <div class="card">
                <h3>Total Projects</h3>
                <p><?= $projects ?></p>
            </div>

            <div class="card">
                <h3>Unassigned Projects</h3>
                <p><?= $unassigned ?></p>
            </div>

        </div>

        <h2>Management</h2>

  <ul>
    <li><a href="index.php?route=admin-students">Manage Students</a></li>
    <li><a href="index.php?route=admin-supervisors">Manage Supervisors</a></li>
    <li><a href="index.php?route=admin-assign">Assign Projects to Supervisors</a></li>
    <li><a href="index.php?route=projects">View Projects</a></li>
</ul>

    </main>

</div>

</body>
</html>