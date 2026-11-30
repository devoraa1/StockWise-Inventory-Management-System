
<?php
require_once __DIR__ . "/../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../transactions.php");
    exit;
}

$productId = filter_var(
    $_POST["product_id"] ?? null,
    FILTER_VALIDATE_INT
);

$type = $_POST["transaction_type"] ?? "";
$quantity = filter_var(
    $_POST["quantity"] ?? null,
    FILTER_VALIDATE_INT
);
$notes = trim($_POST["notes"] ?? "");

if (
    !$productId || $productId < 1 ||
    !$quantity || $quantity < 1 ||
    !in_array($type, ["Stock In", "Stock Out"], true)
) {
    header("Location: ../transactions.php?error=" . urlencode("Please provide valid transaction details."));
    exit;
}

// Start a database transaction.
$conn->begin_transaction();

try {
    // Lock the selected product while checking its stock.
    $stmt = $conn->prepare(
        "SELECT quantity FROM products WHERE product_id = ? FOR UPDATE"
    );
    $stmt->bind_param("i", $productId);
    $stmt->execute();

    $product = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$product) {
        throw new Exception("Selected product was not found.");
    }

    $currentQuantity = (int)$product["quantity"];

    if ($type === "Stock Out" && $quantity > $currentQuantity) {
        throw new Exception("Insufficient stock. Available quantity: " . $currentQuantity);
    }

    // Calculate the new quantity.
    if ($type === "Stock In") {
        $newQuantity = $currentQuantity + $quantity;
    } else {
        $newQuantity = $currentQuantity - $quantity;
    }

    // Update product inventory.
    $update = $conn->prepare(
        "UPDATE products SET quantity = ? WHERE product_id = ?"
    );
    $update->bind_param("ii", $newQuantity, $productId);

    if (!$update->execute()) {
        throw new Exception("Unable to update product stock.");
    }
    $update->close();

    // Record the transaction history.
    $insert = $conn->prepare(
        "INSERT INTO stock_transactions
         (product_id, transaction_type, quantity, notes)
         VALUES (?, ?, ?, ?)"
    );

    $insert->bind_param("isis", $productId, $type, $quantity, $notes);

    if (!$insert->execute()) {
        throw new Exception("Unable to save transaction history.");
    }

    $insert->close();

    // Commit both database changes.
    $conn->commit();

    header("Location: ../transactions.php?success=" . urlencode("Stock transaction recorded successfully!"));
    exit;

} catch (Exception $e) {
    $conn->rollback();

    header("Location: ../transactions.php?error=" . urlencode($e->getMessage()));
    exit;
}
?>
