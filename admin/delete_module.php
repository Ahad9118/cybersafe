
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: modules.php");
    exit();
}

$module_id = filter_input(INPUT_POST, 'module_id', FILTER_VALIDATE_INT);

if (!$module_id || $module_id <= 0) {
    $_SESSION['module_delete_error'] = "Invalid module ID.";
    header("Location: modules.php");
    exit();
}

// Check if module exists
$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM learning_modules WHERE module_id = ?"
);
$stmt->execute([$module_id]);

if ($stmt->fetchColumn() == 0) {
    $_SESSION['module_delete_error'] = "Learning module not found.";
    header("Location: modules.php");
    exit();
}

// Check linked lessons
$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM lessons WHERE module_id = ?"
);
$stmt->execute([$module_id]);
$total_lessons = $stmt->fetchColumn();

// Check linked quizzes
$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM quizzes WHERE module_id = ?"
);
$stmt->execute([$module_id]);
$total_quizzes = $stmt->fetchColumn();

if ($total_lessons > 0 || $total_quizzes > 0) {

    $_SESSION['module_delete_error'] =
        "Cannot delete this module because it has linked lessons or quizzes.";

    header("Location: modules.php");
    exit();
}

// Delete module
$stmt = $conn->prepare(
    "DELETE FROM learning_modules WHERE module_id = ?"
);
$stmt->execute([$module_id]);

header("Location: modules.php");
exit();
?>
