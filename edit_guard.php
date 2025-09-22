<?php
require_once 'session_manager.php';
require_once 'db_connect.php';

// Only admins can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";
$error = "";

if (!isset($_GET['id'])) {
    header("Location: manage_guards.php");
    exit();
}

$guard_id = $_GET['id'];

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $national_id = trim($_POST['national_id']);
    $address = trim($_POST['address']);

    if (empty($full_name) || empty($username) || empty($email)) {
        $error = "Required fields cannot be empty.";
    } else {
        // Check if username/email exists for other users
        $checkStmt = $conn->prepare("SELECT * FROM users WHERE (username = ? OR email = ?) AND id != ?");
        $checkStmt->bind_param("ssi", $username, $email, $guard_id);
        $checkStmt->execute();
        $result = $checkStmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Username or Email already exists!";
        } else {
            // Start transaction
            $conn->begin_transaction();
            
            try {
                // Update users table
                $stmt = $conn->prepare("UPDATE users SET full_name = ?, username = ?, email = ? WHERE id = ?");
                $stmt->bind_param("sssi", $full_name, $username, $email, $guard_id);
                $stmt->execute();
                $stmt->close();

                // Split first and last name
                $name_parts = explode(" ", $full_name, 2);
                $first_name = $name_parts[0];
                $last_name = isset($name_parts[1]) ? $name_parts[1] : "";

                // Update guards table
                $stmt2 = $conn->prepare("UPDATE guards SET first_name = ?, last_name = ?, phone = ?, national_id = ?, address = ? WHERE guard_id = ?");
                $stmt2->bind_param("sssssi", $first_name, $last_name, $phone, $national_id, $address, $guard_id);
                $stmt2->execute();
                $stmt2->close();

                $conn->commit();
                $message = "Guard updated successfully.";
            } catch (Exception $e) {
                $conn->rollback();
                $error = "Failed to update guard: " . $e->getMessage();
            }
        }
        $checkStmt->close();
    }
}

// Fetch guard data
$stmt = $conn->prepare("SELECT u.full_name, u.username, u.email, g.phone, g.national_id, g.address 
                        FROM users u 
                        JOIN guards g ON u.id = g.guard_id 
                        WHERE u.id = ?");
$stmt->bind_param("i", $guard_id);
$stmt->execute();
$result = $stmt->get_result();
$guard = $result->fetch_assoc();
$stmt->close();

if (!$guard) {
    header("Location: manage_guards.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Guard - UrbanEye</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .form-container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
        }
        
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .form-group textarea {
            height: 80px;
            resize: vertical;
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        /* Mobile Responsive Design */
        @media (max-width: 768px) {
            .form-container {
                margin: 20px auto;
                padding: 25px;
            }
            
            h2 {
                font-size: 1.5rem;
                margin-bottom: 20px;
            }
            
            .back-link {
                padding: 8px 16px;
                font-size: 14px;
            }
            
            .form-group {
                margin-bottom: 18px;
            }
            
            .form-group label {
                font-size: 0.95rem;
                margin-bottom: 6px;
            }
            
            .form-group input, .form-group textarea {
                padding: 12px;
                font-size: 16px; /* Prevents zoom on iOS */
            }
            
            .btn-group {
                flex-direction: column;
                gap: 10px;
                margin-top: 20px;
            }
            
            .btn-secondary {
                text-align: center;
                padding: 12px 20px;
            }
        }
        
        @media (max-width: 480px) {
            .form-container {
                margin: 15px auto;
                padding: 20px;
            }
            
            h2 {
                font-size: 1.3rem;
                margin-bottom: 18px;
            }
            
            .back-link {
                padding: 6px 12px;
                font-size: 13px;
            }
            
            .form-group {
                margin-bottom: 15px;
            }
            
            .form-group label {
                font-size: 0.9rem;
            }
            
            .form-group input, .form-group textarea {
                padding: 10px;
                font-size: 14px;
            }
            
            .btn-group {
                margin-top: 18px;
            }
        }
        
        /* Tablet Responsive Design */
        @media (min-width: 769px) and (max-width: 1024px) {
            .form-container {
                margin: 30px auto;
                padding: 30px;
                max-width: 700px;
            }
        }
        
        /* Large Screen Optimization */
        @media (min-width: 1025px) {
            .form-container {
                max-width: 700px;
            }
            
            .form-group input:focus, .form-group textarea:focus {
                border-color: #667eea;
                box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.1);
                transition: all 0.3s ease;
            }
            
            button:hover {
                background: #0056b3;
                transform: translateY(-1px);
                transition: all 0.3s ease;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <a href="manage_guards.php" class="back-link">← Back to Manage Guards</a>
        
        <h2>Edit Guard</h2>
        
        <?php if ($message): ?>
            <div class="message success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="message error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="full_name">Full Name *</label>
                <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($guard['full_name']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="username">Username *</label>
                <input type="text" id="username" name="username" value="<?= htmlspecialchars($guard['username']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($guard['email']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($guard['phone'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="national_id">National ID</label>
                <input type="text" id="national_id" name="national_id" value="<?= htmlspecialchars($guard['national_id'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address"><?= htmlspecialchars($guard['address'] ?? '') ?></textarea>
            </div>
            
            <div class="btn-group">
                <button type="submit">Update Guard</button>
                <a href="manage_guards.php" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
