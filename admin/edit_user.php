
<?php
session_start();
require_once "../includes/db.php";

// Admin login check
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}

// Get and validate user ID
$user_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$user_id || $user_id <= 0) {
    header("Location: users.php");
    exit();
}

// Fetch student details
$stmt = $conn->prepare(
    "SELECT * FROM users WHERE user_id = ? AND role_id = 2"
);
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: users.php");
    exit();
}

$message = "";
$message_type = "";

// Update student details
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Retain entered values
    $user['full_name'] = $full_name;
    $user['email'] = $email;

    if ($full_name === "" || $email === "") {
        $message = "All fields are required!";
        $message_type = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email!";
        $message_type = "error";

    } else {

        // Check duplicate email
        $check = $conn->prepare(
            "SELECT user_id FROM users
             WHERE email = ? AND user_id != ?"
        );
        $check->execute([$email, $user_id]);

        if ($check->fetch()) {
            $message = "Email already exists!";
            $message_type = "error";

        } else {

            $update = $conn->prepare(
                "UPDATE users
                 SET full_name = ?, email = ?
                 WHERE user_id = ? AND role_id = 2"
            );

            $update->execute([
                $full_name,
                $email,
                $user_id
            ]);

            header("Location: users.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student - CyberSafe</title>

    <link rel="stylesheet" href="../css/style.css?v=4">
</head>

<body>

<div class="add-student-page">

    <div class="add-student-container">

        <div class="add-student-header">
            <h2>Edit Student Details</h2>
            <p>Update the student's account information.</p>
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
                        value="<?php echo htmlspecialchars($user['full_name']); ?>"
                        required
                    >
                </div>

                <div class="student-form-group">
                    <label>Email Address</label>
                    <input
                        type="email"
                        name="email"
                        value="<?php echo htmlspecialchars($user['email']); ?>"
                        required
                    >
                </div>

                <button type="submit" class="add-student-submit">
                    Update Student
                </button>

            </form>

        </div>

        <div class="add-student-footer">
            <a href="users.php">Back to Manage Users</a>
        </div>

    </div>

</div>

</body>
</html>
