
<?php
/* =========================================
   DATABASE CONNECTION
   Connect to the StockWise database so the
   page can retrieve and display categories.
========================================= */

require_once __DIR__ . "/config/database.php";

/* =========================================
   FETCH CATEGORIES
   Retrieve all categories and arrange them
   alphabetically by category name.
========================================= */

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

    <!-- Load the dashboard layout and unified lavender theme stylesheets. -->
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/lavender-theme.css?v=1">
</head>
<body>

<div class="dashboard-layout">

    <!-- =========================================
         SIDEBAR
         Provides navigation links to the main
         sections of the StockWise system.
    ========================================== -->

    <aside class="sidebar">

        <a href="index.php" class="brand">
            <span class="brand-icon">S</span>
            <span>StockWise</span>
        </a>

        <p class="menu-label">MAIN MENU</p>

        <!-- Navigation links for the available system pages. -->
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item">Dashboard</a>
            <a href="inventory.php" class="nav-item">Inventory</a>
            <a href="categories.php" class="nav-item active">Categories</a>
            <a href="transactions.php" class="nav-item">Stock Transactions</a>
            <a href="reports.php" class="nav-item">Reports</a>
        </nav>

        <!-- Provides a link back to the public landing page. -->
        <div class="sidebar-bottom">
            <a href="index.php" class="nav-item">Back to Website</a>
        </div>

    </aside>

    <!-- =========================================
         MAIN CONTENT
         Contains the category management interface,
         including notifications, summary, form,
         and category records.
    ========================================== -->

    <main class="main-content">

        <!-- Page title and short description. -->
        <header class="topbar">
            <div>
                <h2>Categories</h2>
                <p>Organize and manage your inventory categories.</p>
            </div>
        </header>

        <!-- =========================================
             NOTIFICATIONS
             Display success or error messages passed
             through the URL after an operation.
        ========================================== -->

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

        <!-- =========================================
             CATEGORY SUMMARY
             Display the total number of categories
             currently retrieved from the database.
        ========================================== -->

        <section class="summary-cards">

            <div class="summary-card">
                <p>Total Categories</p>
                <h2><?= $totalCategories ?></h2>
                <span>Categories in your inventory</span>
            </div>

        </section>

        <!-- =========================================
             ADD CATEGORY FORM
             Allows users to enter a category name
             and description before saving it.
        ========================================== -->

        <section class="content-card" id="add-category">

            <div class="section-header">
                <div>
                    <h2>Add New Category</h2>
                    <p>Create a category to organize your products.</p>
                </div>
            </div>

            <!-- Send the submitted category information to the add-category action. -->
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

                <!-- Submit the form to save the new category. -->
                <button type="submit" class="primary-button">
                    Save Category
                </button>

            </form>

        </section>

        <!-- =========================================
             CATEGORY TABLE
             Display all available categories with
             their IDs, names, descriptions, and actions.
        ========================================== -->

        <section class="content-card">

            <div class="section-header">
                <div>
                    <h2>All Categories</h2>
                    <p>Manage your available inventory categories.</p>
                </div>
            </div>

            <div class="table-container">

                <table>
                    <!-- Column headings for the category records. -->
                    <thead>
                        <tr>
                            <th>Category ID</th>
                            <th>Category Name</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <!-- Check whether category records are available. -->
                        <?php if ($totalCategories > 0): ?>

                            <!-- Retrieve and display each category one at a time. -->
                            <?php while ($category = $result->fetch_assoc()): ?>

                                <tr>

                                    <!-- Display the category ID as an integer. -->
                                    <td>
                                        #<?= (int)$category["category_id"] ?>
                                    </td>

                                    <!-- Display the category name safely. -->
                                    <td>
                                        <strong>
                                            <?= htmlspecialchars($category["category_name"]) ?>
                                        </strong>
                                    </td>

                                    <!-- Display the description or a default message if empty. -->
                                    <td>
                                        <?= htmlspecialchars($category["description"] ?? "No description") ?>
                                    </td>

                                    <!-- Provide editing and deletion actions for each category. -->
                                    <td>

                                        <!-- Open the edit page with the selected category ID. -->
                                        <a
                                            class="action-link"
                                            href="edit-category.php?id=<?= (int)$category["category_id"] ?>"
                                        >
                                            Edit
                                        </a>

                                        <!-- Submit the selected category ID to the delete action. -->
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

                        <!-- Display a message when no categories exist. -->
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

<!-- Load JavaScript for the sidebar controls and theme switching. -->
<script src="assets/js/ui-controls.js?v=1"></script>
</body>
</html>
