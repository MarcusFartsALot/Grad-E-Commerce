<?php
include '_base.php';

if (!isset($_GET['token'])) {
    die("Invalid link");
}

$token = $_GET['token'];

$stm = $conn->prepare("SELECT * FROM users WHERE verification_token = ?");
$stm->execute([$token]);
$user = $stm->fetch();

if (!$user) die("Invalid or expired token");

$conn->prepare("
    UPDATE users SET verified = 1, verification_token = NULL 
    WHERE user_id = ?
")->execute([$user['user_id']]);

echo "<h1>Your email is now verified.</h1> \n\n You may log in.";
?>
