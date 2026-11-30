
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../login.php");
    exit;
}

require_once "../includes/db.php";

$stmt = $conn->query("
    SELECT * FROM knowledge_base
    ORDER BY created_at DESC
");

$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Knowledge Base - CyberSafe</title>
    <link rel="stylesheet" href="../css/style.css?v=4">
</head>

<body class="knowledge-page">

    <div class="knowledge-container">

        <div class="knowledge-header">
            <div>
                <h1>Cybersecurity Knowledge Base</h1>
                <p>Learn how to stay safe and protect yourself online.</p>
            </div>

            <a href="../dashboard.php" class="knowledge-back-btn">
                ← Back to Dashboard
            </a>
        </div>

        <div class="knowledge-content">

            <h2>Learning Articles</h2>

            <?php if (count($articles) > 0): ?>

                <div class="knowledge-grid">

                    <?php foreach ($articles as $article): ?>

                        <div class="knowledge-card">

                            <div class="knowledge-icon">📚</div>

                            <span class="knowledge-category">
                                <?php echo htmlspecialchars($article['category']); ?>
                            </span>

                            <h3>
                                <?php echo htmlspecialchars($article['title']); ?>
                            </h3>

                            <div class="knowledge-article-content">
                                <?php echo nl2br(htmlspecialchars($article['content'])); ?>
                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="knowledge-empty">
                    <div>📖</div>
                    <h3>No Articles Available</h3>
                    <p>Cybersecurity learning articles will appear here.</p>
                </div>

            <?php endif; ?>

        </div>

        <div class="knowledge-footer">
            CyberSafe Portal | Cybersecurity Awareness Training
        </div>

    </div>

</body>
</html>
