<?php
require_once 'session_manager.php';
require_once 'db_connect.php';

// Check if user is logged in and is a guard
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guard') {
    header("Location: login.php");
    exit();
}

$guard_id = $_SESSION['user_id'];
$guard_name = $_SESSION['full_name'];

// Fetch the guard's schedule from the database
$sql = "SELECT week_day, shift_start, shift_end, post
        FROM schedules 
        WHERE guard_id = ? 
        ORDER BY FIELD(week_day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $guard_id);
$stmt->execute();
$result = $stmt->get_result();

$schedules = [];
while ($row = $result->fetch_assoc()) {
    $schedules[] = $row;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guard Schedule - UrbanEye</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f3f3f3;
            margin: 0;
            padding: 0;
        }
        .container {
            margin: 50px auto;
            width: 80%;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 500;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        
        /* Mobile Responsive Design */
        @media (max-width: 768px) {
            .container {
                margin: 20px auto;
                width: 95%;
                padding: 20px;
            }
            
            h2 {
                font-size: 1.5rem;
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
            
            .back-link {
                width: 100%;
                text-align: center;
                margin-top: 15px;
                padding: 12px 20px;
                font-size: 14px;
            }
        }
        
        @media (max-width: 480px) {
            .container {
                margin: 15px auto;
                width: 98%;
                padding: 15px;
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
            
            .back-link {
                padding: 10px 16px;
                font-size: 13px;
            }
        }
        
        /* Tablet Responsive Design */
        @media (min-width: 769px) and (max-width: 1024px) {
            .container {
                width: 90%;
                padding: 25px;
            }
            
            table {
                font-size: 15px;
            }
        }
        
        /* Large Screen Optimization */
        @media (min-width: 1025px) {
            .container {
                max-width: 1000px;
            }
            
            table {
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            }
            
            tr:hover {
                background-color: #f0f0f0;
                transition: background-color 0.3s ease;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><?= htmlspecialchars($guard_name) ?>'s Weekly Schedule</h2>

        <?php if (count($schedules) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Shift Start</th>
                        <th>Shift End</th>
                        <th>Post</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($schedules as $schedule): ?>
                        <tr>
                            <td><?= htmlspecialchars($schedule['week_day']) ?></td>
                            <td><?= htmlspecialchars($schedule['shift_start']) ?></td>
                            <td><?= htmlspecialchars($schedule['shift_end']) ?></td>
                            <td><?= htmlspecialchars($schedule['post']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No schedule assigned yet.</p>
        <?php endif; ?>

        <a class="back-link" href="guard_dashboard.php">← Back to Dashboard</a>
    </div>
</body>
</html>
