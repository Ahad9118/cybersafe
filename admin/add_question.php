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

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $question = trim($_POST['question_text']);
    $a = trim($_POST['option_a']);
    $b = trim($_POST['option_b']);
    $c = trim($_POST['option_c']);
    $d = trim($_POST['option_d']);
    $correct = $_POST['correct_answer'];

    if (
        $question != "" && $a != "" && $b != "" &&
        $c != "" && $d != "" &&
        in_array($correct, ['A', 'B', 'C', 'D'])
    ) {
        $stmt = $conn->prepare(
            "INSERT INTO questions
            (quiz_id, question_text, option_a, option_b,
             option_c, option_d, correct_answer)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $quiz_id,
            $question,
            $a,
            $b,
            $c,
            $d,
            $correct
        ]);

        $stmt = $conn->prepare(
            "UPDATE quizzes SET total_questions =
             (SELECT COUNT(*) FROM questions WHERE quiz_id = ?)
             WHERE quiz_id = ?"
        );
        $stmt->execute([$quiz_id, $quiz_id]);

        header("Location: manage_questions.php?id=" . $quiz_id);
        exit;
    } else {
        $message = "Please fill all fields correctly.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Question</title>
</head>

<body>

    <h2>Add Question</h2>
    <h3><?php echo htmlspecialchars($quiz['title']); ?></h3>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Question:</label><br>
        <textarea name="question_text" required></textarea>
        <br><br>

        <label>Option A:</label><br>
        <input type="text" name="option_a" required>
        <br><br>

        <label>Option B:</label><br>
        <input type="text" name="option_b" required>
        <br><br>

        <label>Option C:</label><br>
        <input type="text" name="option_c" required>
        <br><br>

        <label>Option D:</label><br>
        <input type="text" name="option_d" required>
        <br><br>

        <label>Correct Answer:</label><br>
        <select name="correct_answer" required>
            <option value="">Select Correct Answer</option>
            <option value="A">Option A</option>
            <option value="B">Option B</option>
            <option value="C">Option C</option>
            <option value="D">Option D</option>
        </select>

        <br><br>
        <button type="submit">Add Question</button>

    </form>

    <br>
    <a href="manage_questions.php?id=<?php echo $quiz_id; ?>">
        Back to Questions
    </a>

</body>

</html>