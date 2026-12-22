<?php
// Admin Feature Controller: Stats, Verify Requests AJAX, Manage Users AJAX, Blood Banks CRUD, Broadcasts AJAX
require_once __DIR__ . "/../../Model/db.php";
session_start();

// Session Guard: Only logged-in Admins can access
if (empty($_SESSION["loged_in"]) || ($_SESSION["role"] ?? "") !== "Admin") {
    if (isset($_GET["ajax"]) || isset($_POST["ajax"])) {
        header("Content-Type: application/json");
        echo json_encode(["ok" => false, "message" => "Unauthorized"]);
        exit();
    }
    header("Location: Login.php");
    exit();
}

$db = new Database();
$adminName = $_SESSION["name"];
$adminUsername = $_SESSION["username"];

// AJAX + JSON (GET): Live search for Requests and Users
if (isset($_GET["ajax"])) {
    header("Content-Type: application/json");

    if ($_GET["ajax"] === "search_requests") {
        $search = trim($_GET["search"] ?? "");
        $status = trim($_GET["status"] ?? "");
        echo json_encode(["ok" => true, "data" => $db->getAllRequests($search, $status)]);
        exit();
    }

    if ($_GET["ajax"] === "search_users") {
        $search = trim($_GET["search"] ?? "");
        $role = trim($_GET["role"] ?? "");
        echo json_encode(["ok" => true, "data" => $db->getUsers($search, $role)]);
        exit();
    }
}

// AJAX + JSON (POST): Verify/Reject/Delete Request, Toggle/Delete User, Toggle/Delete Broadcast
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && isset($_POST["ajax"])) {
    header("Content-Type: application/json");
    $action = $_POST["ajax"];

    if ($action === "verify_request") {
        $id = (int)($_POST["request_id"] ?? 0);
        $ok = $db->updateRequestStatus($id, "Verified");
        echo json_encode(["ok" => $ok, "message" => $ok ? "Request #$id verified! Blood Bank can now fulfill it." : "Failed."]);
        exit();
    }

    if ($action === "reject_request") {
        $id = (int)($_POST["request_id"] ?? 0);
        $ok = $db->updateRequestStatus($id, "Rejected");
        echo json_encode(["ok" => $ok, "message" => $ok ? "Request #$id rejected." : "Failed."]);
        exit();
    }

    if ($action === "delete_request") {
        $id = (int)($_POST["request_id"] ?? 0);
        $ok = $db->deleteRequest($id);
        echo json_encode(["ok" => $ok, "message" => $ok ? "Request #$id deleted." : "Failed."]);
        exit();
    }

    if ($action === "toggle_user") {
        $id = (int)($_POST["user_id"] ?? 0);
        $newStatus = $db->toggleUserStatus($id);
        echo json_encode([
            "ok" => $newStatus !== null,
            "message" => $newStatus !== null ? "User #$id status changed to $newStatus." : "Cannot modify Admin account."
        ]);
        exit();
    }

    if ($action === "delete_user") {
        $id = (int)($_POST["user_id"] ?? 0);
        $ok = $db->deleteUser($id);
        echo json_encode(["ok" => $ok, "message" => $ok ? "User #$id deleted." : "Cannot delete this user."]);
        exit();
    }

    if ($action === "toggle_broadcast") {
        $id = (int)($_POST["broadcast_id"] ?? 0);
        $newStatus = $db->toggleBroadcastStatus($id);
        echo json_encode([
            "ok" => $newStatus !== null,
            "message" => $newStatus !== null ? "Broadcast #$id marked as $newStatus." : "Failed."
        ]);
        exit();
    }

    if ($action === "delete_broadcast") {
        $id = (int)($_POST["broadcast_id"] ?? 0);
        $ok = $db->deleteBroadcast($id);
        echo json_encode(["ok" => $ok, "message" => $ok ? "Broadcast #$id deleted." : "Failed."]);
        exit();
    }

    echo json_encode(["ok" => false, "message" => "Unknown action."]);
    exit();
}

$ActionMsg = "";
$ActionType = "success";
$validGroups = ["A+", "A-", "B+", "B-", "O+", "O-", "AB+", "AB-"];

// Manage Blood Banks: Admin Add / Update stock
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && isset($_POST["admin_save_stock"])) {
    $bankId = (int)($_POST["blood_bank_id"] ?? 0);
    $bloodGroup = trim($_POST["blood_group"] ?? "");
    $units = (int)($_POST["units"] ?? -1);

    if ($bankId <= 0 || !in_array($bloodGroup, $validGroups, true) || $units < 0) {
        $ActionMsg = "Select a Blood Bank, Blood Group, and valid Units (0+).";
        $ActionType = "error";
    } elseif ($db->saveInventory($bankId, $bloodGroup, $units)) {
        $ActionMsg = "Blood Bank stock saved ($bloodGroup: $units units).";
    } else {
        $ActionMsg = "Could not save stock.";
        $ActionType = "error";
    }
}

// Manage Blood Banks: Admin Delete stock record
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && isset($_POST["admin_delete_stock"])) {
    $invId = (int)($_POST["inv_id"] ?? 0);
    if ($invId > 0 && $db->deleteInventory($invId)) {
        $ActionMsg = "Inventory record deleted.";
    } else {
        $ActionMsg = "Could not delete inventory record.";
        $ActionType = "error";
    }
}

$stats = $db->getAdminStats();
$allRequests = $db->getAllRequests();
$allUsers = $db->getUsers();
$bloodBanks = $db->getBloodBanks();
$allInventory = $db->searchInventory("", "", false);
$allBroadcasts = $db->getBroadcasts(null, false);
