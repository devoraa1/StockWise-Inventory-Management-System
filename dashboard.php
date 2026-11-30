
<?php
require_once __DIR__ . "/config/database.php";

// Dashboard summary
$totalProducts = $conn->query("
    SELECT COUNT(*) AS total FROM products
")->fetch_assoc()['total'];

$totalStock = $conn->query("
    SELECT COALESCE(SUM(quantity), 0) AS total FROM products
")->fetch_assoc()['total'];

$lowStock = $conn->query("
    SELECT COUNT(*) AS total
    FROM products
    WHERE quantity > 0 AND quantity <= reorder_level
")->fetch_assoc()['total'];

$outOfStock = $conn->query("
    SELECT COUNT(*) AS total
    FROM products
    WHERE quantity = 0
")->fetch_assoc()['total'];

// Recent products
$recentProducts = $conn->query("
    SELECT products.*, categories.category_name
    FROM products
    LEFT JOIN categories
        ON products.category_id = categories.category_id
    ORDER BY products.created_at DESC
    LIMIT 5
");

// Stock alerts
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

    <link rel="stylesheet" href="assets/css/dashboard.css?v=2">
    <link rel="stylesheet" href="assets/css/lavender-theme.css?v=1">
</head>
<body>

<div class="dashboard-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <a href="index.php" class="brand">
            <span class="brand-icon">S</span>
            <span>StockWise</span>
        </a>

        <p class="menu-label">MAIN MENU</p>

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

        <div class="sidebar-bottom">
            <a href="index.php" class="nav-item">
                <span class="nav-icon">←</span>
                <span>Back to Home</span>
            </a>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOP BAR -->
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

        <!-- PAGE INTRO -->
        <section class="page-intro">

            <div>
                <h1>Inventory Overview</h1>
                <p>Here's what's happening with your stock today.</p>
            </div>

            <a href="inventory.php" class="add-button">
                + Add Product
            </a>

        </section>

        <!-- SUMMARY CARDS -->
        <section class="summary-grid">

            <div class="summary-card">
                <div class="summary-icon blue">▦</div>
                <p>Total Products</p>
                <h2><?= number_format($totalProducts) ?></h2>
                <small>Registered products</small>
            </div>

            <div class="summary-card">
                <div class="summary-icon green">▤</div>
                <p>Total Stock Units</p>
                <h2><?= number_format($totalStock) ?></h2>
                <small>Available units</small>
            </div>

            <div class="summary-card">
                <div class="summary-icon orange">◷</div>
                <p>Low Stock</p>
                <h2><?= number_format($lowStock) ?></h2>
                <small>Products needing attention</small>
            </div>

            <div class="summary-card">
                <div class="summary-icon red">!</div>
                <p>Out of Stock</p>
                <h2><?= number_format($outOfStock) ?></h2>
                <small>Products unavailable</small>
            </div>

        </section>

        <!-- STOCK ALERTS -->
        <section class="inventory-panel">

            <div class="panel-heading">

                <div>
                    <h3>Stock Alerts</h3>
                    <p>Products that need your attention.</p>
                </div>

                <a href="inventory.php">View Inventory →</a>

            </div>

            <div class="table-container">

                <table>
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Available Quantity</th>
                            <th>Reorder Level</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($stockAlerts && $stockAlerts->num_rows > 0): ?>

                        <?php while ($alert = $stockAlerts->fetch_assoc()): ?>

                            <?php
                                if ((int)$alert['quantity'] === 0) {
                                    $alertStatus = "Out of Stock";
                                    $alertClass = "out";
                                } else {
                                    $alertStatus = "Low Stock";
                                    $alertClass = "low";
                                }
                            ?>

                            <tr>
                                <td>
                                    <strong>
                                        <?= htmlspecialchars($alert['product_name']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= number_format($alert['quantity']) ?>
                                </td>

                                <td>
                                    <?= number_format($alert['reorder_level']) ?>
                                </td>

                                <td>
                                    <span class="status-badge <?= $alertClass ?>">
                                        <?= $alertStatus ?>
                                    </span>
                                </td>
                            </tr>

                        <?php endwhile; ?>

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

        <!-- RECENT INVENTORY -->
        <section class="inventory-panel">

            <div class="panel-heading">

                <div>
                    <h3>Recent Inventory</h3>
                    <p>Your latest registered products.</p>
                </div>

                <a href="inventory.php">View All →</a>

            </div>

            <div class="table-container">

                <table>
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

                    <?php if ($recentProducts && $recentProducts->num_rows > 0): ?>

                        <?php while ($product = $recentProducts->fetch_assoc()): ?>

                            <?php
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
                                <td>
                                    <strong>
                                        <?= htmlspecialchars($product['product_name']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= htmlspecialchars($product['category_name'] ?? 'Uncategorized') ?>
                                </td>

                                <td>
                                    <?= number_format($product['quantity']) ?>
                                </td>

                                <td>
                                    ₱<?= number_format($product['unit_price'], 2) ?>
                                </td>

                                <td>
                                    <span class="status-badge <?= $statusClass ?>">
                                        <?= $status ?>
                                    </span>
                                </td>
                            </tr>

                        <?php endwhile; ?>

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


<script src="assets/js/ui-controls.js?v=1"></script>
</body>
</html>
