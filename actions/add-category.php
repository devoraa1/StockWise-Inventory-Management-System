
<?php
require_once __DIR__ . "/../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../categories.php");
    exit;
}

$name = trim($_POST["category_name"] ?? "");
$description = trim($_POST["description"] ?? "");

if ($name === "") {
    header("Location: ../categories.php?error=" . urlencode("Category name is required."));
    exit;
}

$stmt = $conn->prepare(
    "INSERT INTO categories (category_name, description) VALUES (?, ?)"
);
$stmt->bind_param("ss", $name, $description);

if ($stmt->execute()) {
    header("Location: ../categories.php?success=" . urlencode("Category added successfully!"));
} else {
    header("Location: ../categories.php?error=" . urlencode("Category already exists or could not be added."));
}

$stmt->close();
$conn->close();
exit;
?>
