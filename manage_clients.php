<?php
require_once 'session_manager.php';
require_once 'db_connect.php';

// Only allow admin access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_dashboard.php");
    exit();
}

// Handle add client
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_client'])) {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $company_name = trim($_POST['company_name']);
    $contact_person = trim($_POST['contact_person']);
    $phone = trim($_POST['phone']);
    $location = trim($_POST['location']);
    
    // Validate required fields
    if (empty($full_name) || empty($email) || empty($company_name) || empty($contact_person) || empty($phone) || empty($location)) {
        $error = "All fields are required.";
    } else {
        // Check if email already exists
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        
        if ($checkResult->num_rows > 0) {
            $error = "Email already exists!";
        } else {
            // Generate unique username from full name
            $username = strtolower(str_replace(' ', '', $full_name));
            $baseUsername = $username;
            $counter = 1;
            
            // Check if username exists and generate unique one
            while (true) {
                $usernameCheck = $conn->prepare("SELECT id FROM users WHERE username = ?");
                $usernameCheck->bind_param("s", $username);
                $usernameCheck->execute();
                $usernameResult = $usernameCheck->get_result();
                
                if ($usernameResult->num_rows == 0) {
                    break; // Username is unique
                }
                
                $username = $baseUsername . $counter;
                $counter++;
                $usernameCheck->close();
            }
            
    $password = password_hash("default123", PASSWORD_DEFAULT);

            $conn->begin_transaction();
            
            try {
                $role = 'client';
                $stmtUser = $conn->prepare("INSERT INTO users (full_name, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
                $stmtUser->bind_param("sssss", $full_name, $username, $email, $password, $role);

    if ($stmtUser->execute()) {
        $client_id = $stmtUser->insert_id;
        $stmtClient = $conn->prepare("INSERT INTO clients (client_id, company_name, contact_person, phone, location) VALUES (?, ?, ?, ?, ?)");
        $stmtClient->bind_param("issss", $client_id, $company_name, $contact_person, $phone, $location);
                    
        if ($stmtClient->execute()) {
                        $conn->commit();
                        header("Location: manage_clients.php?message=" . urlencode("Client added successfully. Username: $username, Password: default123"));
                        exit();
        } else {
                        throw new Exception("Failed to add client details: " . $stmtClient->error);
        }
    } else {
                    throw new Exception("Failed to add client user: " . $stmtUser->error);
                }
            } catch (Exception $e) {
                $conn->rollback();
                $error = $e->getMessage();
            }
        }
        $checkStmt->close();
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $client_id = $_GET['delete'];
    
    $conn->begin_transaction();
    
    try {
        // Check if client has related sites
        $sitesStmt = $conn->prepare("SELECT COUNT(*) as count FROM sites WHERE client_id = ?");
        $sitesStmt->bind_param("i", $client_id);
        $sitesStmt->execute();
        $sitesResult = $sitesStmt->get_result();
        $sitesCount = $sitesResult->fetch_assoc()['count'];
        $sitesStmt->close();
        
        if ($sitesCount > 0) {
            $error = "Cannot delete client. They have {$sitesCount} site(s) assigned. Please reassign or delete the sites first.";
        } else {
        // Delete from clients table first (due to foreign key)
        $stmt = $conn->prepare("DELETE FROM clients WHERE client_id = ?");
        $stmt->bind_param("i", $client_id);
            if (!$stmt->execute()) {
                throw new Exception("Failed to delete client details: " . $stmt->error);
            }
        $stmt->close();
        
        // Then delete from users table
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $client_id);
            if (!$stmt->execute()) {
                throw new Exception("Failed to delete user: " . $stmt->error);
            }
        $stmt->close();
        
        $conn->commit();
            header("Location: manage_clients.php?message=" . urlencode("Client deleted successfully."));
            exit();
        }
    } catch (Exception $e) {
        $conn->rollback();
        $error = $e->getMessage();
    }
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_client'])) {
    $client_id = $_POST['client_id'];
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $company_name = trim($_POST['company_name']);
    $contact_person = trim($_POST['contact_person']);
    $phone = trim($_POST['phone']);
    $location = trim($_POST['location']);

    // Validate required fields
    if (empty($full_name) || empty($email) || empty($company_name) || empty($contact_person) || empty($phone) || empty($location)) {
        $error = "All fields are required.";
    } else {
        // Check if email already exists for other users
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $checkStmt->bind_param("si", $email, $client_id);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        
        if ($checkResult->num_rows > 0) {
            $error = "Email already exists!";
        } else {
    $conn->begin_transaction();
    
    try {
        $stmtUser = $conn->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
        $stmtUser->bind_param("ssi", $full_name, $email, $client_id);
                if (!$stmtUser->execute()) {
                    throw new Exception("Failed to update user: " . $stmtUser->error);
                }
        $stmtUser->close();

        $stmtClient = $conn->prepare("UPDATE clients SET company_name = ?, contact_person = ?, phone = ?, location = ? WHERE client_id = ?");
        $stmtClient->bind_param("ssssi", $company_name, $contact_person, $phone, $location, $client_id);
                if (!$stmtClient->execute()) {
                    throw new Exception("Failed to update client details: " . $stmtClient->error);
                }
        $stmtClient->close();
        
        $conn->commit();
                header("Location: manage_clients.php?message=" . urlencode("Client updated successfully."));
                exit();
    } catch (Exception $e) {
        $conn->rollback();
                $error = $e->getMessage();
            }
        }
        $checkStmt->close();
    }
}

// Pagination setup
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 10;
$offset = ($page - 1) * $records_per_page;

// Get total count for pagination
$count_query = "SELECT COUNT(*) as total FROM users u JOIN clients c ON u.id = c.client_id";
$count_result = $conn->query($count_query);
$total_records = $count_result ? $count_result->fetch_assoc()['total'] : 0;
$total_pages = ceil($total_records / $records_per_page);

// Fetch clients with pagination
$result = $conn->query("
    SELECT u.id, u.full_name, u.username, u.email, c.company_name, c.contact_person, c.phone, c.location
    FROM users u
    JOIN clients c ON u.id = c.client_id
    ORDER BY u.full_name ASC
    LIMIT $records_per_page OFFSET $offset
");

if (!$result) {
    $error = "Database error: " . $conn->error;
}

$edit_id = $_GET['edit'] ?? null;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Clients - UrbanEye</title>
    <link rel="stylesheet" href="manage_clients.css">
</head>
<body>
    <div style="position: relative; text-align: center; margin-bottom: 20px;">
        <h2>Manage Clients</h2>
        <a href="admin_dashboard.php" style="position: absolute; right: 0; top: 50%; transform: translateY(-50%); background: linear-gradient(135deg, #667eea, #764ba2); color: white; text-decoration: none; font-weight: 500; padding: 8px 16px; border: 2px solid #667eea; border-radius: 4px; display: inline-block;">
            ← Back to Dashboard
        </a>
    </div>

    <?php if (isset($message)): ?>
        <div style="color: green; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['message'])): ?>
        <div style="color: green; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['message']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div style="color: red; padding: 10px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 4px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <!-- Add Client Form -->
    <form method="POST" class="add-form">
        <h3>Add Client</h3>
        <p style="color: #666; font-size: 14px; margin-bottom: 15px;">
            <strong>Note:</strong> Username will be auto-generated from the full name.
        </p>
        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="company_name" placeholder="Company Name" required>
        <input type="text" name="contact_person" placeholder="Contact Person" required>
        <input type="text" name="phone" placeholder="Phone" required>
        <input type="text" name="location" placeholder="Location" required>
        <button type="submit" name="add_client">Add Client</button>
    </form>

    <!-- Client List Table -->
    <h3>Client List</h3>
    <?php if ($result && $result->num_rows > 0): ?>
    <table>
        <tr>
            <th>Full Name</th>
                <th>Username</th>
            <th>Email</th>
            <th>Company</th>
            <th>Contact Person</th>
            <th>Phone</th>
            <th>Location</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
        <?php if ($edit_id == $row['id']): ?>
            <form method="POST">
                <input type="hidden" name="client_id" value="<?= $row['id'] ?>">
                <td><input type="text" name="full_name" value="<?= htmlspecialchars($row['full_name']) ?>"></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                <td><input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>"></td>
                <td><input type="text" name="company_name" value="<?= htmlspecialchars($row['company_name']) ?>"></td>
                <td><input type="text" name="contact_person" value="<?= htmlspecialchars($row['contact_person']) ?>"></td>
                <td><input type="text" name="phone" value="<?= htmlspecialchars($row['phone']) ?>"></td>
                <td><input type="text" name="location" value="<?= htmlspecialchars($row['location']) ?>"></td>
                <td>
                    <button type="submit" name="update_client">Save</button>
                    <a href="manage_clients.php">Cancel</a>
                </td>
            </form>
        <?php else: ?>
            <td><?= htmlspecialchars($row['full_name']) ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['company_name']) ?></td>
            <td><?= htmlspecialchars($row['contact_person']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['location']) ?></td>
            <td>
                <a href="manage_clients.php?edit=<?= $row['id'] ?>">Edit</a> |
                <a href="manage_clients.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        <?php endif; ?>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php else: ?>
        <p style="text-align: center; color: #666; font-style: italic; padding: 20px;">No clients found.</p>
    <?php endif; ?>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>" class="pagination-btn">« Previous</a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <?php if ($i == $page): ?>
                    <span class="pagination-btn active"><?= $i ?></span>
                <?php else: ?>
                    <a href="?page=<?= $i ?>" class="pagination-btn"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?= $page + 1 ?>" class="pagination-btn">Next »</a>
            <?php endif; ?>
        </div>
        
        <div style="text-align: center; margin-top: 10px; color: #666; font-size: 14px;">
            Showing <?= $offset + 1 ?> to <?= min($offset + $records_per_page, $total_records) ?> of <?= $total_records ?> clients
        </div>
    <?php endif; ?>
</body>
</html>
