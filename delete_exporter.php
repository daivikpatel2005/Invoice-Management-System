<?php
include 'db.php';
include 'url.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Delete the exporter from the database
    $query = "DELETE FROM exporters WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header("Location: $List_exporter?status=success&message=" . urlencode("Exporter deleted successfully"));
        exit();
    } else {
        // Redirect with an error message
        header("Location: $List_exporter?status=error&message=" . urlencode(mysqli_error($conn)));
        exit();
    }
} else {
    // Redirect if the request is invalid
    header("Location: $List_exporter?status=error&message=" . urlencode("Invalid request"));
    exit();
}
?>
