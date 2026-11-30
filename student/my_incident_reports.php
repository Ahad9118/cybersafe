
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../login.php");
    exit;
}

require_once "../includes/db.php";

$stmt = $conn->prepare("
    SELECT *
    FROM incident_reports
    WHERE user_id = ?
    ORDER BY reported_at DESC
");

$stmt->execute([$_SESSION['user_id']]);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Incident Reports - CyberSafe</title>
    <link rel="stylesheet" href="../css/style.css?v=3">
</head>

<body class="my-reports-page">

    <div class="my-reports-container">

        <div class="my-reports-header">
            <div>
                <h1>My Incident Reports</h1>
                <p>View your submitted security incidents and their current status.</p>
            </div>

            <a href="../dashboard.php" class="my-reports-back-btn">
                ← Back to Dashboard
            </a>
        </div>

        <div class="my-reports-content">

            <h2>Submitted Reports</h2>

            <?php if (count($reports) > 0): ?>

                <div class="my-reports-table-wrapper">

                    <table class="my-reports-table">
                        <thead>
                            <tr>
                                <th>Report ID</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Severity</th>
                                <th>Status</th>
                                <th>Reported At</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($reports as $report): ?>
                                <tr>
                                    <td>#<?php echo $report['report_id']; ?></td>

                                    <td>
                                        <?php echo htmlspecialchars($report['title']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($report['description']); ?>
                                    </td>

                                    <td>
                                        <span class="severity-badge severity-<?php echo strtolower(htmlspecialchars($report['severity'])); ?>">
                                            <?php echo htmlspecialchars($report['severity']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status-badge">
                                            <?php echo htmlspecialchars($report['status']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($report['reported_at']); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="my-reports-empty">
                    <div>📋</div>
                    <h3>No Reports Found</h3>
                    <p>You have not submitted any incident reports yet.</p>
                </div>

            <?php endif; ?>

        </div>

        <div class="my-reports-footer">
            CyberSafe Portal | Cybersecurity Awareness Training
        </div>

    </div>

</body>
</html>
