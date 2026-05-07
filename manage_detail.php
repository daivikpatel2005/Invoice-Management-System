<?php
include 'layout/header.php';
include 'components/navbar.php';
include 'db.php';
include 'url.php';

// Get and validate ID and type (pi or ci)
$invoiceId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$pi = $_GET['pi'] ?? null;
$ci = $_GET['ci'] ?? null;
$invoice = null;

if (!$invoiceId || (!$pi && !$ci)) {
    echo "<div class='alert alert-danger m-4'>Invalid Invoice Request.</div>";
    include 'layout/footer.php';
    exit;
}

// Choose table and configuration based on type
if ($pi) {
    $table = "proforma_invoice_table";
    $numberColumn = "proforma_invoice_no";
    $title = "PROFORMA INVOICE";
    $info = "proforma-invoice-table.php";
    $invoiceNo = $pi;
    $invoice = "PI";
    
    $quantitiesField = 'quantity_mt';
    $ratesField      = 'rate_per_mt';
    $totalQtyField   = 'total_quantity_mt';
    $unit            = 'MT';
} elseif ($ci) {
    $table = "commercial_invoice_table";
    $numberColumn = "commercial_invoice_no";
    $title = "COMMERCIAL INVOICE";
    $info = "commercial-invoice-table.php";
    $invoiceNo = $ci;
    $invoice = "CI";
    
    $quantitiesField = 'quantity_kg';
    $ratesField      = 'rate_usd';
    $totalQtyField   = 'total_quantity_kg';
    $unit            = 'KG';
} else {
    echo "<div class='alert alert-danger m-4'>Missing invoice type.</div>";
    include 'layout/footer.php';
    exit;
}

// Fetch the invoice from the database
$stmt = $conn->prepare("SELECT * FROM $table WHERE id = ? AND $numberColumn = ?");
$stmt->bind_param("is", $invoiceId, $invoiceNo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='alert alert-warning m-4'>Invoice not found.</div>";
    include 'layout/footer.php';
    exit;
}

$row = $result->fetch_assoc();
$goods = json_decode($row['goods'], true) ?: [];

// Use dynamic fields based on the invoice type
$quantities = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $row[$quantitiesField])));
$rates      = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $row[$ratesField])));
$amounts    = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $row['amount_total'])));

$quantitiesJson = json_encode(array_values($quantities));
$ratesJson      = json_encode(array_values($rates));
$amountsJson    = json_encode(array_values($amounts));
$totalAmountUsd = floatval($row['total_amount_usd']);



?>

<style>
  /* Basic invoice styling */
  .invoice-card {
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: 0.5rem;
    box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
    padding: 2rem;
  }
  .invoice-header-bar {
    background: #343a40;
    color: #fff;
    padding: 1rem 2rem;
    border-top-left-radius: 0.5rem;
    border-top-right-radius: 0.5rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .invoice-header-bar h4 { margin: 0; font-weight: 600; letter-spacing: 1px; }
  .goods-table th, .goods-table td { text-align: center; vertical-align: middle; }
  .goods-table .totals th { font-weight: 600; background: #e9ecef; }
  .signature-block { margin-top: 3rem; display: flex; justify-content: space-between; }
  .signature-block .sig-box { width: 45%; text-align: center; }
  .signature-block .sig-line {
    margin-top: 4rem;
    border-top: 1px solid #000;
    width: 80%;
    margin-left: auto;
    margin-right: auto;
  }
</style>

<div class="container-fluid page-body-wrapper">
  <?php include 'components/sidebar.php'; ?>
  <div class="main-panel">
    <div class="content-wrapper">
      <div class="invoice-card mx-auto" style="max-width: 900px;">
        <div class="invoice-header-bar">
          <h4><?= $title ?></h4>
          <button class="btn btn-light no-delete" onclick="confirmDelete()">
            <i class="bi bi-delete"></i> Delete
          </button>
        </div><br>
        <div class="row invoice-section">
          <div class="col-md-4">
            <span class="label"><?= $title === 'PROFORMA INVOICE' ? 'PI No.' : 'CI No.' ?></span>
            <div class="value"><?= htmlspecialchars($row[$numberColumn]) ?></div>
          </div>
          <div class="col-md-4">
            <span class="label">Invoice Date</span>
            <div class="value"><?= date('d-m-Y', strtotime($row['invoice_date'])) ?></div>
          </div>
          <div class="col-md-4">
            <span class="label">PO No. / Date</span>
            <div class="value">
              <?= htmlspecialchars($row['po_number']) ?> /
              <?= date('d-m-Y', strtotime($row['po_date'])) ?>
            </div>
          </div>
        </div>
        
        <!-- Exporter, Consignee, Notify Party, Bank Info -->
        <div class="row invoice-meta mt-4">
          <?php foreach (['exporter_name' => 'Exporter', 'consignee_name' => 'Consignee', 'notify_party_name' => 'Notify Party', 'banker_description' => "Banker's Info"] as $key => $label): ?>
            <div class="col-md-6 mb-3">
              <div class="card p-3">
                <div class="label"><?= $label ?></div>
                <div class="value"><?= nl2br(htmlspecialchars($row[$key])) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        
        <!-- Shipment Information -->
        <div class="row invoice-section mt-3">
          <div class="col-md-4">
            <span class="label">Country of Origin</span>
            <div class="value"><?= htmlspecialchars($row['country_origin']) ?></div>
          </div>
          <div class="col-md-4">
            <span class="label">Country of Destination</span>
            <div class="value"><?= htmlspecialchars($row['country_destination']) ?></div>
          </div>
          <div class="col-md-4">
            <span class="label">Terms of Delivery & Payment</span>
            <div class="value"><?= nl2br(htmlspecialchars($row['term_delivery_payment'])) ?></div>
          </div>
        </div>
        
        <div class="row invoice-section mt-3">
          <div class="col-md-6">
            <span class="label">Port of Loading</span>
            <div class="value"><?= htmlspecialchars($row['port_loading']) ?></div>
          </div>
          <div class="col-md-6">
            <span class="label">Port of Discharge</span>
            <div class="value"><?= htmlspecialchars($row['port_discharge']) ?></div>
          </div>
        </div><br>
        
        <!-- Goods Table -->
        <table class="table mb-4 table-bordered goods-table">
          <thead>
            <tr>
              <th>Description of Goods</th>
              <th>Qty (<?= $unit ?>)</th>
              <th>Rate/<?= $unit ?> (USD)</th>
              <th>Amount (USD)</th>
            </tr>
          </thead>
          <tbody>
            <?php for ($i = 0; $i < count($quantities); $i++): ?>
              <tr>
                <td>
                  <strong><?= htmlspecialchars($goods[$i]['name'] ?? '') ?></strong><br>
                  <?= nl2br(htmlspecialchars($goods[$i]['description'] ?? '')) ?>
                </td>
                <td><?= htmlspecialchars($quantities[$i]) ?></td>
                <td><?= htmlspecialchars($rates[$i]) ?></td>
                <td><?= htmlspecialchars($amounts[$i]) ?></td>
              </tr>
            <?php endfor; ?>
            <tr class="totals">
              <th>Totals:</th>
              <th><?= htmlspecialchars($row[$totalQtyField] ?? '') ?></th>
              <th></th>
              <th><?= htmlspecialchars($row['total_amount_usd'] ?? '') ?></th>
            </tr>
          </tbody>
        </table>
        
        <!-- Packing & Signature -->
        <div class="row invoice-section">
          <div class="col-md-6">
            <?php if ($pi) { ?>
              <span class="label">Packing Information</span>
              <div class="value"><?= nl2br(htmlspecialchars($row['packing_information'])) ?></div>
            <?php } ?>
          </div>
          <div class="col-md-6">
            <div class="signature-block">
              <div class="sig-box">
                <div class="label">Amount in Words</div>
                <div class="value" id="amountInWords"></div>
              </div>
              <div class="sig-box">
                <div class="sig-line"></div>
                <div class="value">Authorized Signature</div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="text-center mt-4 no-print">
          <?php if($invoice == "PI"){ ?>
            <a href="<?= $manage_proforma ?>" class="btn btn-secondary">← Back to Invoice Management List</a>
          <?php } elseif ($invoice == "CI"){ ?>
            <a href="<?= $manage_Commercial ?>" class="btn btn-secondary">← Back to Invoice Management List</a>
          <?php } ?>
        </div>
      </div> <!-- /.invoice-card -->
    </div> <!-- /.content-wrapper -->
  </div> <!-- /.main-panel -->
  <?php include 'layout/footer.php'; ?>
</div> <!-- /.page-body-wrapper -->

<script>
  const quantities = <?= $quantitiesJson ?>;
  const rates = <?= $ratesJson ?>;
  const amounts = <?= $amountsJson ?>;
  const totalAmountUsd = <?= json_encode($totalAmountUsd) ?>;

  function numberToWords(n) {
    const ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine'];
    const teens = ['Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
    const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

    if (n < 10) return ones[n];
    if (n < 20) return teens[n - 10];
    if (n < 100) return tens[Math.floor(n / 10)] + (n % 10 ? ' ' + ones[n % 10] : '');
    if (n < 1000) return ones[Math.floor(n / 100)] + ' Hundred' + (n % 100 ? ' ' + numberToWords(n % 100) : '');
    if (n < 1000000) return numberToWords(Math.floor(n / 1000)) + ' Thousand' + (n % 1000 ? ' ' + numberToWords(n % 1000) : '');
    if (n < 1000000000) return numberToWords(Math.floor(n / 1000000)) + ' Million' + (n % 1000000 ? ' ' + numberToWords(n % 1000000) : '');
    return numberToWords(Math.floor(n / 1000000000)) + ' Billion' + (n % 1000000000 ? ' ' + numberToWords(n % 1000000000) : '');
  }

  function toCurrencyWords(amount) {
    const intPart = Math.floor(amount);
    const decPart = Math.round((amount - intPart) * 100);
    let words = numberToWords(intPart) + ' Dollar' + (intPart !== 1 ? 's' : '');
    if (decPart > 0) {
      words += ' and ' + numberToWords(decPart) + ' Cent' + (decPart !== 1 ? 's' : '');
    }
    return words;
  }
  document.getElementById('amountInWords').innerText = toCurrencyWords(totalAmountUsd);
</script>
<script>
  function confirmDelete() {
    if (confirm("Are you sure you want to delete this invoice? This action cannot be undone.")) {
      const id = <?= json_encode($invoiceId) ?>;
      const param = <?= $invoice === 'PI' ? json_encode("pi=$pi") : json_encode("ci=$ci") ?>;
      window.location.href = `delete_invoice.php?id=${id}&${param}`;
    }
  }
</script>
