
<?php
// Connect to the StockWise database.
require_once __DIR__ . "/config/database.php";

// Get and validate the product ID from the URL.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Redirect to the inventory page if the product ID is invalid.
if (!$id || $id < 1) {
    header("Location: inventory.php?error=" . urlencode("Invalid product ID."));
    exit;
}

// Retrieve the selected product from the database.
$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$product = $stmt->get_result()->fetch_assoc();

// Redirect if the selected product does not exist.
if (!$product) {
    header("Location: inventory.php?error=" . urlencode("Product not found."));
    exit;
}

// Retrieve all categories and arrange them alphabetically for the dropdown.
$categories = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Set the page character encoding and responsive layout. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | StockWise</title>

    <!-- Load the dashboard layout and lavender theme stylesheets. -->
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/lavender-theme.css?v=1">
</head>
<body>

<div class="dashboard-layout">

    <!-- Sidebar navigation for accessing the different system pages. -->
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

    <!-- Main content area for editing the selected product. -->
    <main class="main-content">

        <!-- Page heading and description. -->
        <header class="topbar">
            <div>
                <h2>Edit Product</h2>
                <p>Update your inventory information.</p>
            </div>
        </header>

        <!-- Introduction section with a link back to the inventory page. -->
        <section class="page-intro">
            <div>
                <h1>Edit Inventory Item</h1>
                <p>Modify the details of this product.</p>
            </div>
            <a href="inventory.php" class="add-button">← Back to Inventory</a>
        </section>

        <!-- Form section containing the existing product information. -->
        <section class="inventory-panel">

            <!-- Submit the updated product details to the update-item action. -->
            <form action="actions/update-item.php" method="POST" class="product-form">

                <!-- Hidden field passes the product ID to the update process. -->
                <input type="hidden" name="product_id"
                       value="<?= (int)$product['product_id'] ?>">

                <!-- Input fields are pre-filled with the product's current information. -->
                <div class="form-grid">

                    <div class="form-group">
                        <label>Product Name</label>
                        <input type="text" name="product_name"
                               value="<?= htmlspecialchars($product['product_name']) ?>"
                               required>
                    </div>

                    <!-- Display available categories and select the product's current category. -->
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

                <!-- Button for submitting and saving the updated product information. -->
                <button type="submit" class="add-button">Save Changes</button>

            </form>

        </section>

    </main>
</div>

<!-- Load JavaScript for the sidebar and theme controls. -->
<script src="assets/js/ui-controls.js?v=1"></script>
</body>
</html>
