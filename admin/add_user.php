
<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($full_name === "" || $email === "" || $password === "") {
        $message = "All fields are required!";
        $message_type = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address!";
        $message_type = "error";

    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters long!";
        $message_type = "error";

    } else {

        $check = $conn->prepare(
            "SELECT user_id FROM users WHERE email = ?"
        );
        $check->execute([$email]);

        if ($check->fetch()) {
            $message = "Email already exists!";
            $message_type = "error";

        } else {

            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users
                    (full_name, email, password_hash, role_id)
                    VALUES (?, ?, ?, 2)";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                $full_name,
                $email,
                $password_hash
            ]);

            $message = "Student account created successfully!";
            $message_type = "success";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Student - CyberSafe</title>
    <link rel="stylesheet" href="../css/style.css?v=4">
</head>

<body class="add-student-page">

    <div class="add-student-container">

        <div class="add-student-header">
            <h1>Add New Student</h1>
            <p>Create a new student account for CyberSafe Portal.</p>
        </div>

        <div class="add-student-content">

            <?php if ($message !== ""): ?>
                <div class="student-message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="add-student-form">

                <div class="student-form-group">
                    <label>Full Name</label>
                    <input
                        type="text"
                        name="full_name"
                        maxlength="100"
                        placeholder="Enter student's full name"
                        value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>"
                        required
                    >
                </div>

                <div class="student-form-group">
                    <label>Email Address</label>
                    <input
                        type="email"
                        name="email"
                        maxlength="100"
                        placeholder="Enter student's email"
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        required
                    >
                </div>

                <div class="student-form-group">
                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        minlength="8"
                        placeholder="Enter password (minimum 8 characters)"
                        required
                    >
                </div>

                <button type="submit" class="add-student-submit">
                    Create Student Account
                </button>

            </form>

        </div>

        <div class="add-student-footer">
            <a href="users.php">Back to Manage Users</a>
            <a href="../admin_dashboard.php">Back to Dashboard</a>
        </div>

    </div>

</body>
</html>
