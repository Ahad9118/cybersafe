
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db.php";

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['id'])) {

    $article_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if ($article_id && $article_id > 0) {

        $stmt = $conn->prepare("
            DELETE FROM knowledge_base
            WHERE article_id = ?
        ");

        $stmt->execute([$article_id]);
    }
}

header("Location: knowledge_articles.php");
exit();
?>
