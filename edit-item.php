
<?php
require_once __DIR__ . "/config/database.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: inventory.php?error=" . urlencode("Invalid product ID."));
    exit;
}

$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    header("Location: inventory.php?error=" . urlencode("Product not found."));
    exit;
}

$categories = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | StockWise</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/lavender-theme.css?v=1">
</head>
<body>

<div class="dashboard-layout">

    <aside class="sidebar">
        <a href="index.php" class="brand">
            <span class="brand-icon">S</span>
            <span>StockWise</span>
        </a>

        <p class="menu-label">MAIN MENU</p>

        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item">▦ Dashboard</a>
            <a href="inventory.php" class="nav-item active">▤ Inventory</a>
            <a href="categories.php" class="nav-item">▧ Categories</a>
            <a href="transactions.php" class="nav-item">↔ Stock Transactions</a>
            <a href="reports.php" class="nav-item">▥ Reports</a>
        </nav>

        <div class="sidebar-bottom">
            <a href="index.php" class="nav-item">← Back to Home</a>
        </div>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h2>Edit Product</h2>
                <p>Update your inventory information.</p>
            </div>
        </header>

        <section class="page-intro">
            <div>
                <h1>Edit Inventory Item</h1>
                <p>Modify the details of this product.</p>
            </div>
            <a href="inventory.php" class="add-button">← Back to Inventory</a>
        </section>

        <section class="inventory-panel">

            <form action="actions/update-item.php" method="POST" class="product-form">

                <input type="hidden" name="product_id"
                       value="<?= (int)$product['product_id'] ?>">

                <div class="form-grid">

                    <div class="form-group">
                        <label>Product Name</label>
                        <input type="text" name="product_name"
                               value="<?= htmlspecialchars($product['product_name']) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id">
                            <option value="">Uncategorized</option>

                            <?php while ($category = $categories->fetch_assoc()): ?>
                                <option value="<?= (int)$category['category_id'] ?>"
                                    <?= $product['category_id'] == $category['category_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($category['category_name']) ?>
                                </option>
                            <?php endwhile; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Quantity</label>
                        <input type="number" name="quantity" min="0"
                               value="<?= (int)$product['quantity'] ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Unit Price (₱)</label>
                        <input type="number" name="unit_price" min="0" step="0.01"
                               value="<?= htmlspecialchars($product['unit_price']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Reorder Level</label>
                        <input type="number" name="reorder_level" min="0"
                               value="<?= (int)$product['reorder_level'] ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <input type="text" name="description"
                               value="<?= htmlspecialchars($product['description'] ?? '') ?>">
                    </div>

                </div>

                <button type="submit" class="add-button">Save Changes</button>

            </form>

        </section>

    </main>
</div>


<script src="assets/js/ui-controls.js?v=1"></script>
</body>
</html>
