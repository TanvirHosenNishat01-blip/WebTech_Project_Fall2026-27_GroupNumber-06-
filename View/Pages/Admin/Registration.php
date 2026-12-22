<?php
// Admin Registration View
require_once __DIR__ . "/../../../Controller/Admin/AdminRegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Registration</title>
    <link rel="stylesheet" href="../../Design/Admin/Admin.css">
</head>
<body>
    <div class="header">
        <h1>Admin Registration</h1>
        <p>Create an Admin account to verify requests and manage the network</p>
    </div>

    <div class="top-backbar">
        <a href="../../../index.html" class="link">&larr; Back to Home</a>
        <a href="Login.php" class="link">Admin Login &rarr;</a>
    </div>

    <div class="container narrow">
        <h2>Register as Admin</h2>

        <form method="post" action="" autocomplete="off" onsubmit="return validateAdminRegister()" novalidate>
            <label for="Name">Full Name</label>
            <input type="text" id="Name" name="Name" placeholder="e.g. Tanvir Hosen" value="<?php echo htmlspecialchars($Name); ?>">
            <span id="err_Name" class="error"><?php echo htmlspecialchars($NameError); ?></span>

            <label for="Phone">Phone</label>
            <input type="tel" id="Phone" name="Phone" placeholder="e.g. 01911000009" value="<?php echo htmlspecialchars($Phone); ?>">
            <span id="err_Phone" class="error"><?php echo htmlspecialchars($PhoneError); ?></span>

            <label for="Email">Email</label>
            <input type="email" id="Email" name="Email" placeholder="e.g. admin@lifeflow.org" value="<?php echo htmlspecialchars($Email); ?>">
            <span id="err_Email" class="error"><?php echo htmlspecialchars($EmailError); ?></span>

            <label for="username">Username</label>
            <input type="text" id="username" name="username" autocomplete="new-username"
                   placeholder="e.g. tanvir1234" value="<?php echo htmlspecialchars($UserName); ?>" oninput="CheckUser()">
            <span id="userresponse" class="error"><?php echo htmlspecialchars($UserNameError); ?></span>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="new-password" placeholder="e.g. Tanvir#2027">
            <span id="err_password" class="error"><?php echo htmlspecialchars($PasswordError); ?></span>

            <div style="margin-top: 14px;">
                <input type="submit" value="Register as Admin" class="btn btn-primary" style="width: 100%; padding: 11px;">
            </div>
        </form>

        <p style="margin-top: 16px; text-align: center; font-size: 14px;">
            Already registered? <a href="Login.php" class="link">Admin Login</a>
        </p>
    </div>

    <div class="footer">LifeFlow Administration Portal &copy; 2026</div>
    <script src="../../JS/Admin/Admin.js"></script>
</body>
</html>
