<?php
require_once 'session_manager.php';
require_once 'db_connect.php';

// Only clients can access this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: login.php");
    exit();
}

$client_id = $_SESSION['user_id'];
$message = "";

// Fetch client profile
$sql = "SELECT c.*, u.full_name, u.email FROM clients c JOIN users u ON c.client_id = u.id WHERE c.client_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $client_id);
$stmt->execute();
$result = $stmt->get_result();
$client = $result->fetch_assoc();
$stmt->close();

// Fetch client's sites
$sites_sql = "SELECT * FROM sites WHERE client_id = ?";
$sites_stmt = $conn->prepare($sites_sql);
$sites_stmt->bind_param("i", $client_id);
$sites_stmt->execute();
$sites_result = $sites_stmt->get_result();
$sites_stmt->close();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard - UrbanEye</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .dashboard-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        

        
        .section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .section h3 {
            color: #2c3e50;
            margin-bottom: 20px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        
        .nav-menu {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .nav-menu a {
            display: inline-block;
            margin: 5px 10px;
            padding: 10px 20px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        
        .nav-menu a:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        /* Mobile Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .dashboard-header {
                padding: 25px 20px;
                margin-bottom: 25px;
            }
            
            .dashboard-header h1 {
                font-size: 1.8rem;
                margin-bottom: 10px;
            }
            
            .dashboard-header p {
                font-size: 1rem;
            }
            
            .nav-menu {
                padding: 20px 15px;
                margin-bottom: 25px;
                text-align: center;
            }
            
            .nav-menu a {
                display: block;
                margin: 8px 0;
                padding: 12px 20px;
                font-size: 14px;
            }
            
            .section {
                padding: 20px;
                margin-bottom: 25px;
            }
            
            .section h3 {
                font-size: 1.3rem;
                margin-bottom: 15px;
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
                border-bottom: 1px solid #e0e0e0;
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
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 10px;
            }
            
            .dashboard-header {
                padding: 20px 15px;
                margin-bottom: 20px;
            }
            
            .dashboard-header h1 {
                font-size: 1.5rem;
            }
            
            .dashboard-header p {
                font-size: 0.9rem;
            }
            
            .nav-menu {
                padding: 15px 10px;
                margin-bottom: 20px;
            }
            
            .nav-menu a {
                padding: 10px 16px;
                font-size: 13px;
            }
            
            .section {
                padding: 15px;
                margin-bottom: 20px;
            }
            
            .section h3 {
                font-size: 1.2rem;
                margin-bottom: 12px;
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
        }
        
        /* Tablet Responsive Design */
        @media (min-width: 769px) and (max-width: 1024px) {
            .container {
                padding: 25px;
            }
            
            .dashboard-header {
                padding: 35px 30px;
            }
            
            .section {
                padding: 30px;
            }
        }
        
        /* Large Screen Optimization */
        @media (min-width: 1025px) {
            .container {
                max-width: 1200px;
            }
            
            .nav-menu a:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            }
            
            table tr:hover {
                background-color: #f8f9fa;
                transition: background-color 0.3s ease;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="dashboard-header">
            <h1>Welcome, <?= htmlspecialchars($client['full_name'] ?? 'Client') ?>!</h1>
            <p>Client Dashboard - UrbanEye Security Services</p>
        </div>
        
        <div class="nav-menu">
            <a href="client_dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </div>
        
        <div class="section">
            <h3>Your Sites</h3>
            <?php if ($sites_result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Site Name</th>
                            <th>Location</th>
                            <th>Contact Number</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($site = $sites_result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($site['site_name']) ?></td>
                                <td><?= htmlspecialchars($site['site_location']) ?></td>
                                <td><?= htmlspecialchars($site['contact_number']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No sites assigned yet.</p>
            <?php endif; ?>
        </div>
        
        <div class="section">
            <h3>Profile Information</h3>
            <table>
                <tr>
                    <td><strong>Full Name:</strong></td>
                    <td><?= htmlspecialchars($client['full_name'] ?? 'N/A') ?></td>
                </tr>
                <tr>
                    <td><strong>Email:</strong></td>
                    <td><?= htmlspecialchars($client['email'] ?? 'N/A') ?></td>
                </tr>
                <tr>
                    <td><strong>Company:</strong></td>
                    <td><?= htmlspecialchars($client['company_name'] ?? 'N/A') ?></td>
                </tr>
                <tr>
                    <td><strong>Contact Person:</strong></td>
                    <td><?= htmlspecialchars($client['contact_person'] ?? 'N/A') ?></td>
                </tr>
                <tr>
                    <td><strong>Phone:</strong></td>
                    <td><?= htmlspecialchars($client['phone'] ?? 'N/A') ?></td>
                </tr>
                <tr>
                    <td><strong>Location:</strong></td>
                    <td><?= htmlspecialchars($client['location'] ?? 'N/A') ?></td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
