<?php
session_start();
include __DIR__ . "/../db/upaya_db.php";
include __DIR__ . "/../crud/crud_inventory.php";

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

// Get role safely
$role = isset($_SESSION['role']) ? strtolower(trim($_SESSION['role'])) : '';
$isAdmin = ($role === 'admin');

// Admin permissions
$canEdit = $isAdmin;
$canDelete = $isAdmin;
$canAdd = $isAdmin;

// Handle messages
$msg = '';
if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
    $msg = "Product deleted successfully!";
}

// Fetch products
$products = readProducts($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inventory</title>
<style>
body { font-family: Arial; background: #121212; color: #fff; }
h2 { text-align:center; color:#ff3b3b; margin-top:20px; }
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

<h2>Inventory</h2>

<div style="text-align:center; margin-bottom:10px;">
    <?php if($canAdd) { ?>
        <a class="add-btn" href="add_product.php">+ Add Product</a>
    <?php } ?>
    <?php if($isAdmin) { ?>
        <a class="add-btn" href="users.php">Go to Users</a>
    <?php } ?>
</div>

<?php if($msg) { ?>
    <div class="message"><?= $msg; ?></div>
<?php } ?>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Category</th>
    <?php if($canEdit || $canDelete) { echo "<th>Actions</th>"; } ?>
</tr>

<?php foreach($products as $product) { ?>
<tr>
    <td><?= htmlspecialchars($product['id']); ?></td>
    <td><?= htmlspecialchars($product['product_name']); ?></td>
    <td><?= htmlspecialchars($product['price']); ?></td>
    <td><?= htmlspecialchars($product['stock']); ?></td>
    <td><?= htmlspecialchars($product['category']); ?></td>
    <?php if($canEdit || $canDelete) { ?>
    <td class="action">
        <?php if($canEdit) { ?>
            <a class="edit" href="edit_product.php?id=<?= $product['id']; ?>">Edit</a>
        <?php } ?>
        <?php if($canDelete) { ?>
            <a class="delete" href="delete_product.php?id=<?= $product['id']; ?>" onclick="return confirm('Delete this product?')">Delete</a>
        <?php } ?>
    </td>
    <?php } ?>
</tr>
<?php } ?>
</table>

</body>
</html>
