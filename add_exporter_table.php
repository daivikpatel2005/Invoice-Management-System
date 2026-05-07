<?php
include 'db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = isset($_POST['description']) ? $_POST['description'] : null;

    // Use mysqli prepared statements with placeholders (?)
    $query = "INSERT INTO exporters (name, description) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        die("Error preparing statement: " . $conn->error);
    }

    // Bind the parameters ("ss" means both are strings)
    $stmt->bind_param("ss", $name, $description);

    if ($stmt->execute()) {
        header("Location: Add_exporter.php?status=success");
        exit();
    } else {
        $error_message = urlencode($stmt->error);
        header("Location: Add_exporter.php?status=error&message=$error_message");
        exit();
    }
} else {
    header("Location: Add_exporter.php");
    exit();
}
?>
