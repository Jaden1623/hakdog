<?php
session_start();
include __DIR__ . "/../db/upaya_db.php";       // defines $conn
include __DIR__ . "/../crud/crud_users.php";  // defines deleteUser()

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    deleteUser($conn, $id);   // <-- pass $conn here
    header("Location: users.php?msg=deleted");
    exit;
} else {
    echo "User ID missing!";
}

?>
<p>User deleted successfully. <a href="pages/users.php">Go back to Users</a></p>