
<?php
session_start();
require_once "../includes/db.php";

// Only admin can access this page
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}

// Fetch all incident reports
$sql = "SELECT
            incident_reports.*,
            users.full_name,
            users.email
        FROM incident_reports
        JOIN users
        ON incident_reports.user_id = users.user_id
        ORDER BY incident_reports.reported_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incident Reports - CyberSafe</title>
    <link rel="stylesheet" href="../css/style.css?v=2">
</head>

<body class="admin-incidents-page">

    <div class="admin-incidents-container">

        <div class="admin-incidents-header">
            <div>
                <h1>Student Incident Reports</h1>
                <p>Review and manage reported security incidents.</p>
            </div>

            <a href="../admin_dashboard.php" class="admin-incidents-back">
                ← Back to Dashboard
            </a>
        </div>

        <div class="admin-incidents-content">

            <div class="admin-incidents-heading">
                <h2>All Reports</h2>
                <span>Total Reports: <?php echo count($reports); ?></span>
            </div>

            <?php if (count($reports) > 0): ?>

                <div class="admin-incidents-table-wrapper">

                    <table class="admin-incidents-table">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Student</th>
                                <th>Email</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Severity</th>
                                <th>Evidence</th>
                                <th>Status</th>
                                <th>Reported At</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($reports as $report): ?>

                                <tr>
                                    <td>#<?php echo $report['report_id']; ?></td>

                                    <td>
                                        <?php echo htmlspecialchars($report['full_name']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($report['email']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($report['title']); ?>
                                    </td>

                                    <td class="incident-description-cell">
                                        <?php echo nl2br(htmlspecialchars($report['description'])); ?>
                                    </td>

                                    <td>
                                        <span class="admin-severity-badge">
                                            <?php echo htmlspecialchars($report['severity']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php
                                        echo htmlspecialchars($report['evidence'] ?? 'Not Provided');
                                        ?>
                                    </td>

                                    <td>
                                        <form method="POST" action="update_incident_status.php"
                                            class="incident-status-form">

                                            <input type="hidden" name="report_id"
                                                value="<?php echo $report['report_id']; ?>">

                                            <select name="status" class="incident-status-select">

                                                <?php
                                                $statuses = ['Pending', 'Under Review', 'Resolved', 'Rejected'];

                                                foreach ($statuses as $status) {
                                                    $selected = ($report['status'] == $status) ? 'selected' : '';
                                                    ?>
                                                    <option value="<?php echo htmlspecialchars($status); ?>"
                                                        <?php echo $selected; ?>>
                                                        <?php echo htmlspecialchars($status); ?>
                                                    </option>
                                                    <?php
                                                }
                                                ?>

                                            </select>

                                            <button type="submit" class="incident-update-btn">
                                                Update
                                            </button>

                                        </form>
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

                <div class="admin-incidents-empty">
                    <div>📋</div>
                    <h3>No Incident Reports Found</h3>
                    <p>Student incident reports will appear here.</p>
                </div>

            <?php endif; ?>

        </div>

        <div class="admin-incidents-footer">
            CyberSafe Portal | Admin Panel
        </div>

    </div>

</body>
</html>
