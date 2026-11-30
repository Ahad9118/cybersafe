
<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}

$module_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$module_id || $module_id <= 0) {
    header("Location: modules.php");
    exit();
}

// Fetch module
$stmt = $conn->prepare(
    "SELECT * FROM learning_modules WHERE module_id = :id"
);
$stmt->execute([':id' => $module_id]);

$module = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$module) {
    header("Location: modules.php");
    exit();
}

$title = $module['title'];
$description = $module['description'] ?? '';
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($title)) {
        $message = "Module title is required.";
    } else {

        $sql = "UPDATE learning_modules
                SET title = :title, description = :description
                WHERE module_id = :id";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':id' => $module_id
        ]);

        header("Location: modules.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Learning Module</title>
    <link rel="stylesheet" href="../css/style.css?v=8">
</head>

<body class="add-module-page">

    <div class="add-module-container">

        <div class="add-module-header">
            <h2>Edit Learning Module</h2>
            <p>Update the learning module details.</p>
        </div>

        <div class="add-module-content">

            <?php if (!empty($message)) { ?>
                <div class="module-message error">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php } ?>

            <form method="POST" class="add-module-form">

                <div class="module-form-group">
                    <label>Module Title</label>
                    <input
                        type="text"
                        name="title"
                        value="<?php echo htmlspecialchars($title); ?>"
                        required>
                </div>

                <div class="module-form-group">
                    <label>Description</label>
                    <textarea name="description" rows="5"><?php
                        echo htmlspecialchars($description);
                    ?></textarea>
                </div>

                <button type="submit" class="add-module-submit">
                    Update Module
                </button>

            </form>

        </div>

        <div class="add-module-footer">
            <a href="modules.php">Back to Learning Modules</a>
        </div>

    </div>

</body>
</html>
