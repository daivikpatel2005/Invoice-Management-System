<?php
include 'db.php';   // Include DB connection
include 'url.php';  // Contains URL variable for redirection (e.g., $Commercial_invoice)

// Process form submission only if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize form inputs for Commercial Invoice
    $commercial_invoice_no = $conn->real_escape_string($_POST['commercial_invoice_no'] ?? '');
    $invoice_date = $conn->real_escape_string($_POST['invoice_date'] ?? '');
    $purchase_order = $conn->real_escape_string($_POST['purchase_order'] ?? '');
    $purchase_date = $conn->real_escape_string($_POST['purchase_date'] ?? '');

    // Exporter details
    $exporter_id = intval($_POST['exporter_dropdown'] ?? 0);
    $exporter_name = $conn->real_escape_string($_POST['exporter_name'] ?? '');
    $exporter_description = $conn->real_escape_string($_POST['exporter_description'] ?? '');

    // Consignee details
    $consignee_id = intval($_POST['consignee_dropdown'] ?? 0);
    $consignee_name = $conn->real_escape_string($_POST['consignee_name'] ?? '');
    $consignee_description = $conn->real_escape_string($_POST['consignee_description'] ?? '');

    // Notify Party details
    $notify_party_id = intval($_POST['notify_party_dropdown'] ?? 0);
    $notify_party_name = $conn->real_escape_string($_POST['notify_party_name'] ?? '');
    $notify_party_description = $conn->real_escape_string($_POST['notify_party_description'] ?? '');

    // Bankers details
    $banker_id = intval($_POST['bankers_dropdown'] ?? 0);
    $banker_name = $conn->real_escape_string($_POST['banker_name'] ?? '');
    $banker_description = $conn->real_escape_string($_POST['bankers_description'] ?? '');

    // Ports and Country details
    $port_loading = $conn->real_escape_string($_POST['port_loading'] ?? '');
    $port_discharge = $conn->real_escape_string($_POST['port_discharge'] ?? '');
    $country_origin = $conn->real_escape_string($_POST['country_origin'] ?? '');
    $country_destination = $conn->real_escape_string($_POST['country_destination'] ?? '');

    // Terms of Delivery and Payment
    $term_delivery_payment = $conn->real_escape_string($_POST['term_delivery_payment'] ?? '');

    // Process Goods: Retrieve submitted goods IDs and fetch full details from the goods table
    $goodsIds = $_POST['goods'] ?? [];
    $goodsDetails = [];
    foreach ($goodsIds as $goodId) {
        if ($goodId !== '') {
            $result = $conn->query("SELECT id, name, description FROM goods WHERE id = " . intval($goodId));
            if ($row = $result->fetch_assoc()) {
                $goodsDetails[] = $row;
            }
        }
    }
    // Encode the goods details as JSON (the table requires valid JSON)
    $goodsJson = $conn->real_escape_string(json_encode($goodsDetails));

    // Additional details
    $quantity_kg = $conn->real_escape_string($_POST['quantity_kg'] ?? '');
    $rate_usd = $conn->real_escape_string($_POST['rate_usd'] ?? '');
    $amount_total = $conn->real_escape_string($_POST['amount_total'] ?? '');

    // Totals (ensure these are converted to proper numeric values)
    $total_quantity_kg = floatval($_POST['total_quantity_kg'] ?? 0);
    $total_amount_usd = floatval($_POST['total_amount_usd'] ?? 0);

    // Build the SQL insert query for the commercial invoice table
    $query = "INSERT INTO commercial_invoice_table (
        commercial_invoice_no, invoice_date, po_number, po_date,
        exporter_id, exporter_name, exporter_description,
        consignee_id, consignee_name, consignee_description,
        notify_party_id, notify_party_name, notify_party_description,
        banker_id, banker_name, banker_description,
        port_loading, port_discharge, country_origin, country_destination,
        term_delivery_payment, goods, quantity_kg, rate_usd, amount_total,
        total_quantity_kg, total_amount_usd
    ) VALUES (
        '$commercial_invoice_no', '$invoice_date', '$purchase_order', '$purchase_date',
        $exporter_id, '$exporter_name', '$exporter_description',
        $consignee_id, '$consignee_name', '$consignee_description',
        $notify_party_id, '$notify_party_name', '$notify_party_description',
        $banker_id, '$banker_name', '$banker_description',
        '$port_loading', '$port_discharge', '$country_origin', '$country_destination',
        '$term_delivery_payment', '$goodsJson', '$quantity_kg', '$rate_usd', '$amount_total',
        $total_quantity_kg, $total_amount_usd
    )";

    // Execute query and redirect based on the outcome
    if ($conn->query($query) === TRUE) {
        header("Location: $Commercial_invoice?status=success");
        exit();
    } else {
        header("Location: $Commercial_invoice?status=error&message=" . urlencode($conn->error));
        exit();
    }
}
?>
