<?php
// Admin Page 4: Manage Blood Banks & Reserves (Add, Update, Delete Stock)
require_once __DIR__ . "/../../../Controller/Admin/AdminController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Blood Banks</title>
    <link rel="stylesheet" href="../../Design/Admin/Admin.css">
</head>
<body>
    <div class="header">
        <h1>Administration Portal</h1>
        <p>Monitor &amp; Manage Blood Bank Reserves</p>
    </div>

    <div class="topnav">
        <a href="Dashboard.php">Dashboard</a>
        <a href="VerifyRequests.php">Verify Requests</a>
        <a href="ManageUsers.php">Manage Users</a>
        <a href="ManageBloodBanks.php" class="active">Blood Banks</a>
        <a href="ManageBroadcasts.php">Broadcasts</a>
        <a href="../Logout.php" class="logout-link">Log Out</a>
    </div>

    <div class="container">
        <h2>Blood Banks &amp; Stock Reserves</h2>

        <?php if ($ActionMsg !== ""): ?>
            <div class="alert <?php echo ($ActionType === "success") ? "alert-success" : "alert-error"; ?>">
                <?php echo htmlspecialchars($ActionMsg); ?>
            </div>
        <?php endif; ?>

        <div class="section">
            <h3>Add or Update Stock for a Blood Bank</h3>
            <form method="post" action="">
                <input type="hidden" name="admin_save_stock" value="1">
                <div class="form-row">
                    <div class="field">
                        <label for="blood_bank_id">Blood Bank</label>
                        <select id="blood_bank_id" name="blood_bank_id" required>
                            <option value="">-- Select Blood Bank --</option>
                            <?php foreach ($bloodBanks as $b): ?>
                                <option value="<?php echo (int)$b["id"]; ?>">
                                    <?php echo htmlspecialchars($b["name"]); ?> (<?php echo htmlspecialchars($b["location"]); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field" style="max-width: 150px;">
                        <label for="blood_group">Blood Group</label>
                        <select id="blood_group" name="blood_group">
                            <?php foreach ($validGroups as $bg): ?>
                                <option value="<?php echo $bg; ?>"><?php echo $bg; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field" style="max-width: 130px;">
                        <label for="units">Units</label>
                        <input type="number" id="units" name="units" min="0" value="5" required>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">Save Stock</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="section">
            <h3>All Blood Bank Stock Records</h3>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Blood Bank</th>
                            <th>Location</th>
                            <th>Phone</th>
                            <th>Blood Group</th>
                            <th>Units</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($allInventory)): ?>
                            <tr><td colspan="6">No inventory records yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($allInventory as $inv): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($inv["bank_name"]); ?></td>
                                    <td><?php echo htmlspecialchars($inv["bank_location"]); ?></td>
                                    <td><?php echo htmlspecialchars($inv["bank_phone"]); ?></td>
                                    <td><strong><?php echo htmlspecialchars($inv["blood_group"]); ?></strong></td>
                                    <td><?php echo (int)$inv["units"]; ?> unit(s)</td>
                                    <td>
                                        <form method="post" action="" onsubmit="return confirm('Delete this inventory record?');">
                                            <input type="hidden" name="admin_delete_stock" value="1">
                                            <input type="hidden" name="inv_id" value="<?php echo (int)$inv["id"]; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="footer">LifeFlow Administration Portal &copy; 2026</div>
</body>
</html>
