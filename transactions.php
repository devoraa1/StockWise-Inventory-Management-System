
<?php
require_once __DIR__ . "/config/database.php";

// Get all products for the transaction form.
$products = $conn->query("
    SELECT product_id, product_name, quantity
    FROM products
    ORDER BY product_name ASC
");

// Get transaction history.
$transactions = $conn->query("
    SELECT st.*, p.product_name
    FROM stock_transactions st
    INNER JOIN products p ON st.product_id = p.product_id
    ORDER BY st.transaction_date DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Transactions | StockWise</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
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
            <a href="dashboard.php" class="nav-item">Dashboard</a>
            <a href="inventory.php" class="nav-item">Inventory</a>
            <a href="categories.php" class="nav-item">Categories</a>
            <a href="transactions.php" class="nav-item active">Stock Transactions</a>
            <a href="reports.php" class="nav-item">Reports</a>
        </nav>

        <div class="sidebar-bottom">
            <a href="index.php" class="nav-item">Back to Website</a>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">
            <div>
                <h2>Stock Transactions</h2>
                <p>Record and monitor stock movements.</p>
            </div>
        </header>

        <!-- NOTIFICATIONS -->
        <?php if (isset($_GET["success"])): ?>
            <div class="notice success">
                <?= htmlspecialchars($_GET["success"]) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET["error"])): ?>
            <div class="notice error">
                <?= htmlspecialchars($_GET["error"]) ?>
            </div>
        <?php endif; ?>

        <!-- RECORD TRANSACTION -->
        <section class="content-card">

            <div class="section-header">
                <div>
                    <h2>Record Stock Transaction</h2>
                    <p>Add stock to or remove stock from your inventory.</p>
                </div>
            </div>

            <form action="actions/add-transaction.php" method="POST">

                <div class="form-grid">

                    <div class="form-group">
                        <label for="product_id">Select Product</label>

                        <select name="product_id" id="product_id" required>
                            <option value="">Choose a product</option>

                            <?php while ($product = $products->fetch_assoc()): ?>
                                <option value="<?= (int)$product["product_id"] ?>">
                                    <?= htmlspecialchars($product["product_name"]) ?>
                                    (Available: <?= (int)$product["quantity"] ?>)
                                </option>
                            <?php endwhile; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label for="transaction_type">Transaction Type</label>

                        <select name="transaction_type" id="transaction_type" required>
                            <option value="">Select transaction type</option>
                            <option value="Stock In">Stock In</option>
                            <option value="Stock Out">Stock Out</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="quantity">Quantity</label>

                        <input
                            type="number"
                            name="quantity"
                            id="quantity"
                            min="1"
                            placeholder="Enter quantity"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="notes">Notes (Optional)</label>

                        <input
                            type="text"
                            name="notes"
                            id="notes"
                            placeholder="Enter transaction notes"
                        >
                    </div>

                </div>

                <button type="submit" class="primary-button">
                    Save Transaction
                </button>

            </form>

        </section>

        <!-- TRANSACTION HISTORY -->
        <section class="content-card">

            <div class="section-header">
                <div>
                    <h2>Transaction History</h2>
                    <p>Review your previous stock movements.</p>
                </div>
            </div>

            <div class="table-container">

                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Type</th>
                            <th>Quantity</th>
                            <th>Notes</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($transactions && $transactions->num_rows > 0): ?>

                            <?php while ($transaction = $transactions->fetch_assoc()): ?>

                                <tr>

                                    <td>
                                        <strong>
                                            <?= htmlspecialchars($transaction["product_name"]) ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?php if ($transaction["transaction_type"] === "Stock In"): ?>
                                            <span class="status-badge in">Stock In</span>
                                        <?php else: ?>
                                            <span class="status-badge out">Stock Out</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= number_format((int)$transaction["quantity"]) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($transaction["notes"] ?? "—") ?>
                                    </td>

                                    <td>
                                        <?= date(
                                            "M d, Y h:i A",
                                            strtotime($transaction["transaction_date"])
                                        ) ?>
                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="empty-state">
                                    No transactions recorded yet.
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
