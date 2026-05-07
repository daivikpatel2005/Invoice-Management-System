<?php
include 'db.php';  // Include DB connection
include 'url.php'; // Contains URL variable for redirection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and escape/sanitize all form inputs
    $proforma_invoice_no = $conn->real_escape_string($_POST['proforma_invoice_no'] ?? '');
    $invoice_date = $conn->real_escape_string($_POST['invoice_date'] ?? '');
    $po_number = $conn->real_escape_string($_POST['po_number'] ?? '');
    $po_date = $conn->real_escape_string($_POST['po_date'] ?? '');

    // Dropdown IDs and corresponding names (from hidden inputs)
    $exporter_id = intval($_POST['exporter_dropdown'] ?? 0);
    $exporter_name = $conn->real_escape_string($_POST['exporter_name'] ?? '');
    $exporter_description = $conn->real_escape_string($_POST['exporter_description'] ?? '');

    $consignee_id = intval($_POST['consignee_dropdown'] ?? 0);
    $consignee_name = $conn->real_escape_string($_POST['consignee_name'] ?? '');
    $consignee_description = $conn->real_escape_string($_POST['consignee_description'] ?? '');

    $notify_party_id = intval($_POST['notify_party_dropdown'] ?? 0);
    $notify_party_name = $conn->real_escape_string($_POST['notify_party_name'] ?? '');
    $notify_party_description = $conn->real_escape_string($_POST['notify_party_description'] ?? '');

    $banker_id = intval($_POST['bankers_dropdown'] ?? 0);
    $banker_name = $conn->real_escape_string($_POST['banker_name'] ?? '');
    $banker_description = $conn->real_escape_string($_POST['bankers_description'] ?? '');

    $port_loading = $conn->real_escape_string($_POST['port_loading'] ?? '');
    $port_discharge = $conn->real_escape_string($_POST['port_discharge'] ?? '');
    $country_origin = $conn->real_escape_string($_POST['country_origin'] ?? '');
    $country_destination = $conn->real_escape_string($_POST['country_destination'] ?? '');

    $term_delivery_payment = $conn->real_escape_string($_POST['term_delivery_payment'] ?? '');

    // For goods: retrieve submitted good IDs and fetch full details from database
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
    // Encode the full goods details as JSON
    $goodsJson = $conn->real_escape_string(json_encode($goodsDetails));

    $packing_information = $conn->real_escape_string($_POST['packing_information'] ?? '');
    $quantity_mt = $conn->real_escape_string($_POST['quantity_mt'] ?? '');
    $rate_per_mt = $conn->real_escape_string($_POST['rate_per_mt'] ?? '');
    $amount_total = $conn->real_escape_string($_POST['amount_total'] ?? '');

    // Retrieve totals from the fields (now that they have name attributes)
    $total_quantity_mt = floatval($_POST['total_quantity_mt'] ?? 0);
    $total_amount_usd = floatval($_POST['total_amount_usd'] ?? 0);

    // Build the query with direct variable interpolation
    $query = "INSERT INTO proforma_invoice_table (
        proforma_invoice_no, invoice_date, po_number, po_date,
        exporter_id, exporter_name, exporter_description,
        consignee_id, consignee_name, consignee_description,
        notify_party_id, notify_party_name, notify_party_description,
        banker_id, banker_name, banker_description,
        port_loading, port_discharge, country_origin, country_destination,
        term_delivery_payment, goods, packing_information,
        quantity_mt, rate_per_mt, amount_total,
        total_quantity_mt, total_amount_usd
    ) VALUES (
        '$proforma_invoice_no', '$invoice_date', '$po_number', '$po_date',
        $exporter_id, '$exporter_name', '$exporter_description',
        $consignee_id, '$consignee_name', '$consignee_description',
        $notify_party_id, '$notify_party_name', '$notify_party_description',
        $banker_id, '$banker_name', '$banker_description',
        '$port_loading', '$port_discharge', '$country_origin', '$country_destination',
        '$term_delivery_payment', '$goodsJson', '$packing_information',
        '$quantity_mt', '$rate_per_mt', '$amount_total',
        $total_quantity_mt, $total_amount_usd
    )";

    if ($conn->query($query) === TRUE) {
        header("Location: $Proforma_invoice?status=success");
        exit();
    } else {
        header("Location: $Proforma_invoice?status=error&message=" . urlencode($conn->error));
        exit();
    }
}
?>
