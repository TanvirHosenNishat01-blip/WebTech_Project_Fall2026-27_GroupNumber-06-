<?php
// Admin Page 1: Dashboard
require_once __DIR__ . "/../../../Controller/Admin/AdminController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Dashboard</title>
    <link rel="stylesheet" href="../../Design/Admin/Admin.css">
</head>
<body>
    <div class="header">
        <h1>Administration Portal</h1>
        <p>Welcome, <?php echo htmlspecialchars($adminUsername); ?>! (<?php echo htmlspecialchars($adminName); ?>)</p>
    </div>

    <div class="topnav">
        <a href="Dashboard.php" class="active">Dashboard</a>
        <a href="VerifyRequests.php">Verify Requests</a>
        <a href="ManageUsers.php">Manage Users</a>
        <a href="ManageBloodBanks.php">Blood Banks</a>
        <a href="ManageBroadcasts.php">Broadcasts</a>
        <a href="../Logout.php" class="logout-link">Log Out</a>
    </div>

    <div class="container">
        <h2>System Analytics Overview</h2>

        <div class="card-grid">
            <div class="stat-card">
                <div>Registered Patients</div>
                <div class="num"><?php echo $stats["patients"]; ?></div>
            </div>
            <div class="stat-card">
                <div>Registered Blood Banks</div>
                <div class="num"><?php echo $stats["bloodbanks"]; ?></div>
            </div>
            <div class="stat-card">
                <div>Pending Requests</div>
                <div class="num" style="color: #d97706;"><?php echo $stats["pending"]; ?></div>
            </div>
            <div class="stat-card">
                <div>Verified / Fulfilled</div>
                <div class="num" style="color: #16a34a;"><?php echo $stats["verified"] . " / " . $stats["fulfilled"]; ?></div>
            </div>
            <div class="stat-card">
                <div>Active Broadcasts</div>
                <div class="num" style="color: #dc2626;"><?php echo $stats["broadcasts"]; ?></div>
            </div>
        </div>

        <div class="section">
            <h3>Administrative Quick Actions</h3>
            <a href="VerifyRequests.php" class="btn btn-primary">Verify Patient Requests</a>
            <a href="ManageUsers.php" class="btn btn-success">Manage Users</a>
            <a href="ManageBloodBanks.php" class="btn btn-warning">Manage Blood Bank Stock</a>
            <a href="ManageBroadcasts.php" class="btn btn-danger">Moderate Broadcasts</a>
        </div>
    </div>

    <div class="footer">LifeFlow Administration Portal &copy; 2026</div>
</body>
</html>
