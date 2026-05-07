<?php
include 'db.php';
include 'url.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Delete the banker from the database
    $query = "DELETE FROM notify_parties WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header("Location: $List_notifyParty?status=success&message=" . urlencode("Notify-Party deleted successfully"));
        exit();
    } else {
        header("Location: $List_notifyParty?status=error&message=" . urlencode(mysqli_error($conn)));
        exit();
    }
} else {
    header("Location: $List_notifyParty?status=error&message=" . urlencode("Invalid request"));
    exit();
}
?>
