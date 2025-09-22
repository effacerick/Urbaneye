<?php
require_once 'session_manager.php';
require_once 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";
$error_message = "";

// Handle delete
if (isset($_GET['delete'])) {
    $incident_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM incidents WHERE incident_id = ?");
    $stmt->bind_param("i", $incident_id);
    if ($stmt->execute()) {
        $message = "Incident deleted successfully.";
    } else {
        $error_message = "Failed to delete incident: " . $conn->error;
    }
    $stmt->close();
}

// Handle update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_incident'])) {
    $id = $_POST['incident_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $location = trim($_POST['location']);

    if (empty($title) || empty($description) || empty($location)) {
        $error_message = "All fields are required.";
    } else {
        $stmt = $conn->prepare("UPDATE incidents SET title = ?, description = ?, location = ? WHERE incident_id = ?");
        $stmt->bind_param("sssi", $title, $description, $location, $id);
        if ($stmt->execute()) {
            $message = "Incident updated successfully.";
        } else {
            $error_message = "Update failed: " . $conn->error;
        }
        $stmt->close();
    }
}

// Pagination setup
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 10;
$offset = ($page - 1) * $records_per_page;

// Get total count for pagination
$count_query = "SELECT COUNT(*) as total FROM incidents i JOIN users u ON i.guard_id = u.id";
$count_result = $conn->query($count_query);
$total_records = $count_result ? $count_result->fetch_assoc()['total'] : 0;
$total_pages = ceil($total_records / $records_per_page);

// Fetch incidents with pagination
$sql = "SELECT i.incident_id, i.title, i.description, i.location, i.incident_time, i.submitted_at, u.full_name 
        FROM incidents i
        JOIN users u ON i.guard_id = u.id 
        ORDER BY i.submitted_at DESC
        LIMIT $records_per_page OFFSET $offset";
$result = $conn->query($sql);

// Check for query errors
if (!$result) {
    $error_message = "Database error: " . $conn->error;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Incidents - UrbanEye</title>
    <link rel="stylesheet" href="manage_incidents.css">
</head>
<body>

<div class="container">
    <div class="page-header">
        <h2>Manage Incident Reports</h2>
        <a href="admin_dashboard.php" class="back-btn">
            ← Back to Dashboard
        </a>
    </div>

    <?php if ($message): ?>
        <div class="message success"><?= htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <div class="message error"><?= htmlspecialchars($error_message); ?></div>
    <?php endif; ?>

    <?php if ($result && $result->num_rows > 0): ?>
        <table class="incidents-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Guard</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Location</th>
                    <th>Incident Time</th>
                    <th>Reported On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['incident_id']; ?></td>
                        <td><?= htmlspecialchars($row['full_name']); ?></td>
                        <td>
                            <form method="post" action="" style="margin: 0;">
                                <input type="hidden" name="incident_id" value="<?= $row['incident_id']; ?>">
                                <input type="text" name="title" value="<?= htmlspecialchars($row['title']); ?>" required>
                        </td>
                        <td>
                                <textarea name="description" required><?= htmlspecialchars($row['description']); ?></textarea>
                        </td>
                        <td>
                                <input type="text" name="location" value="<?= htmlspecialchars($row['location']); ?>" required>
                        </td>
                        <td><?= date('M d, Y H:i', strtotime($row['incident_time'])); ?></td>
                        <td><?= date('M d, Y H:i', strtotime($row['submitted_at'])); ?></td>
                        <td class="action-buttons">
                                <input type="submit" name="update_incident" value="Update" class="update-btn">
                            </form>
                            <a href="?delete=<?= $row['incident_id']; ?>" onclick="return confirm('Are you sure you want to delete this incident?')" class="delete-btn">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty-state">
            <h3>No incidents reported yet</h3>
            <p>When guards report incidents, they will appear here for management.</p>
        </div>
    <?php endif; ?>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>" class="pagination-btn">« Previous</a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <?php if ($i == $page): ?>
                    <span class="pagination-btn active"><?= $i ?></span>
                <?php else: ?>
                    <a href="?page=<?= $i ?>" class="pagination-btn"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?= $page + 1 ?>" class="pagination-btn">Next »</a>
            <?php endif; ?>
        </div>
        
        <div style="text-align: center; margin-top: 10px; color: #666; font-size: 14px;">
            Showing <?= $offset + 1 ?> to <?= min($offset + $records_per_page, $total_records) ?> of <?= $total_records ?> incidents
        </div>
    <?php endif; ?>
</div>

</body>
</html>
