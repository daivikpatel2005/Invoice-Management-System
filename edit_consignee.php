<?php 
include 'db.php'; 
include 'url.php'; 
include 'layout/header.php'; 
include 'components/navbar.php'; 

// Check if 'id' is set in the URL and is valid
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid request: No ID provided.");
}
$id = intval($_GET['id']);
if ($id <= 0) {
    die("Invalid ID.");
}

// Fetch existing consignee data from the database
$query = "SELECT * FROM consignees WHERE id = $id";
$result = mysqli_query($conn, $query);
$consignee = mysqli_fetch_assoc($result);
if (!$consignee) {
    die("Consignee not found.");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = isset($_POST['description']) ? mysqli_real_escape_string($conn, $_POST['description']) : NULL;
    $updateQuery = "UPDATE consignees SET name = '$name', description = " . ($description ? "'$description'" : "NULL") . " WHERE id = $id";
    
    if (mysqli_query($conn, $updateQuery)) {
        // Redirect back to the same page (Edit Consignee Page) after updating successfully
        header("Location: edit_consignee.php?id=$id");
        exit(); // Ensure no further code is executed
    } else {
        // Redirect back with an error message if the update fails (optional)
        header("Location: edit_consignee.php?id=$id&status=error&message=" . urlencode(mysqli_error($conn)));
        exit();
    }
}
?>

<!-- HTML Content -->
<div class="container-fluid page-body-wrapper">
  <?php include 'components/sidebar.php'; ?>
  <div class="main-panel">
    <div class="content-wrapper">
      <div class="row">
        <div class="col-lg-9">
          <div class="card">
            <div class="card-body">
              <h4 class="card-title">Edit Consignee</h4>
              <form action="" method="POST">
                <div class="form-group">
                  <label for="name">Name</label>
                  <input type="text" class="form-control" name="name" id="name" value="<?php echo htmlspecialchars($consignee['name']); ?>" required>
                </div>
                <div class="form-group">
                  <label for="description">Description</label>
                  <textarea class="form-control" name="description" id="description" rows="3"><?php echo htmlspecialchars($consignee['description']); ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="<?php echo $List_consignee; ?>" class="btn btn-secondary">Cancel</a>
              </form>
            </div>
          </div>
        </div>

        <!-- Right Column for Manage Menu -->
        <div class="col-lg-3">
          <div class="fixed-width-card">
            <div class="card">
              <div class="card-body text-center">
                <h4 class="card-title mb-3">Manage Consignee</h4>
                <div class="btn-group-vertical w-100">
                  <a href="<?php echo $Add_consignee; ?>" class="btn btn-outline-primary">Add Consignee</a>
                  <a href="<?php echo $List_consignee; ?>" class="btn btn-outline-secondary">List Consignees</a>
                </div>
              </div>
            </div>
          </div>

          <!-- Right Column: Calendar -->
          <div class="fixed-width-card mx-auto my-3">
            <div class="card">
              <div class="card-body text-center">
                <h4 class="card-title mb-3">Calendar</h4>
                <div id="datepicker-inline"></div>
              </div>
            </div>
          </div>
        </div>
      </div><!-- End row -->
    </div><!-- End content-wrapper -->
  </div><!-- End main-panel -->
  <?php include 'layout/footer.php'; ?>
</div><!-- End container-fluid -->

<!-- JavaScript -->
<script>
  // Bootstrap Datepicker Initialization
  $(function() {
    $('#datepicker-inline').datepicker({
      todayHighlight: true,
      autoclose: true
    });
  });
</script>
