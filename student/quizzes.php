
<?php
session_start();
require_once "../includes/db.php";

// Check student login
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../login.php");
    exit;
}

// Fetch all quizzes with module names
$sql = "SELECT quizzes.quiz_id, quizzes.title,
               quizzes.total_questions,
               learning_modules.title AS module_title
        FROM quizzes
        INNER JOIN learning_modules
        ON quizzes.module_id = learning_modules.module_id
        ORDER BY quizzes.quiz_id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();
$quizzes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Quizzes - CyberSafe</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        h2 {
            color: #222;
        }

        .quiz-card {
            background: white;
            padding: 20px;
            margin: 15px 0;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .quiz-card h3 {
            margin-top: 0;
            color: #1d3557;
        }

        .quiz-card a {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 5px;
        }

        .quiz-card a:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<h2>Available Quizzes</h2>

<?php if (count($quizzes) > 0): ?>

    <?php foreach ($quizzes as $quiz): ?>

        <div class="quiz-card">
            <h3><?php echo htmlspecialchars($quiz['title']); ?></h3>

            <p>
                Module:
                <?php echo htmlspecialchars($quiz['module_title']); ?>
            </p>

            <p>
                Total Questions:
                <?php echo $quiz['total_questions']; ?>
            </p>

            <a href="attempt_quiz.php?id=<?php echo $quiz['quiz_id']; ?>">
                Attempt Quiz
            </a>
        </div>

    <?php endforeach; ?>

<?php else: ?>

    <p>No quizzes available right now.</p>

<?php endif; ?>

</body>
</html>
