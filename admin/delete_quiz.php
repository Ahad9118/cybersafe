
<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: quizzes.php");
    exit();
}

$id = filter_input(INPUT_POST, 'quiz_id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: quizzes.php");
    exit();
}

// Check whether quiz exists
$stmt = $conn->prepare(
    "SELECT quiz_id FROM quizzes WHERE quiz_id = ?"
);
$stmt->execute([$id]);

if (!$stmt->fetch()) {
    header("Location: quizzes.php");
    exit();
}

// Check existing attempts
$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM quiz_attempts WHERE quiz_id = ?"
);
$stmt->execute([$id]);

$total_attempts = (int) $stmt->fetchColumn();

if ($total_attempts > 0) {
    $_SESSION['quiz_delete_error'] =
        "This quiz cannot be deleted because students have attempted it.";
    header("Location: quizzes.php");
    exit();
}

// Delete quiz and its questions safely
try {
    $conn->beginTransaction();

    $stmt = $conn->prepare(
        "DELETE FROM questions WHERE quiz_id = ?"
    );
    $stmt->execute([$id]);

    $stmt = $conn->prepare(
        "DELETE FROM quizzes WHERE quiz_id = ?"
    );
    $stmt->execute([$id]);

    $conn->commit();

} catch (PDOException $e) {
    $conn->rollBack();
    $_SESSION['quiz_delete_error'] = "Quiz could not be deleted.";
}

header("Location: quizzes.php");
exit();
?>
