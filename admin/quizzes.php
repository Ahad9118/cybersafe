<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT quizzes.quiz_id, quizzes.title, quizzes.total_questions,
               learning_modules.title AS module_title
        FROM quizzes
        LEFT JOIN learning_modules
        ON quizzes.module_id = learning_modules.module_id
        ORDER BY quizzes.quiz_id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();
$quizzes = $stmt->fetchAll(PDO::FETCH_ASSOC);
$delete_error = $_SESSION['quiz_delete_error'] ?? '';
unset($_SESSION['quiz_delete_error']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Quizzes - CyberSafe</title>

    <link rel="stylesheet" href="../css/style.css?v=5">
</head>

<body>

    <div class="manage-quizzes-page">

        <div class="manage-quizzes-container">

            <div class="manage-quizzes-header">
                <div>
                    <h2>Manage Quizzes</h2>
                    <p>Create, update and manage student quizzes.</p>
                </div>

                <div class="manage-quizzes-actions">
                    <a href="add_quiz.php" class="quiz-add-btn">
                        + Add New Quiz
                    </a>

                    <a href="../admin_dashboard.php" class="quiz-back-btn">
                        Back to Dashboard
                    </a>
                </div>
            </div>

            <div class="manage-quizzes-content">
                <?php if (!empty($delete_error)): ?>
                    <div class="quiz-message error">
                        <?php echo htmlspecialchars($delete_error); ?>
                    </div>
                <?php endif; ?>

                <div class="manage-quizzes-heading">
                    <h3>All Quizzes</h3>
                    <span>Total Quizzes: <?php echo count($quizzes); ?></span>
                </div>

                <div class="manage-quizzes-table-wrapper">

                    <table class="manage-quizzes-table">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Quiz Title</th>
                                <th>Learning Module</th>
                                <th>Total Questions</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (count($quizzes) > 0): ?>

                                <?php foreach ($quizzes as $quiz): ?>

                                    <tr>
                                        <td>#<?php echo (int) $quiz['quiz_id']; ?></td>

                                        <td>
                                            <strong>
                                                <?php echo htmlspecialchars($quiz['title']); ?>
                                            </strong>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($quiz['module_title'] ?? 'N/A'); ?>
                                        </td>

                                        <td>
                                            <?php echo (int) $quiz['total_questions']; ?>
                                        </td>

                                        <td>
                                            <div class="quiz-action-links">

                                                <a href="edit_quiz.php?id=<?php echo (int) $quiz['quiz_id']; ?>"
                                                    class="quiz-edit-btn">
                                                    Edit
                                                </a>

                                                <form method="POST" action="delete_quiz.php"
                                                    onsubmit="return confirm('Are you sure you want to delete this quiz?');">

                                                    <input type="hidden" name="quiz_id"
                                                        value="<?php echo (int) $quiz['quiz_id']; ?>">

                                                    <button type="submit" class="quiz-delete-btn">
                                                        Delete
                                                    </button>

                                                </form>

                                                <a href="manage_questions.php?id=<?php echo (int) $quiz['quiz_id']; ?>"
                                                    class="quiz-questions-btn">
                                                    Manage Questions
                                                </a>

                                            </div>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="5" class="manage-quizzes-empty">
                                        No quizzes found. Add your first quiz.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

            <div class="manage-quizzes-footer">
                CyberSafe Portal - Quiz Management
            </div>

        </div>

    </div>

</body>

</html>