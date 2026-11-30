<?php
session_start();
require_once "../includes/db.php";

// Check admin login
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}

// Fetch campaigns
$sql = "SELECT campaigns.*, users.full_name AS admin_name
        FROM campaigns
        LEFT JOIN users
        ON campaigns.created_by = users.user_id
        ORDER BY campaigns.campaign_id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$campaigns = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campaign Management - CyberSafe</title>
    <link rel="stylesheet" href="../css/style.css?v=2">
</head>

<body class="campaigns-page">

    <div class="campaigns-container">

        <div class="campaigns-header">
            <div>
                <h1>Phishing Campaign Management</h1>
                <p>Create and manage cybersecurity awareness campaigns.</p>
            </div>

            <div class="campaigns-header-actions">
                <a href="create_campaign.php" class="campaign-create-btn">
                    + Create New Campaign
                </a>

                <a href="../admin_dashboard.php" class="campaign-back-btn">
                    ← Dashboard
                </a>
            </div>
        </div>

        <div class="campaigns-content">

            <div class="campaigns-section-heading">
                <h2>All Campaigns</h2>
                <span>Total Campaigns: <?php echo count($campaigns); ?></span>
            </div>

            <?php if (count($campaigns) > 0): ?>

                <div class="campaigns-table-wrapper">

                    <table class="campaigns-table">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Created By</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($campaigns as $row) { ?>

                                <tr>
                                    <td>#<?php echo $row['campaign_id']; ?></td>

                                    <td>
                                        <?php echo htmlspecialchars($row['title']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row['admin_name'] ?? 'Unknown'); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row['start_date'] ?? 'Not Set'); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row['end_date'] ?? 'Not Set'); ?>
                                    </td>

                                    <td>
                                        <span
                                            class="campaign-status campaign-<?php echo strtolower(htmlspecialchars($row['status'])); ?>">
                                            <?php echo htmlspecialchars($row['status']); ?>
                                        </span>
                                    </td>


                                    <td>
                                        <?php if ($row['status'] == 'Draft') { ?>

                                            <a href="activate_campaign.php?id=<?php echo $row['campaign_id']; ?>"
                                                class="campaign-activate-btn">
                                                Activate
                                            </a>

                                        <?php } else { ?>

                                            <span class="campaign-active-text">
                                                Already Active
                                            </span>

                                        <?php } ?>

                                        <br><br>

                                        <a href="campaign_results.php" class="campaign-activate-btn">
                                            View Results
                                        </a>
                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="campaigns-empty">
                    <div>📢</div>
                    <h3>No Campaigns Found</h3>
                    <p>Create your first phishing awareness campaign.</p>
                </div>

            <?php endif; ?>

        </div>

        <div class="campaigns-footer">
            CyberSafe Portal | Admin Panel
        </div>

    </div>

</body>

</html>