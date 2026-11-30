
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - CyberSafe</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="student-page">

    <div class="student-layout">

        <aside class="student-sidebar">

            <div class="student-logo">
                <h2>CyberSafe</h2>
                <span>STUDENT PORTAL</span>
            </div>

            <p class="student-sidebar-heading">MAIN MENU</p>

            <nav class="student-nav">

                <a href="dashboard.php" class="active">▦ Dashboard</a>

                <a href="modules.php">▤ Learning Modules</a>

                <a href="quizzes.php">☷ Cybersecurity Quizzes</a>

                <a href="student/phishing_simulations.php">◈ Phishing Simulations</a>

                <a href="student/quiz_history.php">▥ My Quiz History</a>

                <a href="student/report_incident.php">⚑ Report an Incident</a>

                <a href="student/my_incident_reports.php">▣ My Incident Reports</a>

                <a href="student/knowledge_base.php">📚 Knowledge Base</a>

            </nav>

            <div class="student-sidebar-bottom">
                <a href="logout.php">↪ Logout</a>
            </div>

        </aside>

        <main class="student-main">

            <header class="student-topbar">

                <div>
                    <h1>Student Dashboard</h1>
                    <p>Cybersecurity Awareness and Learning Platform</p>
                </div>

                <div class="student-profile">
                    <div class="student-profile-icon">S</div>

                    <span>
                        <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                    </span>
                </div>

            </header>

            <section class="student-welcome">

                <div>
                    <h2>
                        Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!
                    </h2>

                    <p>
                        Continue learning and improve your cybersecurity awareness.
                    </p>
                </div>

                <span class="student-welcome-icon">🛡️</span>

            </section>

            <section class="student-section">

                <div class="student-section-heading">
                    <h2>Learning and Activities</h2>
                    <p>Explore your available student features</p>
                </div>

                <div class="student-feature-grid">

                    <a href="modules.php" class="student-feature-card">
                        <span class="student-feature-icon">▤</span>
                        <h3>Learning Modules</h3>
                        <p>Explore cybersecurity lessons and learning materials.</p>
                        <b>Explore Modules →</b>
                    </a>

                    <a href="quizzes.php" class="student-feature-card">
                        <span class="student-feature-icon">☷</span>
                        <h3>Cybersecurity Quizzes</h3>
                        <p>Test your knowledge through interactive quizzes.</p>
                        <b>Attend Quizzes →</b>
                    </a>

                    <a href="student/phishing_simulations.php" class="student-feature-card">
                        <span class="student-feature-icon">◈</span>
                        <h3>Phishing Simulations</h3>
                        <p>Practice identifying suspicious messages safely.</p>
                        <b>View Simulations →</b>
                    </a>

                    <a href="student/quiz_history.php" class="student-feature-card">
                        <span class="student-feature-icon">▥</span>
                        <h3>My Quiz History</h3>
                        <p>Review your previous quiz attempts and scores.</p>
                        <b>View History →</b>
                    </a>

                    <a href="student/report_incident.php" class="student-feature-card">
                        <span class="student-feature-icon">⚑</span>
                        <h3>Report an Incident</h3>
                        <p>Submit a cybersecurity incident report.</p>
                        <b>Report Incident →</b>
                    </a>

                    <a href="student/my_incident_reports.php" class="student-feature-card">
                        <span class="student-feature-icon">▣</span>
                        <h3>My Incident Reports</h3>
                        <p>Track the status of your submitted reports.</p>
                        <b>View Reports →</b>
                    </a>

                    <a href="student/knowledge_base.php" class="student-feature-card">
                        <span class="student-feature-icon">📚</span>
                        <h3>Knowledge Base</h3>
                        <p>Read useful cybersecurity tips and articles.</p>
                        <b>Read Articles →</b>
                    </a>

                </div>

            </section>

            <footer class="student-footer">
                CyberSafe Portal &copy; 2026 | Student Dashboard
            </footer>

        </main>

    </div>

</body>
</html>
