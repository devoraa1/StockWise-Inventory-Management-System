
<?php
require_once __DIR__ . "/../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../categories.php");
    exit;
}

$id = filter_input(INPUT_POST, "category_id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: ../categories.php?error=" . urlencode("Invalid category selected."));
    exit;
}

// Check whether products are assigned to this category.
$check = $conn->prepare(
    "SELECT COUNT(*) AS total FROM products WHERE category_id = ?"
);
$check->bind_param("i", $id);
$check->execute();

$productCount = $check->get_result()->fetch_assoc()["total"];
$check->close();

if ($productCount > 0) {
    header("Location: ../categories.php?error=" . urlencode(
        "This category cannot be deleted because it still has assigned products."
    ));
    exit;
}

// Delete the category.
$stmt = $conn->prepare(
    "DELETE FROM categories WHERE category_id = ?"
);
$stmt->bind_param("i", $id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    header("Location: ../categories.php?success=" . urlencode("Category deleted successfully!"));
} else {
    header("Location: ../categories.php?error=" . urlencode("Category not found or could not be deleted."));
}

$stmt->close();
$conn->close();
exit;
?>
