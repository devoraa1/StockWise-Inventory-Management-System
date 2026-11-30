
<?php
require_once __DIR__ . "/../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../categories.php");
    exit;
}

$id = filter_var($_POST["category_id"] ?? null, FILTER_VALIDATE_INT);
$name = trim($_POST["category_name"] ?? "");
$description = trim($_POST["description"] ?? "");

if (!$id || $id < 1 || $name === "") {
    header("Location: ../categories.php?error=" . urlencode("Please provide valid category information."));
    exit;
}

// Check whether another category already uses this name.
$check = $conn->prepare(
    "SELECT category_id FROM categories
     WHERE category_name = ? AND category_id != ?"
);
$check->bind_param("si", $name, $id);
$check->execute();

if ($check->get_result()->num_rows > 0) {
    header("Location: ../edit-category.php?id=" . $id . "&error=" . urlencode("That category name already exists."));
    exit;
}

// Update the category.
$stmt = $conn->prepare(
    "UPDATE categories
     SET category_name = ?, description = ?
     WHERE category_id = ?"
);

$stmt->bind_param("ssi", $name, $description, $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows >= 0) {
        header("Location: ../categories.php?success=" . urlencode("Category updated successfully!"));
    } else {
        header("Location: ../categories.php?error=" . urlencode("Unable to update category."));
    }
} else {
    header("Location: ../categories.php?error=" . urlencode("Unable to update category."));
}

$stmt->close();
$conn->close();
exit;
?>
