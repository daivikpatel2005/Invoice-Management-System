<?php include './db.php'; ?>
<?php include 'url.php' ?>
<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">
    <li class="nav-item">
      <div class="d-flex sidebar-profile">
        <div class="sidebar-profile-image">
          <img src="images/faces/face29.png" alt="image">
          <span class="sidebar-status-indicator"></span>
        </div>
        <div class="sidebar-profile-name">
          <p class="sidebar-name">
            Daivik Patel
          </p>
          <p class="sidebar-designation">
            Welcome
          </p>
        </div>
      </div>
      <p class="sidebar-menu-title">Dash menu</p>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="<?php echo $home; ?>">
        <i class="typcn typcn-device-desktop menu-icon"></i>
        <span class="menu-title">Dashboard</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
        <i class="typcn typcn-briefcase menu-icon"></i>
        <span class="menu-title">Billing</span>
        <i class="typcn typcn-chevron-right menu-arrow"></i>
      </a>
      <div class="collapse" id="ui-basic">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a class="nav-link" href="<?php echo $Proforma_invoice; ?>">Proforma invoice</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo $Commercial_invoice; ?>">Commercial invoice</a></li>
          <li class="nav-item"> <a class="nav-link" href="#">Certificate of analysis</a></li>
        </ul>
      </div>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="<?php echo $info; ?>">
        <i class="typcn typcn-document-text menu-icon"></i>
        <span class="menu-title">Info</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="<?php echo $manage; ?>">
        <i class="typcn typcn-document-text menu-icon"></i>
        <span class="menu-title">Manage</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="<?php echo $Add_exporter; ?>">
        <i class="typcn typcn-document-text menu-icon"></i>
        <span class="menu-title">Exporter</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="<?php echo $Add_consignee; ?>">
        <i class="typcn typcn-document-text menu-icon"></i>
        <span class="menu-title">Consignee</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="<?php echo $Add_good; ?>">
        <i class="typcn typcn-document-text menu-icon"></i>
        <span class="menu-title">Goods</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="<?php echo $Add_banker; ?>">
        <i class="typcn typcn-document-text menu-icon"></i>
        <span class="menu-title">Bankers info</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="<?php echo $Add_notifyParty; ?>">
        <i class="typcn typcn-document-text menu-icon"></i>
        <span class="menu-title">Notify Party</span>
      </a>
    </li>
  </ul>
</nav>