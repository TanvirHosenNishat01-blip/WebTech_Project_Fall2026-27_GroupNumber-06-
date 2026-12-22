<?php
// Admin Login View
require_once __DIR__ . "/../../../Controller/Admin/AdminLoginController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Log In</title>
    <link rel="stylesheet" href="../../Design/Admin/Admin.css">
</head>
<body>
    <div class="header">
        <h1>Admin Portal Log In</h1>
        <p>Sign in as an Administrator to verify requests and manage users &amp; stock</p>
    </div>

    <div class="top-backbar">
        <a href="../../../index.html" class="link">&larr; Back to Home</a>
        <a href="Registration.php" class="link">Register as Admin &rarr;</a>
    </div>

    <div class="container narrow">
        <div class="role-tabs">
            <a href="../Login.php" class="role-tab">Common Login</a>
            <a href="../Patient/Login.php" class="role-tab">Patient</a>
            <a href="../BloodBank/Login.php" class="role-tab">Blood Bank</a>
            <a href="Login.php" class="role-tab active">Admin</a>
        </div>

        <h2>Admin Log In</h2>

        <?php if ($Message !== ""): ?>
            <div class="alert <?php echo ($MessageType === "success") ? "alert-success" : "alert-error"; ?>">
                <?php echo htmlspecialchars($Message); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="" onsubmit="return validateAdminLogin()" novalidate>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="e.g. tanvir1234" value="<?php echo htmlspecialchars($UserName); ?>">
            <span id="err_login_user" class="error"><?php echo htmlspecialchars($UserNameError); ?></span>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="e.g. Tanvir#2027">
            <span id="err_login_pass" class="error"><?php echo htmlspecialchars($PasswordError); ?></span>

            <p style="margin: 12px 0;">
                <input type="checkbox" name="remember" id="remember" <?php if ($Remember) echo "checked"; ?>>
                <label for="remember" style="display: inline; font-weight: normal; cursor: pointer;">Remember Me</label>
            </p>

            <input type="submit" value="Log In as Admin" class="btn btn-primary" style="width: 100%; padding: 11px;">
        </form>

        <p style="margin-top: 16px; text-align: center; font-size: 14px;">
            New admin? <a href="Registration.php" class="link">Create Account</a>
        </p>
    </div>

    <div class="footer">LifeFlow Administration Portal &copy; 2026</div>
    <script src="../../JS/Admin/Admin.js"></script>
</body>
</html>
