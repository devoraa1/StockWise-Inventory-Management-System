
<?php
/* =========================================
   DATABASE CONNECTION
   Connect to the StockWise database to retrieve
   inventory information for the dashboard.
========================================= */

require_once __DIR__ . "/config/database.php";

/* =========================================
   DASHBOARD SUMMARY
   Calculate the total number of products,
   available stock units, low-stock products,
   and products that are out of stock.
========================================= */

// Count all registered products.
$totalProducts = $conn->query("
    SELECT COUNT(*) AS total FROM products
")->fetch_assoc()['total'];

// Calculate the combined quantity of all products.
$totalStock = $conn->query("
    SELECT COALESCE(SUM(quantity), 0) AS total FROM products
")->fetch_assoc()['total'];

// Count products with quantities above zero but at or below their reorder level.
$lowStock = $conn->query("
    SELECT COUNT(*) AS total
    FROM products
    WHERE quantity > 0 AND quantity <= reorder_level
")->fetch_assoc()['total'];

// Count products that have no remaining stock.
$outOfStock = $conn->query("
    SELECT COUNT(*) AS total
    FROM products
    WHERE quantity = 0
")->fetch_assoc()['total'];

/* =========================================
   RECENT PRODUCTS
   Retrieve the five most recently registered
   products together with their category names.
========================================= */

$recentProducts = $conn->query("
    SELECT products.*, categories.category_name
    FROM products
    LEFT JOIN categories
        ON products.category_id = categories.category_id
    ORDER BY products.created_at DESC
    LIMIT 5
");

/* =========================================
   STOCK ALERTS
   Retrieve products whose quantities have
   reached or fallen below their reorder levels.
   Display products with the lowest quantities first.
========================================= */

$stockAlerts = $conn->query("
    SELECT product_name, quantity, reorder_level
    FROM products
    WHERE quantity <= reorder_level
    ORDER BY quantity ASC, product_name ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | StockWise</title>

    <!-- Load the dashboard layout and unified lavender theme stylesheets. -->
    <link rel="stylesheet" href="assets/css/dashboard.css?v=2">
    <link rel="stylesheet" href="assets/css/lavender-theme.css?v=1">
</head>
<body>

<div class="dashboard-layout">

    <!-- =========================================
         SIDEBAR
         Provides navigation links to the different
         sections of the StockWise inventory system.
    ========================================== -->

    <aside class="sidebar">

        <!-- StockWise logo and system name. -->
        <a href="index.php" class="brand">
            <span class="brand-icon">S</span>
            <span>StockWise</span>
        </a>

        <p class="menu-label">MAIN MENU</p>

        <!-- Navigation links for the main system pages. -->
        <nav class="sidebar-nav">

            <a href="dashboard.php" class="nav-item active">
                <span class="nav-icon">▦</span>
                <span>Dashboard</span>
            </a>

            <a href="inventory.php" class="nav-item">
                <span class="nav-icon">▤</span>
                <span>Inventory</span>
            </a>

            <a href="categories.php" class="nav-item">
                <span class="nav-icon">▧</span>
                <span>Categories</span>
            </a>

            <a href="transactions.php" class="nav-item">
                <span class="nav-icon">↔</span>
                <span>Stock Transactions</span>
            </a>

            <a href="reports.php" class="nav-item">
                <span class="nav-icon">▥</span>
                <span>Reports</span>
            </a>

        </nav>

        <!-- Provides navigation back to the StockWise landing page. -->
        <div class="sidebar-bottom">
            <a href="index.php" class="nav-item">
                <span class="nav-icon">←</span>
                <span>Back to Home</span>
            </a>
        </div>

    </aside>

    <!-- =========================================
         MAIN CONTENT
         Contains the dashboard header, inventory
         summary, stock alerts, and recent products.
    ========================================== -->

    <main class="main-content">

        <!-- =========================================
             TOP BAR
             Displays the dashboard title, description,
             and current system status.
        ========================================== -->

        <header class="topbar">

            <div>
                <h2>Dashboard</h2>
                <p>Welcome to your inventory overview.</p>
            </div>

            <div class="topbar-right">
                <span class="system-status">
                    <span class="status-dot"></span>
                    System Active
                </span>
            </div>

        </header>

        <!-- =========================================
             PAGE INTRODUCTION
             Displays the main dashboard heading and
             provides a shortcut to the inventory page.
        ========================================== -->

        <section class="page-intro">

            <div>
                <h1>Inventory Overview</h1>
                <p>Here's what's happening with your stock today.</p>
            </div>

            <a href="inventory.php" class="add-button">
                + Add Product
            </a>

        </section>

        <!-- =========================================
             SUMMARY CARDS
             Display important inventory statistics
             retrieved from the database.
        ========================================== -->

        <section class="summary-grid">

            <!-- Display the total number of registered products. -->
            <div class="summary-card">
                <div class="summary-icon blue">▦</div>
                <p>Total Products</p>
                <h2><?= number_format($totalProducts) ?></h2>
                <small>Registered products</small>
            </div>

            <!-- Display the combined quantity of all available stock units. -->
            <div class="summary-card">
                <div class="summary-icon green">▤</div>
                <p>Total Stock Units</p>
                <h2><?= number_format($totalStock) ?></h2>
                <small>Available units</small>
            </div>

            <!-- Display the number of products that need restocking. -->
            <div class="summary-card">
                <div class="summary-icon orange">◷</div>
                <p>Low Stock</p>
                <h2><?= number_format($lowStock) ?></h2>
                <small>Products needing attention</small>
            </div>

            <!-- Display the number of products with zero remaining quantity. -->
            <div class="summary-card">
                <div class="summary-icon red">!</div>
                <p>Out of Stock</p>
                <h2><?= number_format($outOfStock) ?></h2>
                <small>Products unavailable</small>
            </div>

        </section>

        <!-- =========================================
             STOCK ALERTS
             Display products that have reached their
             reorder levels and require attention.
        ========================================== -->

        <section class="inventory-panel">

            <div class="panel-heading">

                <div>
                    <h3>Stock Alerts</h3>
                    <p>Products that need your attention.</p>
                </div>

                <!-- Open the inventory page to view all products. -->
                <a href="inventory.php">View Inventory →</a>

            </div>

            <div class="table-container">

                <table>
                    <!-- Column headings for the stock alert records. -->
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Available Quantity</th>
                            <th>Reorder Level</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <!-- Check whether stock alert records are available. -->
                    <?php if ($stockAlerts && $stockAlerts->num_rows > 0): ?>

                        <!-- Retrieve and display each product that needs attention. -->
                        <?php while ($alert = $stockAlerts->fetch_assoc()): ?>

                            <?php
                                /* Determine the stock status.
                                   Products with zero quantity are out of stock.
                                   Other matching products are classified as low stock. */

                                if ((int)$alert['quantity'] === 0) {
                                    $alertStatus = "Out of Stock";
                                    $alertClass = "out";
                                } else {
                                    $alertStatus = "Low Stock";
                                    $alertClass = "low";
                                }
                            ?>

                            <tr>
                                <!-- Display the product name safely. -->
                                <td>
                                    <strong>
                                        <?= htmlspecialchars($alert['product_name']) ?>
                                    </strong>
                                </td>

                                <!-- Display the current available quantity. -->
                                <td>
                                    <?= number_format($alert['quantity']) ?>
                                </td>

                                <!-- Display the minimum stock level for reordering. -->
                                <td>
                                    <?= number_format($alert['reorder_level']) ?>
                                </td>

                                <!-- Display the stock status using its corresponding badge style. -->
                                <td>
                                    <span class="status-badge <?= $alertClass ?>">
                                        <?= $alertStatus ?>
                                    </span>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <!-- Display a message when no stock alerts are found. -->
                    <?php else: ?>

                        <tr>
                            <td colspan="4" class="empty-state">
                                All products have sufficient stock.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>

            </div>

        </section>

        <!-- =========================================
             RECENT INVENTORY
             Display the five latest registered products
             with their categories, quantities, prices,
             and current stock statuses.
        ========================================== -->

        <section class="inventory-panel">

            <div class="panel-heading">

                <div>
                    <h3>Recent Inventory</h3>
                    <p>Your latest registered products.</p>
                </div>

                <!-- Open the inventory page to view all registered products. -->
                <a href="inventory.php">View All →</a>

            </div>

            <div class="table-container">

                <table>
                    <!-- Column headings for the recent product records. -->
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <!-- Check whether recent product records are available. -->
                    <?php if ($recentProducts && $recentProducts->num_rows > 0): ?>

                        <!-- Retrieve and display each recently registered product. -->
                        <?php while ($product = $recentProducts->fetch_assoc()): ?>

                            <?php
                                /* Determine the product's stock status.
                                   Compare its current quantity with zero
                                   and its assigned reorder level. */

                                if ((int)$product['quantity'] === 0) {
                                    $status = "Out of Stock";
                                    $statusClass = "out";
                                } elseif ((int)$product['quantity'] <= (int)$product['reorder_level']) {
                                    $status = "Low Stock";
                                    $statusClass = "low";
                                } else {
                                    $status = "In Stock";
                                    $statusClass = "in";
                                }
                            ?>

                            <tr>
                                <!-- Display the product name safely. -->
                                <td>
                                    <strong>
                                        <?= htmlspecialchars($product['product_name']) ?>
                                    </strong>
                                </td>

                                <!-- Display the category name or a default label if none is assigned. -->
                                <td>
                                    <?= htmlspecialchars($product['category_name'] ?? 'Uncategorized') ?>
                                </td>

                                <!-- Display the current product quantity. -->
                                <td>
                                    <?= number_format($product['quantity']) ?>
                                </td>

                                <!-- Display the unit price using Philippine peso formatting. -->
                                <td>
                                    ₱<?= number_format($product['unit_price'], 2) ?>
                                </td>

                                <!-- Display the current stock status using its corresponding badge style. -->
                                <td>
                                    <span class="status-badge <?= $statusClass ?>">
                                        <?= $status ?>
                                    </span>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <!-- Display a message when no products have been registered. -->
                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="empty-state">
                                No products yet. Add your first product to get started.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>

            </div>

        </section>

    </main>

</div>

<!-- Load JavaScript for sidebar controls and light/dark theme switching. -->
<script src="assets/js/ui-controls.js?v=1"></script>
</body>
</html>
