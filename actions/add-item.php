
<?php
require_once __DIR__ . "/../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../inventory.php");
    exit;
}

$productName = trim($_POST['product_name'] ?? '');
$categoryId = $_POST['category_id'] ?? '';
$quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
$unitPrice = filter_var($_POST['unit_price'] ?? null, FILTER_VALIDATE_FLOAT);
$reorderLevel = filter_var($_POST['reorder_level'] ?? null, FILTER_VALIDATE_INT);
$description = trim($_POST['description'] ?? '');

if (
    $productName === '' ||
    $quantity === false || $quantity === null || $quantity < 0 ||
    $unitPrice === false || $unitPrice === null || $unitPrice < 0 ||
    $reorderLevel === false || $reorderLevel === null || $reorderLevel < 0
) {
    header("Location: ../inventory.php?error=" . urlencode("Please enter valid product information."));
    exit;
}

$categoryId = ($categoryId === '') ? null : (int)$categoryId;

if ($categoryId !== null) {
    $check = $conn->prepare("SELECT category_id FROM categories WHERE category_id = ?");
    $check->bind_param("i", $categoryId);
    $check->execute();

    if ($check->get_result()->num_rows === 0) {
        header("Location: ../inventory.php?error=" . urlencode("Invalid category selected."));
        exit;
    }
}

$stmt = $conn->prepare("
    INSERT INTO products
    (product_name, description, category_id, quantity, unit_price, reorder_level)
    VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "ssiidi",
    $productName,
    $description,
    $categoryId,
    $quantity,
    $unitPrice,
    $reorderLevel
);

if ($stmt->execute()) {
    header("Location: ../inventory.php?success=" . urlencode("Product added successfully!"));
} else {
    header("Location: ../inventory.php?error=" . urlencode("Unable to add product."));
}

exit;
?>
