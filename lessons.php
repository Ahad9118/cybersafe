
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: login.php");
    exit;
}

require_once "includes/db.php";

$module_id = filter_input(INPUT_GET, 'module_id', FILTER_VALIDATE_INT);

if (!$module_id) {
    die("Invalid Module ID");
}

$sql = "SELECT * FROM lessons WHERE module_id = :module_id";
$stmt = $conn->prepare($sql);
$stmt->execute(['module_id' => $module_id]);

$lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Lessons - CyberSafe</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="lessons-page">

    <div class="lessons-container">

        <header class="lessons-header">
            <div>
                <h1>Learning Lessons</h1>
                <p>Explore cybersecurity topics and improve your knowledge.</p>
            </div>

            <a href="modules.php" class="lessons-back-btn">
                ← Back to Modules
            </a>
        </header>

        <section class="lessons-content">

            <h2>Available Lessons</h2>

            <?php if (count($lessons) > 0): ?>

                <div class="lessons-list">

                    <?php foreach ($lessons as $lesson): ?>

                        <article class="lesson-card">

                            <div class="lesson-icon">📖</div>

                            <h3>
                                <?php echo htmlspecialchars($lesson['title']); ?>
                            </h3>

                            <p>
                                <?php echo nl2br(htmlspecialchars($lesson['content'])); ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <p class="lessons-empty">
                    No lessons available for this module.
                </p>

            <?php endif; ?>

        </section>

        <footer class="lessons-footer">
            CyberSafe Portal &copy; 2026
        </footer>

    </div>

</body>
</html>
