<?php
require_once 'session_manager.php';
require_once 'db_connect.php';

// Ensure only admin access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_dashboard.php");
    exit();
}

// Handle Add Site
if (isset($_POST['add_site'])) {
    $client_id = $_POST['client_id'];
    $site_name = $_POST['site_name'];
    $site_location = $_POST['site_location'];
    $contact_number = $_POST['contact_number'];

    $stmt = $conn->prepare("INSERT INTO sites (client_id, site_name, site_location, contact_number) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $client_id, $site_name, $site_location, $contact_number);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_sites.php");
    exit();
}

// Handle Edit Site
if (isset($_POST['edit_site'])) {
    $site_id = $_POST['site_id'];
    $client_id = $_POST['client_id'];
    $site_name = $_POST['site_name'];
    $site_location = $_POST['site_location'];
    $contact_number = $_POST['contact_number'];

    $stmt = $conn->prepare("UPDATE sites SET client_id=?, site_name=?, site_location=?, contact_number=? WHERE site_id=?");
    $stmt->bind_param("isssi", $client_id, $site_name, $site_location, $contact_number, $site_id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_sites.php");
    exit();
}

// Handle Delete Site
if (isset($_GET['delete'])) {
    $site_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM sites WHERE site_id = ?");
    $stmt->bind_param("i", $site_id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_sites.php");
    exit();
}

// Pagination setup
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 10;
$offset = ($page - 1) * $records_per_page;

// Get total count for pagination
$count_query = "SELECT COUNT(*) as total FROM sites s LEFT JOIN clients c ON s.client_id = c.client_id";
$count_result = $conn->query($count_query);
$total_records = $count_result ? $count_result->fetch_assoc()['total'] : 0;
$total_pages = ceil($total_records / $records_per_page);

// Fetch sites with pagination
$sites_result = $conn->query("SELECT s.*, c.company_name FROM sites s LEFT JOIN clients c ON s.client_id = c.client_id ORDER BY s.site_name ASC LIMIT $records_per_page OFFSET $offset");

// Fetch clients for dropdown
$clients_result = $conn->query("SELECT client_id, company_name FROM clients");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Sites - UrbanEye Admin</title>
    <link rel="stylesheet" href="manage_sites.css">
</head>
<body>
    <div class="container">
        <div style="position: relative; text-align: center; margin-bottom: 20px;">
            <h2>Manage Sites</h2>
            <a href="admin_dashboard.php" style="position: absolute; right: 0; top: 50%; transform: translateY(-50%); background: linear-gradient(135deg, #667eea, #764ba2); color: white; text-decoration: none; font-weight: 500; padding: 8px 16px; border: 2px solid #667eea; border-radius: 4px; display: inline-block;">
                ← Back to Dashboard
            </a>
        </div>

        <!-- Add Site Form -->
        <div class="form-section">
            <h3>Add New Site</h3>
            <form method="POST" action="">
                <select name="client_id" required>
                    <option value="">Select Client</option>
                    <?php while ($client = $clients_result->fetch_assoc()): ?>
                        <option value="<?= $client['client_id'] ?>"><?= $client['company_name'] ?></option>
                    <?php endwhile; ?>
                </select>
                <input type="text" name="site_name" placeholder="Site Name" required>
                <input type="text" name="site_location" placeholder="Site Location" required>
                <input type="text" name="contact_number" placeholder="Contact Number" required>
                <button type="submit" name="add_site">Add Site</button>
            </form>
        </div>

        <!-- Existing Sites Table -->
        <h3>Existing Sites</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Name</th>
                <th>Location</th>
                <th>Contact</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $sites_result->fetch_assoc()): ?>
                <tr>
                    <form method="POST" action="">
                        <td><?= $row['site_id'] ?></td>
                        <td>
                            <select name="client_id" required>
                                <?php
                                $client_list = $conn->query("SELECT client_id, company_name FROM clients");
                                while ($client = $client_list->fetch_assoc()):
                                ?>
                                    <option value="<?= $client['client_id'] ?>" <?= ($row['client_id'] == $client['client_id']) ? 'selected' : '' ?>>
                                        <?= $client['company_name'] ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </td>
                        <td><input type="text" name="site_name" value="<?= $row['site_name'] ?>" required></td>
                        <td><input type="text" name="site_location" value="<?= $row['site_location'] ?>" required></td>
                        <td><input type="text" name="contact_number" value="<?= $row['contact_number'] ?>" required></td>
                        <td>
                            <input type="hidden" name="site_id" value="<?= $row['site_id'] ?>">
                            <button type="submit" name="edit_site">Update</button>
                            <a href="?delete=<?= $row['site_id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </form>
                </tr>
            <?php endwhile; ?>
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
                Showing <?= $offset + 1 ?> to <?= min($offset + $records_per_page, $total_records) ?> of <?= $total_records ?> sites
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
