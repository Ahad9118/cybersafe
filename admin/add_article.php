<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit;
}

require_once "../includes/db.php";

$message = "";
$message_type = "";

if (isset($_SESSION['article_success'])) {
    $message = $_SESSION['article_success'];
    $message_type = "success";
    unset($_SESSION['article_success']);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $content = trim($_POST['content'] ?? '');

    $allowed_categories = [
        "Password Safety",
        "MFA",
        "Phishing",
        "Online Safety",
        "Incident Response"
    ];

    if ($title === "" || $category === "" || $content === "") {
        $message = "Please fill in all fields.";
        $message_type = "error";
    } elseif (!in_array($category, $allowed_categories, true)) {
        $message = "Invalid category selected.";
        $message_type = "error";
    } else {
        $stmt = $conn->prepare("
            INSERT INTO knowledge_base (title, category, content)
            VALUES (?, ?, ?)
        ");

        $stmt->execute([$title, $category, $content]);

        $_SESSION['article_success'] = "Article added successfully!";

        header("Location: add_article.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Knowledge Article</title>
    <link rel="stylesheet" href="../css/style.css?v=3">
</head>

<body class="add-article-page">

    <div class="add-article-container">

        <div class="add-article-header">
            <h1>Add Knowledge Article</h1>
            <p>Create a new cybersecurity awareness article.</p>
        </div>

        <div class="add-article-content">

            <?php if ($message !== ""): ?>
                <div class="article-message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="add-article-form">

                <div class="article-form-group">
                    <label>Article Title</label>
                    <input type="text" name="title" maxlength="150" placeholder="Enter article title"
                        value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" required>
                </div>

                <div class="article-form-group">
                    <label>Category</label>
                    <select name="category" required>
                        <option value="">Select Category</option>
                        <?php
                        $categories = [
                            "Password Safety",
                            "MFA",
                            "Phishing",
                            "Online Safety",
                            "Incident Response"
                        ];

                        foreach ($categories as $cat):
                            ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo (($_POST['category'] ?? '') === $cat) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="article-form-group">
                    <label>Article Content</label>
                    <textarea name="content" rows="9" placeholder="Write your article content here..."
                        required><?php echo htmlspecialchars($_POST['content'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="add-article-submit">
                    Add Article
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