<?php
// BloodBank Feature Controller: Inventory CRUD, Requisitions AJAX, Broadcasts CRUD, Profile Update
require_once __DIR__ . "/../../Model/db.php";
session_start();

// Session Guard: Only logged-in Blood Banks can access
if (empty($_SESSION["loged_in"]) || ($_SESSION["role"] ?? "") !== "BloodBank") {
    if (isset($_POST["ajax"])) {
        header("Content-Type: application/json");
        echo json_encode(["ok" => false, "message" => "Unauthorized"]);
        exit();
    }
    header("Location: Login.php");
    exit();
}

$db = new Database();
$bankId = (int)$_SESSION["user_id"];
$bankName = $_SESSION["name"];
$bankUsername = $_SESSION["username"];

// AJAX + JSON: Fulfill or Reject Patient Requisition
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && isset($_POST["ajax"])) {
    header("Content-Type: application/json");
    $action = $_POST["ajax"];
    $reqId = (int)($_POST["request_id"] ?? 0);

    if ($action === "fulfill_request") {
        echo json_encode($db->fulfillRequest($reqId, $bankId));
        exit();
    }
    if ($action === "reject_request") {
        $ok = $db->updateRequestStatus($reqId, "Rejected", $bankId);
        echo json_encode(["ok" => $ok, "message" => $ok ? "Request #$reqId rejected." : "Could not reject request."]);
        exit();
    }
    echo json_encode(["ok" => false, "message" => "Unknown action."]);
    exit();
}

$ActionMsg = "";
$ActionType = "success";
$validGroups = ["A+", "A-", "B+", "B-", "O+", "O-", "AB+", "AB-"];

// 1. INVENTORY ADD / UPSERT
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && isset($_POST["save_stock"])) {
    $bloodGroup = trim($_POST["blood_group"] ?? "");
    $units = (int)($_POST["units"] ?? -1);

    if (!in_array($bloodGroup, $validGroups, true) || $units < 0) {
        $ActionMsg = "Choose a valid Blood Group and Units (0 or more).";
        $ActionType = "error";
    } elseif ($db->saveInventory($bankId, $bloodGroup, $units)) {
        $ActionMsg = "Inventory saved: $bloodGroup is now $units unit(s).";
    } else {
        $ActionMsg = "Failed to save inventory.";
        $ActionType = "error";
    }
}

// 2. INVENTORY UPDATE
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && isset($_POST["update_stock"])) {
    $invId = (int)($_POST["inv_id"] ?? 0);
    $units = (int)($_POST["units"] ?? -1);
    if ($invId > 0 && $units >= 0 && $db->updateInventoryById($invId, $units, $bankId)) {
        $ActionMsg = "Stock quantity updated successfully.";
    } else {
        $ActionMsg = "Invalid stock update.";
        $ActionType = "error";
    }
}

// 3. INVENTORY DELETE
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && isset($_POST["delete_stock"])) {
    $invId = (int)($_POST["inv_id"] ?? 0);
    if ($invId > 0 && $db->deleteInventory($invId, $bankId)) {
        $ActionMsg = "Blood group stock entry deleted.";
    } else {
        $ActionMsg = "Could not delete stock entry.";
        $ActionType = "error";
    }
}

// 4. BROADCAST ADD
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && isset($_POST["add_broadcast"])) {
    $bloodGroup = trim($_POST["blood_group"] ?? "");
    $title = trim($_POST["title"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if (!in_array($bloodGroup, $validGroups, true) || strlen($title) < 3 || strlen($message) < 5) {
        $ActionMsg = "Enter a valid Blood Group, Title (3+ chars), and Message (5+ chars).";
        $ActionType = "error";
    } elseif ($db->createBroadcast($bankId, $bloodGroup, $title, $message)) {
        $ActionMsg = "Emergency broadcast published! Patients and Admin can see it now.";
    } else {
        $ActionMsg = "Failed to publish broadcast.";
        $ActionType = "error";
    }
}

// 5. BROADCAST UPDATE
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && isset($_POST["update_broadcast"])) {
    $bid = (int)($_POST["broadcast_id"] ?? 0);
    $title = trim($_POST["title"] ?? "");
    $message = trim($_POST["message"] ?? "");
    $status = ($_POST["status"] ?? "Active") === "Resolved" ? "Resolved" : "Active";

    if ($bid > 0 && strlen($title) >= 3 && strlen($message) >= 5 && $db->updateBroadcast($bid, $bankId, $title, $message, $status)) {
        $ActionMsg = "Broadcast #$bid updated.";
    } else {
        $ActionMsg = "Invalid broadcast update.";
        $ActionType = "error";
    }
}

// 6. BROADCAST DELETE
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && isset($_POST["delete_broadcast"])) {
    $bid = (int)($_POST["broadcast_id"] ?? 0);
    if ($bid > 0 && $db->deleteBroadcast($bid, $bankId)) {
        $ActionMsg = "Broadcast #$bid deleted.";
    } else {
        $ActionMsg = "Could not delete broadcast.";
        $ActionType = "error";
    }
}

// 7. PROFILE UPDATE
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && isset($_POST["update_profile"])) {
    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $location = trim($_POST["location"] ?? "");

    if (!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $name)) {
        $ActionMsg = "Enter a valid Blood Bank name (3-50 letters).";
        $ActionType = "error";
    } elseif (!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $phone)) {
        $ActionMsg = "Enter a valid Bangladeshi phone number.";
        $ActionType = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $ActionMsg = "Enter a valid Email address.";
        $ActionType = "error";
    } elseif ($db->updateUserProfile($bankId, $name, $phone, $email, $location ?: "Dhaka", null)) {
        $_SESSION["name"] = $name;
        $bankName = $name;
        $ActionMsg = "Blood Bank profile updated successfully!";
    } else {
        $ActionMsg = "Profile update failed (email may already be in use).";
        $ActionType = "error";
    }
}

$profile = $db->getUserById($bankId);
$inventory = $db->getInventoryByBank($bankId);
$incomingRequests = $db->getRequestsByBank($bankId);
$myBroadcasts = $db->getBroadcasts($bankId, false);
