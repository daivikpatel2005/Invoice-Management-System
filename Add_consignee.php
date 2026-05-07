<?php include 'layout/header.php'; ?>
<?php include 'components/navbar.php'; ?>
<!-- Include Bootstrap Datepicker CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
<style>
  /* Custom styling for the page */
  body {
    background: url('images/bg.jpg') no-repeat center center fixed; /* Replace with your background image */
    background-size: cover;
  }
  h4.card-title {
      margin-bottom: 0 !important;
  }
  /* Add a subtle blur to the background */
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
  /* Styling the card to look modern with shadow and rounded corners */
  .card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    background-color: #ffffffcc; /* semi-transparent white */
  }
  /* Extra spacing for form elements */
  .card-body {
    padding: 30px;
  }
  /* Style the alert box to look more modern */
  .alert {
    border-radius: 10px;
    font-size: 1rem;
  }
  /* Custom style for inline datepicker container */
  #datepicker-inline {
    width: 100%;
  }
  /* DATEPICKER THEME OVERRIDES */
  .datepicker-inline {
    background-color: transparent;
    border: none;
  }
  .datepicker.datepicker-inline {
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
      <!-- Display Success/Error Message -->
      <?php if (isset($_GET['status'])): ?>
        <?php if ($_GET['status'] === 'success'): ?>
          <div class="alert alert-success" id="msgBox">
            Consignee added successfully!
          </div>
        <?php elseif ($_GET['status'] === 'error'): ?>
          <?php 
            $errorMessage = isset($_GET['message']) ? urldecode($_GET['message']) : 'Unknown error';
          ?>
          <div class="alert alert-danger" id="msgBox">
            Error: <?php echo htmlspecialchars($errorMessage); ?>
          </div>
        <?php endif; ?>
      <?php endif; ?>

      <div class="row">
        <!-- Left Column: Consignee Form -->
        <div class="col-lg-9 d-flex grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <div class="d-flex flex-wrap justify-content-between mb-3">
                <h4 class="card-title">Add Consignee</h4>
              </div>
              <form action="add_consignee_table.php" method="POST">
                <div class="form-group">
                  <label for="name">Name</label>
                  <input type="text" class="form-control" name="name" id="name" placeholder="Enter Consignee Name" required>
                </div>
                <div class="form-group">
                  <label for="description">Description</label>
                  <textarea class="form-control" name="description" id="description" rows="3" placeholder="Enter Description"></textarea>
                </div>
                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
              </form>
              <!-- End of form -->
            </div>
          </div>
        </div>
        <!-- Right Column: Inline Calendar -->
        <!-- Manage Exporter Menu -->
        <div class="col-lg-3">

          <div class="fixed-width-card">
            <div class="card">
              <div class="card-body">
                <h4 class="card-title mb-0">Manage Consignee</h4>
                <div class="btn-group-vertical w-100 mt-3">
                  <a href="<?php echo $Add_consignee; ?>" class="btn btn-outline-primary disabled">Add Consignee</a>
                  <a href="<?php echo $List_consignee; ?>" class="btn btn-outline-secondary">List Consignee</a>
                </div>
              </div>
            </div>
          </div>
          <div class="fixed-width-card mx-auto my-3">
            <div class="card">
              <div class="card-body">
                <h4 class="card-title mb-0">Calendar</h4>
                <div class="d-flex justify-content-center mt-3">
                  <div id="datepicker-inline"></div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>      
    </div>
  </div>
  <?php include 'layout/footer.php'; ?>
</div>

<!-- JavaScript to hide the message box after 5 seconds and remove query parameters -->
<script>
  if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.pathname);
  }
  setTimeout(function() {
    var msgBox = document.getElementById('msgBox');
    if (msgBox) {
      msgBox.style.display = 'none';
    }
  }, 5000);
</script>
<script>
  $(function() {
    $('#datepicker-inline').datepicker({
      todayHighlight: true,
      autoclose: true
    });
  });
</script>

<!-- JavaScript for dynamic height for description textarea -->
<script>
  const descriptionTextarea = document.getElementById('description');
  if (descriptionTextarea) {
    descriptionTextarea.addEventListener('input', function() {
      this.style.height = 'auto'; // reset height
      this.style.height = (this.scrollHeight) + 'px'; // set to scrollHeight
    });
  }
</script>
