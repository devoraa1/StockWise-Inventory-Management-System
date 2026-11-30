
<?php
require_once __DIR__ . "/../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../inventory.php");
    exit;
}

$id = filter_input(INPUT_POST, "product_id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: ../inventory.php?error=" . urlencode("Invalid product selected."));
    exit;
}

$stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        header("Location: ../inventory.php?success=" . urlencode("Product deleted successfully!"));
    } else {
        header("Location: ../inventory.php?error=" . urlencode("Product not found."));
    }
} else {
    header("Location: ../inventory.php?error=" . urlencode("Unable to delete product."));
}

$stmt->close();
$conn->close();
exit;
?>
