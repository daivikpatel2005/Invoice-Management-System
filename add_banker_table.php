<?php
include 'db.php';
include 'url.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve POST values
    $name = $_POST['name'];
    $description = isset($_POST['description']) ? $_POST['description'] : null;

    // Prepare the SQL statement using mysqli
    $query = "INSERT INTO bankers (name, description) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }
    $stmt->bind_param('ss', $name, $description);

    // Execute the statement
    if ($stmt->execute()) {
        header("Location: Add_banker.php?status=success");
        exit();
    } else {
        $error_message = urlencode($stmt->error);
        header("Location: Add_banker.php?status=error&message=" . $error_message);
        exit();
    }
} else {
    header("Location: Add_banker.php");
    exit();
}
?>
