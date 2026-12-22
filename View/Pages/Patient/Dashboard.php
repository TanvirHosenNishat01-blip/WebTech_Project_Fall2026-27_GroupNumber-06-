<?php
// Patient Page 1: Dashboard
require_once __DIR__ . "/../../../Controller/Patient/PatientController.php";

$pendingCount = count(array_filter($myRequests, fn($r) => $r["status"] === "Pending"));
$verifiedCount = count(array_filter($myRequests, fn($r) => $r["status"] === "Verified"));
$fulfilledCount = count(array_filter($myRequests, fn($r) => $r["status"] === "Fulfilled"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient - Dashboard</title>
    <link rel="stylesheet" href="../../Design/Patient/Patient.css">
</head>
<body>
    <div class="header">
        <h1>Patient Portal</h1>
        <p>Welcome, <?php echo htmlspecialchars($patientUsername); ?>! (<?php echo htmlspecialchars($patientName); ?>)</p>
    </div>

    <div class="topnav">
        <a href="Dashboard.php" class="active">Dashboard</a>
        <a href="SearchStock.php">Search Stock</a>
        <a href="PostRequest.php">Post Request</a>
        <a href="RequestHistory.php">Request History</a>
        <a href="Profile.php">My Profile</a>
        <a href="../Logout.php" class="logout-link">Log Out</a>
    </div>

    <div class="container">
        <h2>Patient Overview</h2>

        <div class="card-grid">
            <div class="stat-card">
                <div>Total My Requests</div>
                <div class="num"><?php echo count($myRequests); ?></div>
            </div>
            <div class="stat-card">
                <div>Pending (Admin Review)</div>
                <div class="num" style="color: #d97706;"><?php echo $pendingCount; ?></div>
            </div>
            <div class="stat-card">
                <div>Verified</div>
                <div class="num" style="color: #2563eb;"><?php echo $verifiedCount; ?></div>
            </div>
            <div class="stat-card">
                <div>Fulfilled</div>
                <div class="num" style="color: #16a34a;"><?php echo $fulfilledCount; ?></div>
            </div>
        </div>

        <div class="section">
            <h3>Active Emergency Alerts from Blood Banks</h3>
            <?php if (empty($activeBroadcasts)): ?>
                <p style="color: #64748b;">No active emergency broadcasts right now.</p>
            <?php else: ?>
                <?php foreach ($activeBroadcasts as $b): ?>
                    <div class="broadcast-box">
                        <strong>[<?php echo htmlspecialchars($b["blood_group"]); ?>] <?php echo htmlspecialchars($b["title"]); ?></strong>
                        <p style="margin: 4px 0;"><?php echo htmlspecialchars($b["message"]); ?></p>
                        <small style="color: #475569;">
                            From: <?php echo htmlspecialchars($b["bank_name"]); ?> (<?php echo htmlspecialchars($b["bank_location"]); ?>, Phone: <?php echo htmlspecialchars($b["bank_phone"]); ?>)
                        </small>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="section">
            <h3>Quick Actions</h3>
            <a href="SearchStock.php" class="btn btn-primary">Search Available Blood</a>
            <a href="PostRequest.php" class="btn btn-success">Post New Blood Request</a>
            <a href="RequestHistory.php" class="btn btn-warning">Manage My Requests</a>
        </div>
    </div>

    <div class="footer">LifeFlow Patient Portal &copy; 2026</div>
</body>
</html>
