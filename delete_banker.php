<?php
include 'db.php';
include 'url.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Delete the banker from the database
    $query = "DELETE FROM bankers WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header("Location: $List_banker?status=success&message=" . urlencode("Banker deleted successfully"));
        exit();
    } else {
        header("Location: $List_banker?status=error&message=" . urlencode(mysqli_error($conn)));
        exit();
    }
} else {
    header("Location: $List_banker?status=error&message=" . urlencode("Invalid request"));
    exit();
}
?>
