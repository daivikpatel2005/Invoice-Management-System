<?php
include 'layout/header.php';   // loads Bootstrap CSS & JS
include 'components/navbar.php';
include 'db.php';              // sets up $conn
include 'url.php';
?>
<style>
  .navbar {
    background-color: #1B1B29;
  }

  .table-responsive {
    position: relative;
    overflow-x: auto;
  }

  /* Sticky column styling */
  .sticky-col {
    position: sticky;
    right: 0;
    background-color: #f8f9fa;
    z-index: 3; /* increased z-index */
    min-width: 100px; /* ensure there is enough width */
    /* Optional: add padding or border if needed for separation */
    padding: 10px;
    border-left: 1px solid #ddd;
  }

  /* Ensure table header sticky columns are properly layered */
  .table thead .sticky-col {
    z-index: 4; /* even higher z-index for header */
  }
</style>

<div class="container-fluid page-body-wrapper">
  <?php include 'components/sidebar.php'; ?>

  <div class="main-panel">
    <div class="content-wrapper">
      <!-- Updated Navbar with improved styling -->
      <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container-fluid">
          <!-- Brand / Logo -->
          <a class="navbar-brand" href="<?php echo $manage; ?>">Manage</a>
          <!-- Toggler for mobile view -->
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarNav" aria-controls="navbarNav" 
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <!-- Navigation links -->
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
              <!-- Proforma Invoice -->
              <li class="nav-item">
                <a class="nav-link" href="?page=proforma">
                  <i class="bi bi-file-earmark-text me-1"></i> Proforma Invoices
                </a>
              </li>
              <!-- Commercial Invoice -->
              <li class="nav-item">
                <a class="nav-link" href="?page=commercial">
                  <i class="bi bi-receipt me-1"></i> Commercial Invoice
                </a>
              </li>
            </ul>
          </div>
        </div>
      </nav>

      <?php if (isset($_GET['deleted']) && $_GET['deleted'] == 1): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert" id="deleteAlert">
        Invoice deleted successfully and moved to trash.
      </div>
      <?php endif; ?>
      
      <?php
      // Check if a 'page' parameter is provided and include the appropriate content
      if (isset($_GET['page'])) {
          $page = $_GET['page'];    
          if ($page === 'proforma') { 
              include 'manage/manage_proforma.php';
          } elseif ($page === 'commercial') { 
              include 'manage/manage_commercial.php';
          }
      }
      ?>
    </div>
  </div>
  <?php include 'layout/footer.php'; ?>
</div>

<script>
  // Auto-dismiss the alert after 5 seconds (5000 milliseconds)
  setTimeout(() => {
    const alert = document.getElementById('deleteAlert');
    if (alert) {
      alert.classList.remove('show');
      alert.classList.add('fade');
      alert.style.display = 'none';
    }
  }, 5000);
</script>