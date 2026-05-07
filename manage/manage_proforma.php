
        <h3 class="fw-bold my-4">📄 All Proforma Invoices</h3>

        <!-- Filter Card -->
        <div class="card mb-4">
          <div class="card-header bg-primary text-white py-2">
            <i class="bi bi-funnel-fill me-1"></i> Filter Invoices
          </div>
          <div class="card-body p-3">
            <form method="post">
              <div class="row gx-4 gy-3">
                <!-- Invoice Start Date -->
                <div class="col-md-3 mb-3">
                  <label for="invStart" class="form-label">Invoice Start Date</label>
                  <input type="date" id="invStart" name="invoice_start_date"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST['invoice_start_date'] ?? '') ?>">
                </div>

                <!-- Invoice End Date -->
                <div class="col-md-3 mb-3">
                  <label for="invEnd" class="form-label">Invoice End Date</label>
                  <input type="date" id="invEnd" name="invoice_end_date"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST['invoice_end_date'] ?? '') ?>">
                </div>

                <!-- Proforma Invoice No -->
                <div class="col-md-3 mb-3">
                  <label for="piNo" class="form-label">PI No.</label>
                  <input type="text" id="piNo" name="proforma_invoice_no"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST['proforma_invoice_no'] ?? '') ?>">
                </div>

                <!-- PO No -->
                <div class="col-md-3 mb-3">
                  <label for="poNo" class="form-label">PO No.</label>
                  <input type="text" id="poNo" name="po_number"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST['po_number'] ?? '') ?>">
                </div>

                <!-- Exporter -->
                <div class="col-md-3 mb-3">
                  <label for="exporter" class="form-label">Exporter</label>
                  <select id="exporter" name="exporter_id" class="form-select">
                    <option value="">All</option>
                    <?php
                    $res = $conn->query("SELECT id,name FROM exporters ORDER BY name");
                    while ($r = $res->fetch_assoc()):
                    ?>
                      <option value="<?= $r['id'] ?>"
                        <?= (($_POST['exporter_id'] ?? '') == $r['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($r['name']) ?>
                      </option>
                    <?php endwhile; ?>
                  </select>
                </div>

                <!-- Consignee -->
                <div class="col-md-3 mb-3">
                  <label for="consignee" class="form-label">Consignee</label>
                  <select id="consignee" name="consignee_id" class="form-select">
                    <option value="">All</option>
                    <?php
                    $res = $conn->query("SELECT id,name FROM consignees ORDER BY name");
                    while ($r = $res->fetch_assoc()):
                    ?>
                      <option value="<?= $r['id'] ?>"
                        <?= (($_POST['consignee_id'] ?? '') == $r['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($r['name']) ?>
                      </option>
                    <?php endwhile; ?>
                  </select>
                </div>

                <!-- Notify Party -->
                <div class="col-md-3 mb-3">
                  <label for="notifyParty" class="form-label">Notify Party</label>
                  <select id="notifyParty" name="notify_party_id" class="form-select">
                    <option value="">All</option>
                    <?php
                    $res = $conn->query("SELECT id,name FROM notify_parties ORDER BY name");
                    while ($r = $res->fetch_assoc()):
                    ?>
                      <option value="<?= $r['id'] ?>"
                        <?= (($_POST['notify_party_id'] ?? '') == $r['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($r['name']) ?>
                      </option>
                    <?php endwhile; ?>
                  </select>
                </div>

                <!-- Banker -->
                <div class="col-md-3 mb-3">
                  <label for="banker" class="form-label">Banker</label>
                  <select id="banker" name="banker_id" class="form-select">
                    <option value="">All</option>
                    <?php
                    $res = $conn->query("SELECT id,name FROM bankers ORDER BY name");
                    while ($r = $res->fetch_assoc()):
                    ?>
                      <option value="<?= $r['id'] ?>"
                        <?= (($_POST['banker_id'] ?? '') == $r['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($r['name']) ?>
                      </option>
                    <?php endwhile; ?>
                  </select>
                </div>

                <!-- Port Loading -->
                <div class="col-md-3 mb-3">
                  <label for="portLoad" class="form-label">Port Loading</label>
                  <input type="text" id="portLoad" name="port_loading"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST['port_loading'] ?? '') ?>">
                </div>

                <!-- Port Discharge -->
                <div class="col-md-3 mb-3">
                  <label for="portDischarge" class="form-label">Port Discharge</label>
                  <input type="text" id="portDischarge" name="port_discharge"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST['port_discharge'] ?? '') ?>">
                </div>

                <!-- Country Origin -->
                <div class="col-md-3 mb-3">
                  <label for="countryOrig" class="form-label">Country Origin</label>
                  <input type="text" id="countryOrig" name="country_origin"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST['country_origin'] ?? '') ?>">
                </div>

                <!-- Country Destination -->
                <div class="col-md-3 mb-3">
                  <label for="countryDest" class="form-label">Country Destination</label>
                  <input type="text" id="countryDest" name="country_destination"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST['country_destination'] ?? '') ?>">
                </div>
              </div>

              <div class="text-end mt-3">
                <button type="submit" class="btn btn-primary px-4">
                  <i class="bi bi-search me-1"></i> Search
                </button>
              </div>
            </form>
          </div>
        </div>

        <?php
        // Build WHERE clause
        $conds = [];

        // Invoice date range
        if (!empty($_POST['invoice_start_date']) && !empty($_POST['invoice_end_date'])) {
          $start = $conn->real_escape_string($_POST['invoice_start_date']);
          $end   = $conn->real_escape_string($_POST['invoice_end_date']);
          $conds[] = "invoice_date BETWEEN '{$start}' AND '{$end}'";
        }
        elseif (!empty($_POST['invoice_start_date'])) {
          $start = $conn->real_escape_string($_POST['invoice_start_date']);
          $conds[] = "invoice_date >= '{$start}'";
        }
        elseif (!empty($_POST['invoice_end_date'])) {
          $end = $conn->real_escape_string($_POST['invoice_end_date']);
          $conds[] = "invoice_date <= '{$end}'";
        }

        // Other filters
        if (!empty($_POST['proforma_invoice_no'])) {
          $pi = $conn->real_escape_string($_POST['proforma_invoice_no']);
          $conds[] = "proforma_invoice_no LIKE '%{$pi}%'";
        }
        if (!empty($_POST['po_number'])) {
          $po = $conn->real_escape_string($_POST['po_number']);
          $conds[] = "po_number LIKE '%{$po}%'";
        }
        foreach (['exporter_id','consignee_id','notify_party_id','banker_id'] as $f) {
          if (!empty($_POST[$f])) {
            $conds[] = "$f = " . intval($_POST[$f]);
          }
        }
        foreach (['port_loading','port_discharge','country_origin','country_destination'] as $f) {
          if (!empty($_POST[$f])) {
            $v = $conn->real_escape_string($_POST[$f]);
            $conds[] = "$f LIKE '%{$v}%'";
          }
        }

        $where = $conds ? 'WHERE '.implode(' AND ',$conds) : '';
        $sql   = "SELECT * FROM proforma_invoice_table $where ORDER BY id DESC";
        $result= $conn->query($sql);
        ?>

        <!-- Results Table -->
        <div class="card">
          <div class="card-body p-4">
            <h5 class="card-title mb-3">📋 Invoices List</h5>
            <div class="table-responsive">
              <table class="table table-hover table-bordered text-center mb-0">
                <thead class="table-light">
                  <tr>                
                    <th>#</th>
                    <th>PI No.</th>
                    <th>Invoice Date</th>
                    <th>PO No.</th>
                    <th>PO Date</th>
                    <!-- <th>Exporter</th> -->
                    <!-- <th>Consignee</th> -->
                    <!-- <th>Notify Party</th> -->
                    <!-- <th>Banker</th> -->
                    <th>Port Loading</th>
                    <th>Port Discharge</th>
                    <th>Origin</th>
                    <th>Destination</th>
                    <!-- <th>Terms</th> -->
                    <!-- <th>Goods</th> -->
                    <!-- <th>Packing Info</th> -->
                    <th>Qty MT</th>
                    <th>Rate/MT</th>
                    <th>Amount Total</th>
                    <th>Total Qty</th>
                    <th>Total Amount</th>
                    <th class="sticky-col">Details</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                      <td><?php echo $row['id']; ?></td>
                      <td><?php echo htmlspecialchars($row['proforma_invoice_no']); ?></td>
                      <td><?php echo date('d-m-Y', strtotime($row['invoice_date'])); ?></td>
                      <td><?php echo htmlspecialchars($row['po_number']); ?></td>
                      <td><?php echo date('d-m-Y', strtotime($row['po_date'])); ?></td>
                      <!-- <td><?php echo htmlspecialchars($row['exporter_name']); ?></td> -->
                      <!-- <td><?php echo htmlspecialchars($row['consignee_name']); ?></td> -->
                      <!-- <td><?php echo htmlspecialchars($row['notify_party_name']); ?></td> -->
                      <!-- <td><?php echo htmlspecialchars($row['banker_name']); ?></td> -->
                      <td><?php echo htmlspecialchars($row['port_loading']); ?></td>
                      <td><?php echo htmlspecialchars($row['port_discharge']); ?></td>
                      <td><?php echo htmlspecialchars($row['country_origin']); ?></td>
                      <td><?php echo htmlspecialchars($row['country_destination']); ?></td>
                      <!-- <td><?php echo nl2br(htmlspecialchars($row['term_delivery_payment'])); ?></td> -->
                      <!-- <td>
                        <?php
                        $goods = json_decode($row['goods'], true);
                        if (is_array($goods)) {
                          $names = array_column($goods, 'name');
                          echo htmlspecialchars(implode(', ', $names));
                        }
                        ?> -->
                      </td>
                      <!-- <td><?php echo nl2br(htmlspecialchars($row['packing_information'])); ?></td> -->
                      <td><?php echo nl2br(htmlspecialchars($row['quantity_mt'])); ?></td>
                      <td><?php echo nl2br(htmlspecialchars($row['rate_per_mt'])); ?></td>
                      <td><?php echo nl2br(htmlspecialchars($row['amount_total'])); ?></td>
                      <td><?php echo htmlspecialchars($row['total_quantity_mt']); ?></td>
                      <td><?php echo htmlspecialchars($row['total_amount_usd']); ?></td>
                      <td class="sticky-col">
                        <!-- <a href="view_detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info">View</a> -->
                        <a href="manage_detail.php?id=<?= $row['id'] ?>&pi=<?= urlencode($row['proforma_invoice_no']) ?>" class="btn btn-sm btn-info">Manage</a>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>