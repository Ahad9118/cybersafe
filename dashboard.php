
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['role_id'] == 1) {
    header("Location: admin_dashboard.php");
    exit;
} else {
    header("Location: student_dashboard.php");
    exit;
}
?>
