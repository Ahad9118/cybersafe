
<?php
session_start();
require_once "../includes/db.php";

// Check student login
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Quiz ID!");
}

$quiz_id = (int) $_GET['id'];

// Fetch quiz details
$stmt = $conn->prepare("SELECT * FROM quizzes WHERE quiz_id = ?");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$quiz) {
    die("Quiz not found!");
}

// Fetch questions
$stmt = $conn->prepare(
    "SELECT * FROM questions WHERE quiz_id = ? ORDER BY question_id ASC"
);
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($questions) == 0) {
    die("No questions available for this quiz yet.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attempt Quiz - CyberSafe</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        .question {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ddd;
        }

        label {
            display: block;
            margin: 10px 0;
        }

        button {
            background: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="container">

    <h2><?php echo htmlspecialchars($quiz['title']); ?></h2>

    <form action="submit_quiz.php" method="POST">

        <input type="hidden" name="quiz_id"
               value="<?php echo $quiz_id; ?>">

        <?php foreach ($questions as $index => $question): ?>

            <div class="question">

                <h3>
                    Q<?php echo $index + 1; ?>.
                    <?php echo htmlspecialchars($question['question_text']); ?>
                </h3>

                <?php foreach (['A', 'B', 'C', 'D'] as $option): ?>

                    <label>
                        <input type="radio"
                               name="answers[<?php echo $question['question_id']; ?>]"
                               value="<?php echo $option; ?>"
                               required>

                        <?php
                        echo htmlspecialchars($question['option_' . strtolower($option)]);
                        ?>
                    </label>

                <?php endforeach; ?>

            </div>

        <?php endforeach; ?>

        <button type="submit">Submit Quiz</button>

    </form>

</div>

</body>
</html>
