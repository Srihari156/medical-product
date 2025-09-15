<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $this->renderSection('title') ?></title>
    <!-- Bootstrap Links CDN -->
  
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <!-- FontAwesome links CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <!-- Custom Css -->
  <link rel="stylesheet" href="<?= base_url('assets/css/main-style.css'); ?>">
</head>

<body style="background: #ebebeb;">
  <!-- header -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="<?= base_url('dashboard'); ?>" class="logo d-flex align-items-center">
         <img src="<?= base_url('assets/images/logo.jpg');?>" id="logo-images" class="img-fluid blur-up lazyload" style="max-height: 57px;margin-right:6px;">
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->


    <nav class="header-nav ms-auto"> 
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li><!-- End Search Icon-->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header>

  <!-- sidebar -->
  <!-- sidebar -->
<aside id="sidebar" class="sidebar">
  <ul class="sidebar-nav" id="sidebar-nav">
    
<!-- space -->
    <li class="nav-item">
     <h2>&nbsp;</h2>
  </li>
    <!-- Add Products -->
    <li class="nav-item">
      <a class="nav-link d-flex align-items-center" href="<?= route_to('dashboard.page') ?>">
        <i class="fa-solid fa-plus-square me-2"></i>
        <span>Add Products</span>
      </a>
    </li>

    <!-- View Products -->
    <li class="nav-item">
      <a class="nav-link d-flex align-items-center" href="<?= route_to('view.products') ?>">
        <i class="fa-solid fa-list me-2"></i>
        <span>View</span>
      </a>
    </li>

    <!-- Logout -->
    <li class="nav-item">
      <a class="nav-link d-flex align-items-center text-white" 
         href="<?= route_to('Logout') ?>" 
         style="background:#a81312; border-radius:5px;">
        <i class="bi bi-box-arrow-right me-2"></i>
        <span>Logout</span>
      </a>
    </li>

<!-- space -->
    <li class="nav-item">
     <h2>&nbsp;</h2>
     <h2>&nbsp;</h2>
     <h2>&nbsp;</h2>
     <h2>&nbsp;</h2>
     <h2>&nbsp;</h2>
     <h2>&nbsp;</h2>
     <h2>&nbsp;</h2>
     <h2>&nbsp;</h2>
  </li>

    <!-- Footer Logo -->
    <li class="nav-item text-center">
      <img src="https://mediawonderz.com/img/MW_img/logo-new.png" class="w-50">
    </li>

    <!-- Footer Contact -->
    <li class="nav-item text-center" style="font-size:14px;">
      +91-422-4213929, +91-99949 93331
    </li>

    <!-- Footer Website -->
    <li class="nav-item text-center">
      <a class="nav-link" href="https://mediawonderz.com/" target="_blank">
        www.mediawonderz.com
      </a>
    </li>

    <hr class="my-2" style="color:#008000; border:1px solid;">
  </ul>
</aside>

  <!-- page content -->
  <main class="main" id="main">
    <?= $this->renderSection('content') ?>
  </main>
  

  <script src="<?= base_url("assets/js/script.js")?>"></script>
</body>
</html>
