<?php
// Patient Page 4: Request History (VIEW, UPDATE, DELETE CRUD)
require_once __DIR__ . "/../../../Controller/Patient/PatientController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient - Request History</title>
    <link rel="stylesheet" href="../../Design/Patient/Patient.css">
</head>
<body>
    <div class="header">
        <h1>Patient Portal</h1>
        <p>Track, Update, or Delete Your Blood Requests</p>
    </div>

    <div class="topnav">
        <a href="Dashboard.php">Dashboard</a>
        <a href="SearchStock.php">Search Stock</a>
        <a href="PostRequest.php">Post Request</a>
        <a href="RequestHistory.php" class="active">Request History</a>
        <a href="Profile.php">My Profile</a>
        <a href="../Logout.php" class="logout-link">Log Out</a>
    </div>

    <div class="container">
        <h2>My Blood Request History</h2>

        <?php if ($ActionMsg !== ""): ?>
            <div class="alert <?php echo ($ActionType === "success") ? "alert-success" : "alert-error"; ?>">
                <?php echo htmlspecialchars($ActionMsg); ?>
            </div>
        <?php endif; ?>
        <div id="patientAjaxNote" class="alert" style="display: none;"></div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Blood Bank</th>
                        <th>Group</th>
                        <th>Status</th>
                        <th>Units / Urgency / Note (Update Pending)</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($myRequests)): ?>
                        <tr><td colspan="6">No requests yet. <a href="PostRequest.php" class="link">Post your first request</a>.</td></tr>
                    <?php else: ?>
                        <?php foreach ($myRequests as $r): ?>
                            <tr>
                                <td>#<?php echo (int)$r["id"]; ?></td>
                                <td>
                                    <?php echo htmlspecialchars($r["bank_name"]); ?><br>
                                    <small style="color:#64748b;"><?php echo htmlspecialchars($r["bank_phone"]); ?></small>
                                </td>
                                <td><strong><?php echo htmlspecialchars($r["blood_group"]); ?></strong></td>
                                <td><span class="badge badge-<?php echo htmlspecialchars($r["status"]); ?>"><?php echo htmlspecialchars($r["status"]); ?></span></td>
                                <td>
                                    <?php if ($r["status"] === "Pending"): ?>
                                        <form method="post" action="" class="inline-form">
                                            <input type="hidden" name="update_request" value="1">
                                            <input type="hidden" name="request_id" value="<?php echo (int)$r["id"]; ?>">
                                            <input type="number" name="units" min="1" max="10" value="<?php echo (int)$r["units"]; ?>" style="width: 55px;">
                                            <select name="urgency">
                                                <option value="Normal" <?php echo ($r["urgency"] === "Normal") ? "selected" : ""; ?>>Normal</option>
                                                <option value="Critical" <?php echo ($r["urgency"] === "Critical") ? "selected" : ""; ?>>Critical</option>
                                            </select>
                                            <input type="text" name="notes" value="<?php echo htmlspecialchars($r["notes"]); ?>" style="width: 150px;">
                                            <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                        </form>
                                    <?php else: ?>
                                        <?php echo (int)$r["units"]; ?> unit(s) &bull; <?php echo htmlspecialchars($r["urgency"]); ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($r["status"] === "Pending"): ?>
                                        <button class="btn btn-sm btn-danger" onclick="deletePatientRequest(<?php echo (int)$r['id']; ?>)">Delete</button>
                                    <?php else: ?>
                                        <span style="color:#64748b; font-size:12px;">Locked</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="footer">LifeFlow Patient Portal &copy; 2026</div>
    <script src="../../JS/Patient/Patient.js"></script>
</body>
</html>
