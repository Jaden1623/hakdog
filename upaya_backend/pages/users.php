<?php
session_start();
include __DIR__ . "/../db/upaya_db.php";
include __DIR__ . "/../crud/crud_users.php";

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

// Get role safely
$role = isset($_SESSION['role']) ? strtolower(trim($_SESSION['role'])) : '';
$isAdmin = ($role === 'admin');

// Only Admin can access Users page
if (!$isAdmin) {
    echo "<p>Access denied. <a href='inventory.php'>Go to Inventory</a></p>";
    exit;
}

// Fetch users
$users = readUsers($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Users List</title>
<style>
body { font-family: Arial; background: #121212; color: #fff; }
h2 { text-align: center; color: #ff3b3b; margin-top: 20px; }
.add-btn { display: inline-block; color: #fff; background: #ff3b3b; padding: 10px 15px; border-radius: 5px; text-decoration: none; margin: 0 5px; }
.add-btn:hover { background: #ff5252; }
table { width: 90%; margin: 0 auto 30px auto; border-collapse: collapse; }
th, td { border: 1px solid #444; padding: 10px; text-align: center; }
th { background: #ff3b3b; }
tr:nth-child(even) { background: #1b1b1b; }
tr:hover { background: #333; }
.action a { display: inline-block; padding: 5px 10px; border-radius: 4px; color: #fff; text-decoration: none; font-weight: bold; margin: 0 3px; }
.action a.edit { background-color: #007BFF; }
.action a.edit:hover { background-color: #0056b3; }
.action a.delete { background-color: #DC3545; }
.action a.delete:hover { background-color: #a71d2a; }
.message { text-align: center; margin: 10px; color: #00ff00; font-weight: bold; }
</style>
</head>
<body>

<h2>Users List</h2>

<div style="text-align:center; margin-bottom:10px;">
    <a class="add-btn" href="add_user.php">+ Add User</a>
    <?php if($isAdmin) { ?>
        <a class="add-btn" href="inventory.php">Go to Inventory</a>
    <?php } ?>
</div>

<?php if(isset($_GET['msg']) && $_GET['msg'] === 'deleted') { ?>
    <div class="message">User deleted successfully!</div>
<?php } ?>

<table>
<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Role</th>
    <th>Email</th>
    <th>Action</th>
</tr>

<?php while ($row = $users->fetch_assoc()) { ?>
<tr>
    <td><?= htmlspecialchars($row['id']); ?></td>
    <td><?= htmlspecialchars($row['username']); ?></td>
    <td><?= htmlspecialchars($row['role']); ?></td>
    <td><?= htmlspecialchars($row['email']); ?></td>
    <td class="action">
        <a class="edit" href="edit_user.php?id=<?= $row['id']; ?>">Edit</a>
        <a class="delete" href="delete_user.php?id=<?= $row['id']; ?>" onclick="return confirm('Delete this user?')">Delete</a>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>
