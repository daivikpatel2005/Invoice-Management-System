<?php
include 'db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve POST values
    $name = $_POST['name'];
    $description = isset($_POST['description']) ? $_POST['description'] : null;

    // Prepare the SQL statement using mysqli
    $query = "INSERT INTO consignees (name, description) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    
    if ($stmt === false) {
        die('Error preparing the statement: ' . $conn->error);
    }

    // Bind the parameters to the prepared statement
    $stmt->bind_param('ss', $name, $description);

    // Execute the statement
    if ($stmt->execute()) {
        header("Location: Add_consignee.php?status=success");
        exit();
    } else {
        $error_message = urlencode($stmt->error);
        header("Location: Add_consignee.php?status=error&message=$error_message");
        exit();
    }
} else {
    header("Location: Add_consignee.php");
    exit();
}
?>
