
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db.php";

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $severity = $_POST['severity'] ?? '';
    $evidence = trim($_POST['evidence'] ?? '');

    $allowed_severities = ['Low', 'Medium', 'High', 'Critical'];

    if ($title === "" || $description === "") {
        $error = "Title and Description are required!";
    } elseif (!in_array($severity, $allowed_severities, true)) {
        $error = "Please select a valid severity level!";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO incident_reports
            (user_id, title, description, severity, evidence)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $_SESSION['user_id'],
            $title,
            $description,
            $severity,
            $evidence !== "" ? $evidence : null
        ]);

        $message = "Incident reported successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Incident - CyberSafe</title>
    <link rel="stylesheet" href="../css/style.css?v=3">
</head>

<body class="report-incident-page">

    <div class="report-container">

        <div class="report-header">
            <div>
                <h1>Report a Security Incident</h1>
                <p>Submit details of any suspicious activity or security incident.</p>
            </div>

            <a href="../dashboard.php" class="report-back-btn">
                ← Back to Dashboard
            </a>
        </div>

        <div class="report-content">

            <div class="report-icon">🛡️</div>

            <h2>Incident Details</h2>

            <p class="report-description">
                Please provide accurate information about the incident.
            </p>

            <?php if ($message != ""): ?>
                <div class="report-success">
                    ✓ <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <?php if ($error != ""): ?>
                <div class="campaign-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="incident-form">

                <div class="form-group">
                    <label>Incident Title</label>
                    <input
                        type="text"
                        name="title"
                        maxlength="150"
                        placeholder="Enter incident title"
                        value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea
                        name="description"
                        rows="5"
                        placeholder="Describe what happened..."
                        required
                    ><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Severity</label>
                    <select name="severity" required>
                        <option value="">Select Severity</option>

                        <?php
                        $severities = ['Low', 'Medium', 'High', 'Critical'];

                        foreach ($severities as $level) {
                            $selected = (($_POST['severity'] ?? '') === $level) ? 'selected' : '';
                            echo "<option value=\"$level\" $selected>$level</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Evidence (Optional)</label>
                    <textarea
                        name="evidence"
                        rows="4"
                        placeholder="Add any relevant evidence or details..."
                    ><?php echo htmlspecialchars($_POST['evidence'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="report-submit-btn">
                    Submit Report
                </button>

            </form>

        </div>

        <div class="report-footer">
            CyberSafe Portal | Cybersecurity Awareness Training
        </div>

    </div>

</body>
</html>
