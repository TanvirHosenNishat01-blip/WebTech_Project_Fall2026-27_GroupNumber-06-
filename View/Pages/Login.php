<?php
// Common Login View: Any role (Patient, BloodBank, Admin) can sign in here
require_once __DIR__ . "/../../Controller/LoginController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LifeFlow - Common Log In</title>
    <link rel="stylesheet" href="../Design/Home.css">
</head>
<body>
    <div class="header">
        <h1>Common Log In</h1>
        <p>Sign in with any role account (Patient, Blood Bank, or Admin)</p>
    </div>

    <div class="top-backbar">
        <a href="../../index.html" class="link">&larr; Back to Home</a>
        <a href="Patient/Registration.php" class="link">Create Account &rarr;</a>
    </div>

    <div class="container narrow">
        <div class="role-tabs">
            <a href="Login.php" class="role-tab active-common">Common Login</a>
            <a href="Patient/Login.php" class="role-tab">Patient</a>
            <a href="BloodBank/Login.php" class="role-tab">Blood Bank</a>
            <a href="Admin/Login.php" class="role-tab">Admin</a>
        </div>

        <h2 style="margin-bottom: 14px; color: #0f172a;">Sign In</h2>

        <?php if ($Message !== ""): ?>
            <div class="alert <?php echo ($MessageType === "success") ? "alert-success" : "alert-error"; ?>">
                <?php echo htmlspecialchars($Message); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="" onsubmit="return validateCommonLogin()" novalidate>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="e.g. rahim1234 / dmcbank1234 / tanvir1234"
                   value="<?php echo htmlspecialchars($UserName); ?>">
            <span id="err_login_user" class="error"><?php echo htmlspecialchars($UserNameError); ?></span>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password">
            <span id="err_login_pass" class="error"><?php echo htmlspecialchars($PasswordError); ?></span>

            <p style="margin: 12px 0;">
                <input type="checkbox" name="remember" id="remember" <?php if ($Remember) echo "checked"; ?>>
                <label for="remember" style="display: inline; font-weight: normal; cursor: pointer;">Remember Me</label>
            </p>

            <input type="submit" value="Log In" class="btn btn-primary" style="width: 100%; padding: 11px;">
        </form>
    </div>

    <div class="footer">LifeFlow Management System &copy; CSC 3215 Web Technologies</div>
    <script src="../JS/Home.js"></script>
</body>
</html>
