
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

// Retrieve the product information submitted through the form.
// filter_var() validates the numeric inputs, while trim() removes
// unnecessary spaces from the text fields.
$productName = trim($_POST['product_name'] ?? '');
$categoryId = $_POST['category_id'] ?? '';
$quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
$unitPrice = filter_var($_POST['unit_price'] ?? null, FILTER_VALIDATE_FLOAT);
$reorderLevel = filter_var($_POST['reorder_level'] ?? null, FILTER_VALIDATE_INT);
$description = trim($_POST['description'] ?? '');

// Validate the submitted product information.
// The product name must not be empty, and the quantity, unit price,
// and reorder level must contain valid, non-negative numbers.
if (
    $productName === '' ||
    $quantity === false || $quantity === null || $quantity < 0 ||
    $unitPrice === false || $unitPrice === null || $unitPrice < 0 ||
    $reorderLevel === false || $reorderLevel === null || $reorderLevel < 0
) {
    header("Location: ../inventory.php?error=" . urlencode("Please enter valid product information."));
    exit;
}

// Convert the selected category ID into an integer.
// If no category was selected, assign null instead.
$categoryId = ($categoryId === '') ? null : (int)$categoryId;

// Check whether the selected category exists in the categories table.
// This prevents the product from being assigned to an invalid category.
if ($categoryId !== null) {
    $check = $conn->prepare("SELECT category_id FROM categories WHERE category_id = ?");
    $check->bind_param("i", $categoryId);
    $check->execute();

    // If the category does not exist, redirect the user with an error message.
    if ($check->get_result()->num_rows === 0) {
        header("Location: ../inventory.php?error=" . urlencode("Invalid category selected."));
        exit;
    }
}

// Prepare an INSERT query to save the new product in the products table.
// The question marks (?) act as placeholders for the submitted product values.
// Prepared statements help protect against SQL injection.
$stmt = $conn->prepare("
    INSERT INTO products
    (product_name, description, category_id, quantity, unit_price, reorder_level)
    VALUES (?, ?, ?, ?, ?, ?)
");

// Bind the product information to the SQL query.
// The type string "ssiidi" represents the data types of the six values:
// s = product name, s = description, i = category ID,
// i = quantity, d = unit price, and i = reorder level.
$stmt->bind_param(
    "ssiidi",
    $productName,
    $description,
    $categoryId,
    $quantity,
    $unitPrice,
    $reorderLevel
);

// Execute the INSERT query and check whether the product was added successfully.
// Redirect the user with the appropriate success or error message.
if ($stmt->execute()) {
    header("Location: ../inventory.php?success=" . urlencode("Product added successfully!"));
} else {
    header("Location: ../inventory.php?error=" . urlencode("Unable to add product."));
}

// End the script after processing the product information.
exit;
?>
