<?php
require_once 'session_manager.php';
require_once 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch admin's full name if not in session
$full_name = $_SESSION['full_name'] ?? '';
if ($full_name === '') {
    $stmt = $conn->prepare("SELECT full_name FROM users WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $stmt->bind_result($db_full_name);
    if ($stmt->fetch()) {
        $full_name = $db_full_name;
        $_SESSION['full_name'] = $full_name; // Cache it in session
    }
    $stmt->close();
}

// Fetch enhanced stats
$totalGuards = $conn->query("SELECT COUNT(*) AS count FROM users WHERE role = 'guard'")->fetch_assoc()['count'];
$totalClients = $conn->query("SELECT COUNT(*) AS count FROM users WHERE role = 'client'")->fetch_assoc()['count'];
$totalIncidents = $conn->query("SELECT COUNT(*) AS count FROM incidents")->fetch_assoc()['count'];
$totalSchedules = $conn->query("SELECT COUNT(*) AS count FROM schedules")->fetch_assoc()['count'];

// Active sites count (sites that have guards assigned this week)
$activeSitesQuery = "SELECT COUNT(DISTINCT s.site_id) AS count 
                     FROM sites s 
                     INNER JOIN schedules sch ON s.site_id = sch.site_id 
                     WHERE sch.week_day IN (
                         CASE DAYOFWEEK(CURDATE())
                             WHEN 1 THEN 'Sunday'
                             WHEN 2 THEN 'Monday'
                             WHEN 3 THEN 'Tuesday'
                             WHEN 4 THEN 'Wednesday'
                             WHEN 5 THEN 'Thursday'
                             WHEN 6 THEN 'Friday'
                             WHEN 7 THEN 'Saturday'
                         END
                     )";
$activeSitesResult = $conn->query($activeSitesQuery);
if ($activeSitesResult) {
    $activeSites = $activeSitesResult->fetch_assoc()['count'];
} else {
    $activeSites = 0;
    error_log("Failed to fetch active sites count: " . $conn->error);
}

// Recent login activity (last 24 hours)
$recentLoginsQuery = "SELECT COUNT(*) AS count 
                      FROM login_logs 
                      WHERE login_time >= DATE_SUB(NOW(), INTERVAL 24 HOUR)";
$recentLoginsResult = $conn->query($recentLoginsQuery);
if ($recentLoginsResult) {
    $recentLogins = $recentLoginsResult->fetch_assoc()['count'];
} else {
    $recentLogins = 0;
    error_log("Failed to fetch recent logins count: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - UrbanEye</title>
    <link rel="stylesheet" href="admin_dashboard.css">
</head>
<body>
    <div class="dashboard-header">
        <h1>UrbanEye Admin Dashboard</h1>
        <div class="profile-menu">
    <div class="profile-trigger">
        <?= htmlspecialchars($full_name ?: 'Admin User') ?>
        <div class="dropdown-content">
            <a href="admin_profile.php">Profile</a>
            <a href="change_password.php">Change Password</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</div>
    </div>

    <div class="dashboard-nav">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="manage_guards.php">Guards</a>
        <a href="manage_incidents.php">Incidents</a>
        <a href="manage_schedules.php">Schedules</a>
        <a href="manage_clients.php">Clients</a>
        <a href="manage_sites.php">Sites</a>
        <a href="reports.php">Reports</a>
        <a href="admin_login_logs.php">Login Logs</a>
    </div>

    <div class="dashboard-content">
        <div class="stat-card">
            <h2>Total Guards</h2>
            <p><?= $totalGuards; ?></p>
        </div>
        <div class="stat-card">
            <h2>Total Clients</h2>
            <p><?= $totalClients; ?></p>
        </div>
        <div class="stat-card">
            <h2>Incident Reports</h2>
            <p><?= $totalIncidents; ?></p>
        </div>
        <div class="stat-card">
            <h2>Schedules Posted</h2>
            <p><?= $totalSchedules; ?></p>
        </div>
        <div class="stat-card">
            <h2>Active Sites Today</h2>
            <p><?= $activeSites; ?></p>
        </div>
        
        <div class="stat-card">
            <h2>Recent Logins (24h)</h2>
            <p><?= $recentLogins; ?></p>
        </div>
    </div>

    <!-- Recent Login Activity Details -->
    <div class="recent-activity">
        <div class="activity-header">
            <h2>Recent Login Activity</h2>
            <div class="activity-stats">
                <span class="stat-badge">
                    <i class="stat-icon">👥</i>
                    <span class="stat-text">Last 24 Hours</span>
                </span>
            </div>
        </div>
        
        <div class="activity-table-container">
            <table class="activity-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Login Time</th>
                        <th>IP Address</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fetch recent login details
                    $recentLoginsDetailQuery = "SELECT u.full_name, u.role, ll.login_time, ll.ip_address 
                                              FROM login_logs ll 
                                              INNER JOIN users u ON ll.user_id = u.id 
                                              WHERE ll.login_time >= DATE_SUB(NOW(), INTERVAL 24 HOUR) 
                                              ORDER BY ll.login_time DESC 
                                              LIMIT 10";
                    $recentLoginsResult = $conn->query($recentLoginsDetailQuery);
                    
                    if (!$recentLoginsResult) {
                        echo "<tr><td colspan='5' class='error-message'>Error fetching login activity: " . htmlspecialchars($conn->error) . "</td></tr>";
                    } elseif ($recentLoginsResult->num_rows > 0) {
                        while ($login = $recentLoginsResult->fetch_assoc()) {
                            $timeAgo = time() - strtotime($login['login_time']);
                            if ($timeAgo < 300) { // 5 minutes
                                $status = "Active";
                                $statusClass = "status-active";
                            } elseif ($timeAgo < 3600) { // 1 hour
                                $status = "Recent";
                                $statusClass = "status-recent";
                            } else {
                                $status = "Earlier";
                                $statusClass = "status-earlier";
                            }
                            
                            echo "<tr class='activity-row'>";
                            echo "<td class='user-cell'>";
                            echo "<div class='user-name'>" . htmlspecialchars($login['full_name']) . "</div>";
                            echo "<div class='user-role-text'>" . htmlspecialchars(ucfirst($login['role'])) . " User</div>";
                            echo "</td>";
                            echo "<td class='role-cell'><span class='role-badge role-" . $login['role'] . "'>" . htmlspecialchars(ucfirst($login['role'])) . "</span></td>";
                            echo "<td class='time-cell'>";
                            echo "<div class='time-info'>";
                            echo "<div class='time-main'>" . date('M j, g:i A', strtotime($login['login_time'])) . "</div>";
                            echo "<div class='time-ago'>" . ($timeAgo < 60 ? "Just now" : ($timeAgo < 3600 ? floor($timeAgo / 60) . " min ago" : floor($timeAgo / 3600) . " hours ago")) . "</div>";
                            echo "</div>";
                            echo "</td>";
                            echo "<td class='ip-cell'><code class='ip-code'>" . htmlspecialchars($login['ip_address'] ?? 'N/A') . "</code></td>";
                            echo "<td class='status-cell'><span class='status-badge " . $statusClass . "'>" . $status . "</span></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='no-activity'>No recent login activity</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
