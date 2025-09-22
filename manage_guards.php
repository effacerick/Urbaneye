<?php
require_once 'session_manager.php';
require_once 'db_connect.php';

// Ensure only admins can access
if ($_SESSION['role'] !== 'admin') {
    header("Location: admin_dashboard.php");
    exit();
}

$message = "";

// Add Guard
if (isset($_POST['add_guard'])) {
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $phone = trim($_POST['phone']);
    $national_id = trim($_POST['national_id']);
    $address = trim($_POST['address']);

    // Validate empty fields
    if (empty($full_name) || empty($username) || empty($email) || empty($password)) {
        $message = "Please fill in all required fields.";
    } else {
        // Check if username/email exists
        $checkStmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $checkStmt->bind_param("ss", $username, $email);
        $checkStmt->execute();
        $result = $checkStmt->get_result();

        if ($result->num_rows > 0) {
            $message = "Username or Email already exists!";
        } else {
            // Secure password hashing
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert into users
            $stmt = $conn->prepare("INSERT INTO users (full_name, username, email, password, role) VALUES (?, ?, ?, ?, 'guard')");
            $stmt->bind_param("ssss", $full_name, $username, $email, $hashed_password);

            if ($stmt->execute()) {
                $new_guard_id = $stmt->insert_id;

                // Split first and last name
                $name_parts = explode(" ", $full_name, 2);
                $first_name = $name_parts[0];
                $last_name = isset($name_parts[1]) ? $name_parts[1] : "";

                // Insert into guards
                $stmt2 = $conn->prepare("INSERT INTO guards (guard_id, first_name, last_name, phone, national_id, address) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt2->bind_param("isssss", $new_guard_id, $first_name, $last_name, $phone, $national_id, $address);
                $stmt2->execute();

                $message = "Guard added successfully.";
            } else {
                $message = "Error adding guard: " . $stmt->error;
            }
        }
    }
}

// Pagination setup
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 10;
$offset = ($page - 1) * $records_per_page;

// Get total count for pagination
$count_query = "SELECT COUNT(*) as total FROM guards g JOIN users u ON g.guard_id = u.id";
$count_result = $conn->query($count_query);
$total_records = $count_result ? $count_result->fetch_assoc()['total'] : 0;
$total_pages = ceil($total_records / $records_per_page);

// Fetch guards with pagination
$guards = $conn->query("SELECT g.guard_id, u.full_name, u.username, u.email, g.phone, g.national_id, g.address 
                        FROM guards g 
                        JOIN users u ON g.guard_id = u.id
                        ORDER BY u.full_name ASC
                        LIMIT $records_per_page OFFSET $offset");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Guards</title>
    <link rel="stylesheet" href="manage_guards.css">
</head>
<body>

<div style="position: relative; text-align: center; margin-bottom: 20px;">
    <h1>Manage Guards</h1>
    <a href="admin_dashboard.php" style="position: absolute; right: 0; top: 50%; transform: translateY(-50%); background: linear-gradient(135deg, #667eea, #764ba2); color: white; text-decoration: none; font-weight: 500; padding: 8px 16px; border: 2px solid #667eea; border-radius: 4px; display: inline-block;">
        ← Back to Dashboard
    </a>
</div>

<?php if (!empty($message)) { echo "<div class='message'>$message</div>"; } ?>
<?php if (isset($_GET['message'])) { echo "<div class='message'>" . htmlspecialchars($_GET['message']) . "</div>"; } ?>
<?php if (isset($_GET['error'])) { echo "<div class='message' style='background: #f8d7da; color: #721c24;'>" . htmlspecialchars($_GET['error']) . "</div>"; } ?>

<form method="POST">
    <h3>Add New Guard</h3>
    <input type="text" name="full_name" placeholder="Full Name" required>
    <input type="text" name="username" placeholder="Username" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="text" name="phone" placeholder="Phone">
    <input type="text" name="national_id" placeholder="National ID">
    <textarea name="address" placeholder="Address"></textarea><br><br>
    <button type="submit" name="add_guard">Add Guard</button>
</form>

<h3>Guard List</h3>
<table>
    <tr>
        <th>Full Name</th>
        <th>Username</th>
        <th>Email</th>
        <th>Phone</th>
        <th>National ID</th>
        <th>Address</th>
        <th>Actions</th>
    </tr>
    <?php while ($row = $guards->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($row['full_name']) ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['national_id']) ?></td>
            <td><?= htmlspecialchars($row['address']) ?></td>
            <td>
                <a href="edit_guard.php?id=<?= $row['guard_id'] ?>">Edit</a> | 
                <a href="delete_guard.php?id=<?= $row['guard_id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
    <?php } ?>
</table>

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
        Showing <?= $offset + 1 ?> to <?= min($offset + $records_per_page, $total_records) ?> of <?= $total_records ?> guards
    </div>
<?php endif; ?>

</body>
</html>
