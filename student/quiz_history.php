
<?php
session_start();
require_once "../includes/db.php";

// Check student login
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../login.php");
    exit;
}

// Fetch student's quiz history
$sql = "SELECT
            quiz_attempts.attempt_id,
            quizzes.title AS quiz_title,
            quiz_attempts.score,
            quizzes.total_questions,
            quiz_attempts.attempted_at
        FROM quiz_attempts
        INNER JOIN quizzes
        ON quiz_attempts.quiz_id = quizzes.quiz_id
        WHERE quiz_attempts.user_id = ?
        ORDER BY quiz_attempts.attempted_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);

$attempts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz History - CyberSafe</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="history-page">

    <div class="history-container">

        <header class="history-header">
            <div>
                <h1>My Quiz Attempt History</h1>
                <p>Track your previous quiz attempts and performance.</p>
            </div>

            <a href="../dashboard.php" class="history-back-btn">
                ← Back to Dashboard
            </a>
        </header>

        <section class="history-content">

            <h2>Previous Attempts</h2>

            <?php if (count($attempts) > 0): ?>

                <div class="history-table-wrapper">

                    <table class="history-table">

                        <thead>
                            <tr>
                                <th>Quiz Name</th>
                                <th>Obtained Marks</th>
                                <th>Total Questions</th>
                                <th>Percentage</th>
                                <th>Attempt Date</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($attempts as $attempt): ?>

                                <tr>
                                    <td>
                                        <?php echo htmlspecialchars($attempt['quiz_title']); ?>
                                    </td>

                                    <td>
                                        <?php echo $attempt['score']; ?>
                                    </td>

                                    <td>
                                        <?php echo $attempt['total_questions']; ?>
                                    </td>

                                    <td>
                                        <?php
                                        $total = (int) $attempt['total_questions'];
                                        $score = (int) $attempt['score'];

                                        echo $total > 0
                                            ? round(($score / $total) * 100) . "%"
                                            : "0%";
                                        ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($attempt['attempted_at']); ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="history-empty">
                    <span>📋</span>
                    <h3>No Quiz Attempts Yet</h3>
                    <p>You have not attempted any quizzes yet.</p>
                    <a href="../quizzes.php">Explore Quizzes</a>
                </div>

            <?php endif; ?>

        </section>

        <footer class="history-footer">
            CyberSafe Portal &copy; 2026
        </footer>

    </div>

</body>
</html>
