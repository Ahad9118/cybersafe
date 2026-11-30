
<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $mock_message = trim($_POST["mock_message"] ?? "");
    $created_by = $_SESSION["user_id"];

    $start_date = !empty($_POST["start_date"])
        ? str_replace("T", " ", $_POST["start_date"]) . ":00"
        : null;

    $end_date = !empty($_POST["end_date"])
        ? str_replace("T", " ", $_POST["end_date"]) . ":00"
        : null;

    if ($title === "" || $mock_message === "") {
        $message = "Title and Mock Message are required!";
    } else {

        $sql = "INSERT INTO campaigns
        (title, description, mock_message, created_by,
         start_date, end_date, status)
        VALUES
        (:title, :description, :mock_message, :created_by,
         :start_date, :end_date, 'Draft')";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":title" => $title,
            ":description" => $description ?: null,
            ":mock_message" => $mock_message,
            ":created_by" => $created_by,
            ":start_date" => $start_date,
            ":end_date" => $end_date
        ]);

        header("Location: campaigns.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Campaign - CyberSafe</title>
    <link rel="stylesheet" href="../css/style.css?v=2">
</head>

<body class="create-campaign-page">

    <div class="create-campaign-container">

        <div class="create-campaign-header">
            <div>
                <h1>Create New Phishing Campaign</h1>
                <p>Set up a safe phishing awareness simulation for students.</p>
            </div>

            <a href="campaigns.php" class="create-campaign-back">
                ← Back to Campaigns
            </a>
        </div>

        <div class="create-campaign-content">

            <div class="create-campaign-icon">📢</div>

            <h2>Campaign Details</h2>
            <p class="create-campaign-description">
                Enter the campaign information below.
            </p>

            <?php if ($message != ""): ?>
                <div class="campaign-error">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="create-campaign-form">

                <div class="campaign-form-group">
                    <label>Campaign Title *</label>
                    <input
                        type="text"
                        name="title"
                        placeholder="Enter campaign title"
                        value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>"
                        required
                    >
                </div>

                <div class="campaign-form-group">
                    <label>Description</label>
                    <textarea
                        name="description"
                        rows="3"
                        placeholder="Write a short campaign description..."
                    ><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                </div>

                <div class="campaign-form-group">
                    <label>Mock Phishing Message *</label>
                    <textarea
                        name="mock_message"
                        rows="8"
                        placeholder="Enter the simulated message students will analyze..."
                        required
                    ><?php echo htmlspecialchars($_POST['mock_message'] ?? ''); ?></textarea>
                </div>

                <div class="campaign-date-grid">

                    <div class="campaign-form-group">
                        <label>Start Date</label>
                        <input type="datetime-local" name="start_date"
                            value="<?php echo htmlspecialchars($_POST['start_date'] ?? ''); ?>">
                    </div>

                    <div class="campaign-form-group">
                        <label>End Date</label>
                        <input type="datetime-local" name="end_date"
                            value="<?php echo htmlspecialchars($_POST['end_date'] ?? ''); ?>">
                    </div>

                </div>

                <button type="submit" class="create-campaign-submit">
                    Create Campaign
                </button>

            </form>

        </div>

        <div class="create-campaign-footer">
            CyberSafe Portal | Admin Panel
        </div>

    </div>

</body>
</html>
