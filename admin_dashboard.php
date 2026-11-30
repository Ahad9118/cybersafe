<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: login.php");
    exit;
}

require_once "includes/db.php";

$totalStudents = $conn->query("SELECT COUNT(*) FROM users WHERE role_id = 2")->fetchColumn();
$totalAttempts = $conn->query("SELECT COUNT(*) FROM quiz_attempts")->fetchColumn();
$totalIncidents = $conn->query("SELECT COUNT(*) FROM incident_reports")->fetchColumn();
$pendingIncidents = $conn->query("SELECT COUNT(*) FROM incident_reports WHERE status = 'Pending'")->fetchColumn();
$totalCampaigns = $conn->query("SELECT COUNT(*) FROM campaigns")->fetchColumn();

$averageScore = $conn->query("
    SELECT AVG((qa.score / NULLIF(q.total_questions, 0)) * 100)
    FROM quiz_attempts qa
    JOIN quizzes q ON qa.quiz_id = q.quiz_id
")->fetchColumn();

$averageScore = $averageScore !== null
    ? round($averageScore, 2) . "%"
    : "N/A";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CyberSafe</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="admin-page">

    <div class="admin-layout">

        <aside class="admin-sidebar">

            <div class="admin-logo">
                <h2>CyberSafe</h2>
                <span>ADMIN PANEL</span>
            </div>

            <p class="sidebar-heading">MAIN MENU</p>

            <nav class="admin-nav">
                <a href="admin_dashboard.php" class="active">▦ Dashboard</a>
                <a href="admin/users.php">♙ Manage Users</a>
                <a href="admin/modules.php">▤ Learning Modules</a>
                <a href="admin/quizzes.php">☷ Manage Quizzes</a>
                <a href="admin/campaigns.php">◈ Phishing Simulations</a>
                <a href="admin/campaign_results.php">▥ Campaign Results</a>
                <a href="admin/incident_reports.php">⚑ Incident Reports</a>
                <a href="admin/knowledge_articles.php">▣ Knowledge Articles</a>
            </nav>

            

        </aside>

        <main class="admin-main">

            <header class="admin-topbar">
                <div>
                    <h1>Dashboard Overview</h1>
                    <p>Welcome to CyberSafe Administration</p>
                </div>

                <div class="admin-profile-actions">

                    <div class="admin-profile">
                        <div class="profile-icon">A</div>
                        <div class="profile-details">
                            <strong><?php echo htmlspecialchars($_SESSION['full_name']); ?></strong>
                            <span>Administrator</span>
                        </div>
                    </div>

                    <a href="logout.php" class="top-logout-btn">
                        ↪ Logout
                    </a>

                </div>
            </header>

            <section class="admin-welcome">
                <div>
                    <h2>Hello, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h2>
                    <p>Here's what's happening in your CyberSafe Portal.</p>
                </div>
                <span class="welcome-icon">🛡️</span>
            </section>

            <section class="admin-section">

                <div class="section-heading">
                    <h2>Platform Statistics</h2>
                    <p>Overview of portal activity</p>
                </div>

                <div class="admin-stats">

                    <div class="new-stat-card">
                        <span class="stat-icon blue">♙</span>
                        <p>Total Students</p>
                        <h3><?php echo $totalStudents; ?></h3>
                    </div>

                    <div class="new-stat-card">
                        <span class="stat-icon green">☷</span>
                        <p>Quiz Attempts</p>
                        <h3><?php echo $totalAttempts; ?></h3>
                    </div>

                    <div class="new-stat-card">
                        <span class="stat-icon purple">★</span>
                        <p>Average Quiz Score</p>
                        <h3><?php echo $averageScore; ?></h3>
                    </div>

                    <div class="new-stat-card">
                        <span class="stat-icon orange">⚑</span>
                        <p>Incident Reports</p>
                        <h3><?php echo $totalIncidents; ?></h3>
                    </div>

                    <div class="new-stat-card">
                        <span class="stat-icon red">!</span>
                        <p>Pending Incidents</p>
                        <h3><?php echo $pendingIncidents; ?></h3>
                    </div>

                    <div class="new-stat-card">
                        <span class="stat-icon teal">◈</span>
                        <p>Phishing Campaigns</p>
                        <h3><?php echo $totalCampaigns; ?></h3>
                    </div>

                </div>

            </section>

            <section class="admin-section">

                <div class="section-heading">
                    <h2>Management Center</h2>
                    <p>Quick access to administration features</p>
                </div>

                <div class="management-grid">

                    <a href="admin/users.php" class="management-card">
                        <span>♙</span>
                        <h3>Manage Users</h3>
                        <p>Add, edit and manage student accounts.</p>
                        <b>Open Section →</b>
                    </a>

                    <a href="admin/modules.php" class="management-card">
                        <span>▤</span>
                        <h3>Learning Modules</h3>
                        <p>Create and manage learning content.</p>
                        <b>Open Section →</b>
                    </a>

                    <a href="admin/quizzes.php" class="management-card">
                        <span>☷</span>
                        <h3>Manage Quizzes</h3>
                        <p>Manage quizzes and their questions.</p>
                        <b>Open Section →</b>
                    </a>

                    <a href="admin/campaigns.php" class="management-card">
                        <span>◈</span>
                        <h3>Phishing Simulations</h3>
                        <p>Create and manage awareness campaigns.</p>
                        <b>Open Section →</b>
                    </a>

                    <a href="admin/campaign_results.php" class="management-card">
                        <span>▥</span>
                        <h3>Campaign Results</h3>
                        <p>Review student campaign participation.</p>
                        <b>Open Section →</b>
                    </a>

                    <a href="admin/incident_reports.php" class="management-card">
                        <span>⚑</span>
                        <h3>Incident Reports</h3>
                        <p>Review and update reported incidents.</p>
                        <b>Open Section →</b>
                    </a>

                    <a href="admin/knowledge_articles.php" class="management-card">
                        <span>▣</span>
                        <h3>Knowledge Articles</h3>
                        <p>Manage cybersecurity learning resources.</p>
                        <b>Open Section →</b>
                    </a>

                </div>

            </section>

            <footer class="admin-footer">
                CyberSafe Portal &copy; 2026 | Admin Dashboard
            </footer>

        </main>

    </div>

</body>

</html>