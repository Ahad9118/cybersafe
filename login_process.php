
<?php
session_start();

require_once "includes/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit();
}

$email = trim($_POST["email"] ?? '');
$password = $_POST["password"] ?? '';

if (empty($email) || empty($password)) {
    header("Location: login.php");
    exit();
}

// Find user
$sql = "SELECT * FROM users WHERE email = :email";
$stmt = $conn->prepare($sql);
$stmt->execute([':email' => $email]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Verify credentials
if ($user && password_verify($password, $user['password_hash'])) {

    // Check student account status
    if ($user['role_id'] == 2 && $user['account_status'] == 'Inactive') {
        die("Your account is inactive. Please contact Admin.");
    }

    // Regenerate session ID for security
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role_id'] = $user['role_id'];

    // Redirect according to role
    if ($user['role_id'] == 1) {
        header("Location: admin_dashboard.php");
        exit();
    }

    if ($user['role_id'] == 2) {
        header("Location: dashboard.php");
        exit();
    }

    // Unknown role
    session_unset();
    session_destroy();

    die("Invalid account role.");

} else {
    echo "Invalid Email or Password!";
}
?>
