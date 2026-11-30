<?php
session_start();
require_once "../includes/db.php";

// Check admin login
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}

// Check user ID
if (!isset($_GET['id'])) {
    header("Location: users.php");
    exit();
}

$user_id = $_GET['id'];

// Deactivate only student accounts
$sql = "UPDATE users
        SET account_status = 'Inactive'
        WHERE user_id = :user_id AND role_id = 2";

$stmt = $conn->prepare($sql);
$stmt->execute(['user_id' => $user_id]);

header("Location: users.php");
exit();
?>