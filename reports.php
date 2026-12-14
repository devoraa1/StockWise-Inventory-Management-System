
<?php
// Connect to the StockWise database.
require_once __DIR__ . "/config/database.php";

// Retrieve the total number of registered products.
$totalProducts = $conn->query("
    SELECT COUNT(*) AS total FROM products
")->fetch_assoc()["total"];

// Calculate the total quantity of all products in the inventory.
$totalStock = $conn->query("
    SELECT COALESCE(SUM(quantity), 0) AS total FROM products
")->fetch_assoc()["total"];

// Calculate the total inventory value by multiplying quantity by unit price.
$totalValue = $conn->query("
    SELECT COALESCE(SUM(quantity * unit_price), 0) AS total
    FROM products
")->fetch_assoc()["total"];

// Count products that have stock remaining but are at or below their reorder level.
$lowStock = $conn->query("
    SELECT COUNT(*) AS total
    FROM products
    WHERE quantity > 0 AND quantity <= reorder_level
")->fetch_assoc()["total"];

// Count products that have zero available quantity.
$outOfStock = $conn->query("
    SELECT COUNT(*) AS total
    FROM products
    WHERE quantity = 0
")->fetch_assoc()["total"];

// Retrieve all products and their category names for the complete inventory report.
$inventoryReport = $conn->query("
    SELECT p.*, c.category_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.category_id
    ORDER BY p.product_name ASC
");

// Retrieve the latest 10 stock transactions and their corresponding product names.
$transactionReport = $conn->query("
    SELECT st.*, p.product_name
    FROM stock_transactions st
    INNER JOIN products p ON st.product_id = p.product_id
    ORDER BY st.transaction_date DESC
    LIMIT 10
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Set the page character encoding and responsive layout. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports | StockWise</title>

    <!-- Load the main dashboard layout stylesheet. -->
    <link rel="stylesheet" href="assets/css/dashboard.css">

    <!-- Internal styles for report-specific layouts, tables, and print settings. -->
    <style>
        /* Layout and appearance of the report page introduction. */
        .report-intro {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin: 30px 0 25px;
        }

        .report-intro h1 {
            margin-bottom: 6px;
        }

        .report-intro p {
            color: #748094;
        }

        /* Styling for the button that prints the report. */
        .print-button {
            background: #142b4a;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
        }

        .print-button:hover {
            background: #2563eb;
        }

        /* Grid layout and appearance of the inventory summary cards. */
        .report-summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .report-card {
            background: white;
            border: 1px solid #e8edf3;
            border-radius: 12px;
            padding: 22px;
        }

        .report-card p {
            color: #748094;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .report-card h2 {
            color: #6551da;
            font-size: 25px;
        }

        /* Main container for the inventory and transaction reports. */
        .report-section {
            background: white;
            border: 1px solid #e8edf3;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 22px;
        }

        .report-section h3 {
            color: #142b4a;
            margin-bottom: 6px;
        }

        .report-section .section-description {
            color: #748094;
            font-size: 13px;
            margin-bottom: 20px;
        }

        /* Allow report tables to scroll horizontally on smaller screens. */
        .report-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        .report-table th,
        .report-table td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
        }

        .report-table th {
            color: #748094;
            background: #f8fafc;
            font-weight: 600;
        }

        .report-table td {
            color: #253247;
        }

        /* Appearance of messages displayed when a report has no records. */
        .report-empty {
            text-align: center !important;
            color: #748094 !important;
            padding: 25px !important;
        }

        /* General appearance of stock and transaction status labels. */
        .report-status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        /* Colors for the different inventory stock statuses. */
        .report-status.in {
            background: #dcfce7;
            color: #15803d;
        }

        .report-status.low {
            background: #fff4db;
            color: #b7791f;
        }

        .report-status.out {
            background: #fee2e2;
            color: #dc2626;
        }

        /* Colors for stock-in and stock-out transaction labels. */
        .report-status.stock-in {
            background: #dcfce7;
            color: #15803d;
        }

        .report-status.stock-out {
            background: #fee2e2;
            color: #dc2626;
        }

        /* Styling for the report generation date and time. */
        .report-footer {
            color: #748094;
            font-size: 12px;
            text-align: right;
            margin-top: 15px;
        }

        /* Adjust the summary cards for medium-sized screens. */
        @media (max-width: 900px) {
            .report-summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        /* Adjust the summary cards and introduction for mobile screens. */
        @media (max-width: 550px) {
            .report-summary {
                grid-template-columns: 1fr;
            }

            .report-intro {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        /* Adjust the report layout when the user prints the page. */
        @media print {
            body {
                background: white !important;
            }

            /* Hide navigation and the print button on the printed report. */
            .sidebar,
            .topbar,
            .print-button {
                display: none !important;
            }

            .dashboard-layout {
                display: block !important;
            }

            .main-content {
                width: 100% !important;
                padding: 10px !important;
            }

            /* Prevent report cards and sections from splitting across pages. */
            .report-section,
            .report-card {
                break-inside: avoid;
                border: 1px solid #ddd;
            }

            .report-intro {
                margin-top: 0;
            }

            .report-table {
                min-width: 100%;
            }
        }
    </style>

    <!-- Load the unified lavender theme after the dashboard and internal report styles. -->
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

        <!-- Navigation links with Reports highlighted as the active page. -->
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item">▦ Dashboard</a>
            <a href="inventory.php" class="nav-item">▤ Inventory</a>
            <a href="categories.php" class="nav-item">▧ Categories</a>
            <a href="transactions.php" class="nav-item">↔ Stock Transactions</a>
            <a href="reports.php" class="nav-item active">▥ Reports</a>
        </nav>

        <div class="sidebar-bottom">
            <a href="index.php" class="nav-item">← Back to Home</a>
        </div>

    </aside>

    <!-- Main content area containing inventory summaries and reports. -->
    <main class="main-content">

        <!-- Page heading and description. -->
        <header class="topbar">
            <div>
                <h2>Reports</h2>
                <p>Review your inventory performance and stock records.</p>
            </div>
        </header>

        <!-- Report introduction and print functionality. -->
        <section class="report-intro">
            <div>
                <h1>Inventory Reports</h1>
                <p>Summary of your current inventory and stock activities.</p>
            </div>

            <!-- Open the browser's print dialog to print or save the report. -->
            <button class="print-button" onclick="window.print()">
                Print Report
            </button>
        </section>

        <!-- Summary cards displaying the overall inventory statistics. -->
        <section class="report-summary">

            <!-- Display the total number of registered products. -->
            <div class="report-card">
                <p>Total Products</p>
                <h2><?= number_format($totalProducts) ?></h2>
            </div>

            <!-- Display the combined quantity of all products. -->
            <div class="report-card">
                <p>Total Stock Units</p>
                <h2><?= number_format($totalStock) ?></h2>
            </div>

            <!-- Display the total estimated value of the current inventory. -->
            <div class="report-card">
                <p>Total Inventory Value</p>
                <h2>₱<?= number_format($totalValue, 2) ?></h2>
            </div>

            <!-- Display the number of products that have low stock. -->
            <div class="report-card">
                <p>Low Stock Products</p>
                <h2><?= number_format($lowStock) ?></h2>
            </div>

            <!-- Display the number of products with zero stock. -->
            <div class="report-card">
                <p>Out of Stock Products</p>
                <h2><?= number_format($outOfStock) ?></h2>
            </div>

            <!-- Calculate and display the number of products with sufficient stock. -->
            <div class="report-card">
                <p>Products In Stock</p>
                <h2><?= number_format($totalProducts - $lowStock - $outOfStock) ?></h2>
            </div>

        </section>

        <!-- Complete inventory report showing product and stock information. -->
        <section class="report-section">

            <h3>Inventory Report</h3>
            <p class="section-description">
                Complete list of registered products and their current stock information.
            </p>

            <div class="report-table-wrapper">

                <table class="report-table">

                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total Value</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <!-- Check whether inventory records are available. -->
                    <?php if ($inventoryReport && $inventoryReport->num_rows > 0): ?>

                        <!-- Loop through each product retrieved for the inventory report. -->
                        <?php while ($product = $inventoryReport->fetch_assoc()): ?>

                            <?php
                                // Get the product quantity and reorder level as integers.
                                $quantity = (int)$product["quantity"];
                                $reorderLevel = (int)$product["reorder_level"];

                                // Determine the stock status based on the available quantity.
                                if ($quantity === 0) {
                                    $status = "Out of Stock";
                                    $statusClass = "out";
                                } elseif ($quantity <= $reorderLevel) {
                                    $status = "Low Stock";
                                    $statusClass = "low";
                                } else {
                                    $status = "In Stock";
                                    $statusClass = "in";
                                }

                                // Calculate the total value of the product's available stock.
                                $productValue = $quantity * (float)$product["unit_price"];
                            ?>

                            <tr>
                                <!-- Display the product name. -->
                                <td>
                                    <strong>
                                        <?= htmlspecialchars($product["product_name"]) ?>
                                    </strong>
                                </td>

                                <!-- Display the assigned category or Uncategorized if none exists. -->
                                <td>
                                    <?= htmlspecialchars($product["category_name"] ?? "Uncategorized") ?>
                                </td>

                                <!-- Display the current quantity. -->
                                <td><?= number_format($quantity) ?></td>

                                <!-- Display the price for one unit of the product. -->
                                <td>
                                    ₱<?= number_format($product["unit_price"], 2) ?>
                                </td>

                                <!-- Display the total value based on quantity and unit price. -->
                                <td>
                                    ₱<?= number_format($productValue, 2) ?>
                                </td>

                                <!-- Display the product's stock status. -->
                                <td>
                                    <span class="report-status <?= $statusClass ?>">
                                        <?= $status ?>
                                    </span>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <!-- Display a message when no inventory records are available. -->
                        <tr>
                            <td colspan="6" class="report-empty">
                                No inventory records available.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- Transaction report showing the latest stock-in and stock-out activities. -->
        <section class="report-section">

            <h3>Recent Stock Transactions</h3>
            <p class="section-description">
                Latest 10 stock-in and stock-out activities recorded in the system.
            </p>

            <div class="report-table-wrapper">

                <table class="report-table">

                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Transaction Type</th>
                            <th>Quantity</th>
                            <th>Notes</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                    <!-- Check whether stock transaction records are available. -->
                    <?php if ($transactionReport && $transactionReport->num_rows > 0): ?>

                        <!-- Loop through the latest transactions retrieved from the database. -->
                        <?php while ($transaction = $transactionReport->fetch_assoc()): ?>

                            <?php
                                // Assign a CSS class based on the transaction type.
                                $transactionClass =
                                    $transaction["transaction_type"] === "Stock In"
                                    ? "stock-in"
                                    : "stock-out";
                            ?>

                            <tr>
                                <!-- Display the product involved in the transaction. -->
                                <td>
                                    <strong>
                                        <?= htmlspecialchars($transaction["product_name"]) ?>
                                    </strong>
                                </td>

                                <!-- Display the transaction type with its corresponding style. -->
                                <td>
                                    <span class="report-status <?= $transactionClass ?>">
                                        <?= htmlspecialchars($transaction["transaction_type"]) ?>
                                    </span>
                                </td>

                                <!-- Display the quantity involved in the transaction. -->
                                <td>
                                    <?= number_format($transaction["quantity"]) ?>
                                </td>

                                <!-- Display the transaction notes or a dash if no notes exist. -->
                                <td>
                                    <?= htmlspecialchars($transaction["notes"] ?? "—") ?>
                                </td>

                                <!-- Format and display the transaction date and time. -->
                                <td>
                                    <?= date("M d, Y h:i A", strtotime($transaction["transaction_date"])) ?>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <!-- Display a message when no stock transactions have been recorded. -->
                        <tr>
                            <td colspan="5" class="report-empty">
                                No stock transactions recorded yet.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <!-- Display the date and time when the report was generated. -->
            <p class="report-footer">
                Report generated: <?= date("F d, Y h:i A") ?>
            </p>

        </section>

    </main>

</div>

<!-- Load JavaScript for the sidebar and theme controls. -->
<script src="assets/js/ui-controls.js?v=1"></script>
</body>
</html>
