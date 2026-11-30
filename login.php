<?php
session_start();

// Redirect already logged-in users
if (isset($_SESSION['user_id']) && isset($_SESSION['role_id'])) {

    if ($_SESSION['role_id'] == 1) {
        header("Location: admin_dashboard.php");
        exit();
    }

    if ($_SESSION['role_id'] == 2) {
        header("Location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberSafe - Login</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="login-container">

        <div class="login-info">
            <h1>CyberSafe Portal</h1>

            <p>
                Building a safer digital world through
                cybersecurity awareness and education.
            </p>
        </div>

        <div class="login-form">

            <h2>Welcome Back!</h2>
            <p class="subtitle">Login to your account</p>

            <form action="login_process.php" method="POST">

                <label>Email Address</label>
                <input
                    type="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                >

                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >

                <button type="submit">Login</button>

            </form>

        </div>

    </div>

</body>
</html>
