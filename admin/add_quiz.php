
<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}

// Fetch learning modules
$stmt = $conn->query(
    "SELECT module_id, title
     FROM learning_modules
     ORDER BY module_id"
);
$modules = $stmt->fetchAll(PDO::FETCH_ASSOC);

$message = "";
$title = "";
$selected_module = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST['title'] ?? '');
    $selected_module = $_POST['module_id'] ?? '';

    if ($title === "" || $selected_module === "") {
        $message = "Please fill all fields.";

    } elseif (!filter_var($selected_module, FILTER_VALIDATE_INT)
        || !in_array((int)$selected_module, array_column($modules, 'module_id'))) {

        $message = "Please select a valid learning module.";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO quizzes (module_id, title, total_questions)
             VALUES (?, ?, 0)"
        );

        $stmt->execute([(int)$selected_module, $title]);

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
    <title>Add New Quiz - CyberSafe</title>

    <link rel="stylesheet" href="../css/style.css?v=5">
</head>

<body>

<div class="add-quiz-page">

    <div class="add-quiz-container">

        <div class="add-quiz-header">
            <h2>Add New Quiz</h2>
            <p>Create a quiz and assign it to a learning module.</p>
        </div>

        <div class="add-quiz-content">

            <?php if ($message !== ""): ?>
                <div class="quiz-message">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <?php if (count($modules) > 0): ?>

                <form method="POST" class="add-quiz-form">

                    <div class="quiz-form-group">
                        <label>Quiz Title</label>

                        <input
                            type="text"
                            name="title"
                            placeholder="Enter quiz title"
                            value="<?php echo htmlspecialchars($title); ?>"
                            maxlength="150"
                            required
                        >
                    </div>

                    <div class="quiz-form-group">
                        <label>Select Learning Module</label>

                        <select name="module_id" required>
                            <option value="">Select Module</option>

                            <?php foreach ($modules as $module): ?>
                                <option
                                    value="<?php echo (int)$module['module_id']; ?>"
                                    <?php echo ($selected_module == $module['module_id']) ? 'selected' : ''; ?>
                                >
                                    <?php echo htmlspecialchars($module['title']); ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <button type="submit" class="add-quiz-submit">
                        Add Quiz
                    </button>

                </form>

            <?php else: ?>

                <p class="quiz-message">
                    No learning modules found. Please create a learning module first.
                </p>

            <?php endif; ?>

        </div>

        <div class="add-quiz-footer">
            <a href="quizzes.php">Back to Manage Quizzes</a>
        </div>

    </div>

</div>

</body>
</html>
