<?php
include 'db.php';
include 'url.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = isset($_POST['description']) ? $_POST['description'] : null;

    $query = "INSERT INTO notify_parties (name, description) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }
    
    $stmt->bind_param('ss', $name, $description);
    
    if ($stmt->execute()) {
        header("Location: Add_notifyParty.php?status=success");
        exit();
    } else {
        $error_message = urlencode($stmt->error);
        header("Location: Add_notifyParty.php?status=error&message=" . $error_message);
        exit();
    }
}
?>
