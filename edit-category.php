
<?php
// Connect to the StockWise database.
require_once __DIR__ . "/config/database.php";

// Get and validate the category ID from the URL.
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

// Redirect to the categories page if the ID is invalid.
if (!$id || $id < 1) {
    header("Location: categories.php?error=" . urlencode("Invalid category selected."));
    exit;
}

// Retrieve the selected category from the database.
$stmt = $conn->prepare("SELECT * FROM categories WHERE category_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$category = $result->fetch_assoc();

// Redirect if the selected category does not exist.
if (!$category) {
    header("Location: categories.php?error=" . urlencode("Category not found."));
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Set the page character encoding and responsive layout. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category | StockWise</title>

    <!-- Load the dashboard layout and lavender theme stylesheets. -->
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/lavender-theme.css?v=1">
</head>
<body>

<div class="dashboard-layout">

    <!-- Sidebar navigation for moving between StockWise pages. -->
    <aside class="sidebar">

        <!-- Updated StockWise Branding -->
        <a href="index.php" class="brand">
            <span class="brand-icon">S</span>
            <span>StockWise</span>
        </a>

        <nav class="sidebar-nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="inventory.php">Inventory</a>
            <a href="categories.php" class="active">Categories</a>
            <a href="transactions.php">Stock Transactions</a>
            <a href="reports.php">Reports</a>
        </nav>

        <div class="sidebar-bottom">
            <a href="index.php">Back to Website</a>
        </div>

    </aside>

    <!-- Main area containing the category editing form. -->
    <main class="main-content">

        <!-- Page heading and short description. -->
        <header class="topbar">
            <h1>Edit Category</h1>
            <p>Update the category information in your inventory.</p>
        </header>

        <!-- Form section for displaying and editing category details. -->
        <section class="content-card">

            <div class="section-header">
                <h2>Category Information</h2>
                <p>Change the category name or description below.</p>
            </div>

            <!-- Submit updated category information to the update action. -->
            <form action="actions/update-category.php" method="POST">

                <!-- Hidden field passes the category ID to the update process. -->
                <input
                    type="hidden"
                    name="category_id"
                    value="<?php echo (int)$category['category_id']; ?>"
                >

                <!-- Input fields are pre-filled with the existing category details. -->
                <div class="form-grid">

                    <div class="form-group">
                        <label for="category_name">Category Name</label>
                        <input
                            type="text"
                            id="category_name"
                            name="category_name"
                            value="<?php echo htmlspecialchars($category['category_name']); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <input
                            type="text"
                            id="description"
                            name="description"
                            value="<?php echo htmlspecialchars($category['description'] ?? ''); ?>"
                        >
                    </div>

                </div>

                <!-- Button for saving the changes or returning without updating. -->
                <button type="submit" class="primary-button">
                    Save Changes
                </button>

                <a href="categories.php" class="action-link">
                    Cancel
                </a>

            </form>

        </section>

    </main>

</div>

<!-- Load JavaScript for the sidebar and theme controls. -->
<script src="assets/js/ui-controls.js?v=1"></script>

</body>
</html>
