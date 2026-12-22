<?php
// BloodBank Login Controller: Validates credentials, verifies BloodBank role, sets Session & Cookie
require_once __DIR__ . "/../../Model/db.php";
session_start();

if (!empty($_SESSION["loged_in"]) && ($_SESSION["role"] ?? "") === "BloodBank") {
    header("Location: Dashboard.php");
    exit();
}

function validateUserName(string $UserName): string
{
    if ($UserName == "") return "Username Is Required";
    if (!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName)) {
        return "Username Must be 4-20 characters (letters, numbers, underscore)";
    }
    return "";
}

function validatePassword(string $Password): string
{
    if ($Password == "") return "Password Is Required";
    if (strlen($Password) < 8) return "Password Must be at least 8 characters";
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password)) {
        return "Please follow the password rules";
    }
    return "";
}

$UserName = "";
$Password = "";
$UserNameError = "";
$PasswordError = "";
$Message = "";
$MessageType = "error";
$Remember = false;

if (isset($_GET["registered"]) && $_GET["registered"] == "1") {
    $Message = "Blood Bank registration successful! Please log in.";
    $MessageType = "success";
}

if (isset($_COOKIE["remember_user"])) {
    $UserName = $_COOKIE["remember_user"];
    $Remember = true;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $UserName = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember"]);

    $UserNameError = validateUserName($UserName);
    $PasswordError = validatePassword($Password);

    if ($UserNameError == "" && $PasswordError == "") {
        $db = new Database();
        $user = $db->loginUser($UserName, $Password);

        if ($user) {
            if ($user["status"] !== "Active") {
                $Message = "Your account has been suspended by Admin.";
            } elseif ($user["role"] !== "BloodBank") {
                $Message = "This account is registered as " . $user["role"] . ". Please use the " . $user["role"] . " or Common Login.";
            } else {
                session_regenerate_id(true);
                $_SESSION["loged_in"] = true;
                $_SESSION["user_id"] = (int)$user["id"];
                $_SESSION["name"] = $user["name"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["role"] = "BloodBank";

                if ($Remember) {
                    setcookie("remember_user", $UserName, time() + 3600, "/");
                } else {
                    setcookie("remember_user", "", time() - 3600, "/");
                }

                header("Location: Dashboard.php");
                exit();
            }
        } else {
            $Message = "Invalid Username or Password";
        }
    }
}
