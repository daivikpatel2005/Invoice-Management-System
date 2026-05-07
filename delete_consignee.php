<?php
include 'db.php';
include 'url.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Delete the consignee from the database
    $query = "DELETE FROM consignees WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header("Location: $List_consignee?status=success&message=" . urlencode("Consignee deleted successfully"));
        exit();
    } else {
        // Redirect with an error message
        header("Location: $List_consignee?status=error&message=" . urlencode(mysqli_error($conn)));
        exit();
    }
} else {
    // Redirect if the request is invalid
    header("Location: $List_consignee?status=error&message=" . urlencode("Invalid request"));
    exit();
}
?>
