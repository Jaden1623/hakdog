<?php
session_start();
include __DIR__ . "/../db/upaya_db.php";       // database connection
include __DIR__ . "/../crud/crud_users.php";  // functions including getUserById

// Get user ID
if (!isset($_GET['id'])) {
    header("Location: users.php");
    exit;
}
$role = isset($_SESSION['role']) ? strtolower(trim($_SESSION['role'])) : '';

// Admin check
$canEdit = ($role === 'admin');
$canDelete = ($role === 'admin');
$canAdd = ($role === 'admin');

$id = $_GET['id'];
$user = getUserById($conn, $id);

if (!$user) {
    echo "User not found!";
    exit;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    if (updateUser($conn, $id, $username, $role, $email)) {
        header("Location: users.php?msg=updated");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        form {
            background-color: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
            width: 300px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        button {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background-color: #007BFF;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <form method="POST">
        <h2>Edit User</h2>

        <label>Username</label>
        <input type="text" name="username" value="<?= htmlspecialchars($user['username']); ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" required>

        <label>Role</label>
        <select name="role" required>
            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
            <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>Staff</option>
        </select>

        <button type="submit">Update User</button>
    </form>
</body>
</html>
