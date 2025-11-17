<?php
session_start();
include __DIR__ . "/../db/upaya_db.php";    // defines $conn
include __DIR__ . "/../crud/crud_users.php"; // defines createUser()

// Only allow logged-in users
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role     = $_POST['role'];
    $email    = $_POST['email'];

    if (createUser($conn, $username, $password, $role, $email)) {
        header("Location: users.php?msg=added");
        exit;
    } else {
        $msg = "Error adding user!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add User</title>
<style>
    body { font-family: Arial, sans-serif; background: #121212; color: #fff; display: flex; justify-content: center; align-items: center; height: 100vh; }
    .form-container { background: #1e1e1e; padding: 30px; border-radius: 10px; width: 350px; }
    h2 { text-align: center; color: #ff3b3b; margin-bottom: 20px; }
    input, select, button { width: 100%; padding: 10px; margin: 10px 0; border: none; border-radius: 5px; }
    input, select { background: #2a2a2a; color: #fff; }
    button { background: #ff3b3b; color: #fff; font-weight: bold; cursor: pointer; }
    button:hover { background: #ff5252; }
    .msg { text-align: center; color: #ff5252; margin-top: 10px; }
</style>
</head>
<body>

<div class="form-container">
    <h2>Add User</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role" required>
            <option value="" disabled selected>Select Role</option>
            <option value="admin">Admin</option>
            <option value="staff">Staff</option>
        </select>
        <input type="email" name="email" placeholder="Email" required>
        <button type="submit">Add User</button>
    </form>
    <?php if ($msg) echo "<div class='msg'>$msg</div>"; ?>
</div>

</body>
</html>
