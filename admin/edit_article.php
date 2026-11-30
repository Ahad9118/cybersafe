
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db.php";

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    header("Location: knowledge_articles.php");
    exit();
}

$article_id = (int) $_GET['id'];
$message = "";

$stmt = $conn->prepare("SELECT * FROM knowledge_base WHERE article_id = ?");
$stmt->execute([$article_id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    header("Location: knowledge_articles.php");
    exit();
}

$categories = [
    "Password Safety",
    "MFA",
    "Phishing",
    "Online Safety",
    "Incident Response"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title === "" || $category === "" || $content === "") {
        $message = "Please fill in all fields.";
    } elseif (!in_array($category, $categories, true)) {
        $message = "Invalid category selected.";
    } else {
        $update = $conn->prepare("
            UPDATE knowledge_base
            SET title = ?, category = ?, content = ?
            WHERE article_id = ?
        ");

        $update->execute([$title, $category, $content, $article_id]);

        header("Location: knowledge_articles.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Knowledge Article</title>
    <link rel="stylesheet" href="../css/style.css?v=4">
</head>

<body class="add-article-page">

<div class="add-article-container">

    <div class="add-article-header">
        <h1>Edit Knowledge Article</h1>
        <p>Update your cybersecurity awareness article.</p>
    </div>

    <div class="add-article-content">

        <?php if ($message !== ""): ?>
            <div class="article-message error">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="add-article-form">

            <div class="article-form-group">
                <label>Article Title</label>
                <input
                    type="text"
                    name="title"
                    maxlength="150"
                    value="<?php echo htmlspecialchars($_POST['title'] ?? $article['title']); ?>"
                    required
                >
            </div>

            <div class="article-form-group">
                <label>Category</label>
                <select name="category" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>"
                            <?php echo (($_POST['category'] ?? $article['category']) === $cat) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="article-form-group">
                <label>Article Content</label>
                <textarea name="content" rows="9" required><?php echo htmlspecialchars($_POST['content'] ?? $article['content']); ?></textarea>
            </div>

            <button type="submit" class="add-article-submit">
                Update Article
            </button>

        </form>

    </div>

    <div class="add-article-footer">
        <a href="knowledge_articles.php">Back to Knowledge Articles</a>
        <a href="../admin_dashboard.php">Back to Dashboard</a>
    </div>

</div>

</body>
</html>
