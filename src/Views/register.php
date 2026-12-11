<?php
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SPMS - Registration</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="login-container">

    <div class="login-box">

        <h1>SPMS</h1>

        <h2>Create Account</h2>

        <p>Register to access the Project Management System</p>

        <?php if ($error): ?>
            <div class="error-message">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="index.php?route=register-submit" method="POST">
            <?= \App\Support\Csrf::field() ?>

            <div class="form-group">
                <label>Account Type</label>

                <select name="role" id="role" required>
                    <option value="">Select your role</option>
                    <option value="student">Student</option>
                    <option value="supervisor">Supervisor</option>
                </select>
            </div>

            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" required>
            </div>

            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" required>
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required>
            </div>

            <div id="student-fields">

                <div class="form-group">
                    <label>Registration Number</label>
                    <input type="text" name="reg_number" id="reg_number">
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" id="phone">
                </div>

            </div>

            <div id="supervisor-fields" hidden>

                <div class="form-group">
                    <label>Department</label>
                    <input type="text" name="department" id="department">
                </div>

            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required minlength="8">
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required minlength="8">
            </div>

            <button type="submit" class="login-btn">
                Register
            </button>

        </form>

        <p class="register-link">
            Already have an account?
            <a href="index.php?route=login">Login here</a>
        </p>

    </div>

</div>

<script>
const role = document.getElementById('role');

const studentFields = document.getElementById('student-fields');
const supervisorFields = document.getElementById('supervisor-fields');

const regNumber = document.getElementById('reg_number');
const department = document.getElementById('department');

function updateFields() {

    const isStudent = role.value === 'student';
    const isSupervisor = role.value === 'supervisor';

    studentFields.hidden = !isStudent;
    supervisorFields.hidden = !isSupervisor;

    regNumber.required = isStudent;
    department.required = isSupervisor;
}

role.addEventListener('change', updateFields);

updateFields();
</script>

</body>
</html>