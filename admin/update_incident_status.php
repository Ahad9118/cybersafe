
<?php
session_start();

// Only admin can update incident status
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $report_id = filter_input(INPUT_POST, 'report_id', FILTER_VALIDATE_INT);
    $status = $_POST['status'] ?? '';

    $allowed_statuses = [
        'Pending',
        'Under Review',
        'Resolved',
        'Rejected'
    ];

    if ($report_id && $report_id > 0 && in_array($status, $allowed_statuses, true)) {

        $stmt = $conn->prepare(
            "UPDATE incident_reports
             SET status = :status
             WHERE report_id = :report_id"
        );

        $stmt->execute([
            ':status' => $status,
            ':report_id' => $report_id
        ]);
    }
}

header("Location: incident_reports.php");
exit();
?>
