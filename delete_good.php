<?php
include 'db.php';
include 'url.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Delete the good from the database
    $query = "DELETE FROM goods WHERE id = $id";
    $result = mysqli_query($conn, $query);
    
    if ($result) {
        header("Location: $List_good?status=success&message=" . urlencode("Good deleted successfully"));
        exit();
    } else {
        // Redirect with an error message if deletion fails
        header("Location: $List_good?status=error&message=" . urlencode(mysqli_error($conn)));
        exit();
    }
} else {
    // Redirect if no ID is provided
    header("Location: $List_good?status=error&message=" . urlencode("Invalid request"));
    exit();
}
?>
