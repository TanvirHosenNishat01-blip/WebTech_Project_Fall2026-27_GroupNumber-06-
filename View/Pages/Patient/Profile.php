<?php
// Patient Page 5: Profile (UPDATE CRUD)
require_once __DIR__ . "/../../../Controller/Patient/PatientController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient - My Profile</title>
    <link rel="stylesheet" href="../../Design/Patient/Patient.css">
</head>
<body>
    <div class="header">
        <h1>Patient Portal</h1>
        <p>View and Update Your Personal Information</p>
    </div>

    <div class="topnav">
        <a href="Dashboard.php">Dashboard</a>
        <a href="SearchStock.php">Search Stock</a>
        <a href="PostRequest.php">Post Request</a>
        <a href="RequestHistory.php">Request History</a>
        <a href="Profile.php" class="active">My Profile</a>
        <a href="../Logout.php" class="logout-link">Log Out</a>
    </div>

    <div class="container narrow">
        <h2>My Profile</h2>

        <?php if ($ActionMsg !== ""): ?>
            <div class="alert <?php echo ($ActionType === "success") ? "alert-success" : "alert-error"; ?>">
                <?php echo htmlspecialchars($ActionMsg); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <input type="hidden" name="update_profile" value="1">

            <label>Username (Read-only)</label>
            <input type="text" value="<?php echo htmlspecialchars($profile["username"]); ?>" readonly style="background:#e2e8f0;">

            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($profile["name"]); ?>" required>

            <label for="phone">Phone</label>
            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($profile["phone"]); ?>" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($profile["email"]); ?>" required>

            <label for="location">Location / Area</label>
            <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($profile["location"] ?? ""); ?>">

            <label for="blood_group">My Blood Group</label>
            <select id="blood_group" name="blood_group">
                <option value="">-- Select --</option>
                <?php foreach ($validGroups as $bg): ?>
                    <option value="<?php echo $bg; ?>" <?php echo (($profile["blood_group"] ?? "") === $bg) ? "selected" : ""; ?>><?php echo $bg; ?></option>
                <?php endforeach; ?>
            </select>

            <div style="margin-top: 14px;">
                <button type="submit" class="btn btn-primary">Update Profile</button>
            </div>
        </form>
    </div>

    <div class="footer">LifeFlow Patient Portal &copy; 2026</div>
</body>
</html>
