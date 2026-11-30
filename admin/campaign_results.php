
<?php
session_start();
require_once "../includes/db.php";

// Only admin can view campaign results
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}

// Fetch campaign results
$sql = "SELECT
            campaigns.campaign_id,
            campaigns.title,
            COUNT(campaign_participants.participation_id) AS total_participants,
            COALESCE(SUM(CASE
                WHEN campaign_participants.response = 'Suspicious'
                THEN 1 ELSE 0
            END), 0) AS suspicious_count,
            COALESCE(SUM(CASE
                WHEN campaign_participants.response = 'Safe'
                THEN 1 ELSE 0
            END), 0) AS safe_count
        FROM campaigns
        LEFT JOIN campaign_participants
        ON campaigns.campaign_id = campaign_participants.campaign_id
        GROUP BY campaigns.campaign_id, campaigns.title
        ORDER BY campaigns.campaign_id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campaign Results - CyberSafe</title>
    <link rel="stylesheet" href="../css/style.css?v=2">
</head>

<body class="campaign-results-page">

    <div class="campaign-results-container">

        <div class="campaign-results-header">
            <div>
                <h1>Phishing Campaign Results</h1>
                <p>View student participation and campaign responses.</p>
            </div>

            <a href="campaigns.php" class="campaign-results-back">
                ← Back to Campaigns
            </a>
        </div>

        <div class="campaign-results-content">

            <div class="campaign-results-table-wrapper">

                <table class="campaign-results-table">
                    <thead>
                        <tr>
                            <th>Campaign ID</th>
                            <th>Campaign Title</th>
                            <th>Total Participants</th>
                            <th>Suspicious Responses</th>
                            <th>Safe Responses</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (count($results) > 0): ?>

                            <?php foreach ($results as $row): ?>
                                <tr>
                                    <td><?php echo $row['campaign_id']; ?></td>

                                    <td>
                                        <?php echo htmlspecialchars($row['title']); ?>
                                    </td>

                                    <td><?php echo $row['total_participants']; ?></td>

                                    <td>
                                        <span class="results-suspicious">
                                            <?php echo $row['suspicious_count']; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="results-safe">
                                            <?php echo $row['safe_count']; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="results-empty">
                                    No campaign results available.
                                </td>
                            </tr>

                        <?php endif; ?>
                    </tbody>
                </table>

            </div>

        </div>

        <div class="campaign-results-footer">
            CyberSafe Portal | Admin Panel
        </div>

    </div>

</body>
</html>
