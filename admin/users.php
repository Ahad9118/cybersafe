
<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT users.user_id, users.full_name, users.email,
               users.created_at, users.account_status, roles.role_name
        FROM users
        LEFT JOIN roles ON users.role_id = roles.role_id
        ORDER BY users.user_id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - CyberSafe</title>
    <link rel="stylesheet" href="../css/style.css?v=4">
</head>

<body class="manage-users-page">

    <div class="manage-users-container">

        <div class="manage-users-header">
            <div>
                <h1>Manage Users</h1>
                <p>View and manage registered student accounts.</p>
            </div>

            <div class="manage-users-actions">
                <a href="add_user.php" class="users-add-btn">
                    + Add New Student
                </a>

                <a href="../admin_dashboard.php" class="users-back-btn">
                    ← Dashboard
                </a>
            </div>
        </div>

        <div class="manage-users-content">

            <div class="manage-users-heading">
                <h2>All Registered Users</h2>
                <span>Total Users: <?php echo count($users); ?></span>
            </div>

            <?php if (count($users) > 0): ?>

                <div class="manage-users-table-wrapper">

                    <table class="manage-users-table">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Registration Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($users as $user): ?>

                                <tr>
                                    <td>#<?php echo $user['user_id']; ?></td>

                                    <td>
                                        <?php echo htmlspecialchars($user['full_name']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($user['email']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($user['role_name'] ?? 'Unknown'); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($user['created_at']); ?>
                                    </td>

                                    <td>
                                        <span class="user-status-badge <?php echo strtolower($user['account_status']) === 'active' ? 'user-active' : 'user-inactive'; ?>">
                                            <?php echo htmlspecialchars($user['account_status']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php if ($user['role_name'] == 'Student'): ?>

                                            <div class="user-action-links">

                                                <a href="edit_user.php?id=<?php echo $user['user_id']; ?>"
                                                   class="user-edit-btn">
                                                    Edit
                                                </a>

                                                <?php if ($user['account_status'] == 'Active'): ?>

                                                    <a href="deactivate_user.php?id=<?php echo $user['user_id']; ?>"
                                                       class="user-deactivate-btn"
                                                       onclick="return confirm('Deactivate this user?');">
                                                        Deactivate
                                                    </a>

                                                <?php else: ?>

                                                    <a href="activate_user.php?id=<?php echo $user['user_id']; ?>"
                                                       class="user-activate-btn"
                                                       onclick="return confirm('Reactivate this user?');">
                                                        Reactivate
                                                    </a>

                                                <?php endif; ?>

                                            </div>

                                        <?php else: ?>

                                            <span class="user-admin-label">Admin</span>

                                        <?php endif; ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="manage-users-empty">
                    <h3>No Users Found</h3>
                    <p>Registered users will appear here.</p>
                </div>

            <?php endif; ?>

        </div>

        <div class="manage-users-footer">
            CyberSafe Portal | Admin Panel
        </div>

    </div>

</body>
</html>
