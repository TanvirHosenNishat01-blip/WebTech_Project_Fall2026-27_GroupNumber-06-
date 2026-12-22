<?php
// Patient Page 2: Search Blood Stock (AJAX + JSON)
require_once __DIR__ . "/../../../Controller/Patient/PatientController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient - Search Stock</title>
    <link rel="stylesheet" href="../../Design/Patient/Patient.css">
</head>
<body>
    <div class="header">
        <h1>Patient Portal</h1>
        <p>Search Live Blood Bank Inventory (AJAX + JSON)</p>
    </div>

    <div class="topnav">
        <a href="Dashboard.php">Dashboard</a>
        <a href="SearchStock.php" class="active">Search Stock</a>
        <a href="PostRequest.php">Post Request</a>
        <a href="RequestHistory.php">Request History</a>
        <a href="Profile.php">My Profile</a>
        <a href="../Logout.php" class="logout-link">Log Out</a>
    </div>

    <div class="container">
        <h2>Available Blood Stock (Live AJAX Search)</h2>

        <div class="section">
            <div class="form-row">
                <div class="field">
                    <label for="searchGroup">Blood Group</label>
                    <select id="searchGroup" onchange="searchBloodStock()">
                        <option value="">All Blood Groups</option>
                        <?php foreach ($validGroups as $bg): ?>
                            <option value="<?php echo $bg; ?>"><?php echo $bg; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="searchKeyword">Blood Bank Name or Location</label>
                    <input type="text" id="searchKeyword" placeholder="Type bank name or area..." oninput="searchBloodStock()">
                </div>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Blood Bank</th>
                        <th>Location</th>
                        <th>Phone</th>
                        <th>Blood Group</th>
                        <th>Available Units</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="stockTableBody">
                    <?php if (empty($stockList)): ?>
                        <tr><td colspan="6">No blood stock available yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($stockList as $s): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($s["bank_name"]); ?></td>
                                <td><?php echo htmlspecialchars($s["bank_location"]); ?></td>
                                <td><?php echo htmlspecialchars($s["bank_phone"]); ?></td>
                                <td><strong><?php echo htmlspecialchars($s["blood_group"]); ?></strong></td>
                                <td><?php echo (int)$s["units"]; ?> unit(s)</td>
                                <td>
                                    <a class="btn btn-sm btn-primary"
                                       href="PostRequest.php?bank_id=<?php echo (int)$s["blood_bank_id"]; ?>&group=<?php echo urlencode($s["blood_group"]); ?>">
                                        Request
                                    </a>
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
