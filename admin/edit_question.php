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

$stmt = $conn->prepare("SELECT * FROM questions WHERE question_id = ?");
$stmt->execute([$id]);
$question = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$question) {
    die("Question not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $text = trim($_POST['question_text']);
    $a = trim($_POST['option_a']);
    $b = trim($_POST['option_b']);
    $c = trim($_POST['option_c']);
    $d = trim($_POST['option_d']);
    $correct = $_POST['correct_answer'];

    if (
        $text != "" && $a != "" && $b != "" &&
        $c != "" && $d != "" &&
        in_array($correct, ['A', 'B', 'C', 'D'])
    ) {
        $stmt = $conn->prepare(
            "UPDATE questions
             SET question_text = ?, option_a = ?, option_b = ?,
                 option_c = ?, option_d = ?, correct_answer = ?
             WHERE question_id = ?"
        );

        $stmt->execute([$text, $a, $b, $c, $d, $correct, $id]);

        header("Location: manage_questions.php?id=" . $question['quiz_id']);
        exit;
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Question</title>
</head>

<body>

    <h2>Edit Question</h2>

    <form method="POST">

        <label>Question:</label><br>
        <textarea name="question_text" required><?php echo htmlspecialchars($question['question_text']); ?></textarea>
        <br><br>

        <label>Option A:</label><br>
        <input type="text" name="option_a" value="<?php echo htmlspecialchars($question['option_a']); ?>" required>
        <br><br>

        <label>Option B:</label><br>
        <input type="text" name="option_b" value="<?php echo htmlspecialchars($question['option_b']); ?>" required>
        <br><br>

        <label>Option C:</label><br>
        <input type="text" name="option_c" value="<?php echo htmlspecialchars($question['option_c']); ?>" required>
        <br><br>

        <label>Option D:</label><br>
        <input type="text" name="option_d" value="<?php echo htmlspecialchars($question['option_d']); ?>" required>
        <br><br>

        <label>Correct Answer:</label><br>
        <select name="correct_answer" required>
            <?php foreach (['A', 'B', 'C', 'D'] as $option): ?>
                <option value="<?php echo $option; ?>" <?php echo ($question['correct_answer'] == $option) ? 'selected' : ''; ?>>
                    Option <?php echo $option; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br><br>
        <button type="submit">Update Question</button>

    </form>

    <br>
    <a href="manage_questions.php?id=<?php echo $question['quiz_id']; ?>">
        Back to Questions
    </a>

</body>

</html>