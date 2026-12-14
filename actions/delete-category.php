
<?php

// Include the database connection file to allow this script
// to communicate with the MySQL database.
require_once __DIR__ . "/../config/database.php";

// Only allow this script to process form submissions using POST.
// If accessed directly, redirect the user to the Categories page.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../categories.php");
    exit;
}

// Retrieve and validate the category ID submitted through the form.
// FILTER_VALIDATE_INT ensures that the ID is a valid integer.
$id = filter_input(INPUT_POST, "category_id", FILTER_VALIDATE_INT);

// Check whether the category ID is valid and greater than zero.
// If invalid, return to the Categories page with an error message.
if (!$id || $id < 1) {
    header("Location: ../categories.php?error=" . urlencode("Invalid category selected."));
    exit;
}

// Check whether any products are currently assigned to this category.
// COUNT(*) determines how many products use the selected category.
$check = $conn->prepare(
    "SELECT COUNT(*) AS total FROM products WHERE category_id = ?"
);
$check->bind_param("i", $id);
$check->execute();

// Retrieve the total number of assigned products and close the statement.
$productCount = $check->get_result()->fetch_assoc()["total"];
$check->close();

// Prevent deletion if the category still has assigned products.
// This protects the category from being deleted while it is in use.
if ($productCount > 0) {
    header("Location: ../categories.php?error=" . urlencode(
        "This category cannot be deleted because it still has assigned products."
    ));
    exit;
}

// Prepare an SQL DELETE statement to remove the selected category
// from the categories table using its category ID.
$stmt = $conn->prepare(
    "DELETE FROM categories WHERE category_id = ?"
);
$stmt->bind_param("i", $id);

// Execute the deletion and check whether a category was actually deleted.
// Redirect the user with an appropriate success or error message.
if ($stmt->execute() && $stmt->affected_rows > 0) {
    header("Location: ../categories.php?success=" . urlencode("Category deleted successfully!"));
} else {
    header("Location: ../categories.php?error=" . urlencode("Category not found or could not be deleted."));
}

// Close the prepared statement and database connection.
$stmt->close();
$conn->close();

// End the script after completing the deletion process.
exit;
?>
