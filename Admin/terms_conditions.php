<?php 
    require_once '../includes/db_config.php';
  
    if(!isset($_SESSION['user_ID'])) {
      header("Location: ../login-admin.php");
      exit();
    }

    if($_SESSION['user_type'] !== "Administrator" && $_SESSION['user_type'] !== "Staff" && $_SESSION['user_type'] !== "Owner") {
        header("Location: ../login-admin.php");
        exit();
    }
    
    require_once '../includes/classes.php';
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
  <link href="../uploads/logo/<?= $system_info['logo'] ?>" rel="icon">
  <link href="../uploads/logo/<?= $system_info['logo'] ?>" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="../assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="../assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Sweetalert Files-->
  <link rel="stylesheet" href="../assets/css/sweetalert2.min.css">
  <script src="../assets/js/sweetalert2.all.min.js"></script>
  <script src="../assets/js/alerts.js"></script>

  <!-- Main CSS File -->
  <link href="../assets/css/main.css" rel="stylesheet">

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
          <img src="../uploads/logo/<?= $system_info['logo'] ?>" alt="">
          <h1 class="sitename"><?= $system_info['system_name'] ?></h1>
        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="index.php?#hero" class="active">Home<br></a></li>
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
        
        <a class="cta-btn d-sm-block" href="dashboard.php">Back to dashboard</a>

      </div>

    </div>

  </header>

  <main class="main">
<style>
  .hero-bg {
    position: relative;
  }

  .hero-bg img {
    width: 100%;
    height: auto;
    display: block;
  }

  .hero-bg::after {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1;
  }

  .welcome {
    position: relative;
    z-index: 2; 
    text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.7); 
  }
</style>

<!-- Terms and Conditions Section -->
<section id="terms" class="terms section">
  <div class="container section-title" data-aos="fade-up">
    <h2>Terms and Conditions</h2>
    <p>These Terms and Conditions outline the rules and regulations for the use of our services. By accessing or using our website, you agree to comply with these terms. Please read them carefully.</p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-5">
      <div class="col-12">
        <div class="terms-content">
          <h4>1. Acceptance of Terms</h4>
          <p>By accessing or using our services, you acknowledge that you have read, understood, and agree to be bound by these Terms and Conditions.</p>

          <h4>2. Services Provided</h4>
          <p>We offer premium car care solutions designed to meet your vehicle’s needs. All services are subject to availability and may vary based on location.</p>

          <h4>3. Booking and Payments</h4>
          <p>All bookings are subject to confirmation. Payments must be made in accordance with the pricing details provided at the time of booking.</p>

          <h4>4. Cancellation and Refund Policy</h4>
          <p>Cancellations must be made at least 24 hours prior to the scheduled service time. Refunds will be processed as per our cancellation policy.</p>

          <h4>5. Liability</h4>
          <p>While we take utmost care in providing our services, we are not liable for any damages caused by circumstances beyond our control.</p>

          <h4>6. Amendments</h4>
          <p>We reserve the right to amend these terms and conditions at any time. Changes will be effective immediately upon being posted on our website.</p>

          <h4>7. Contact Us</h4>
          <p>If you have any questions about these Terms and Conditions, please contact us at <a href="mailto:info@example.com">info@example.com</a>.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<footer id="footer" class="footer">
    <div class="container copyright text-center">
      <a href="index.html" class="logo text-center"><h6 class="sitename"><?= $system_info['system_name'] ?></h6></a>
      <div class="footer-contact pt-3 mb-3">
        <p><?= $system_info['address'] ?></p>
        <p class="mt-3"><strong>Phone:</strong> <span><?= $system_info['contact'] ?></span></p>
        <p><strong>Email:</strong> <span><?= $system_info['email'] ?></span></p>
      </div>
      <p>© <span>Copyright</span> <strong class="px-1 sitename"><?= $system_info['system_name'] ?></strong><span>. All Rights Reserved</span></p>
      <div class="credits">
        Designed by <a href="#"><?= $system_info['system_name'] ?></a>
      </div>
    </div>
  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- jQuery -->
  <script src="../assets/js/jquery/jquery.min.js"></script>

  <!-- Vendor JS Files -->
  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/vendor/php-email-form/validate.js"></script>
  <script src="../assets/vendor/aos/aos.js"></script>
  <script src="../assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="../assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="../assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Custom JS -->
  <script src="../assets/js/script.js"></script>

  <!-- Main JS File -->
  <script src="../assets/js/main.js"></script>

</body>

</html>


