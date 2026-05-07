<?php
include 'db.php';
include 'url.php';

// Get values
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$pi = $_GET['pi'] ?? null;
$ci = $_GET['ci'] ?? null;

// Validate input
if (!$id || (!$pi && !$ci)) {
    die("Invalid request.");
}

// Set table names and values
if ($pi) {
    $table = "proforma_invoice_table";
    $trash = "trash_proforma_invoice_table";
    $col = "proforma_invoice_no";
    $no = $pi;
    $redirectPage = "proforma";
} else {
    $table = "commercial_invoice_table";
    $trash = "trash_commercial_invoice_table";
    $col = "commercial_invoice_no";
    $no = $ci;
    $redirectPage = "commercial";
}

// Fetch the invoice
$sql = "SELECT * FROM $table WHERE id = ? AND $col = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $id, $no);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    die("Invoice not found.");
}

$data = $res->fetch_assoc();

// Insert into trash
$cols = implode(',', array_keys($data));
$marks = implode(',', array_fill(0, count($data), '?'));
$types = str_repeat('s', count($data)); // Treat all as string for simplicity

$insert = $conn->prepare("INSERT INTO $trash ($cols) VALUES ($marks)");
$insert->bind_param($types, ...array_values($data));

if (!$insert->execute()) {
    die("Backup failed.");
}

// Delete from original table
$delete = $conn->prepare("DELETE FROM $table WHERE id = ? AND $col = ?");
$delete->bind_param("is", $id, $no);
$delete->execute();

// Redirect to appropriate manage page
header("Location: $manage?page=$redirectPage&deleted=1");
exit;
?>
