<?php
require_once 'session_manager.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'db_connect.php';

    $username = $_POST['username'];
    $password = $_POST['password'];
    $ip_address = $_SERVER['REMOTE_ADDR'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            // Log successful login
            $logStmt = $conn->prepare("
                INSERT INTO login_logs (user_id, ip_address)
                VALUES (?, ?)
            ");
            $logStmt->bind_param("is", $user['id'], $ip_address);
            if (!$logStmt->execute()) {
                // Log error but don't stop login process
                error_log("Failed to log login for user ID: " . $user['id']);
            }

            // Redirect based on role
            switch ($user['role']) {
                case 'admin':
                    header("Location: admin_dashboard.php");
                    break;
                case 'guard':
                    header("Location: guard_dashboard.php");
                    break;
                case 'client':
                    header("Location: client_dashboard.php");
                    break;
                default:
                    $error = "Unknown role.";
            }
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - UrbanEye</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        
        .login-container {
            background-color: #ffffff;
            padding: 40px 30px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        
        .login-container h2 {
            margin-bottom: 20px;
            color: #333;
        }
        
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-top: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        
        input:focus {
            border-color: #667eea;
            outline: none;
        }
        
        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: 2px solid #667eea;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
            background: linear-gradient(135deg, #5a6fd8, #6a4190);
        }
        
        /* Mobile Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 20px;
                height: auto;
                min-height: 100vh;
            }
            
            .login-container {
                padding: 30px 20px;
                margin: 20px 0;
                max-width: 100%;
                border-radius: 8px;
            }
            
            .login-container h2 {
                font-size: 1.8rem;
                margin-bottom: 25px;
            }
            
            input[type="text"],
            input[type="password"] {
                padding: 15px;
                margin-top: 15px;
                font-size: 16px; /* Prevents zoom on iOS */
            }
            
            button {
                padding: 15px;
                margin-top: 25px;
                font-size: 16px;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 15px;
            }
            
            .login-container {
                padding: 25px 15px;
                margin: 15px 0;
            }
            
            .login-container h2 {
                font-size: 1.6rem;
                margin-bottom: 20px;
            }
            
            input[type="text"],
            input[type="password"] {
                padding: 12px;
                margin-top: 12px;
            }
            
            button {
                padding: 12px;
                margin-top: 20px;
            }
        }
        
        /* Tablet Responsive Design */
        @media (min-width: 769px) and (max-width: 1024px) {
            .login-container {
                padding: 35px 25px;
                max-width: 450px;
            }
        }
        
        /* Large Screen Optimization */
        @media (min-width: 1025px) {
            .login-container {
                max-width: 450px;
            }
        }
    </style>
</head>
<body>
<div class="login-container">
    <h2>UrbanEye</h2>
    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST" action="">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>