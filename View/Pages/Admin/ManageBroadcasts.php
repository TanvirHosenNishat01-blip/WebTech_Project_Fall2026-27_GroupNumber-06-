<?php
// Admin Page 5: Manage Emergency Broadcasts (AJAX + JSON Resolve/Reopen & Delete)
require_once __DIR__ . "/../../../Controller/Admin/AdminController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Broadcasts</title>
    <link rel="stylesheet" href="../../Design/Admin/Admin.css">
</head>
<body>
    <div class="header">
        <h1>Administration Portal</h1>
        <p>Moderate Emergency Broadcasts Published by Blood Banks</p>
    </div>

    <div class="topnav">
        <a href="Dashboard.php">Dashboard</a>
        <a href="VerifyRequests.php">Verify Requests</a>
        <a href="ManageUsers.php">Manage Users</a>
        <a href="ManageBloodBanks.php">Blood Banks</a>
        <a href="ManageBroadcasts.php" class="active">Broadcasts</a>
        <a href="../Logout.php" class="logout-link">Log Out</a>
    </div>

    <div class="container">
        <h2>Emergency Broadcast Moderation</h2>
        <div id="adminAjaxNote" class="alert" style="display: none;"></div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Blood Bank</th>
                        <th>Group</th>
                        <th>Title &amp; Message</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($allBroadcasts)): ?>
                        <tr><td colspan="6">No emergency broadcasts published yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($allBroadcasts as $b): ?>
                            <tr>
                                <td>#<?php echo (int)$b["id"]; ?></td>
                                <td>
                                    <?php echo htmlspecialchars($b["bank_name"]); ?><br>
                                    <small style="color:#64748b;"><?php echo htmlspecialchars($b["bank_phone"]); ?></small>
                                </td>
                                <td><strong><?php echo htmlspecialchars($b["blood_group"]); ?></strong></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($b["title"]); ?></strong><br>
                                    <small><?php echo htmlspecialchars($b["message"]); ?></small>
                                </td>
                                <td><span class="badge badge-<?php echo htmlspecialchars($b["status"]); ?>"><?php echo htmlspecialchars($b["status"]); ?></span></td>
                                <td>
                                    <button class="btn btn-sm <?php echo ($b["status"] === "Active") ? "btn-success" : "btn-warning"; ?>"
                                            onclick="adminBroadcastAction('toggle_broadcast', <?php echo (int)$b['id']; ?>)">
                                        <?php echo ($b["status"] === "Active") ? "Mark Resolved" : "Reopen"; ?>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="adminBroadcastAction('delete_broadcast', <?php echo (int)$b['id']; ?>)">Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="footer">LifeFlow Administration Portal &copy; 2026</div>
    <script src="../../JS/Admin/Admin.js"></script>
</body>
</html>
