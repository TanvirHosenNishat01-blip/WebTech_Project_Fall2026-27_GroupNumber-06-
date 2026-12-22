<?php
// Database class for MySQL operations

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "lifeflow_app_db";
    private $conn;

    // Connect to MySQL database
    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = @new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if ($this->conn->connect_error) {
            die("Database Connection Failed. Please start MySQL in XAMPP and import Model/database.sql.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    // Close database connection
    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    // User and auth methods

    // Check if a username or email already exists
    public function userExist(string $username, string $email): bool
    {
        $sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    // Create a new user with hashed password
    public function createUser(string $name, string $phone, string $email, string $username, string $role, string $password, string $location = "Dhaka", ?string $bloodGroup = null): bool
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, phone, email, username, role, blood_group, location, password)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssss", $name, $phone, $email, $username, $role, $bloodGroup, $location, $hashedPassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    // Verify username & hashed password for login
    public function loginUser(string $username, string $password): ?array
    {
        $sql = "SELECT id, name, username, role, status, password FROM users WHERE username = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user["password"])) {
            return $user;
        }
        return null;
    }

    // Get a single user's profile by ID
    public function getUserById(int $id): ?array
    {
        $sql = "SELECT id, name, phone, email, username, role, blood_group, location, status, created_at
                FROM users WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    // Update user profile (Patient or BloodBank)
    public function updateUserProfile(int $id, string $name, string $phone, string $email, string $location, ?string $bloodGroup = null): bool
    {
        $sql = "UPDATE users SET name = ?, phone = ?, email = ?, location = ?, blood_group = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssi", $name, $phone, $email, $location, $bloodGroup, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // Get all users (with optional search and role filter for Admin AJAX)
    public function getUsers(string $search = "", string $role = ""): array
    {
        $sql = "SELECT id, name, phone, email, username, role, location, status, created_at FROM users WHERE 1=1";
        $params = [];
        $types = "";

        if ($role !== "") {
            $sql .= " AND role = ?";
            $params[] = $role;
            $types .= "s";
        }
        if ($search !== "") {
            $like = "%" . $search . "%";
            $sql .= " AND (name LIKE ? OR username LIKE ? OR phone LIKE ? OR email LIKE ?)";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $types .= "ssss";
        }
        $sql .= " ORDER BY id DESC";

        $stmt = $this->conn->prepare($sql);
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    // Get active Blood Banks list
    public function getBloodBanks(): array
    {
        $sql = "SELECT id, name, phone, email, location, status FROM users WHERE role = 'BloodBank' AND status = 'Active' ORDER BY name ASC";
        $res = $this->conn->query($sql);
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Toggle user status between Active and Suspended (Admin)
    public function toggleUserStatus(int $userId): ?string
    {
        $stmt = $this->conn->prepare("SELECT status FROM users WHERE id = ? AND role != 'Admin'");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$row) {
            return null;
        }

        $newStatus = ($row["status"] === "Active") ? "Suspended" : "Active";
        $upd = $this->conn->prepare("UPDATE users SET status = ? WHERE id = ?");
        $upd->bind_param("si", $newStatus, $userId);
        $upd->execute();
        $upd->close();
        return $newStatus;
    }

    // Delete a non-Admin user (cascades their requests/inventory)
    public function deleteUser(int $userId): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ? AND role != 'Admin'");
        $stmt->bind_param("i", $userId);
        $ok = $stmt->execute() && $stmt->affected_rows > 0;
        $stmt->close();
        return $ok;
    }

    // Blood inventory methods

    // Add or update blood units for a Blood Bank
    public function saveInventory(int $bankId, string $bloodGroup, int $units): bool
    {
        $sql = "INSERT INTO blood_inventory (blood_bank_id, blood_group, units)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE units = VALUES(units)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isi", $bankId, $bloodGroup, $units);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // Update inventory record directly by ID
    public function updateInventoryById(int $invId, int $units, ?int $bankId = null): bool
    {
        if ($bankId !== null) {
            $stmt = $this->conn->prepare("UPDATE blood_inventory SET units = ? WHERE id = ? AND blood_bank_id = ?");
            $stmt->bind_param("iii", $units, $invId, $bankId);
        } else {
            $stmt = $this->conn->prepare("UPDATE blood_inventory SET units = ? WHERE id = ?");
            $stmt->bind_param("ii", $units, $invId);
        }
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // Delete an inventory entry by ID
    public function deleteInventory(int $invId, ?int $bankId = null): bool
    {
        if ($bankId !== null) {
            $stmt = $this->conn->prepare("DELETE FROM blood_inventory WHERE id = ? AND blood_bank_id = ?");
            $stmt->bind_param("ii", $invId, $bankId);
        } else {
            $stmt = $this->conn->prepare("DELETE FROM blood_inventory WHERE id = ?");
            $stmt->bind_param("i", $invId);
        }
        $ok = $stmt->execute() && $stmt->affected_rows > 0;
        $stmt->close();
        return $ok;
    }

    // Get inventory for one Blood Bank
    public function getInventoryByBank(int $bankId): array
    {
        $sql = "SELECT id, blood_group, units, updated_at FROM blood_inventory WHERE blood_bank_id = ? ORDER BY blood_group ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $bankId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    // Search available blood stock across Blood Banks (used by Patient AJAX & Admin)
    public function searchInventory(string $bloodGroup = "", string $keyword = "", bool $onlyAvailable = true): array
    {
        $sql = "SELECT bi.id, bi.blood_bank_id, u.name AS bank_name, u.phone AS bank_phone, u.location AS bank_location,
                       bi.blood_group, bi.units, bi.updated_at
                FROM blood_inventory bi
                JOIN users u ON bi.blood_bank_id = u.id
                WHERE u.status = 'Active'";
        $params = [];
        $types = "";

        if ($onlyAvailable) {
            $sql .= " AND bi.units > 0";
        }
        if ($bloodGroup !== "") {
            $sql .= " AND bi.blood_group = ?";
            $params[] = $bloodGroup;
            $types .= "s";
        }
        if ($keyword !== "") {
            $like = "%" . $keyword . "%";
            $sql .= " AND (u.name LIKE ? OR u.location LIKE ?)";
            $params[] = $like;
            $params[] = $like;
            $types .= "ss";
        }
        $sql .= " ORDER BY u.name ASC, bi.blood_group ASC";

        $stmt = $this->conn->prepare($sql);
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    // Blood request methods

    // Patient creates a new blood request
    public function createRequest(int $patientId, int $bankId, string $bloodGroup, int $units, string $urgency, string $notes = ""): bool
    {
        $sql = "INSERT INTO blood_requests (patient_id, blood_bank_id, blood_group, units, urgency, notes, status)
                VALUES (?, ?, ?, ?, ?, ?, 'Pending')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iisiss", $patientId, $bankId, $bloodGroup, $units, $urgency, $notes);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // Patient updates their own Pending blood request
    public function updatePatientRequest(int $requestId, int $patientId, int $units, string $urgency, string $notes): bool
    {
        $sql = "UPDATE blood_requests SET units = ?, urgency = ?, notes = ?
                WHERE id = ? AND patient_id = ? AND status = 'Pending'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issii", $units, $urgency, $notes, $requestId, $patientId);
        $ok = $stmt->execute() && $stmt->affected_rows >= 0;
        $stmt->close();
        return $ok;
    }

    // Patient deletes their own Pending blood request
    public function deletePatientRequest(int $requestId, int $patientId): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM blood_requests WHERE id = ? AND patient_id = ? AND status = 'Pending'");
        $stmt->bind_param("ii", $requestId, $patientId);
        $ok = $stmt->execute() && $stmt->affected_rows > 0;
        $stmt->close();
        return $ok;
    }

    // Get requests submitted by a Patient
    public function getRequestsByPatient(int $patientId): array
    {
        $sql = "SELECT br.id, u.name AS bank_name, u.phone AS bank_phone, br.blood_group,
                       br.units, br.urgency, br.notes, br.status, br.created_at
                FROM blood_requests br
                JOIN users u ON br.blood_bank_id = u.id
                WHERE br.patient_id = ?
                ORDER BY br.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $patientId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    // Get incoming requests for a Blood Bank
    public function getRequestsByBank(int $bankId): array
    {
        $sql = "SELECT br.id, u.name AS patient_name, u.phone AS patient_phone, br.blood_group,
                       br.units, br.urgency, br.notes, br.status, br.created_at
                FROM blood_requests br
                JOIN users u ON br.patient_id = u.id
                WHERE br.blood_bank_id = ?
                ORDER BY br.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $bankId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    // Get all blood requests (with optional AJAX search & status filter for Admin)
    public function getAllRequests(string $search = "", string $status = ""): array
    {
        $sql = "SELECT br.id, p.name AS patient_name, b.name AS bank_name, br.blood_group,
                       br.units, br.urgency, br.notes, br.status, br.created_at
                FROM blood_requests br
                JOIN users p ON br.patient_id = p.id
                JOIN users b ON br.blood_bank_id = b.id
                WHERE 1=1";
        $params = [];
        $types = "";

        if ($status !== "") {
            $sql .= " AND br.status = ?";
            $params[] = $status;
            $types .= "s";
        }
        if ($search !== "") {
            $like = "%" . $search . "%";
            $sql .= " AND (p.name LIKE ? OR b.name LIKE ? OR br.blood_group LIKE ?)";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $types .= "sss";
        }
        $sql .= " ORDER BY br.id DESC";

        $stmt = $this->conn->prepare($sql);
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    // Update request status (Admin Verify/Reject or BloodBank Reject)
    public function updateRequestStatus(int $requestId, string $status, ?int $bankId = null): bool
    {
        if ($bankId !== null) {
            $stmt = $this->conn->prepare("UPDATE blood_requests SET status = ? WHERE id = ? AND blood_bank_id = ?");
            $stmt->bind_param("sii", $status, $requestId, $bankId);
        } else {
            $stmt = $this->conn->prepare("UPDATE blood_requests SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $status, $requestId);
        }
        $ok = $stmt->execute() && $stmt->affected_rows > 0;
        $stmt->close();
        return $ok;
    }

    // Blood Bank fulfills an Admin-verified request and deducts stock automatically
    public function fulfillRequest(int $requestId, int $bankId): array
    {
        $stmt = $this->conn->prepare("SELECT blood_group, units, status FROM blood_requests WHERE id = ? AND blood_bank_id = ?");
        $stmt->bind_param("ii", $requestId, $bankId);
        $stmt->execute();
        $req = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$req) {
            return ["ok" => false, "message" => "Request not found."];
        }
        if ($req["status"] !== "Verified") {
            return ["ok" => false, "message" => "Only Admin-verified requests can be fulfilled."];
        }

        $invStmt = $this->conn->prepare("SELECT id, units FROM blood_inventory WHERE blood_bank_id = ? AND blood_group = ?");
        $invStmt->bind_param("is", $bankId, $req["blood_group"]);
        $invStmt->execute();
        $inv = $invStmt->get_result()->fetch_assoc();
        $invStmt->close();

        if (!$inv || (int)$inv["units"] < (int)$req["units"]) {
            return ["ok" => false, "message" => "Not enough " . $req["blood_group"] . " stock in inventory."];
        }

        // Deduct units from Blood Bank inventory
        $newUnits = (int)$inv["units"] - (int)$req["units"];
        $updInv = $this->conn->prepare("UPDATE blood_inventory SET units = ? WHERE id = ?");
        $updInv->bind_param("ii", $newUnits, $inv["id"]);
        $updInv->execute();
        $updInv->close();

        // Mark request as Fulfilled
        $this->updateRequestStatus($requestId, "Fulfilled", $bankId);

        return ["ok" => true, "message" => "Request #$requestId fulfilled! Remaining " . $req["blood_group"] . " stock: $newUnits unit(s)."];
    }

    // Admin deletes any blood request
    public function deleteRequest(int $requestId): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM blood_requests WHERE id = ?");
        $stmt->bind_param("i", $requestId);
        $ok = $stmt->execute() && $stmt->affected_rows > 0;
        $stmt->close();
        return $ok;
    }

    // Emergency broadcast methods

    // Blood Bank posts a new emergency broadcast
    public function createBroadcast(int $bankId, string $bloodGroup, string $title, string $message): bool
    {
        $sql = "INSERT INTO emergency_broadcasts (blood_bank_id, blood_group, title, message, status)
                VALUES (?, ?, ?, ?, 'Active')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isss", $bankId, $bloodGroup, $title, $message);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // Blood Bank updates its own broadcast
    public function updateBroadcast(int $id, int $bankId, string $title, string $message, string $status): bool
    {
        $sql = "UPDATE emergency_broadcasts SET title = ?, message = ?, status = ? WHERE id = ? AND blood_bank_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssii", $title, $message, $status, $id, $bankId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // Admin updates broadcast status (Active / Resolved)
    public function toggleBroadcastStatus(int $id): ?string
    {
        $stmt = $this->conn->prepare("SELECT status FROM emergency_broadcasts WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$row) {
            return null;
        }
        $newStatus = ($row["status"] === "Active") ? "Resolved" : "Active";
        $upd = $this->conn->prepare("UPDATE emergency_broadcasts SET status = ? WHERE id = ?");
        $upd->bind_param("si", $newStatus, $id);
        $upd->execute();
        $upd->close();
        return $newStatus;
    }

    // Delete a broadcast (BloodBank deletes own; Admin deletes any)
    public function deleteBroadcast(int $id, ?int $bankId = null): bool
    {
        if ($bankId !== null) {
            $stmt = $this->conn->prepare("DELETE FROM emergency_broadcasts WHERE id = ? AND blood_bank_id = ?");
            $stmt->bind_param("ii", $id, $bankId);
        } else {
            $stmt = $this->conn->prepare("DELETE FROM emergency_broadcasts WHERE id = ?");
            $stmt->bind_param("i", $id);
        }
        $ok = $stmt->execute() && $stmt->affected_rows > 0;
        $stmt->close();
        return $ok;
    }

    // Get broadcasts (for a specific BloodBank, active-only for Patient, or all for Admin)
    public function getBroadcasts(?int $bankId = null, bool $onlyActive = false): array
    {
        $sql = "SELECT eb.id, eb.blood_bank_id, u.name AS bank_name, u.phone AS bank_phone, u.location AS bank_location,
                       eb.blood_group, eb.title, eb.message, eb.status, eb.created_at
                FROM emergency_broadcasts eb
                JOIN users u ON eb.blood_bank_id = u.id
                WHERE 1=1";
        $params = [];
        $types = "";

        if ($bankId !== null) {
            $sql .= " AND eb.blood_bank_id = ?";
            $params[] = $bankId;
            $types .= "i";
        }
        if ($onlyActive) {
            $sql .= " AND eb.status = 'Active'";
        }
        $sql .= " ORDER BY eb.id DESC";

        $stmt = $this->conn->prepare($sql);
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    // Dashboard summary counts

    public function getAdminStats(): array
    {
        $stats = ["patients" => 0, "bloodbanks" => 0, "pending" => 0, "verified" => 0, "fulfilled" => 0, "broadcasts" => 0];

        $r1 = $this->conn->query("SELECT role, COUNT(*) AS cnt FROM users GROUP BY role");
        if ($r1) {
            while ($row = $r1->fetch_assoc()) {
                if ($row["role"] === "Patient") $stats["patients"] = (int)$row["cnt"];
                if ($row["role"] === "BloodBank") $stats["bloodbanks"] = (int)$row["cnt"];
            }
        }
        $r2 = $this->conn->query("SELECT status, COUNT(*) AS cnt FROM blood_requests GROUP BY status");
        if ($r2) {
            while ($row = $r2->fetch_assoc()) {
                if ($row["status"] === "Pending") $stats["pending"] = (int)$row["cnt"];
                if ($row["status"] === "Verified") $stats["verified"] = (int)$row["cnt"];
                if ($row["status"] === "Fulfilled") $stats["fulfilled"] = (int)$row["cnt"];
            }
        }
        $r3 = $this->conn->query("SELECT COUNT(*) AS cnt FROM emergency_broadcasts WHERE status = 'Active'");
        if ($r3 && $row = $r3->fetch_assoc()) {
            $stats["broadcasts"] = (int)$row["cnt"];
        }
        $r4 = $this->conn->query("SELECT COALESCE(SUM(units), 0) AS total_units FROM blood_inventory");
        if ($r4 && $row = $r4->fetch_assoc()) {
            $stats["total_units"] = (int)$row["total_units"];
        }
        return $stats;
    }
}
