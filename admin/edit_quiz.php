
<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}

// Validate Quiz ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: quizzes.php");
    exit();
}

// Fetch quiz
$stmt = $conn->prepare("SELECT * FROM quizzes WHERE quiz_id = ?");
$stmt->execute([$id]);
$quiz = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$quiz) {
    header("Location: quizzes.php");
    exit();
}

// Fetch learning modules
$stmt = $conn->query(
    "SELECT module_id, title FROM learning_modules ORDER BY module_id"
);
$modules = $stmt->fetchAll(PDO::FETCH_ASSOC);

$message = "";
$title = $quiz['title'];
$module_id = $quiz['module_id'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST['title'] ?? '');
    $module_id = $_POST['module_id'] ?? '';

    if ($title === "" || $module_id === "") {
        $message = "Please fill all fields.";

    } elseif (
        !filter_var($module_id, FILTER_VALIDATE_INT) ||
        !in_array((int)$module_id, array_column($modules, 'module_id'))
    ) {
        $message = "Please select a valid learning module.";

    } else {

        $update = $conn->prepare(
            "UPDATE quizzes
             SET title = ?, module_id = ?
             WHERE quiz_id = ?"
        );

        $update->execute([
            $title,
            (int)$module_id,
            $id
        ]);

        header("Location: quizzes.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Quiz - CyberSafe</title>

    <link rel="stylesheet" href="../css/style.css?v=5">
</head>

<body>

<div class="add-quiz-page">

    <div class="add-quiz-container">

        <div class="add-quiz-header">
            <h2>Edit Quiz</h2>
            <p>Update quiz title or assigned learning module.</p>
        </div>

        <div class="add-quiz-content">

            <?php if ($message !== ""): ?>
                <div class="quiz-message">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="add-quiz-form">

                <div class="quiz-form-group">
                    <label>Quiz Title</label>

                    <input
                        type="text"
                        name="title"
                        value="<?php echo htmlspecialchars($title); ?>"
                        maxlength="150"
                        required
                    >
                </div>

                <div class="quiz-form-group">
                    <label>Learning Module</label>

                    <select name="module_id" required>

                        <option value="">Select Module</option>

                        <?php foreach ($modules as $module): ?>

                            <option
                                value="<?php echo (int)$module['module_id']; ?>"
                                <?php echo ($module_id == $module['module_id']) ? 'selected' : ''; ?>
                            >
                                <?php echo htmlspecialchars($module['title']); ?>
                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <button type="submit" class="add-quiz-submit">
                    Update Quiz
                </button>

            </form>

        </div>

        <div class="add-quiz-footer">
            <a href="quizzes.php">Back to Manage Quizzes</a>
        </div>

    </div>

</div>

</body>
</html>
