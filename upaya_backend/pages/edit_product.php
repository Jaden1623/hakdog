<?php
session_start();
include __DIR__ . "/../db/upaya_db.php";       
include __DIR__ . "/../crud/crud_inventory.php";  

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: inventory.php"); // redirect if no ID
    exit;
}

$id = $_GET['id'];
$product = getProductById($conn, $id);

if (!$product) {
    echo "Product not found!";
    exit;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['product_name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    if (updateProduct($conn, $id, $name, $category, $price, $stock)) {
        // Redirect back to inventory page after update
        header("Location: inventory.php?msg=updated");
        exit;
    } else {
        $error = "Failed to update product.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Product</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #121212;
        color: #fff;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
    form {
        background: #1b1b1b;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        width: 350px;
    }
    h2 { text-align: center; color: #ff3b3b; margin-bottom: 20px; }
    label { display: block; margin-top: 10px; font-weight: bold; }
    input { width: 100%; padding: 8px; margin-top: 5px; border-radius: 4px; border: 1px solid #444; background-color: #121212; color: #fff; }
    button { margin-top: 20px; width: 100%; padding: 10px; background-color: #ff3b3b; color: #fff; font-weight: bold; border: none; border-radius: 4px; cursor: pointer; }
    button:hover { background-color: #ff5252; }
    .error { color: #ff5252; margin-top: 10px; text-align: center; }
</style>
</head>
<body>

<form method="POST">
    <h2>Edit Product</h2>

    <?php if (isset($error)) { ?>
        <div class="error"><?= $error; ?></div>
    <?php } ?>

    <input type="hidden" name="id" value="<?= $product['id']; ?>">

    <label>Name</label>
    <input type="text" name="product_name" value="<?= htmlspecialchars($product['product_name']); ?>" required>

    <label>Category</label>
    <input type="text" name="category" value="<?= htmlspecialchars($product['category']); ?>" required>

    <label>Price</label>
    <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($product['price']); ?>" required>

    <label>Stock</label>
    <input type="number" name="stock" value="<?= htmlspecialchars($product['stock']); ?>" required>

    <button type="submit">Update Product</button>
</form>

</body>
</html>
