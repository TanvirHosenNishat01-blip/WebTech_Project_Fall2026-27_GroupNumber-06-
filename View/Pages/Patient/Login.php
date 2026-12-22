<?php
// Patient Login View
require_once __DIR__ . "/../../../Controller/Patient/PatientLoginController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient - Log In</title>
    <link rel="stylesheet" href="../../Design/Patient/Patient.css">
</head>
<body>
    <div class="header">
        <h1>Patient Portal Log In</h1>
        <p>Sign in as a registered Patient to search stock and manage blood requests</p>
    </div>

    <div class="top-backbar">
        <a href="../../../index.html" class="link">&larr; Back to Home</a>
        <a href="Registration.php" class="link">Register as Patient &rarr;</a>
    </div>

    <div class="container narrow">
        <div class="role-tabs">
            <a href="../Login.php" class="role-tab">Common Login</a>
            <a href="Login.php" class="role-tab active">Patient</a>
            <a href="../BloodBank/Login.php" class="role-tab">Blood Bank</a>
            <a href="../Admin/Login.php" class="role-tab">Admin</a>
        </div>

        <h2>Patient Log In</h2>

        <?php if ($Message !== ""): ?>
            <div class="alert <?php echo ($MessageType === "success") ? "alert-success" : "alert-error"; ?>">
                <?php echo htmlspecialchars($Message); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="" onsubmit="return validatePatientLogin()" novalidate>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="e.g. rahim1234" value="<?php echo htmlspecialchars($UserName); ?>">
            <span id="err_login_user" class="error"><?php echo htmlspecialchars($UserNameError); ?></span>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="e.g. Rahim#2027">
            <span id="err_login_pass" class="error"><?php echo htmlspecialchars($PasswordError); ?></span>

            <p style="margin: 12px 0;">
                <input type="checkbox" name="remember" id="remember" <?php if ($Remember) echo "checked"; ?>>
                <label for="remember" style="display: inline; font-weight: normal; cursor: pointer;">Remember Me</label>
            </p>

            <input type="submit" value="Log In as Patient" class="btn btn-primary" style="width: 100%; padding: 11px;">
        </form>

        <p style="margin-top: 16px; text-align: center; font-size: 14px;">
            New patient? <a href="Registration.php" class="link">Create Account</a>
        </p>
    </div>

    <div class="footer">LifeFlow Patient Portal &copy; 2026</div>
    <script src="../../JS/Patient/Patient.js"></script>
</body>
</html>
