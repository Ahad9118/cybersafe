
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: login.php");
    exit;
}

require_once "includes/db.php";

$quiz_id = $_GET['quiz_id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM quizzes WHERE quiz_id = ?");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$quiz) {
    die("Quiz not found!");
}

$stmt = $conn->prepare("SELECT * FROM questions WHERE quiz_id = ?");
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take Quiz - CyberSafe</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="take-quiz-page">

    <div class="take-quiz-container">

        <header class="take-quiz-header">
            <div>
                <h1>Cybersecurity Quiz</h1>
                <p>Read each question carefully and select the correct answer.</p>
            </div>

            <a href="quizzes.php" class="take-quiz-back">
                ← Back to Quizzes
            </a>
        </header>

        <section class="quiz-intro">
            <span class="quiz-intro-icon">📝</span>
            <div>
                <h2><?php echo htmlspecialchars($quiz['title']); ?></h2>
                <p>Total Questions: <?php echo count($questions); ?></p>
            </div>
        </section>

        <form action="submit_quiz.php" method="POST">

            <input type="hidden" name="quiz_id"
                   value="<?php echo $quiz_id; ?>">

            <div class="quiz-questions">

                <?php foreach ($questions as $index => $question): ?>

                    <div class="quiz-question-card">

                        <h3>
                            <span class="question-number">
                                <?php echo $index + 1; ?>
                            </span>

                            <?php echo htmlspecialchars($question['question_text']); ?>
                        </h3>

                        <div class="quiz-options">

                            <?php foreach (['a', 'b', 'c', 'd'] as $option): ?>

                                <label class="quiz-option">

                                    <input
                                        type="radio"
                                        name="answers[<?php echo $question['question_id']; ?>]"
                                        value="<?php echo strtoupper($option); ?>"
                                        required
                                    >

                                    <span>
                                        <?php echo htmlspecialchars($question['option_' . $option]); ?>
                                    </span>

                                </label>

                            <?php endforeach; ?>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <?php if (count($questions) > 0): ?>

                <div class="quiz-submit-area">
                    <button type="submit" class="quiz-submit-btn">
                        Submit Quiz
                    </button>
                </div>

            <?php else: ?>

                <p>No questions available for this quiz.</p>

            <?php endif; ?>

        </form>

        <footer class="take-quiz-footer">
            CyberSafe Portal &copy; 2026
        </footer>

    </div>

</body>
</html>
