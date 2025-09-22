<?php
require_once 'session_manager.php';
require_once 'db_connect.php';

// Only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all guards
$guards_sql = "SELECT id, full_name FROM users WHERE role = 'guard'";
$guards_result = $conn->query($guards_sql);

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $guard_id = $_POST['guard_id'];
    $day = $_POST['day'];
    $shift_start = $_POST['shift_start'];
    $shift_end = $_POST['shift_end'];
    $location = $_POST['location'];

    $insert_sql = "INSERT INTO schedules (guard_id, week_day, shift_start, shift_end, post)
                   VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($insert_sql);
    $stmt->bind_param("issss", $guard_id, $day, $shift_start, $shift_end, $location);

    if ($stmt->execute()) {
        $message = "Schedule assigned successfully.";
    } else {
        $message = "Error assigning schedule: " . $conn->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Schedule - UrbanEye Admin</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f4f4;
            padding: 40px;
        }
        .form-container {
            background: #fff;
            padding: 30px;
            max-width: 600px;
            margin: auto;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
        }
        select, input[type="text"], input[type="time"] {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            margin-top: 20px;
            padding: 12px 20px;
            width: 100%;
            background: #004880;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }
        .message {
            margin-top: 15px;
            color: green;
            text-align: center;
        }
        
        /* Mobile Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 20px;
            }
            
            .form-container {
                padding: 25px;
                margin: 20px auto;
            }
            
            h2 {
                font-size: 1.5rem;
                margin-bottom: 20px;
            }
            
            label {
                margin-top: 12px;
                font-size: 0.95rem;
            }
            
            select, input[type="text"], input[type="time"] {
                padding: 12px;
                margin-top: 8px;
                font-size: 16px; /* Prevents zoom on iOS */
            }
            
            button {
                padding: 15px 20px;
                font-size: 16px;
                margin-top: 25px;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 15px;
            }
            
            .form-container {
                padding: 20px;
                margin: 15px auto;
            }
            
            h2 {
                font-size: 1.3rem;
                margin-bottom: 18px;
            }
            
            label {
                margin-top: 10px;
                font-size: 0.9rem;
            }
            
            select, input[type="text"], input[type="time"] {
                padding: 10px;
                margin-top: 6px;
                font-size: 14px;
            }
            
            button {
                padding: 12px 18px;
                font-size: 15px;
                margin-top: 20px;
            }
        }
        
        /* Tablet Responsive Design */
        @media (min-width: 769px) and (max-width: 1024px) {
            body {
                padding: 30px;
            }
            
            .form-container {
                padding: 35px;
                max-width: 700px;
            }
        }
        
        /* Large Screen Optimization */
        @media (min-width: 1025px) {
            .form-container {
                max-width: 700px;
            }
            
            select:focus, input[type="text"]:focus, input[type="time"]:focus {
                border-color: #667eea;
                box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.1);
                transition: all 0.3s ease;
            }
            
            button:hover {
                background: #003366;
                transform: translateY(-1px);
                transition: all 0.3s ease;
            }
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Assign Weekly Schedule</h2>
    <?php if ($message): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <label for="guard_id">Select Guard:</label>
        <select name="guard_id" id="guard_id" required>
            <option value="">-- Select Guard --</option>
            <?php while ($row = $guards_result->fetch_assoc()): ?>
                <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['full_name']) ?></option>
            <?php endwhile; ?>
        </select>

        <label for="day">Day of Week:</label>
        <select name="day" id="day" required>
            <option value="">-- Select Day --</option>
            <option>Monday</option>
            <option>Tuesday</option>
            <option>Wednesday</option>
            <option>Thursday</option>
            <option>Friday</option>
            <option>Saturday</option>
            <option>Sunday</option>
        </select>

        <label for="shift_start">Shift Start:</label>
        <input type="time" name="shift_start" id="shift_start" required>

        <label for="shift_end">Shift End:</label>
        <input type="time" name="shift_end" id="shift_end" required>

        <label for="location">Location (Post):</label>
        <input type="text" name="location" id="location" required>

        <button type="submit">Assign Schedule</button>
    </form>
</div>

</body>
</html>
