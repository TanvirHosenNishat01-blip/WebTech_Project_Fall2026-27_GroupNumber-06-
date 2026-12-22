<?php
// End session and redirect to login page
session_start();
$_SESSION = [];
session_unset();
session_destroy();

header("Location: Login.php?logged_out=1");
exit();
