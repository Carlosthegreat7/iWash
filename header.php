<?php 
    require_once 'includes/db_config.php';
    if(isset($_SESSION['user_ID']) && isset($_SESSION['login_time']) && isset($_SESSION['user_type'])) {
        $redirectURL = determineRedirectURL($_SESSION['user_type']);
        header("Location: $redirectURL");
        exit();
    }

    require_once 'includes/classes.php';
    $db = new db_class();

    $system_settings = $db->getActiveSystemSettings();
    $system_info = null;

    if($system_settings->num_rows === 0) {
        $system_info = [
            'system_name' => 'Default System Name',
            'address' => 'Default Address',
            'contact' => '09123456789',
            'email' => 'mail@gmail.com',
            'about_us' => 'Sample description',
            'logo' => 'avatar.png',
            'logo' => 'avatar.png'
        ];
    } else {
        $system_info = $system_settings->fetch_assoc();
    }

    $current_page = basename($_SERVER['PHP_SELF']);
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?= $system_info['system_name'] ?></title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="uploads/logo/<?= $system_info['logo'] ?>" rel="icon">
  <link href="uploads/logo/<?= $system_info['logo'] ?>" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Sweetalert Files-->
  <link rel="stylesheet" href="assets/css/sweetalert2.min.css">
  <script src="assets/js/sweetalert2.all.min.js"></script>
  <script src="assets/js/alerts.js"></script>

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

</head>

<body class="index-page">

  <header id="header" class="header sticky-top">

    <div class="topbar d-flex align-items-center">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center">
          <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:contact@example.com"><?= $system_info['email'] ?></a></i>
          <i class="bi bi-phone d-flex align-items-center ms-4"><span><?= $system_info['contact'] ?></span></i>
        </div>
        <!-- <div class="social-links d-none d-md-flex align-items-center">
          <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
        </div> -->
      </div>
    </div><!-- End Top Bar -->

    <div class="branding d-flex align-items-center">

      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="index.php" class="logo d-flex align-items-center me-auto">
          <img src="uploads/logo/<?= $system_info['logo'] ?>" alt="">
          <h1 class="sitename"><?= $system_info['system_name'] ?></h1>
        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="index.php?#hero" class="active">Home<br></a></li>
            <li><a href="index.php?#faq">FAQ</a></li>
            <li><a href="index.php?#about">About</a></li>
            <li><a href="index.php?#services">Services</a></li>
            <li><a href="index.php?#testimonials">Testimonials</a></li>
            <li><a href="terms_conditions.php">Terms and Conditions</a></li>
            <!-- <li><a href="index.php?#doctors">Coordinators</a></li>
            <li class="dropdown">
              <a href="#"><span>News & Updates</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
              <ul>
                <li><a href="index.php?#testimonials">Announcement</a></li>
                <li><a href="index.php?#stats">Gallery</a></li>
              </ul>
            </li> -->
            <li><a href="index.php?#contact">Contact</a></li>
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <?php if ($current_page != 'login-admin.php' && $current_page != 'login-customer.php'): ?>
        <a class="cta-btn d-sm-block" href="login-customer.php">Login</a>
        <?php endif; ?>

      </div>

    </div>

  </header>

  <main class="main">