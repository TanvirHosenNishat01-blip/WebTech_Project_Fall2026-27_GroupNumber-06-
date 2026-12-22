<?php
// Patient Page 3: Post Blood Request (ADD CRUD)
require_once __DIR__ . "/../../../Controller/Patient/PatientController.php";

$preBankId = (int)($_GET["bank_id"] ?? 0);
$preGroup = trim($_GET["group"] ?? "");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient - Post Blood Request</title>
    <link rel="stylesheet" href="../../Design/Patient/Patient.css">
</head>
<body>
    <div class="header">
        <h1>Patient Portal</h1>
        <p>Submit a Blood Request to a Registered Blood Bank</p>
    </div>

    <div class="topnav">
        <a href="Dashboard.php">Dashboard</a>
        <a href="SearchStock.php">Search Stock</a>
        <a href="PostRequest.php" class="active">Post Request</a>
        <a href="RequestHistory.php">Request History</a>
        <a href="Profile.php">My Profile</a>
        <a href="../Logout.php" class="logout-link">Log Out</a>
    </div>

    <div class="container narrow">
        <h2>Post Blood Request</h2>

        <?php if ($ActionMsg !== ""): ?>
            <div class="alert <?php echo ($ActionType === "success") ? "alert-success" : "alert-error"; ?>">
                <?php echo htmlspecialchars($ActionMsg); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="" onsubmit="return validateRequestForm()" novalidate>
            <input type="hidden" name="post_request" value="1">
            <span id="err_request_form" class="error"></span>

            <label for="blood_bank_id">Select Blood Bank</label>
            <select id="blood_bank_id" name="blood_bank_id" required>
                <option value="">-- Choose Blood Bank --</option>
                <?php foreach ($bloodBanks as $bank): ?>
                    <option value="<?php echo (int)$bank["id"]; ?>" <?php echo ($preBankId === (int)$bank["id"]) ? "selected" : ""; ?>>
                        <?php echo htmlspecialchars($bank["name"]); ?> (<?php echo htmlspecialchars($bank["location"]); ?>)
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="blood_group">Blood Group Needed</label>
            <select id="blood_group" name="blood_group" required>
                <?php foreach ($validGroups as $bg): ?>
                    <option value="<?php echo $bg; ?>" <?php echo ($preGroup === $bg) ? "selected" : ""; ?>><?php echo $bg; ?></option>
                <?php endforeach; ?>
            </select>

            <label for="units">Units Needed (1 - 10)</label>
            <input type="number" id="units" name="units" min="1" max="10" value="1" required>

            <label for="urgency">Urgency Level</label>
            <select id="urgency" name="urgency">
                <option value="Normal">Normal</option>
                <option value="Critical">Critical</option>
            </select>

            <label for="notes">Patient / Hospital Note (Optional)</label>
            <textarea id="notes" name="notes" placeholder="e.g. Ward number, doctor name, or required time..."></textarea>

            <div style="margin-top: 14px;">
                <button type="submit" class="btn btn-primary">Submit Request</button>
                <a href="RequestHistory.php" class="btn btn-success">View My Requests</a>
            </div>
        </form>
    </div>

    <div class="footer">LifeFlow Patient Portal &copy; 2026</div>
    <script src="../../JS/Patient/Patient.js"></script>
</body>
</html>
