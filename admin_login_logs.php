<?php
require_once 'session_manager.php';
require_once 'db_connect.php';

// Ensure only admins can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Logs - UrbanEye Admin</title>
    <link rel="stylesheet" href="admin_login_logs.css">
</head>
<body>

    <div class="container">
        <div class="header-section">
            <h2>Login Logs</h2>
            <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>
        </div>

        <div class="stats-bar">
            <div class="stat-item">
                <span class="stat-label">Total Logs:</span>
                <span class="stat-value"><?= $conn->query("SELECT COUNT(*) as count FROM login_logs")->fetch_assoc()['count']; ?></span>
            </div>
            <div class="stat-item">
                <span class="stat-label">Today's Logins:</span>
                <span class="stat-value"><?= $conn->query("SELECT COUNT(*) as count FROM login_logs WHERE DATE(login_time) = CURDATE()")->fetch_assoc()['count']; ?></span>
            </div>
            <div class="stat-item">
                <span class="stat-label">This Week:</span>
                <span class="stat-value"><?= $conn->query("SELECT COUNT(*) as count FROM login_logs WHERE login_time >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetch_assoc()['count']; ?></span>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Log ID</th>
                    <th>User</th>
                    <th>Role</th>
                                    <th>IP Address</th>
                <th>Login Time</th>
                <th>Time Ago</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Pagination setup
                $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                $records_per_page = 20;
                $offset = ($page - 1) * $records_per_page;

                // Get total count for pagination
                $count_query = "SELECT COUNT(*) as total FROM login_logs l JOIN users u ON l.user_id = u.id";
                $count_result = $conn->query($count_query);
                $total_records = $count_result ? $count_result->fetch_assoc()['total'] : 0;
                $total_pages = ceil($total_records / $records_per_page);

                // Fetch logs with pagination
                $sql = "SELECT l.log_id, u.full_name, u.role, l.ip_address, l.login_time 
                        FROM login_logs l 
                        JOIN users u ON l.user_id = u.id 
                        ORDER BY l.login_time DESC 
                        LIMIT $records_per_page OFFSET $offset";

                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0):
                    while ($row = $result->fetch_assoc()):
                        $timeAgo = time() - strtotime($row['login_time']);
                        if ($timeAgo < 60) {
                            $timeDisplay = "Just now";
                        } elseif ($timeAgo < 3600) {
                            $timeDisplay = floor($timeAgo / 60) . " min ago";
                        } elseif ($timeAgo < 86400) {
                            $timeDisplay = floor($timeAgo / 3600) . " hours ago";
                        } else {
                            $timeDisplay = floor($timeAgo / 86400) . " days ago";
                        }
                ?>
                <tr>
                    <td><?= $row['log_id']; ?></td>
                    <td><?= htmlspecialchars($row['full_name']); ?></td>
                    <td><span class="role-badge role-<?= $row['role']; ?>"><?= htmlspecialchars(ucfirst($row['role'])); ?></span></td>
                    <td><code><?= $row['ip_address']; ?></code></td>
                    <td><?= date("d M Y, H:i", strtotime($row['login_time'])); ?></td>
                    <td><?= $timeDisplay; ?></td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="6">No login logs found.</td>
                </tr>
                <?php endif; ?>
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
                Showing <?= $offset + 1 ?> to <?= min($offset + $records_per_page, $total_records) ?> of <?= $total_records ?> login logs
            </div>
        <?php endif; ?>
    </div>

</body>
</html>
