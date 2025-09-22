<?php
require_once 'session_manager.php';
require_once 'db_connect.php';

// Ensure only admins can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle Add Schedule
if (isset($_POST['add_schedule'])) {
    $guard_id = $_POST['guard_id'];
    $week_day = $_POST['week_day'];
    $shift_start = $_POST['shift_start'];
    $shift_end = $_POST['shift_end'];
    $post = $_POST['post'];
    $stmt = $conn->prepare("INSERT INTO schedules (guard_id, week_day, shift_start, shift_end, post) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $guard_id, $week_day, $shift_start, $shift_end, $post);
    if ($stmt->execute()) {
        $message = "Schedule added successfully.";
    } else {
        $error = "Failed to add schedule.";
    }
    $stmt->close();
}

// Handle Delete Schedule
if (isset($_GET['delete'])) {
    $schedule_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM schedules WHERE schedule_id = ?");
    $stmt->bind_param("i", $schedule_id);
    if ($stmt->execute()) {
        $message = "Schedule deleted successfully.";
    } else {
        $error = "Failed to delete schedule.";
    }
    $stmt->close();
}

// Handle Update Schedule
if (isset($_POST['update_schedule'])) {
    $schedule_id = $_POST['id'];
    $guard_id = $_POST['guard_id'];
    $week_day = $_POST['week_day'];
    $shift_start = $_POST['shift_start'];
    $shift_end = $_POST['shift_end'];
    $post = $_POST['post'];
    $stmt = $conn->prepare("UPDATE schedules SET guard_id=?, week_day=?, shift_start=?, shift_end=?, post=? WHERE schedule_id=?");
    $stmt->bind_param("issssi", $guard_id, $week_day, $shift_start, $shift_end, $post, $schedule_id);
    if ($stmt->execute()) {
        $message = "Schedule updated successfully.";
    } else {
        $error = "Failed to update schedule.";
    }
    $stmt->close();
}

// Fetch all schedules
$schedules = $conn->query("SELECT schedules.*, users.full_name FROM schedules JOIN users ON schedules.guard_id = users.id WHERE users.role='guard' ORDER BY FIELD(schedules.week_day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')");
$guards = $conn->query("SELECT id, full_name FROM users WHERE role='guard'");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Schedules - UrbanEye</title>
    <link rel="stylesheet" href="manage_schedules.css">

    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { 
            background: linear-gradient(135deg, #2c3e50, #34495e); 
            color: white; 
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }
        form { margin: 0; }
        
        /* Mobile Responsive Design */
        @media (max-width: 768px) {
            body { 
                margin: 15px; 
                font-size: 14px;
            }
            
            h2 { 
                font-size: 1.5rem; 
                text-align: center;
            }
            
            table { 
                font-size: 14px;
                overflow-x: auto;
                display: block;
                white-space: nowrap;
            }
            
            table thead,
            table tbody,
            table tr {
                display: block;
            }
            
            table th, 
            table td { 
                display: block;
                text-align: left;
                padding: 8px 10px; 
                border: 1px solid #ccc; 
                white-space: normal;
            }
            
            table th {
                background: linear-gradient(135deg, #2c3e50, #34495e) !important;
                color: white !important;
                font-weight: 600;
                text-transform: uppercase;
                font-size: 11px;
                letter-spacing: 0.5px;
                position: sticky;
                top: 0;
            }
            
            table td:before {
                content: attr(data-label);
                font-weight: bold;
                display: block;
                margin-bottom: 5px;
                color: #666;
                font-size: 10px;
                text-transform: uppercase;
            }
            
            table td input[type="text"],
            table td select {
                width: 100%;
                padding: 6px;
                font-size: 14px;
            }
            
            table td button {
                padding: 6px 10px;
                font-size: 12px;
                margin: 2px;
            }
        }
        
        @media (max-width: 480px) {
            body { 
                margin: 10px; 
            }
            
            h2 { 
                font-size: 1.3rem; 
            }
            
            table { 
                font-size: 12px;
            }
            
            table th, 
            table td { 
                padding: 6px 8px; 
                font-size: 11px;
            }
            
            table th {
                font-size: 10px;
            }
            
            table td input[type="text"],
            table td select {
                padding: 4px;
                font-size: 12px;
            }
            
            table td button {
                padding: 4px 8px;
                font-size: 11px;
            }
        }
        
        /* Tablet Responsive Design */
        @media (min-width: 769px) and (max-width: 1024px) {
            body { 
                margin: 25px; 
            }
            
            table { 
                font-size: 15px;
            }
        }
        
        /* Large Screen Optimization */
        @media (min-width: 1025px) {
            table td input[type="text"]:focus,
            table td select:focus {
                border-color: #667eea;
                box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.1);
                transition: all 0.3s ease;
            }
            
            table td button:hover {
                background: #2980b9;
                transform: translateY(-1px);
                transition: all 0.3s ease;
            }
        }
    </style>
</head>
<body>


<div style="position: relative; text-align: center; margin-bottom: 20px;">
    <h2>Manage Schedules</h2>
    <a href="admin_dashboard.php" style="position: absolute; right: 0; top: 50%; transform: translateY(-50%); background: linear-gradient(135deg, #667eea, #764ba2); color: white; text-decoration: none; font-weight: 500; padding: 8px 16px; border: 2px solid #667eea; border-radius: 4px; display: inline-block;">
        ← Back to Dashboard
    </a>
</div>

<?php if (isset($message)): ?>
    <div style="color: green; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 20px;">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div style="color: red; padding: 10px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 4px; margin-bottom: 20px;">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<h3>Add Schedule</h3>
<form method="POST">
    <label>Guard:</label>
    <select name="guard_id" required>
        <?php while ($g = $guards->fetch_assoc()): ?>
            <option value="<?= $g['id'] ?>"><?= $g['full_name'] ?></option>
        <?php endwhile; ?>
    </select>
    <label>Day:</label>
    <select name="week_day" required>
        <option value="Monday">Monday</option>
        <option value="Tuesday">Tuesday</option>
        <option value="Wednesday">Wednesday</option>
        <option value="Thursday">Thursday</option>
        <option value="Friday">Friday</option>
        <option value="Saturday">Saturday</option>
        <option value="Sunday">Sunday</option>
    </select>
    <label>Shift Start:</label>
    <input type="time" name="shift_start" required>
    <label>Shift End:</label>
    <input type="time" name="shift_end" required>
    <label>Post:</label>
    <input type="text" name="post" required>
    <button type="submit" name="add_schedule">Add</button>
</form>

<h3>Schedules List</h3>
<table>
    <tr>
        <th>Guard</th>
        <th>Day</th>
        <th>Shift Start</th>
        <th>Shift End</th>
        <th>Post</th>
        <th>Actions</th>
    </tr>
    <?php while ($row = $schedules->fetch_assoc()): ?>
        <tr>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $row['schedule_id'] ?>">
            <td><input type="text" name="guard_name" value="<?= $row['full_name'] ?>" readonly></td>
            <td>
                <select name="week_day" required>
                    <option value="Monday" <?= ($row['week_day'] == 'Monday') ? 'selected' : '' ?>>Monday</option>
                    <option value="Tuesday" <?= ($row['week_day'] == 'Tuesday') ? 'selected' : '' ?>>Tuesday</option>
                    <option value="Wednesday" <?= ($row['week_day'] == 'Wednesday') ? 'selected' : '' ?>>Wednesday</option>
                    <option value="Thursday" <?= ($row['week_day'] == 'Thursday') ? 'selected' : '' ?>>Thursday</option>
                    <option value="Friday" <?= ($row['week_day'] == 'Friday') ? 'selected' : '' ?>>Friday</option>
                    <option value="Saturday" <?= ($row['week_day'] == 'Saturday') ? 'selected' : '' ?>>Saturday</option>
                    <option value="Sunday" <?= ($row['week_day'] == 'Sunday') ? 'selected' : '' ?>>Sunday</option>
                </select>
            </td>
            <td><input type="time" name="shift_start" value="<?= $row['shift_start'] ?>" required></td>
            <td><input type="time" name="shift_end" value="<?= $row['shift_end'] ?>" required></td>
            <td><input type="text" name="post" value="<?= $row['post'] ?>" required></td>
            <td>
                <button type="submit" name="update_schedule">Update</button>
                <a href="?delete=<?= $row['schedule_id'] ?>" onclick="return confirm('Delete this schedule?')">Delete</a>
                <input type="hidden" name="guard_id" value="<?= $row['guard_id'] ?>">
            </td>
        </form>
        </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
