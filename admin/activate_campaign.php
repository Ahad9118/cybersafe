
<?php
session_start();
require_once "../includes/db.php";

// Only admin can activate campaigns
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['id'])) {

    $campaign_id = (int) $_GET['id'];

    if ($campaign_id > 0) {

        $sql = "UPDATE campaigns
                SET status = 'Active'
                WHERE campaign_id = :id";

        $stmt = $conn->prepare($sql);
        $stmt->execute([":id" => $campaign_id]);
    }
}

header("Location: campaigns.php");
exit();
?>
