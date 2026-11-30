
<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: phishing_simulations.php");
    exit();
}

$campaign_id = (int) $_GET['id'];

$sql = "SELECT title, mock_message
        FROM campaigns
        WHERE campaign_id = :id AND status = 'Active'";

$stmt = $conn->prepare($sql);
$stmt->execute([":id" => $campaign_id]);

$campaign = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$campaign) {
    die("Simulation not found!");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['response'])) {

    $response = $_POST['response'];

    if (in_array($response, ['Suspicious', 'Safe'])) {

        $check = $conn->prepare(
            "SELECT participation_id FROM campaign_participants
             WHERE campaign_id = ? AND user_id = ?"
        );

        $check->execute([$campaign_id, $_SESSION['user_id']]);

        $existing = $check->fetch(PDO::FETCH_ASSOC);

        if ($existing) {

            $stmt = $conn->prepare(
                "UPDATE campaign_participants
                 SET action_taken = 'Identified', response = ?
                 WHERE participation_id = ?"
            );

            $stmt->execute([$response, $existing['participation_id']]);

        } else {

            $stmt = $conn->prepare(
                "INSERT INTO campaign_participants
                 (campaign_id, user_id, action_taken, response)
                 VALUES (?, ?, 'Identified', ?)"
            );

            $stmt->execute([
                $campaign_id,
                $_SESSION['user_id'],
                $response
            ]);
        }

        $message = "Your response has been recorded!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Phishing Simulation - CyberSafe</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="view-simulation-page">

    <div class="simulation-container">

        <div class="simulation-header">
            <div>
                <h1>Phishing Simulation</h1>
                <p>Analyze the message carefully and identify whether it is suspicious or safe.</p>
            </div>

            <a href="phishing_simulations.php" class="simulation-back-btn">
                ← Back to Simulations
            </a>
        </div>

        <div class="simulation-content">

            <div class="simulation-title">
                <span>📩</span>
                <h2><?php echo htmlspecialchars($campaign['title']); ?></h2>
            </div>

            <div class="simulation-message">
                <h3>Simulated Message</h3>

                <div class="message-box">
                    <?php echo nl2br(htmlspecialchars($campaign['mock_message'])); ?>
                </div>
            </div>

            <div class="simulation-question">
                <h3>What do you think about this message?</h3>
                <p>Select the option that best describes this message.</p>

                <?php if ($message != ""): ?>
                    <div class="simulation-success">
                        ✓ <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="simulation-form">

                    <button type="submit" name="response" value="Suspicious" class="suspicious-btn">
                        ⚠ Suspicious
                    </button>

                    <button type="submit" name="response" value="Safe" class="safe-btn">
                        ✓ Safe
                    </button>

                </form>
            </div>

        </div>

        <div class="simulation-footer">
            CyberSafe Portal | Cybersecurity Awareness Training
        </div>

    </div>

</body>
</html>
