<?php 
include 'db.php'; 
include 'url.php'; 
include 'layout/header.php'; 
include 'components/navbar.php'; 

// Validate and get the banker ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid request: No ID provided.");
}
$id = intval($_GET['id']);
if ($id <= 0) {
    die("Invalid ID.");
}

// Fetch existing banker data from the database
$query = "SELECT * FROM bankers WHERE id = $id";
$result = mysqli_query($conn, $query);
$banker = mysqli_fetch_assoc($result);
if (!$banker) {
    die("Banker not found.");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = isset($_POST['description']) ? mysqli_real_escape_string($conn, $_POST['description']) : NULL;
    $updateQuery = "UPDATE bankers SET name = '$name', description = " . ($description ? "'$description'" : "NULL") . " WHERE id = $id";
    
    if (mysqli_query($conn, $updateQuery)) {
        // Redirect back to the same page after successful update
        header("Location: edit_banker.php?id=$id");
        exit();
    } else {
        // Redirect back with an error message if update fails
        header("Location: edit_banker.php?id=$id&status=error&message=" . urlencode(mysqli_error($conn)));
        exit();
    }
}
?>

<!-- Custom Theme CSS -->
<style>
  body {
    background: url('images/bg.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: Arial, sans-serif;
  }
  .card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    background-color: #ffffffcc;
    margin-bottom: 30px;
  }
  .card-body {
    padding: 30px;
  }
  .alert {
    border-radius: 10px;
    font-size: 1rem;
    margin-bottom: 20px;
  }
  .fixed-width-card {
    max-width: 280px;
    width: 100%;
    margin: 0 auto;
  }
  .page-body-wrapper::before {
    content: "";
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    backdrop-filter: blur(4px);
    z-index: -1;
  }
  .btn-group-vertical .btn {
    border-radius: 0;
    margin-bottom: 5px;
  }
  /* Calendar Styling */
  .datepicker-inline {
    border-radius: 10px;
    background-color: #ffffffcc;
    padding: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    margin: 0 auto;
    max-width: 320px;
  }
  .datepicker table tr td span:hover,
  .datepicker table tr th:hover {
    background: #f8f9fa;
    cursor: pointer;
  }
  .datepicker .datepicker-switch,
  .datepicker .prev,
  .datepicker .next {
    color: #E91E63;
    font-weight: 600;
  }
  .datepicker table tr td,
  .datepicker table tr th {
    text-align: center;
    vertical-align: middle;
    height: 2.2rem;
    width: 2.2rem;
    border-radius: 6px;
  }
  .datepicker table tr td.today {
    background-color: rgba(233, 30, 99, 0.15);
    border-radius: 6px;
  }
  .datepicker table tr td.active,
  .datepicker table tr td.active:hover,
  .datepicker table tr td.active:focus {
    background-color: #E91E63;
    color: #fff;
    border-radius: 6px;
  }
  .datepicker table tr td.day:hover {
    background: #f1f1f1;
    border-radius: 6px;
  }
  .datepicker table tr td.disabled,
  .datepicker table tr td.disabled:hover {
    color: #ccc;
    cursor: not-allowed;
    background-color: transparent;
  }
  @media (max-width: 576px) {
    .datepicker.datepicker-inline {
      width: 100%;
      box-sizing: border-box;
    }
  }
</style>

<div class="container-fluid page-body-wrapper">
  <?php include 'components/sidebar.php'; ?>
  <div class="main-panel">
    <div class="content-wrapper">
      <!-- Optional: Display success/error messages if passed via URL -->
      <?php if (isset($_GET['status'])): ?>
          <?php if ($_GET['status'] === 'success'): ?>
              <div class="alert alert-success" id="msgBox">
                  Record updated successfully!
              </div>
          <?php elseif ($_GET['status'] === 'error'): 
                  $errorMessage = isset($_GET['message']) ? urldecode($_GET['message']) : 'Unknown error';
          ?>
              <div class="alert alert-danger" id="msgBox">
                  Error: <?php echo htmlspecialchars($errorMessage); ?>
              </div>
          <?php endif; ?>
      <?php endif; ?>

      <div class="row">
        <!-- Left Column: Edit Form -->
        <div class="col-lg-9">
          <div class="card">
            <div class="card-body">
              <h4 class="card-title">Edit Banker</h4>
              <form action="" method="POST">
                <div class="form-group">
                  <label for="name">Name</label>
                  <input type="text" class="form-control" name="name" id="name" value="<?php echo htmlspecialchars($banker['name']); ?>" required>
                </div>
                <div class="form-group">
                  <label for="description">Description</label>
                  <textarea class="form-control" name="description" id="description" rows="3"><?php echo htmlspecialchars($banker['description']); ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="<?php echo $List_banker; ?>" class="btn btn-secondary">Cancel</a>
              </form>
            </div>
          </div>
        </div>
        <!-- Right Column: Manage Menu + Calendar -->
        <div class="col-lg-3">
          <div class="fixed-width-card">
            <div class="card">
              <div class="card-body text-center">
                <h4 class="card-title mb-3">Manage Banker</h4>
                <div class="btn-group-vertical w-100">
                  <a href="<?php echo $Add_banker; ?>" class="btn btn-outline-primary">Add Banker</a>
                  <a href="<?php echo $List_banker; ?>" class="btn btn-outline-secondary">List Bankers</a>
                </div>
              </div>
            </div>
          </div>
          <!-- Calendar Column -->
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
  // Hide the message box after 5 seconds
  setTimeout(function() {
    var msgBox = document.getElementById('msgBox');
    if (msgBox) {
      msgBox.style.display = 'none';
    }
  }, 5000);
</script>
<script>
  // Bootstrap Datepicker Initialization
  $(function() {
    $('#datepicker-inline').datepicker({
      todayHighlight: true,
      autoclose: true
    });
  });
</script>
