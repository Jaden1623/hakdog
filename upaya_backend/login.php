<?php
session_start();
include __DIR__ . "/db/upaya_db.php";
include __DIR__ . "/crud/crud_users.php";

$msg = ""; // message to display on login page

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if ($username === '' || $password === '') {
        $msg = "Please enter username and password!";
    } else {
        // Get user info by username
        $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // If passwords are hashed, use password_verify()
            if ($password === $user['password']) { // or password_verify($password, $user['password']) if hashed
                $_SESSION['username'] = $username;
                $_SESSION['role'] = isset($user['role']) ? strtolower(trim($user['role'])) : '';

                header("Location: pages/inventory.php");
                exit;
            } else {
                $msg = "Invalid credentials!";
            }
        } else {
            $msg = "Invalid credentials!";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>
  <style>
    /* Your existing styles */
    * { box-sizing: border-box; font-family: Arial, sans-serif; }
    body { background: #121212; color: #fff; display: flex; justify-content: center; align-items: center; height: 100vh; }
    .login-container { background: #1e1e1e; padding: 40px; border-radius: 10px; width: 350px; box-shadow: 0 0 10px rgba(255, 0, 0, 0.3); }
    h2 { text-align: center; margin-bottom: 30px; color: #ff3b3b; }
    input[type="text"], input[type="password"] { width: 100%; padding: 10px; margin: 10px 0; border: none; border-radius: 5px; background: #2a2a2a; color: #fff; }
    input[type="submit"] { width: 100%; padding: 10px; border: none; border-radius: 5px; background: #ff3b3b; color: #fff; font-weight: bold; cursor: pointer; transition: 0.3s; }
    input[type="submit"]:hover { background: #ff5252; }
    .msg { text-align: center; margin-top: 15px; color: #aaa; font-size: 14px; }
  </style>
</head>
<body>

  <div class="login-container">
    <h2>Login</h2>
    <form action="login.php" method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="submit" value="Login">
    </form>
    <div class="msg">
      <?php if (!empty($msg)) { echo htmlspecialchars($msg); } ?>
    </div>
  </div>

</body>
</html>
