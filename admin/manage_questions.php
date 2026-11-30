
<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit;
}

$quiz_id = $_GET['id'] ?? null;

if (!$quiz_id) {
    die("Quiz ID is missing.");
}

$stmt = $conn->prepare("SELECT * FROM quizzes WHERE quiz_id = ?");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$quiz) {
    die("Quiz not found.");
}

$stmt = $conn->prepare(
    "SELECT * FROM questions WHERE quiz_id = ? ORDER BY question_id"
);
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Questions</title>
    <link rel="stylesheet" href="/cyberSafe/css/style.css?v=11">
</head>

<body class="manage-questions-page">

    <div class="manage-questions-container">

        <div class="manage-questions-header">
            <h2>Manage Questions</h2>
            <h3><?php echo htmlspecialchars($quiz['title']); ?></h3>
        </div>

        <div class="manage-questions-actions">
            <a class="manage-question-add"
               href="add_question.php?id=<?php echo $quiz_id; ?>">
                + Add New Question
            </a>
        </div>

        <div class="manage-questions-table-wrapper">
            <table class="manage-questions-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Question</th>
                        <th>Correct Answer</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($questions as $question): ?>
                        <tr>
                            <td><?php echo $question['question_id']; ?></td>
                            <td><?php echo htmlspecialchars($question['question_text']); ?></td>
                            <td><?php echo htmlspecialchars($question['correct_answer']); ?></td>
                            <td class="manage-question-links">
                                <a class="manage-question-edit"
                                   href="edit_question.php?id=<?php echo $question['question_id']; ?>">
                                    Edit
                                </a>

                                <a class="manage-question-delete"
                                   href="delete_question.php?id=<?php echo $question['question_id']; ?>"
                                   onclick="return confirm('Delete this question?');">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($questions)): ?>
                        <tr>
                            <td colspan="4" class="manage-questions-empty">
                                No questions added yet.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <a href="quizzes.php" class="manage-questions-back">
            ← Back to Quizzes
        </a>

    </div>

</body>
</html>
