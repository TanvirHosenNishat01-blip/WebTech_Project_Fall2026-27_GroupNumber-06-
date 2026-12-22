<?php
// Admin Page 3: Manage Users (AJAX + JSON Search, Suspend/Activate, Delete)
require_once __DIR__ . "/../../../Controller/Admin/AdminController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Users</title>
    <link rel="stylesheet" href="../../Design/Admin/Admin.css">
</head>
<body>
    <div class="header">
        <h1>Administration Portal</h1>
        <p>Manage Registered Patients, Blood Banks, and Admins</p>
    </div>

    <div class="topnav">
        <a href="Dashboard.php">Dashboard</a>
        <a href="VerifyRequests.php">Verify Requests</a>
        <a href="ManageUsers.php" class="active">Manage Users</a>
        <a href="ManageBloodBanks.php">Blood Banks</a>
        <a href="ManageBroadcasts.php">Broadcasts</a>
        <a href="../Logout.php" class="logout-link">Log Out</a>
    </div>

    <div class="container">
        <h2>User Directory (AJAX Search &amp; Update/Delete)</h2>
        <div id="adminAjaxNote" class="alert" style="display: none;"></div>

        <div class="section">
            <div class="form-row">
                <div class="field">
                    <label for="userSearch">Search Name, Username, Phone, or Email</label>
                    <input type="text" id="userSearch" placeholder="Type to search live..." oninput="searchAdminUsers()">
                </div>
                <div class="field" style="max-width: 220px;">
                    <label for="userRole">Filter by Role</label>
                    <select id="userRole" onchange="searchAdminUsers()">
                        <option value="">All Roles</option>
                        <option value="Patient">Patient</option>
                        <option value="BloodBank">BloodBank</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Phone</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="adminUserBody">
                    <?php foreach ($allUsers as $u): ?>
                        <tr>
                            <td>#<?php echo (int)$u["id"]; ?></td>
                            <td><?php echo htmlspecialchars($u["name"]); ?></td>
                            <td><?php echo htmlspecialchars($u["username"]); ?></td>
                            <td><strong><?php echo htmlspecialchars($u["role"]); ?></strong></td>
                            <td><?php echo htmlspecialchars($u["phone"]); ?></td>
                            <td><?php echo htmlspecialchars($u["location"] ?? ""); ?></td>
                            <td><span class="badge badge-<?php echo htmlspecialchars($u["status"]); ?>"><?php echo htmlspecialchars($u["status"]); ?></span></td>
                            <td>
                                <?php if ($u["role"] !== "Admin"): ?>
                                    <button class="btn btn-sm <?php echo ($u["status"] === "Active") ? "btn-warning" : "btn-success"; ?>"
                                            onclick="adminUserAction('toggle_user', <?php echo (int)$u['id']; ?>)">
                                        <?php echo ($u["status"] === "Active") ? "Suspend" : "Activate"; ?>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="adminUserAction('delete_user', <?php echo (int)$u['id']; ?>)">Delete</button>
                                <?php else: ?>
                                    <span style="color:#64748b; font-size:12px;">Admin</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="footer">LifeFlow Administration Portal &copy; 2026</div>
    <script src="../../JS/Admin/Admin.js"></script>
</body>
</html>
