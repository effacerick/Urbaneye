<?php
require_once 'session_manager.php';

// Only guards should access this page
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'guard') {
    header("Location: login.php");
    exit();
}

require_once 'db_connect.php';

$full_name = $_SESSION['full_name'] ?? '';
if ($full_name === '') {
    $stmt = $conn->prepare("SELECT full_name FROM users WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $stmt->bind_result($db_full_name);
    if ($stmt->fetch()) {
        $full_name = $db_full_name;
        $_SESSION['full_name'] = $full_name; // cache it
    }
    $stmt->close();
}

//initials (handles single/multi-word names & extra spaces)
function ue_initials(string $name): string {
    $name = trim(preg_replace('/\s+/', ' ', $name));
    if ($name === '') return 'GU'; // fallback for "Guard User"
    $parts = explode(' ', $name);
    $first = $parts[0];
    $last  = end($parts);
    
    if (function_exists('mb_substr')) {
        $i1 = mb_substr($first, 0, 1, 'UTF-8');
        $i2 = mb_substr($last,  0, 1, 'UTF-8');
    } else {
        $i1 = substr($first, 0, 1);
        $i2 = substr($last,  0, 1);
    }
    return strtoupper($i1 . $i2);
}

$initials = ue_initials($full_name);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guard Dashboard - UrbanEye</title>
    <link rel="stylesheet" href="guard_dashboard.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-left">
            <span class="logo">UrbanEye</span>
            <a href="guard_dashboard.php">Dashboard</a>
            <a href="incidents.php">Incidents</a>
            <a href="view_schedule.php">Schedule</a>
        </div>
        <div class="nav-right">
            <div class="profile-dropdown" id="profileDropdown">
                <div class="profile-icon" onclick="toggleDropdown()">
                    <?php echo $initials; ?>
                </div>
                <div class="profile-info" id="profileInfo">
                    <span><?php echo $full_name; ?></span>
                    <ul>
                        <li><a href="guard_profile.php">View Profile</a></li>
                        <li><a href="logout.php">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <main>
            <div class="dashboard-section">
                 <h2>Reported Incidents</h2>

                 <table class="incident-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Location</th>
                            <th>Incident Time</th>
                            <th>Reported On</th>
                        </tr>
                    </thead>
                    <tbody>
        <?php
        $guard_id = $_SESSION['user_id'];
        $stmt = $conn->prepare("SELECT incident_id, title, description, location, incident_time, submitted_at FROM incidents WHERE guard_id = ? ORDER BY submitted_at DESC");
        $stmt->bind_param("i", $guard_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        ?>
            <tr>
                <td><?php echo $row['incident_id']; ?></td>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td><?php echo htmlspecialchars(substr($row['description'], 0, 100)) . (strlen($row['description']) > 100 ? '...' : ''); ?></td>
                <td><?php echo htmlspecialchars($row['location']); ?></td>
                <td><?php echo date('M d, Y H:i', strtotime($row['incident_time'])); ?></td>
                <td><?php echo date('M d, Y H:i', strtotime($row['submitted_at'])); ?></td>
            </tr>
        <?php 
            endwhile;
        else:
        ?>
            <tr><td colspan="6">No incidents reported yet.</td></tr>
        <?php 
        endif;
        $stmt->close();
        ?>
                    </tbody>
    </table>
</div>
        <section class="dashboard-section">
            <h2>Weekly Schedule</h2>
            <table>
                <tr><th>Day</th><th>Shift</th><th>Post</th></tr>
                
                <?php
                // Fetch the guard's schedule from the database
                $schedule_stmt = $conn->prepare("SELECT week_day, shift_start, shift_end, post FROM schedules WHERE guard_id = ? ORDER BY FIELD(week_day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')");
                $schedule_stmt->bind_param("i", $guard_id);
                $schedule_stmt->execute();
                $schedule_result = $schedule_stmt->get_result();

                if ($schedule_result->num_rows > 0):
                    while ($schedule_row = $schedule_result->fetch_assoc()):
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($schedule_row['week_day']); ?></td>
                        <td><?php echo htmlspecialchars($schedule_row['shift_start'] . ' - ' . $schedule_row['shift_end']); ?></td>
                        <td><?php echo htmlspecialchars($schedule_row['post']); ?></td>
                    </tr>
                <?php 
                    endwhile;
                else:
                ?>
                    <tr><td colspan="3">No schedule assigned for this week.</td></tr>
                <?php 
                endif;
                $schedule_stmt->close();
                ?>
            </table>
        </section>
    </main>
    <script>
        function toggleDropdown() {
            document.getElementById('profileInfo').classList.toggle('show');
        }
        window.onclick = function(event) {
            if (!event.target.matches('.profile-icon')) {
                var dropdowns = document.getElementsByClassName("profile-info");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }
    </script>
</body>
</html>