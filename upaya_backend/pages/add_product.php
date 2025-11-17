<?php
session_start();
include __DIR__ . "/../db/upaya_db.php";          // defines $conn
include __DIR__ . "/../crud/crud_inventory.php";  // defines addProduct()

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = $_POST['product_name'];
    $price        = $_POST['price'];
    $stock        = $_POST['stock'];
    $category     = $_POST['category'];

    addProduct($conn, $product_name, $price, $stock, $category);
    header("Location: inventory.php?msg=added");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Product</title>
<style>
    body { font-family: Arial, sans-serif; background: #121212; color: #fff; display: flex; justify-content: center; align-items: center; height: 100vh; }
    .form-container { background: #1e1e1e; padding: 30px; border-radius: 10px; width: 350px; }
    h2 { text-align: center; color: #ff3b3b; margin-bottom: 20px; }
    input, button { width: 100%; padding: 10px; margin: 10px 0; border: none; border-radius: 5px; }
    input { background: #2a2a2a; color: #fff; }
    button { background: #ff3b3b; color: #fff; font-weight: bold; cursor: pointer; }
    button:hover { background: #ff5252; }
</style>
</head>
<body>

<div class="form-container">
    <h2>Add Product</h2>
    <form method="POST">
        <input type="text" name="product_name" placeholder="Product Name" required>
        <input type="number" name="price" placeholder="Price" required>
        <input type="number" name="stock" placeholder="Stock" required>
        <input type="text" name="category" placeholder="Category">
        <button type="submit">Add Product</button>
    </form>
</div>

</body>
</html>
