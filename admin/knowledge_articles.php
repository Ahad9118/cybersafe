<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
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
    <title>Manage Knowledge Articles - CyberSafe</title>
    <link rel="stylesheet" href="../css/style.css?v=3">
</head>

<body class="admin-knowledge-page">

    <div class="admin-knowledge-container">

        <div class="admin-knowledge-header">
            <div>
                <h1>Manage Knowledge Articles</h1>
                <p>Create and manage cybersecurity awareness learning resources.</p>
            </div>

            <div class="admin-knowledge-actions">
                <a href="add_article.php" class="knowledge-add-btn">
                    + Add New Article
                </a>

                <a href="../admin_dashboard.php" class="admin-knowledge-back">
                    ← Dashboard
                </a>
            </div>
        </div>

        <div class="admin-knowledge-content">

            <div class="admin-knowledge-heading">
                <h2>All Articles</h2>
                <span>Total Articles: <?php echo count($articles); ?></span>
            </div>

            <?php if (count($articles) > 0): ?>

                <div class="admin-knowledge-table-wrapper">

                    <table class="admin-knowledge-table">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($articles as $article): ?>

                                <tr>
                                    <td>#<?php echo $article['article_id']; ?></td>

                                    <td>
                                        <?php echo htmlspecialchars($article['title']); ?>
                                    </td>

                                    <td>
                                        <span class="knowledge-category-badge">
                                            <?php echo htmlspecialchars($article['category']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($article['created_at']); ?>
                                    </td>
                                    <td>
                                        <a href="edit_article.php?id=<?php echo $article['article_id']; ?>">
                                            Edit
                                        </a>

                                        |

                                        <a href="delete_article.php?id=<?php echo $article['article_id']; ?>"
                                            onclick="return confirm('Are you sure you want to delete this article?');">
                                            Delete
                                        </a>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="admin-knowledge-empty">
                    <div>📚</div>
                    <h3>No Articles Found</h3>
                    <p>Add your first cybersecurity knowledge article.</p>
                </div>

            <?php endif; ?>

        </div>

        <div class="admin-knowledge-footer">
            CyberSafe Portal | Admin Panel
        </div>

    </div>

</body>

</html>