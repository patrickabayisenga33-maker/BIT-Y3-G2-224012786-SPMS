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
    <title>My Profile - SPMS</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="main-content">

    <h1>My Profile</h1>
    <p>View and update your personal information.</p>

    <?php if ($student): ?>

        <div class="stat-card">

            <h3>Student Information</h3>

            <?php if (isset($_GET['updated'])): ?>
                <p style="color: green;">
                    Profile updated successfully!
                </p>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <p style="color: red;">
                    Please enter valid information.
                </p>
            <?php endif; ?>

            <form method="POST" action="index.php?route=profile-update">
                <?= \App\Support\Csrf::field() ?>

                <label>Username</label>
                <input type="text" value="<?= $username ?>" disabled>

                <br><br>

                <label>Registration Number</label>
                <input type="text"
                    value="<?= htmlspecialchars($student['reg_number']) ?>"
                    disabled>

                <br><br>

                <label>First Name</label>
                <input type="text" name="first_name"
                    value="<?= htmlspecialchars($student['first_name']) ?>"
                    required>

                <br><br>

                <label>Last Name</label>
                <input type="text" name="last_name"
                    value="<?= htmlspecialchars($student['last_name']) ?>"
                    required>

                <br><br>

                <label>Email</label>
                <input type="email" name="email"
                    value="<?= htmlspecialchars($student['email']) ?>"
                    required>

                <br><br>

                <label>Phone</label>
                <input type="text" name="phone"
                    value="<?= htmlspecialchars($student['phone'] ?? '') ?>">

                <br><br>

                <button type="submit">Save Changes</button>

            </form>

        </div>

    <?php else: ?>

        <p>Student information was not found.</p>

    <?php endif; ?>

    <br>

    <a href="index.php?route=dashboard">Back to Dashboard</a>

</div>

</body>
</html>