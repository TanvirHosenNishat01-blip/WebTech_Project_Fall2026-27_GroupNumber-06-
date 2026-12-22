<?php
// Admin Page 2: Verify Requests (AJAX + JSON Search & Verify/Reject/Delete)
require_once __DIR__ . "/../../../Controller/Admin/AdminController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Verify Requests</title>
    <link rel="stylesheet" href="../../Design/Admin/Admin.css">
</head>
<body>
    <div class="header">
        <h1>Administration Portal</h1>
        <p>Audit &amp; Verify Patient Blood Requests (AJAX + JSON)</p>
    </div>

    <div class="topnav">
        <a href="Dashboard.php">Dashboard</a>
        <a href="VerifyRequests.php" class="active">Verify Requests</a>
        <a href="ManageUsers.php">Manage Users</a>
        <a href="ManageBloodBanks.php">Blood Banks</a>
        <a href="ManageBroadcasts.php">Broadcasts</a>
        <a href="../Logout.php" class="logout-link">Log Out</a>
    </div>

    <div class="container">
        <h2>Verify Patient Blood Requests</h2>
        <div id="adminAjaxNote" class="alert" style="display: none;"></div>

        <div class="section">
            <div class="form-row">
                <div class="field">
                    <label for="reqSearch">Search (Patient, Blood Bank, or Blood Group)</label>
                    <input type="text" id="reqSearch" placeholder="Type to search live..." oninput="searchAdminRequests()">
                </div>
                <div class="field" style="max-width: 220px;">
                    <label for="reqStatus">Filter by Status</label>
                    <select id="reqStatus" onchange="searchAdminRequests()">
                        <option value="">All Statuses</option>
                        <option value="Pending">Pending</option>
                        <option value="Verified">Verified</option>
                        <option value="Fulfilled">Fulfilled</option>
                        <option value="Rejected">Rejected</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Blood Bank</th>
                        <th>Group</th>
                        <th>Units</th>
                        <th>Urgency</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="adminReqBody">
                    <?php if (empty($allRequests)): ?>
                        <tr><td colspan="8">No blood requests found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($allRequests as $r): ?>
                            <tr>
                                <td>#<?php echo (int)$r["id"]; ?></td>
                                <td><?php echo htmlspecialchars($r["patient_name"]); ?></td>
                                <td><?php echo htmlspecialchars($r["bank_name"]); ?></td>
                                <td><strong><?php echo htmlspecialchars($r["blood_group"]); ?></strong></td>
                                <td><?php echo (int)$r["units"]; ?></td>
                                <td><?php echo htmlspecialchars($r["urgency"]); ?></td>
                                <td><span class="badge badge-<?php echo htmlspecialchars($r["status"]); ?>"><?php echo htmlspecialchars($r["status"]); ?></span></td>
                                <td>
                                    <?php if ($r["status"] === "Pending"): ?>
                                        <button class="btn btn-sm btn-success" onclick="adminRequestAction('verify_request', <?php echo (int)$r['id']; ?>)">Verify</button>
                                        <button class="btn btn-sm btn-warning" onclick="adminRequestAction('reject_request', <?php echo (int)$r['id']; ?>)">Reject</button>
                                    <?php endif; ?>
                                    <button class="btn btn-sm btn-danger" onclick="adminRequestAction('delete_request', <?php echo (int)$r['id']; ?>)">Delete</button>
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
