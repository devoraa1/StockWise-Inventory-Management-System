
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

// Retrieve the category ID, name, and description submitted through the form.
// filter_var() validates the category ID, while trim() removes unnecessary spaces.
$id = filter_var($_POST["category_id"] ?? null, FILTER_VALIDATE_INT);
$name = trim($_POST["category_name"] ?? "");
$description = trim($_POST["description"] ?? "");

// Validate the submitted category information.
// The category ID must be valid and greater than zero,
// and the category name must not be empty.
if (!$id || $id < 1 || $name === "") {
    header("Location: ../categories.php?error=" . urlencode("Please provide valid category information."));
    exit;
}

// Check whether another category already uses the submitted category name.
// The current category is excluded from the search using category_id != ?.
// This prevents duplicate category names when updating a category.
$check = $conn->prepare(
    "SELECT category_id FROM categories
     WHERE category_name = ? AND category_id != ?"
);
$check->bind_param("si", $name, $id);
$check->execute();

// If another category already has the same name,
// redirect the user back to the edit page with an error message.
if ($check->get_result()->num_rows > 0) {
    header("Location: ../edit-category.php?id=" . $id . "&error=" . urlencode("That category name already exists."));
    exit;
}

// Prepare an SQL UPDATE statement to modify the selected category's
// name and description in the categories table.
$stmt = $conn->prepare(
    "UPDATE categories
     SET category_name = ?, description = ?
     WHERE category_id = ?"
);

// Bind the updated category information to the SQL query.
// "ssi" means the category name and description are strings,
// while the category ID is an integer.
$stmt->bind_param("ssi", $name, $description, $id);

// Execute the UPDATE statement and check whether the operation succeeds.
if ($stmt->execute()) {

    // Check the number of affected rows.
    // A value of zero can mean the submitted information is unchanged,
    // so it is still treated as a successful update.
    if ($stmt->affected_rows >= 0) {
        header("Location: ../categories.php?success=" . urlencode("Category updated successfully!"));
    } else {
        header("Location: ../categories.php?error=" . urlencode("Unable to update category."));
    }
} else {
    // Redirect to the Categories page if the database update fails.
    header("Location: ../categories.php?error=" . urlencode("Unable to update category."));
}

// Close the prepared statement and database connection.
$stmt->close();
$conn->close();

// End the script after completing the update process.
exit;
?>
