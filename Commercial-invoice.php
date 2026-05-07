<?php
include 'layout/header.php'; 
include 'components/navbar.php'; 
include 'db.php';

// Fetch data from database for dropdowns
$exporters = [];
$consignees = [];
$bankers = [];
$notify_parties = [];
$goods = [];

$tables = ['exporters', 'consignees', 'bankers', 'notify_parties', 'goods'];
foreach ($tables as $table) {
    // Adjust column names if needed (here we assume "name" is correct)
    $query = "SELECT id, name, description FROM $table";
    $result = $conn->query($query);
    while ($row = $result->fetch_assoc()) {
        ${$table}[] = $row;
    }
}
?>
<!-- Custom CSS -->
<style>

  .custom-invoice-card {
    box-shadow: 0 4px 16px rgba(0, 123, 255, 0.1);
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
  }

  fieldset {
    border: 1px solid #ddd;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
  }

  legend {
    font-size: 1.1rem;
    font-weight: bold;
    color: #0056b3;
    /* background-color: #e9f5ff; */
    padding: 5px 10px;
    border-radius: 4px;
  }

  .form-control {
    transition: all 0.2s ease-in-out;
  }

  .custom-dropdown {
    transition: all 0.2s ease-in-out
    font-size: 1rem;
    border-radius: 6px;
    padding: 10px;
    cursor: pointer;
    background-color: #fff;
  }

  .custom-dropdown:hover {
    background-color: #f0f8ff;
  }

  .custom-textarea {
    resize: none;
    overflow: hidden;
    transition: height 0.2s ease-in-out;
  }

  .btn-primary {
    font-size: 1.1rem;
    padding: 10px 20px;
    border-radius: 6px;
    transition: all 0.3s;
  }

  .btn-primary:hover {
    background-color: #0056b3;
  }

</style>

<div class="container-fluid page-body-wrapper">
  <?php include 'components/sidebar.php'; ?>
  <div class="main-panel">
    <div class="content-wrapper">
      <!-- Display Success/Error Message -->
      <?php if (isset($_GET['status'])): ?>
        <?php if ($_GET['status'] === 'success'): ?>
          <div class="alert alert-success" id="msgBox">
            CI added successfully!
          </div>
        <?php elseif ($_GET['status'] === 'error'): 
            $errorMessage = isset($_GET['message']) ? urldecode($_GET['message']) : 'Unknown error';
        ?>
          <div class="alert alert-danger" id="msgBox">
            Error: <?php echo htmlspecialchars($errorMessage); ?>
          </div>
        <?php endif; ?>
      <?php endif; ?>

      <h3 class="text-center mb-3">Commercial Invoice</h3>
      <form action="Commercial-invoice-table.php" method="post">
        <div class="card shadow-sm custom-invoice-card">
          <div class="card-body p-3">

            <!-- First Row: Commercial Invoice Details -->
            <div class="row">
              <div class="col-md-3">
                <fieldset class="mb-3">
                  <legend class="small">Commercial Invoice No.</legend>
                  <div class="form-group">
                    <input type="text" name="commercial_invoice_no" id="commercial_invoice_no" class="form-control" placeholder="Enter invoice no.">
                  </div>
                </fieldset>
              </div>
              <div class="col-md-3">
                <fieldset class="mb-3">
                  <legend class="small">Invoice Date</legend>
                  <div class="form-group">
                    <input type="date" name="invoice_date" id="invoice_date" class="form-control">
                  </div>
                </fieldset>
              </div>
              <div class="col-md-3">
                <fieldset class="mb-3">
                  <legend class="small">Purchase order</legend>
                  <div class="form-group">
                    <input type="text" name="purchase_order" id="purchase_order" class="form-control" placeholder="Enter Purchase order">
                  </div>
                </fieldset>
              </div>
              <div class="col-md-3">
                <fieldset class="mb-3">
                  <legend class="small">Purchase Date</legend>
                  <div class="form-group">
                    <input type="date" name="purchase_date" id="purchase_date" class="form-control">
                  </div>
                </fieldset>
              </div>
            </div>

            <!-- Second Row: Exporter & Consignee Information -->
            <div class="row">
              <!-- Exporter Section -->
              <div class="col-md-6">
                <fieldset class="mb-3">
                  <legend class="small">Exporter Information</legend>
                  <div class="form-group">
                    <label for="exporter_dropdown">Exporter Name</label>
                    <select id="exporter_dropdown" name="exporter_dropdown" class="form-control custom-dropdown" onchange="updateHidden(this, 'exporter_name_hidden'); updateDescription('exporter', 'exporters');">
                      <option value="">Select Exporter</option>
                      <?php foreach ($exporters as $exp): ?>
                        <option value="<?php echo $exp['id']; ?>"><?php echo $exp['name']; ?></option>
                      <?php endforeach; ?>
                    </select>
                    <!-- Hidden field to store selected exporter name -->
                    <input type="hidden" name="exporter_name" id="exporter_name_hidden">
                  </div>
                  <div class="form-group">
                    <label for="exporter_description">Exporter Description</label>
                    <textarea id="exporter_description" name="exporter_description" class="form-control custom-textarea" rows="2" readonly></textarea>
                  </div>
                </fieldset>
              </div>

              <!-- Consignee Section -->
              <div class="col-md-6">
                <fieldset class="mb-3">
                  <legend class="small">Consignee Information</legend>
                  <div class="form-group">
                    <label for="consignee_dropdown">Consignee Name</label>
                    <select id="consignee_dropdown" name="consignee_dropdown" class="form-control custom-dropdown" onchange="updateHidden(this, 'consignee_name_hidden'); updateDescription('consignee', 'consignees');">
                      <option value="">Select Consignee</option>
                      <?php foreach ($consignees as $con): ?>
                        <option value="<?php echo $con['id']; ?>"><?php echo $con['name']; ?></option>
                      <?php endforeach; ?>
                    </select>
                    <!-- Hidden field to store selected consignee name -->
                    <input type="hidden" name="consignee_name" id="consignee_name_hidden">
                  </div>
                  <div class="form-group">
                    <label for="consignee_description">Consignee Description</label>
                    <textarea id="consignee_description" name="consignee_description" class="form-control custom-textarea" rows="2" readonly></textarea>
                  </div>
                </fieldset>
              </div>
            </div>

            <!-- Third Row: Notify Party & Bankers -->
            <div class="row">
              <!-- Notify Party Section -->
              <div class="col-md-6">
                <fieldset class="mb-3">
                  <legend class="small">Notify Party Information</legend>
                  <div class="form-group">
                    <label for="notify_party_dropdown">Notify Party</label>
                    <select id="notify_party_dropdown" name="notify_party_dropdown" class="form-control custom-dropdown" onchange="updateHidden(this, 'notify_party_name_hidden'); updateDescription('notify_party', 'notify_parties');">
                      <option value="">Select Notify Party</option>
                      <?php foreach ($notify_parties as $party): ?>
                        <option value="<?php echo $party['id']; ?>"><?php echo $party['name']; ?></option>
                      <?php endforeach; ?>
                    </select>
                    <!-- Hidden field to store selected notify party name -->
                    <input type="hidden" name="notify_party_name" id="notify_party_name_hidden">
                  </div>
                  <div class="form-group">
                    <label for="notify_party_description">Notify Party Description</label>
                    <textarea id="notify_party_description" name="notify_party_description" class="form-control custom-textarea" rows="2" readonly></textarea>
                  </div>
                </fieldset>
              </div>

              <!-- Bankers Section -->
              <div class="col-md-6">
                <fieldset class="mb-3">
                  <legend class="small">Bankers Information</legend>
                  <div class="form-group">
                    <label for="bankers_dropdown">Select Banker</label>
                    <select id="bankers_dropdown" name="bankers_dropdown" class="form-control custom-dropdown" onchange="updateHidden(this, 'banker_name_hidden'); updateDescription('bankers', 'bankers');">
                      <option value="">Select Banker</option>
                      <?php foreach ($bankers as $banker): ?>
                        <option value="<?php echo $banker['id']; ?>"><?php echo $banker['name']; ?></option>
                      <?php endforeach; ?>
                    </select>
                    <!-- Hidden field to store selected banker name -->
                    <input type="hidden" name="banker_name" id="banker_name_hidden">
                  </div>
                  <div class="form-group">
                    <label for="bankers_description">Bankers Description</label>
                    <textarea id="bankers_description" name="bankers_description" class="form-control custom-textarea" rows="2" readonly></textarea>
                  </div>
                </fieldset>
              </div>
            </div>

            <!-- Fourth Row: Ports and Countries -->
            <div class="row">
              <div class="col-md-3">
                <fieldset class="mb-3">
                  <legend class="small">Port of Loading</legend>
                  <div class="form-group">
                    <input type="text" name="port_loading" id="port_loading" class="form-control" placeholder="Enter port of loading">
                  </div>
                </fieldset>
              </div>
              <div class="col-md-3">
                <fieldset class="mb-3">
                  <legend class="small">Port of Discharge</legend>
                  <div class="form-group">
                    <input type="text" name="port_discharge" id="port_discharge" class="form-control" placeholder="Enter port of discharge">
                  </div>
                </fieldset>
              </div>
              <div class="col-md-3">
                <fieldset class="mb-3">
                  <legend class="small">Country of Origin of Goods</legend>
                  <div class="form-group">
                    <input type="text" name="country_origin" id="country_origin" class="form-control" placeholder="Enter country of origin">
                  </div>
                </fieldset>
              </div>
              <div class="col-md-3">
                <fieldset class="mb-3">
                  <legend class="small">Country of Final Destination</legend>
                  <div class="form-group">
                    <input type="text" name="country_destination" id="country_destination" class="form-control" placeholder="Enter final destination">
                  </div>
                </fieldset>
              </div>
            </div>

            <!-- New Row: Term of Delivery and Payment -->
            <div class="row">
              <div class="col-md-6">
                <fieldset class="mb-3">
                  <legend class="small">Term of Delivery and Payment</legend>
                  <div class="form-group">
                    <textarea name="term_delivery_payment" id="term_delivery_payment" class="form-control custom-textarea" rows="3" placeholder="Enter terms of delivery and payment"></textarea>
                  </div>
                </fieldset>
              </div>

                <!-- Fifth Row: Goods, Packing & Amount Details -->
              <!-- Goods Section -->
              <div class="col-md-6">
                <fieldset class="mb-4 p-3 border rounded shadow-sm">
                  <legend class="small mb-3">Goods Information</legend>
                  <div id="inputSections">
                    <div class="section mb-3">
                      <div class="form-group mb-3">
                        <label for="goods_dropdown" class="fw-semibold">Select Goods</label>
                        <!-- Use goods[] as the name attribute for array -->
                        <select id="goods_dropdown" name="goods[]" class="form-control custom-dropdown">
                          <option value="">Select Goods</option>
                          <?php foreach ($goods as $good): ?>
                            <option value="<?php echo $good['id']; ?>"><?php echo $good['name']; ?></option>
                          <?php endforeach; ?>
                        </select>
                      </div>
                      <div class="form-group">
                        <label for="goods_description" class="fw-semibold">Goods Description</label>
                        <textarea id="goods_description" name="goods_description" class="form-control custom-textarea" rows="2" readonly></textarea>
                      </div>
                    </div>
                  </div>
                  <button type="button" onclick="addSection()" class="btn btn-outline-info mt-3 w-100 rounded-pill">
                    <strong>+</strong> Add Another
                  </button>
                </fieldset>
              </div>
              

              <!-- Quantity -->
              <div class="col-md-4">
                <fieldset class="mb-3">
                  <legend class="small">Quantity KG</legend>
                  <div class="form-group">
                    <textarea name="quantity_kg" id="quantity_kg" class="form-control custom-textarea" rows="2" placeholder="Enter quantity, one per line"></textarea>
                  </div>
                </fieldset>
              </div>

              <!-- Rate -->
              <div class="col-md-4">
                <fieldset class="mb-3">
                  <legend class="small">Rate USD</legend>
                  <div class="form-group">
                    <textarea name="rate_usd" id="rate_usd" class="form-control custom-textarea" rows="2" placeholder="Enter rate, one per line"></textarea>
                  </div>
                </fieldset>
              </div>

              <!-- Amount Total -->
              <div class="col-md-4">
                <fieldset class="mb-3">
                  <legend class="small">Amount Total USD</legend>
                  <div class="form-group">
                    <textarea name="amount_total" id="amount_total" class="form-control custom-textarea" rows="2" placeholder="Calculated total" readonly></textarea>
                  </div>
                </fieldset>
              </div>

              <!-- Total Quantity MT -->
              <div class="col-md-4">
                <fieldset class="mb-3">
                  <legend class="small">Total Quantity</legend>
                  <div class="form-group">
                    <input type="text" id="total_quantity_kg" name="total_quantity_kg" class="form-control" readonly>
                  </div>
                </fieldset>
              </div>

              <div class="col-md-4"></div>

              <!-- Total Amount USD -->
              <div class="col-md-4">
                <fieldset class="mb-3">
                  <legend class="small">Total Amount USD</legend>
                  <div class="form-group">
                    <input type="text" id="total_amount_usd" name="total_amount_usd" class="form-control" readonly>
                  </div>
                </fieldset>
              </div>
            </div>

            <div class="text-center mt-3">
              <button type="submit" class="btn btn-primary btn-lg">Submit Invoice</button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
  <?php include 'layout/footer.php'; ?>
</div>
<script>
  // Hide message box after 5 seconds
  setTimeout(function () {
    var msgBox = document.getElementById('msgBox');
    if (msgBox) msgBox.style.display = 'none';
  }, 5000);

  // Default select today's date
  document.addEventListener("DOMContentLoaded", function () {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('invoice_date').value = today;
  });

  var data = {
    exporters: <?php echo json_encode($exporters); ?>,
    consignees: <?php echo json_encode($consignees); ?>,
    bankers: <?php echo json_encode($bankers); ?>,
    notify_parties: <?php echo json_encode($notify_parties); ?>,
    goods: <?php echo json_encode($goods); ?>
  };

  function updateHidden(dropdown, hiddenInputId) {
    var hiddenInput = document.getElementById(hiddenInputId);
    if (dropdown && hiddenInput) {
      hiddenInput.value = dropdown.options[dropdown.selectedIndex].text;
    }
  }

  function updateDescription(type, tableName) {
    var dropdown = document.getElementById(type + '_dropdown');
    var descriptionField = document.getElementById(type + '_description');
    if (!dropdown || !descriptionField) return;
    var selectedId = dropdown.value;
    var selectedItem = data[tableName].find(item => item.id == selectedId);
    descriptionField.value = selectedItem ? selectedItem.description : '';
    descriptionField.style.height = 'auto';
    descriptionField.style.height = descriptionField.scrollHeight + 'px';
  }

  // Dynamic Goods Section
  function addSection() {
    const section = document.querySelector(".section").cloneNode(true);
    section.querySelector("select").value = "";
    section.querySelector("textarea").value = "";
    document.getElementById("inputSections").appendChild(section);

    // Attach change event to new dropdown
    const newDropdown = section.querySelector("select");
    newDropdown.addEventListener("change", function () {
      const selectedId = this.value;
      const goodsItem = data.goods.find(g => g.id == selectedId);
      const descArea = section.querySelector("textarea");
      if (goodsItem) {
        descArea.value = goodsItem.description;
        descArea.style.height = 'auto';
        descArea.style.height = descArea.scrollHeight + 'px';
      }
    });
  }

  // Auto-fill description when existing dropdown changes
  document.addEventListener("DOMContentLoaded", function () {
    const goodsDropdown = document.getElementById("goods_dropdown");
    const goodsDesc = document.getElementById("goods_description");

    if (goodsDropdown) {
      goodsDropdown.addEventListener("change", function () {
        const selectedId = this.value;
        const goodsItem = data.goods.find(g => g.id == selectedId);
        if (goodsItem) {
          goodsDesc.value = goodsItem.description;
          goodsDesc.style.height = 'auto';
          goodsDesc.style.height = goodsDesc.scrollHeight + 'px';
        }
      });
    }

    // Trigger auto-resize for all textareas
    document.querySelectorAll('.custom-textarea').forEach(area => {
      area.addEventListener('input', function () {
        this.style.height = 'auto';
        this.style.height = this.scrollHeight + 'px';
      });
    });
  });

  // Real-time Amount & Totals Calculation
  document.addEventListener("DOMContentLoaded", function () {
    const qtyArea = document.getElementById("quantity_kg");
    const rateArea = document.getElementById("rate_usd");
    const amountArea = document.getElementById("amount_total");
    const totalQtyInput = document.getElementById("total_quantity_kg");
    const totalAmtInput = document.getElementById("total_amount_usd");

    function calculateTotals() {
      const qtyLines = qtyArea.value.trim().split("\n").map(Number);
      const rateLines = rateArea.value.trim().split("\n").map(Number);
      const amountLines = [];

      let totalQty = 0;
      let totalAmt = 0;

      for (let i = 0; i < Math.max(qtyLines.length, rateLines.length); i++) {
        const qty = qtyLines[i] || 0;
        const rate = rateLines[i] || 0;
        const amount = qty * rate;
        amountLines.push(amount.toFixed(2));
        totalQty += qty;
        totalAmt += amount;
      }

      amountArea.value = amountLines.join("\n");
      totalQtyInput.value = totalQty.toFixed(2);
      totalAmtInput.value = totalAmt.toFixed(2);
    }

    qtyArea.addEventListener("input", calculateTotals);
    rateArea.addEventListener("input", calculateTotals);
  });
</script>
