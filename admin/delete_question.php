
<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? null;

if (!$id) {
    die("Question ID is missing.");
}

$stmt = $conn->prepare(
    "SELECT quiz_id FROM questions WHERE question_id = ?"
);
$stmt->execute([$id]);
$question = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$question) {
    die("Question not found.");
}

$quiz_id = $question['quiz_id'];

$stmt = $conn->prepare("DELETE FROM questions WHERE question_id = ?");
$stmt->execute([$id]);

$stmt = $conn->prepare(
    "UPDATE quizzes SET total_questions =
     (SELECT COUNT(*) FROM questions WHERE quiz_id = ?)
     WHERE quiz_id = ?"
);
$stmt->execute([$quiz_id, $quiz_id]);

header("Location: manage_questions.php?id=" . $quiz_id);
exit;
?>
