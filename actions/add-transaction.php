
<?php

// Include the database connection file to allow this script
// to communicate with the MySQL database.
require_once __DIR__ . "/../config/database.php";

// Only allow this script to process form submissions using POST.
// If accessed directly, redirect the user to the Transactions page.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../transactions.php");
    exit;
}

// Retrieve and validate the product ID and transaction quantity.
// FILTER_VALIDATE_INT ensures that these values are valid integers.
// Also retrieve the transaction type and optional notes.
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

// Validate the transaction details before processing.
// The product ID and quantity must be positive integers,
// and the transaction type must be either Stock In or Stock Out.
if (
    !$productId || $productId < 1 ||
    !$quantity || $quantity < 1 ||
    !in_array($type, ["Stock In", "Stock Out"], true)
) {
    header("Location: ../transactions.php?error=" . urlencode("Please provide valid transaction details."));
    exit;
}

// Start a database transaction.
// This ensures that related database operations are handled together.
$conn->begin_transaction();

try {
    // Retrieve the current stock quantity of the selected product.
    // FOR UPDATE locks the selected product record while the transaction
    // is being processed to prevent conflicting stock updates.
    $stmt = $conn->prepare(
        "SELECT quantity FROM products WHERE product_id = ? FOR UPDATE"
    );
    $stmt->bind_param("i", $productId);
    $stmt->execute();

    // Fetch the product information and close the prepared statement.
    $product = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // Check whether the selected product exists in the database.
    if (!$product) {
        throw new Exception("Selected product was not found.");
    }

    // Convert the retrieved stock quantity into an integer.
    $currentQuantity = (int)$product["quantity"];

    // Prevent a Stock Out transaction if the requested quantity
    // is greater than the product's available stock.
    if ($type === "Stock Out" && $quantity > $currentQuantity) {
        throw new Exception("Insufficient stock. Available quantity: " . $currentQuantity);
    }

    // Calculate the updated stock quantity based on the transaction type.
    // Stock In adds to the current quantity, while Stock Out subtracts from it.
    if ($type === "Stock In") {
        $newQuantity = $currentQuantity + $quantity;
    } else {
        $newQuantity = $currentQuantity - $quantity;
    }

    // Update the product's quantity in the products table.
    $update = $conn->prepare(
        "UPDATE products SET quantity = ? WHERE product_id = ?"
    );
    $update->bind_param("ii", $newQuantity, $productId);

    // Check whether the product stock was successfully updated.
    if (!$update->execute()) {
        throw new Exception("Unable to update product stock.");
    }
    $update->close();

    // Insert a record into the stock_transactions table.
    // This keeps a history of stock movements, including the product,
    // transaction type, quantity, and notes.
    $insert = $conn->prepare(
        "INSERT INTO stock_transactions
         (product_id, transaction_type, quantity, notes)
         VALUES (?, ?, ?, ?)"
    );

    $insert->bind_param("isis", $productId, $type, $quantity, $notes);

    // Check whether the transaction history was successfully saved.
    if (!$insert->execute()) {
        throw new Exception("Unable to save transaction history.");
    }

    $insert->close();

    // Commit the database transaction.
    // This permanently saves both the updated product quantity
    // and the transaction history record.
    $conn->commit();

    // Redirect to the Transactions page with a success message.
    header("Location: ../transactions.php?success=" . urlencode("Stock transaction recorded successfully!"));
    exit;

} catch (Exception $e) {

    // Roll back the database transaction if an error occurs.
    // This prevents incomplete changes from being saved.
    $conn->rollback();

    // Redirect to the Transactions page and display the error message.
    header("Location: ../transactions.php?error=" . urlencode($e->getMessage()));
    exit;
}
?>
