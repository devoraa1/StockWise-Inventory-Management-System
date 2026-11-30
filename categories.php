
<?php
require_once __DIR__ . "/config/database.php";

// Fetch categories
$result = $conn->query("
    SELECT * FROM categories
    ORDER BY category_name ASC
");

$totalCategories = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories | StockWise</title>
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
            <a href="categories.php" class="nav-item active">Categories</a>
            <a href="transactions.php" class="nav-item">Stock Transactions</a>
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
                <h2>Categories</h2>
                <p>Organize and manage your inventory categories.</p>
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

        <!-- SUMMARY -->
        <section class="summary-cards">

            <div class="summary-card">
                <p>Total Categories</p>
                <h2><?= $totalCategories ?></h2>
                <span>Categories in your inventory</span>
            </div>

        </section>

        <!-- ADD CATEGORY -->
        <section class="content-card" id="add-category">

            <div class="section-header">
                <div>
                    <h2>Add New Category</h2>
                    <p>Create a category to organize your products.</p>
                </div>
            </div>

            <form action="actions/add-category.php" method="POST">

                <div class="form-grid">

                    <div class="form-group">
                        <label>Category Name</label>
                        <input
                            type="text"
                            name="category_name"
                            placeholder="e.g. School Supplies"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <input
                            type="text"
                            name="description"
                            placeholder="Enter category description"
                        >
                    </div>

                </div>

                <button type="submit" class="primary-button">
                    Save Category
                </button>

            </form>

        </section>

        <!-- CATEGORY TABLE -->
        <section class="content-card">

            <div class="section-header">
                <div>
                    <h2>All Categories</h2>
                    <p>Manage your available inventory categories.</p>
                </div>
            </div>

            <div class="table-container">

                <table>
                    <thead>
                        <tr>
                            <th>Category ID</th>
                            <th>Category Name</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($totalCategories > 0): ?>

                            <?php while ($category = $result->fetch_assoc()): ?>

                                <tr>

                                    <td>
                                        #<?= (int)$category["category_id"] ?>
                                    </td>

                                    <td>
                                        <strong>
                                            <?= htmlspecialchars($category["category_name"]) ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($category["description"] ?? "No description") ?>
                                    </td>

                                    <td>

                                        <a
                                            class="action-link"
                                            href="edit-category.php?id=<?= (int)$category["category_id"] ?>"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="actions/delete-category.php"
                                            method="POST"
                                            class="delete-form"
                                            onsubmit="return confirm('Are you sure you want to delete this category?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="category_id"
                                                value="<?= (int)$category["category_id"] ?>"
                                            >

                                            <button type="submit" class="delete-button">
                                                Delete
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="4" class="empty-state">
                                    No categories found.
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
