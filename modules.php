
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: login.php");
    exit;
}

require_once "includes/db.php";

$sql = "SELECT * FROM learning_modules ORDER BY module_id";
$stmt = $conn->query($sql);
$modules = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Modules - CyberSafe</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="modules-page">

    <div class="modules-container">

        <header class="modules-header">
            <div>
                <h1>Cybersecurity Learning Modules</h1>
                <p>Explore lessons and improve your cybersecurity knowledge.</p>
            </div>

            <a href="dashboard.php" class="modules-back-btn">
                ← Back to Dashboard
            </a>
        </header>

        <section class="modules-content">

            <h2>Available Learning Modules</h2>

            <div class="modules-grid">

                <?php foreach ($modules as $module): ?>

                    <div class="module-card">

                        <div class="module-icon">📚</div>

                        <h3>
                            <?php echo htmlspecialchars($module['title']); ?>
                        </h3>

                        <a href="lessons.php?module_id=<?php echo $module['module_id']; ?>">
                            View Lessons →
                        </a>

                    </div>

                <?php endforeach; ?>

                <?php if (empty($modules)): ?>
                    <p>No learning modules available yet.</p>
                <?php endif; ?>

            </div>

        </section>

        <footer class="modules-footer">
            CyberSafe Portal &copy; 2026
        </footer>

    </div>

</body>
</html>
