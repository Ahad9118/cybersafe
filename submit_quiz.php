
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: login.php");
    exit;
}

require_once "includes/db.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: quizzes.php");
    exit;
}

$quiz_id = (int) $_POST['quiz_id'];
$answers = $_POST['answers'] ?? [];

$stmt = $conn->prepare(
    "SELECT question_id, correct_answer FROM questions WHERE quiz_id = ?"
);
$stmt->execute([$quiz_id]);

$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = count($questions);
$score = 0;

foreach ($questions as $question) {

    $question_id = $question['question_id'];

    if (
        isset($answers[$question_id]) &&
        strtoupper($answers[$question_id]) === strtoupper($question['correct_answer'])
    ) {
        $score++;
    }
}

// Save quiz result
$stmt = $conn->prepare(
    "INSERT INTO quiz_attempts (user_id, quiz_id, score)
     VALUES (?, ?, ?)"
);

$stmt->execute([
    $_SESSION['user_id'],
    $quiz_id,
    $score
]);

$percentage = $total > 0
    ? round(($score / $total) * 100)
    : 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Result - CyberSafe</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="result-page">

    <div class="result-container">

        <div class="result-card">

            <div class="result-icon">🏆</div>

            <h1>Quiz Completed!</h1>

            <p class="result-subtitle">
                Congratulations! You have successfully completed the quiz.
            </p>

            <div class="result-score-circle">
                <span><?php echo $percentage; ?>%</span>
                <small>Your Score</small>
            </div>

            <div class="result-details">

                <div class="result-detail-box">
                    <span>Correct Answers</span>
                    <strong><?php echo $score; ?></strong>
                </div>

                <div class="result-detail-box">
                    <span>Total Questions</span>
                    <strong><?php echo $total; ?></strong>
                </div>

            </div>

            <p class="result-message">
                <?php
                if ($percentage >= 80) {
                    echo "Excellent work! Keep learning.";
                } elseif ($percentage >= 50) {
                    echo "Good effort! Keep improving your knowledge.";
                } else {
                    echo "Keep practicing. You can do better next time!";
                }
                ?>
            </p>

            <a href="quizzes.php" class="result-back-btn">
                Back to Quizzes
            </a>

            <a href="dashboard.php" class="result-dashboard-btn">
                Go to Dashboard
            </a>

        </div>

        <footer class="result-footer">
            CyberSafe Portal &copy; 2026
        </footer>

    </div>

</body>
</html>
