<?php
require_once 'session_manager.php';
require_once 'db_connect.php';

// Redirect if not logged in or not admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Pagination setup
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 15;
$offset = ($page - 1) * $records_per_page;

// Get total count for pagination
$count_query = "SELECT COUNT(*) as total FROM incidents i JOIN users u ON i.guard_id = u.id";
$count_result = $conn->query($count_query);
$total_records = $count_result ? $count_result->fetch_assoc()['total'] : 0;
$total_pages = ceil($total_records / $records_per_page);

// Fetch incident reports with guard names and pagination
$query = "SELECT i.incident_id, i.title, i.description, i.incident_time, i.submitted_at, u.full_name AS guard_name 
          FROM incidents i
          JOIN users u ON i.guard_id = u.id
          ORDER BY i.submitted_at DESC
          LIMIT $records_per_page OFFSET $offset";
$result = $conn->query($query);

// Check for query errors
if (!$result) {
    $error_message = "Database error: " . $conn->error;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Reports - UrbanEye</title>
    <link rel="stylesheet" href="reports.css">
</head>
<body>
<div class="container">
    <div style="position: relative; text-align: center; margin-bottom: 20px;">
        <h2>Incident Reports</h2>
        <a href="admin_dashboard.php" style="position: absolute; right: 0; top: 50%; transform: translateY(-50%); background: linear-gradient(135deg, #667eea, #764ba2); color: white; text-decoration: none; font-weight: 500; padding: 8px 16px; border: 2px solid #667eea; border-radius: 4px; display: inline-block;">
            ← Back to Dashboard
        </a>
    </div>

    <?php if (isset($error_message)): ?>
        <div class="error-message" style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
            <?= htmlspecialchars($error_message) ?>
        </div>
    <?php elseif ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Reported By</th>
                    <th>Date Reported</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $count = $offset + 1;
                while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $count++ ?></td>
                        <td><?= htmlspecialchars($row['title']) ?></td>
                        <td><?= nl2br(htmlspecialchars($row['description'])) ?></td>
                        <td><?= htmlspecialchars($row['guard_name']) ?></td>
                        <td><?= date('M d, Y H:i', strtotime($row['submitted_at'])) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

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
                Showing <?= $offset + 1 ?> to <?= min($offset + $records_per_page, $total_records) ?> of <?= $total_records ?> reports
            </div>
        <?php endif; ?>
    <?php else: ?>
        <p>No incident reports found.</p>
    <?php endif; ?>
</div>
</body>
</html>
