
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: login.php");
    exit;
}

require_once "includes/db.php";

$sql = "SELECT * FROM quizzes ORDER BY quiz_id";
$stmt = $conn->query($sql);
$quizzes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cybersecurity Quizzes - CyberSafe</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="quizzes-page">

    <div class="quizzes-container">

        <header class="quizzes-header">
            <div>
                <h1>Cybersecurity Quizzes</h1>
                <p>Test your knowledge and improve your cybersecurity skills.</p>
            </div>

            <a href="dashboard.php" class="quizzes-back-btn">
                ← Back to Dashboard
            </a>
        </header>

        <section class="quizzes-content">

            <h2>Available Quizzes</h2>

            <div class="quizzes-grid">

                <?php foreach ($quizzes as $quiz): ?>

                    <div class="quiz-card">

                        <div class="quiz-icon">📝</div>

                        <h3>
                            <?php echo htmlspecialchars($quiz['title']); ?>
                        </h3>

                        <p>
                            Total Questions:
                            <strong><?php echo $quiz['total_questions']; ?></strong>
                        </p>

                        <a href="take_quiz.php?quiz_id=<?php echo $quiz['quiz_id']; ?>">
                            Start Quiz →
                        </a>

                    </div>

                <?php endforeach; ?>

                <?php if (empty($quizzes)): ?>
                    <p>No quizzes available at the moment.</p>
                <?php endif; ?>

            </div>

        </section>

        <footer class="quizzes-footer">
            CyberSafe Portal &copy; 2026
        </footer>

    </div>

</body>
</html>
