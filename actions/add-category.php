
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

// Retrieve the category name and description from the submitted form.
// trim() removes unnecessary spaces, while ?? provides an empty string
// if the corresponding form field does not exist.
$name = trim($_POST["category_name"] ?? "");
$description = trim($_POST["description"] ?? "");

// Validate the category name because it is required.
// If the name is empty, return to the Categories page with an error message.
if ($name === "") {
    header("Location: ../categories.php?error=" . urlencode("Category name is required."));
    exit;
}

// Prepare an INSERT query to save the new category.
// Prepared statements use placeholders (?) to safely handle user input
// and help prevent SQL injection.
$stmt = $conn->prepare(
    "INSERT INTO categories (category_name, description) VALUES (?, ?)"
);

// Bind the category name and description to the SQL query.
// The "ss" indicates that both values are strings.
$stmt->bind_param("ss", $name, $description);

// Execute the query and check whether the category was successfully added.
// Redirect the user with an appropriate success or error message.
if ($stmt->execute()) {
    header("Location: ../categories.php?success=" . urlencode("Category added successfully!"));
} else {
    header("Location: ../categories.php?error=" . urlencode("Category already exists or could not be added."));
}

// Close the prepared statement and database connection to release resources.
$stmt->close();
$conn->close();

// End the script after completing the database operation.
exit;
?>
