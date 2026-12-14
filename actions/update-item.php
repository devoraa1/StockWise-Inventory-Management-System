
<?php

// Include the database connection file to allow this script
// to communicate with the MySQL database.
require_once __DIR__ . "/../config/database.php";

// Only allow this script to process form submissions using POST.
// If accessed directly, redirect the user to the Inventory page.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../inventory.php");
    exit;
}

// Retrieve the product information submitted through the edit form.
// filter_input() and filter_var() validate numeric values,
// while trim() removes unnecessary spaces from text fields.
$id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
$productName = trim($_POST['product_name'] ?? '');
$categoryId = $_POST['category_id'] ?? '';
$quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
$unitPrice = filter_var($_POST['unit_price'] ?? null, FILTER_VALIDATE_FLOAT);
$reorderLevel = filter_var($_POST['reorder_level'] ?? null, FILTER_VALIDATE_INT);
$description = trim($_POST['description'] ?? '');

// Validate the submitted product information.
// The product ID must be valid, the product name must not be empty,
// and the quantity, unit price, and reorder level must be valid
// non-negative numbers.
if (
    !$id || $id < 1 ||
    $productName === '' ||
    $quantity === false || $quantity === null || $quantity < 0 ||
    $unitPrice === false || $unitPrice === null || $unitPrice < 0 ||
    $reorderLevel === false || $reorderLevel === null || $reorderLevel < 0
) {
    header("Location: ../inventory.php?error=" . urlencode("Please enter valid product information."));
    exit;
}

// Convert the category ID into an integer if a category was selected.
// If no category was selected, assign null instead.
$categoryId = ($categoryId === '') ? null : filter_var($categoryId, FILTER_VALIDATE_INT);

// Validate the category ID when a category has been selected.
// The ID must be a valid positive integer.
if ($categoryId !== null && ($categoryId === false || $categoryId < 1)) {
    header("Location: ../inventory.php?error=" . urlencode("Invalid category."));
    exit;
}

// Check whether the selected category exists in the categories table.
// This prevents the product from being assigned to a category
// that is not available in the database.
if ($categoryId !== null) {
    $check = $conn->prepare("SELECT category_id FROM categories WHERE category_id = ?");
    $check->bind_param("i", $categoryId);
    $check->execute();

    if ($check->get_result()->num_rows === 0) {
        header("Location: ../inventory.php?error=" . urlencode("Selected category does not exist."));
        exit;
    }
}

// Prepare an SQL UPDATE statement to modify the selected product.
// It updates the product name, description, category, quantity,
// unit price, and reorder level using the product ID.
$stmt = $conn->prepare("
    UPDATE products
    SET product_name = ?,
        description = ?,
        category_id = ?,
        quantity = ?,
        unit_price = ?,
        reorder_level = ?
    WHERE product_id = ?
");

// Bind the updated product information to the SQL query.
// The type string "ssiidii" specifies the data types:
// s = product name, s = description, i = category ID,
// i = quantity, d = unit price, i = reorder level,
// and i = product ID.
$stmt->bind_param(
    "ssiidii",
    $productName,
    $description,
    $categoryId,
    $quantity,
    $unitPrice,
    $reorderLevel,
    $id
);

// Execute the UPDATE statement and check whether the product
// information was successfully updated in the database.
if ($stmt->execute()) {
    header("Location: ../inventory.php?success=" . urlencode("Product updated successfully!"));
} else {
    header("Location: ../inventory.php?error=" . urlencode("Unable to update product."));
}

// End the script after processing the product update.
exit;
?>
