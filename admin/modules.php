
<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT * FROM learning_modules ORDER BY module_id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();

$modules = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total_modules = count($modules);

// Delete error message
$delete_error = $_SESSION['module_delete_error'] ?? '';
unset($_SESSION['module_delete_error']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Learning Modules</title>
    <link rel="stylesheet" href="../css/style.css?v=8">
</head>

<body class="manage-modules-page">

    <div class="manage-modules-container">

        <div class="manage-modules-header">
            <div>
                <h2>Manage Learning Modules</h2>
                <p>Create, edit and manage learning modules.</p>
            </div>

            <div class="manage-modules-actions">
                <a href="add_module.php" class="module-add-btn">
                    + Add New Module
                </a>

                <a href="../admin_dashboard.php" class="module-back-btn">
                    Back to Dashboard
                </a>
            </div>
        </div>

        <div class="manage-modules-content">

            <?php if (!empty($delete_error)) { ?>
                <div class="module-message error">
                    <?php echo htmlspecialchars($delete_error); ?>
                </div>
            <?php } ?>

            <div class="manage-modules-heading">
                <h3>All Learning Modules</h3>
                <span>Total Modules: <?php echo $total_modules; ?></span>
            </div>

            <?php if (count($modules) > 0) { ?>

                <div class="manage-modules-table-wrapper">
                    <table class="manage-modules-table">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($modules as $module) { ?>
                                <tr>
                                    <td><?php echo $module['module_id']; ?></td>

                                    <td>
                                        <?php echo htmlspecialchars($module['title']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($module['description'] ?? ''); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($module['created_at'] ?? ''); ?>
                                    </td>

                                    <td class="module-action-links">

                                        <a href="edit_module.php?id=<?php echo $module['module_id']; ?>"
                                            class="module-edit-btn">
                                            Edit
                                        </a>

                                        <form action="delete_module.php" method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('Are you sure you want to delete this module?');">

                                            <input type="hidden" name="module_id"
                                                value="<?php echo $module['module_id']; ?>">

                                            <button type="submit" class="module-delete-btn">
                                                Delete
                                            </button>

                                        </form>

                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>

                    </table>
                </div>

            <?php } else { ?>

                <div class="manage-modules-empty">
                    <h3>No Learning Modules Found</h3>
                    <p>Click Add New Module to create your first learning module.</p>
                </div>

            <?php } ?>

        </div>

        <div class="manage-modules-footer">
            CyberSafe Portal - Learning Module Management
        </div>

    </div>

</body>
</html>
