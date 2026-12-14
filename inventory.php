
<?php
// Connect to the StockWise database.
require_once __DIR__ . "/config/database.php";

// Fetch all categories and arrange them alphabetically for the category dropdown.
$categories = $conn->query("
    SELECT * FROM categories
    ORDER BY category_name ASC
");

// Get the search keyword entered by the user.
$search = trim($_GET["search"] ?? "");

// Fetch products based on the search keyword.
if ($search !== "") {

    // Add wildcard characters to allow partial matches.
    $keyword = "%" . $search . "%";

    // Search product names, descriptions, and category names.
    // LEFT JOIN connects products with their corresponding categories.
    $stmt = $conn->prepare("
        SELECT products.*, categories.category_name
        FROM products
        LEFT JOIN categories
            ON products.category_id = categories.category_id
        WHERE products.product_name LIKE ?
           OR products.description LIKE ?
           OR categories.category_name LIKE ?
        ORDER BY products.created_at DESC
    ");

    // Bind the search keyword to the prepared statement.
    $stmt->bind_param("sss", $keyword, $keyword, $keyword);
    $stmt->execute();

    $products = $stmt->get_result();

} else {

    // If no search keyword is provided, retrieve all products.
    $products = $conn->query("
        SELECT products.*, categories.category_name
        FROM products
        LEFT JOIN categories
            ON products.category_id = categories.category_id
        ORDER BY products.created_at DESC
    ");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Set the page character encoding and responsive layout. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory | StockWise</title>

    <!-- Load the dashboard layout and lavender theme stylesheets. -->
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/lavender-theme.css?v=1">
</head>
<body>

<div class="dashboard-layout">

    <!-- Sidebar navigation for accessing the different system pages. -->
    <aside class="sidebar">

        <!-- StockWise branding and link to the landing page. -->
        <a href="index.php" class="brand">
            <span class="brand-icon">S</span>
            <span>StockWise</span>
        </a>

        <p class="menu-label">MAIN MENU</p>

        <!-- Navigation links with Inventory highlighted as the active page. -->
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

    <!-- Main content area containing inventory management features. -->
    <main class="main-content">

        <!-- Page heading and description. -->
        <header class="topbar">
            <div>
                <h2>Inventory</h2>
                <p>Manage and organize your products.</p>
            </div>
        </header>

        <!-- Page introduction and shortcut to the add product form. -->
        <section class="page-intro">
            <div>
                <h1>Product Inventory</h1>
                <p>View and manage all registered products.</p>
            </div>

            <a href="#add-product" class="add-button">
                + Add Product
            </a>
        </section>

        <!-- Display success or error messages returned through the URL. -->
        <?php if (isset($_GET['success'])): ?>
            <div class="notice success">
                <?= htmlspecialchars($_GET['success']) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="notice error">
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <!-- Form section for adding new products to the inventory. -->
        <section class="inventory-panel" id="add-product">

            <div class="panel-heading">
                <div>
                    <h3>Add New Product</h3>
                    <p>Enter the details of your inventory item.</p>
                </div>
            </div>

            <!-- Submit new product information to the add-item action. -->
            <form action="actions/add-item.php" method="POST" class="product-form">

                <div class="form-grid">

                    <!-- Input for the product name. -->
                    <div class="form-group">
                        <label>Product Name</label>
                        <input
                            type="text"
                            name="product_name"
                            placeholder="Enter product name"
                            required
                        >
                    </div>

                    <!-- Dropdown populated with categories retrieved from the database. -->
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id">
                            <option value="">Select category</option>

                            <?php while ($category = $categories->fetch_assoc()): ?>
                                <option value="<?= (int)$category['category_id'] ?>">
                                    <?= htmlspecialchars($category['category_name']) ?>
                                </option>
                            <?php endwhile; ?>

                        </select>
                    </div>

                    <!-- Input for the initial product quantity. -->
                    <div class="form-group">
                        <label>Quantity</label>
                        <input
                            type="number"
                            name="quantity"
                            min="0"
                            placeholder="0"
                            required
                        >
                    </div>

                    <!-- Input for the product's price per unit. -->
                    <div class="form-group">
                        <label>Unit Price (₱)</label>
                        <input
                            type="number"
                            name="unit_price"
                            min="0"
                            step="0.01"
                            placeholder="0.00"
                            required
                        >
                    </div>

                    <!-- Input for the minimum stock quantity before a low-stock alert. -->
                    <div class="form-group">
                        <label>Reorder Level</label>
                        <input
                            type="number"
                            name="reorder_level"
                            min="0"
                            value="5"
                            required
                        >
                    </div>

                    <!-- Optional field for additional product information. -->
                    <div class="form-group">
                        <label>Description</label>
                        <input
                            type="text"
                            name="description"
                            placeholder="Optional product description"
                        >
                    </div>

                </div>

                <!-- Button for submitting and saving the new product. -->
                <button type="submit" class="add-button">
                    Save Product
                </button>

            </form>

        </section>

        <!-- Section displaying all registered products in the database. -->
        <section class="inventory-panel">

            <div class="panel-heading">
                <div>
                    <h3>All Products</h3>
                    <p>Your registered inventory records.</p>
                </div>
            </div>

            <!-- Search form for finding products by name, category, or description. -->
            <form method="GET" action="inventory.php" class="search-form">

                <input
                    type="text"
                    name="search"
                    placeholder="Search products, categories, or descriptions..."
                    value="<?= htmlspecialchars($search) ?>"
                >

                <button type="submit" class="primary-button">
                    Search
                </button>

                <!-- Display the Clear link only when a search is active. -->
                <?php if ($search !== ""): ?>
                    <a href="inventory.php" class="action-link">
                        Clear
                    </a>
                <?php endif; ?>

            </form>

            <!-- Display the search keyword and number of matching products. -->
            <?php if ($search !== ""): ?>
                <p style="margin-bottom: 15px; color: #748094; font-size: 13px;">
                    Search results for:
                    <strong><?= htmlspecialchars($search) ?></strong>
                    (<?= $products->num_rows ?> found)
                </p>
            <?php endif; ?>

            <!-- Table containing product information and available actions. -->
            <div class="table-container">

                <table>
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Reorder Level</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    <!-- Check whether products are available before displaying the records. -->
                    <?php if ($products && $products->num_rows > 0): ?>

                        <!-- Loop through each product retrieved from the database. -->
                        <?php while ($product = $products->fetch_assoc()): ?>

                            <?php
                                // Determine the stock status based on the available quantity and reorder level.
                                if ((int)$product['quantity'] === 0) {
                                    $status = "Out of Stock";
                                    $class = "out";
                                } elseif ((int)$product['quantity'] <= (int)$product['reorder_level']) {
                                    $status = "Low Stock";
                                    $class = "low";
                                } else {
                                    $status = "In Stock";
                                    $class = "in";
                                }
                            ?>

                            <tr>

                                <!-- Display the product name. -->
                                <td>
                                    <strong>
                                        <?= htmlspecialchars($product['product_name']) ?>
                                    </strong>
                                </td>

                                <!-- Display the category name or Uncategorized if none is assigned. -->
                                <td>
                                    <?= htmlspecialchars($product['category_name'] ?? 'Uncategorized') ?>
                                </td>

                                <!-- Display the available quantity with number formatting. -->
                                <td>
                                    <?= number_format($product['quantity']) ?>
                                </td>

                                <!-- Display the unit price in Philippine pesos. -->
                                <td>
                                    ₱<?= number_format($product['unit_price'], 2) ?>
                                </td>

                                <!-- Display the product's reorder level. -->
                                <td>
                                    <?= number_format($product['reorder_level']) ?>
                                </td>

                                <!-- Display the stock status using its corresponding CSS class. -->
                                <td>
                                    <span class="status-badge <?= $class ?>">
                                        <?= $status ?>
                                    </span>
                                </td>

                                <!-- Provide actions for editing or deleting the product. -->
                                <td>

                                    <!-- Open the edit page for the selected product. -->
                                    <a
                                        class="action-link"
                                        href="edit-item.php?id=<?= (int)$product['product_id'] ?>"
                                    >
                                        Edit
                                    </a>

                                    <!-- Submit the product ID to the delete action after confirmation. -->
                                    <form
                                        action="actions/delete-item.php"
                                        method="POST"
                                        class="delete-form"
                                        onsubmit="return confirm('Are you sure you want to delete this product?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="product_id"
                                            value="<?= (int)$product['product_id'] ?>"
                                        >

                                        <button type="submit" class="delete-button">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <!-- Display a message when no products match the search or the inventory is empty. -->
                        <tr>
                            <td colspan="7" class="empty-state">
                                <?php if ($search !== ""): ?>
                                    No products match your search.
                                <?php else: ?>
                                    No products found. Add your first product above.
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

<!-- Load JavaScript for the sidebar and theme controls. -->
<script src="assets/js/ui-controls.js?v=1"></script>
</body>
</html>
