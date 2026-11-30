
<?php
require_once __DIR__ . "/../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../inventory.php");
    exit;
}

$id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
$productName = trim($_POST['product_name'] ?? '');
$categoryId = $_POST['category_id'] ?? '';
$quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
$unitPrice = filter_var($_POST['unit_price'] ?? null, FILTER_VALIDATE_FLOAT);
$reorderLevel = filter_var($_POST['reorder_level'] ?? null, FILTER_VALIDATE_INT);
$description = trim($_POST['description'] ?? '');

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

$categoryId = ($categoryId === '') ? null : filter_var($categoryId, FILTER_VALIDATE_INT);

if ($categoryId !== null && ($categoryId === false || $categoryId < 1)) {
    header("Location: ../inventory.php?error=" . urlencode("Invalid category."));
    exit;
}

if ($categoryId !== null) {
    $check = $conn->prepare("SELECT category_id FROM categories WHERE category_id = ?");
    $check->bind_param("i", $categoryId);
    $check->execute();

    if ($check->get_result()->num_rows === 0) {
        header("Location: ../inventory.php?error=" . urlencode("Selected category does not exist."));
        exit;
    }
}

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

if ($stmt->execute()) {
    header("Location: ../inventory.php?success=" . urlencode("Product updated successfully!"));
} else {
    header("Location: ../inventory.php?error=" . urlencode("Unable to update product."));
}

exit;
?>
