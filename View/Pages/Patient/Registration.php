<?php
// Patient Registration View
require_once __DIR__ . "/../../../Controller/Patient/PatientRegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient - Registration</title>
    <link rel="stylesheet" href="../../Design/Patient/Patient.css">
</head>
<body>
    <div class="header">
        <h1>Patient Registration</h1>
        <p>Create a Patient account to search blood stock and submit requests</p>
    </div>

    <div class="top-backbar">
        <a href="../../../index.html" class="link">&larr; Back to Home</a>
        <a href="Login.php" class="link">Patient Login &rarr;</a>
    </div>

    <div class="container narrow">
        <h2>Register as Patient</h2>

        <form method="post" action="" autocomplete="off" onsubmit="return validatePatientRegister()" novalidate>
            <label for="Name">Full Name</label>
            <input type="text" id="Name" name="Name" placeholder="e.g. Rahim Ahmed" value="<?php echo htmlspecialchars($Name); ?>">
            <span id="err_Name" class="error"><?php echo htmlspecialchars($NameError); ?></span>

            <label for="Phone">Phone</label>
            <input type="tel" id="Phone" name="Phone" placeholder="e.g. 01712345678" value="<?php echo htmlspecialchars($Phone); ?>">
            <span id="err_Phone" class="error"><?php echo htmlspecialchars($PhoneError); ?></span>

            <label for="Email">Email</label>
            <input type="email" id="Email" name="Email" placeholder="e.g. patient@lifeflow.org" value="<?php echo htmlspecialchars($Email); ?>">
            <span id="err_Email" class="error"><?php echo htmlspecialchars($EmailError); ?></span>

            <label for="location">Location / Area</label>
            <input type="text" id="location" name="location" placeholder="e.g. Dhanmondi, Dhaka" value="<?php echo htmlspecialchars($Location ?: "Dhaka"); ?>">

            <label for="blood_group">Blood Group</label>
            <select id="blood_group" name="blood_group">
                <option value="">-- Select Blood Group --</option>
                <?php foreach ($validGroups as $bg): ?>
                    <option value="<?php echo $bg; ?>" <?php echo ($BloodGroup === $bg) ? "selected" : ""; ?>><?php echo $bg; ?></option>
                <?php endforeach; ?>
            </select>

            <label for="username">Username</label>
            <input type="text" id="username" name="username" autocomplete="new-username"
                   placeholder="e.g. rahim1234" value="<?php echo htmlspecialchars($UserName); ?>" oninput="CheckUser()">
            <span id="userresponse" class="error"><?php echo htmlspecialchars($UserNameError); ?></span>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="new-password" placeholder="e.g. Rahim#2027">
            <span id="err_password" class="error"><?php echo htmlspecialchars($PasswordError); ?></span>

            <div style="margin-top: 14px;">
                <input type="submit" value="Register as Patient" class="btn btn-primary" style="width: 100%; padding: 11px;">
            </div>
        </form>

        <p style="margin-top: 16px; text-align: center; font-size: 14px;">
            Already registered? <a href="Login.php" class="link">Patient Login</a>
        </p>
    </div>

    <div class="footer">LifeFlow Patient Portal &copy; 2026</div>
    <script src="../../JS/Patient/Patient.js"></script>
</body>
</html>
