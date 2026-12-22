<?php
// Patient Feature Controller: Stock Search AJAX, Blood Request CRUD, Profile Update
require_once __DIR__ . "/../../Model/db.php";
session_start();

// Session Guard: Only logged-in Patients can access
if (empty($_SESSION["loged_in"]) || ($_SESSION["role"] ?? "") !== "Patient") {
    if (isset($_GET["ajax"]) || isset($_POST["ajax"])) {
        header("Content-Type: application/json");
        echo json_encode(["ok" => false, "message" => "Unauthorized"]);
        exit();
    }
    header("Location: Login.php");
    exit();
}

$db = new Database();
$patientId = (int)$_SESSION["user_id"];
$patientName = $_SESSION["name"];
$patientUsername = $_SESSION["username"];

// AJAX + JSON: Live search available blood stock across Blood Banks
if (isset($_GET["ajax"]) && $_GET["ajax"] === "search_stock") {
    header("Content-Type: application/json");
    $group = trim($_GET["blood_group"] ?? "");
    $keyword = trim($_GET["keyword"] ?? "");
    echo json_encode(["ok" => true, "data" => $db->searchInventory($group, $keyword, true)]);
    exit();
}

// AJAX + JSON: Delete own Pending blood request
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && ($_POST["ajax"] ?? "") === "delete_request") {
    header("Content-Type: application/json");
    $reqId = (int)($_POST["request_id"] ?? 0);
    $ok = $db->deletePatientRequest($reqId, $patientId);
    echo json_encode([
        "ok" => $ok,
        "message" => $ok ? "Request #$reqId deleted." : "Only Pending requests can be deleted."
    ]);
    exit();
}

$ActionMsg = "";
$ActionType = "success";
$validGroups = ["A+", "A-", "B+", "B-", "O+", "O-", "AB+", "AB-"];

// 1. ADD: Create new blood request
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && isset($_POST["post_request"])) {
    $bankId = (int)($_POST["blood_bank_id"] ?? 0);
    $bloodGroup = trim($_POST["blood_group"] ?? "");
    $units = (int)($_POST["units"] ?? 0);
    $urgency = ($_POST["urgency"] ?? "Normal") === "Critical" ? "Critical" : "Normal";
    $notes = trim($_POST["notes"] ?? "");

    if ($bankId <= 0 || !in_array($bloodGroup, $validGroups, true) || $units < 1 || $units > 10) {
        $ActionMsg = "Please select a Blood Bank, Blood Group, and Units (1-10).";
        $ActionType = "error";
    } elseif ($db->createRequest($patientId, $bankId, $bloodGroup, $units, $urgency, $notes)) {
        $ActionMsg = "Blood request submitted! Status is Pending until Admin verifies it.";
    } else {
        $ActionMsg = "Failed to submit blood request.";
        $ActionType = "error";
    }
}

// 2. UPDATE: Update own Pending request
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && isset($_POST["update_request"])) {
    $reqId = (int)($_POST["request_id"] ?? 0);
    $units = (int)($_POST["units"] ?? 0);
    $urgency = ($_POST["urgency"] ?? "Normal") === "Critical" ? "Critical" : "Normal";
    $notes = trim($_POST["notes"] ?? "");

    if ($reqId <= 0 || $units < 1 || $units > 10) {
        $ActionMsg = "Units must be between 1 and 10.";
        $ActionType = "error";
    } elseif ($db->updatePatientRequest($reqId, $patientId, $units, $urgency, $notes)) {
        $ActionMsg = "Request #$reqId updated successfully.";
    } else {
        $ActionMsg = "Could not update request.";
        $ActionType = "error";
    }
}

// 3. UPDATE: Update Patient profile
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && isset($_POST["update_profile"])) {
    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $bloodGroup = trim($_POST["blood_group"] ?? "");

    if (!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $name)) {
        $ActionMsg = "Enter a valid Name (3-50 letters).";
        $ActionType = "error";
    } elseif (!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $phone)) {
        $ActionMsg = "Enter a valid Bangladeshi phone number.";
        $ActionType = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $ActionMsg = "Enter a valid Email address.";
        $ActionType = "error";
    } else {
        $bgToSave = in_array($bloodGroup, $validGroups, true) ? $bloodGroup : null;
        if ($db->updateUserProfile($patientId, $name, $phone, $email, $location ?: "Dhaka", $bgToSave)) {
            $_SESSION["name"] = $name;
            $patientName = $name;
            $ActionMsg = "Profile updated successfully!";
        } else {
            $ActionMsg = "Profile update failed (email may already be in use).";
            $ActionType = "error";
        }
    }
}

$profile = $db->getUserById($patientId);
$bloodBanks = $db->getBloodBanks();
$stockList = $db->searchInventory("", "", true);
$myRequests = $db->getRequestsByPatient($patientId);
$activeBroadcasts = $db->getBroadcasts(null, true);
