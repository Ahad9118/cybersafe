
<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}

$message = "";
$message_type = "";
$title = "";
$description = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($title)) {
        $message = "Module title is required.";
        $message_type = "error";
    } else {
        try {
            $sql = "INSERT INTO learning_modules (title, description)
                    VALUES (:title, :description)";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':title' => $title,
                ':description' => $description
            ]);

            $_SESSION['module_success'] = "Learning module added successfully!";

            header("Location: modules.php");
            exit();

        } catch (PDOException $e) {
            $message = "Unable to add module. Please try again.";
            $message_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Learning Module</title>
    <link rel="stylesheet" href="../css/style.css?v=8">
</head>

<body class="add-module-page">

    <div class="add-module-container">

        <div class="add-module-header">
            <h2>Add Learning Module</h2>
            <p>Create a new learning module for students.</p>
        </div>

        <div class="add-module-content">

            <?php if (!empty($message)) { ?>
                <div class="module-message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php } ?>

            <form method="POST" class="add-module-form">

                <div class="module-form-group">
                    <label>Module Title</label>
                    <input
                        type="text"
                        name="title"
                        placeholder="Enter module title"
                        value="<?php echo htmlspecialchars($title); ?>"
                        required>
                </div>

                <div class="module-form-group">
                    <label>Description</label>
                    <textarea
                        name="description"
                        rows="5"
                        placeholder="Enter module description"><?php echo htmlspecialchars($description); ?></textarea>
                </div>

                <button type="submit" class="add-module-submit">
                    Add Module
                </button>

            </form>

        </div>

        <div class="add-module-footer">
            <a href="modules.php">Back to Learning Modules</a>
        </div>

    </div>

</body>
</html>
