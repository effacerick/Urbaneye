<?php
require_once 'session_manager.php';
require_once 'db_connect.php';

// Check if user is logged in and has role 'guard'
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guard') {
    header("Location: login.php");
    exit();
}

$guard_id = $_SESSION['user_id'];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $location = trim($_POST['location']);
    $incident_time = date('Y-m-d H:i:s');

    if (!empty($title) && !empty($description) && !empty($location)) {
        $stmt = $conn->prepare("INSERT INTO incidents (title, description, location, incident_time, guard_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $title, $description, $location, $incident_time, $guard_id);

        if ($stmt->execute()) {
            $message = "Incident reported successfully.";
        } else {
            $message = "Error reporting incident: " . $conn->error;
        }

        $stmt->close();
    } else {
        $message = "All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Incident - UrbanEye</title>
    <link rel="stylesheet" href="incidents.css">
</head>
<body>

    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <div style="position: relative; text-align: center;">
                <h2>Report an Incident</h2>
                <a href="guard_dashboard.php" style="position: absolute; right: 0; top: 50%; transform: translateY(-50%); background: linear-gradient(135deg, #667eea, #764ba2); color: white; text-decoration: none; font-weight: 500; padding: 8px 16px; border: none; border-radius: 8px; display: inline-block; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3); transition: all 0.3s ease;">
                    ← Back to Dashboard
                </a>
                <p>Report security incidents, suspicious activities, or any other security-related events that require attention.</p>
            </div>
        </div>

        <!-- Success/Error Messages -->
        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, 'successfully') !== false ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <!-- Incident Report Form -->
        <div class="incident-form">
            <h3 class="form-title">New Incident Report</h3>
            <form method="POST" action="incidents.php">
                <div class="form-group">
                    <label for="title">Incident Title</label>
                    <input type="text" name="title" id="title" placeholder="Brief description of the incident" required>
                </div>

                <div class="form-group">
                    <label for="description">Detailed Description</label>
                    <textarea name="description" id="description" rows="5" placeholder="Provide a detailed description of what happened, when it occurred, and any other relevant details" required></textarea>
                </div>

                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" name="location" id="location" placeholder="Specific location where the incident occurred" required>
                </div>

                <button type="submit" class="submit-btn">Submit Incident Report</button>
            </form>
        </div>

        <!-- Recent Incidents Section -->
        <div class="recent-incidents">
            <h3 class="section-title">Recent Incidents</h3>
            
            <?php
            // Fetch recent incidents for this guard
            $stmt = $conn->prepare("SELECT title, description, location, incident_time, submitted_at FROM incidents WHERE guard_id = ? ORDER BY submitted_at DESC LIMIT 10");
            $stmt->bind_param("i", $guard_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0):
            ?>
                <table class="incidents-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Location</th>
                            <th>Date Reported</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><?php echo htmlspecialchars(substr($row['description'], 0, 100)) . (strlen($row['description']) > 100 ? '...' : ''); ?></td>
                                <td><?php echo htmlspecialchars($row['location']); ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($row['submitted_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <h3>No incidents reported yet</h3>
                    <p>When you report incidents, they will appear here for easy reference.</p>
                </div>
            <?php endif; ?>
            <?php $stmt->close(); ?>
        </div>
    </div>

</body>
</html>
