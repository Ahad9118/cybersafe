
<?php
session_start();
require_once "../includes/db.php";

// Check student login
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../login.php");
    exit();
}

// Fetch active campaigns
$sql = "SELECT campaign_id, title, description, start_date, end_date
        FROM campaigns
        WHERE status = 'Active'
        ORDER BY campaign_id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$campaigns = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phishing Simulations - CyberSafe</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="phishing-page">

    <div class="phishing-container">

        <header class="phishing-header">
            <div>
                <h1>Phishing Awareness Simulations</h1>
                <p>Test your ability to identify suspicious messages safely.</p>
            </div>

            <a href="../dashboard.php" class="phishing-back-btn">
                ← Back to Dashboard
            </a>
        </header>

        <section class="phishing-content">

            <h2>Available Simulations</h2>

            <?php if (count($campaigns) > 0): ?>

                <div class="phishing-grid">

                    <?php foreach ($campaigns as $campaign): ?>

                        <div class="phishing-card">

                            <div class="phishing-icon">🛡️</div>

                            <h3>
                                <?php echo htmlspecialchars($campaign['title']); ?>
                            </h3>

                            <p>
                                <?php echo htmlspecialchars($campaign['description'] ?? ''); ?>
                            </p>

                            <a href="view_simulation.php?id=<?php echo $campaign['campaign_id']; ?>">
                                View Simulation →
                            </a>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="phishing-empty">
                    <span>📭</span>
                    <h3>No Active Simulations</h3>
                    <p>No active phishing simulations are available at the moment.</p>
                </div>

            <?php endif; ?>

        </section>

        <footer class="phishing-footer">
            CyberSafe Portal &copy; 2026
        </footer>

    </div>

</body>
</html>
