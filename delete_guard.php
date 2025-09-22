<?php
require_once 'session_manager.php';
require_once 'db_connect.php';

// Only admins can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: manage_guards.php");
    exit();
}

$guard_id = $_GET['id'];

// Start transaction for safe deletion
$conn->begin_transaction();

try {
    // Delete from schedules first (due to foreign key)
    $stmt = $conn->prepare("DELETE FROM schedules WHERE guard_id = ?");
    $stmt->bind_param("i", $guard_id);
    $stmt->execute();
    $stmt->close();
    
    // Delete from incidents
    $stmt = $conn->prepare("DELETE FROM incidents WHERE guard_id = ?");
    $stmt->bind_param("i", $guard_id);
    $stmt->execute();
    $stmt->close();
    
    // Delete from guards table
    $stmt = $conn->prepare("DELETE FROM guards WHERE guard_id = ?");
    $stmt->bind_param("i", $guard_id);
    $stmt->execute();
    $stmt->close();
    
    // Finally delete from users table
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $guard_id);
    $stmt->execute();
    $stmt->close();
    
    $conn->commit();
    
    // Redirect with success message
    header("Location: manage_guards.php?message=Guard+deleted+successfully");
    exit();
    
} catch (Exception $e) {
    $conn->rollback();
    
    // Redirect with error message
    header("Location: manage_guards.php?error=Failed+to+delete+guard:+".urlencode($e->getMessage()));
    exit();
}
?>
