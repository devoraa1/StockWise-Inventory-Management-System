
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

// Retrieve and validate the product ID submitted through the form.
// FILTER_VALIDATE_INT checks whether the submitted ID is a valid integer.
$id = filter_input(INPUT_POST, "product_id", FILTER_VALIDATE_INT);

// Check whether the product ID is valid and greater than zero.
// If invalid, return to the Inventory page with an error message.
if (!$id || $id < 1) {
    header("Location: ../inventory.php?error=" . urlencode("Invalid product selected."));
    exit;
}

// Prepare an SQL DELETE statement to remove the selected product
// from the products table using its product ID.
$stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
$stmt->bind_param("i", $id);

// Execute the deletion and check whether the database operation succeeds.
if ($stmt->execute()) {

    // Check whether any product record was actually deleted.
    // affected_rows returns the number of database rows affected by the query.
    if ($stmt->affected_rows > 0) {
        header("Location: ../inventory.php?success=" . urlencode("Product deleted successfully!"));
    } else {
        // Display an error if the selected product does not exist.
        header("Location: ../inventory.php?error=" . urlencode("Product not found."));
    }
} else {
    // Display an error if the database could not delete the product.
    header("Location: ../inventory.php?error=" . urlencode("Unable to delete product."));
}

// Close the prepared statement and database connection.
$stmt->close();
$conn->close();

// End the script after completing the deletion process.
exit;
?>
