<?php
  require_once '../includes/db_config.php';
  require_once '../includes/classes.php';
  $db = new db_class();
  if(!isset($_SESSION['user_ID'])) {
    header("Location: ../login-customer.php");
    exit();
  }

  if($_SESSION['user_type'] !== "Customer") {
      header("Location: ../login-customer.php");
      exit();
  }

  $id = $_SESSION['user_ID'];
  $login_time = $_SESSION['login_time'];
  $u_type = $_SESSION['user_type'];

  $user_result = $db->getCustomerRecords($id);
  // If no result, trigger an error and redirect
  if (!$user_result || $user_result->num_rows == 0) {
    header("Location: ../logout.php");
    exit();
  }
  $row = $user_result->fetch_assoc();

  require_once '../includes/header.php';
  
  $current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="col-md-3 left_col menu_fixed"> <!-- FOR FIXED SIDEBAR -->
  <div class="left_col scroll-view">
    <div class="navbar nav_title" style="border: 0;">
      <a href="dashboard.php" class="site_title"><img src="../uploads/logo/<?= $system_info['logo'] ?>" alt="..." class="img-circle" width="40"><?= $system_info['system_name'] ?></a>
    </div>

    <div class="clearfix"></div>

    <!-- menu profile quick info -->
    <!-- <div class="profile clearfix">
      <div class="profile_pic">
        <img src="../uploads/user-images/<?= $row['image'] ?>" alt="..." class="img-circle profile_img">
      </div>
      <div class="profile_info">
        <span>Welcome,</span>
        <h2><?= ucwords($row['firstname'].' '.$row['lastname']) ?></h2>
        <span class="d-none"><?= $userTypeName ?></span>
      </div>
    </div> -->
    <!-- /menu profile quick info -->

    <br />
  <!-- sidebar menu -->
  <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
      <div class="menu_section">
          <h3>General</h3>
          <ul class="nav side-menu">
            <li><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
            <li><a href="dashboard.php"><i class="fa fa-tachometer"></i> Dashboard </a></li>
            <li><a href="services.php"><i class="fa fa-cogs"></i> Services </a></li>
            <li><a href="booking.php"><i class="fa fa-calendar"></i> Bookings </a></li>
            <li><a href="login-history.php"><i class="fa fa-history"></i> Login history</a></li>
          </ul>
      </div>
  </div>

  <!-- /sidebar menu -->

    <!-- /menu footer buttons -->
    <!-- <div class="sidebar-footer hidden-small">
      <a data-toggle="tooltip" data-placement="top" title="Settings">
        <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
      </a>
      <a data-toggle="tooltip" data-placement="top" title="FullScreen">
        <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
      </a>
      <a data-toggle="tooltip" data-placement="top" title="Lock">
        <span class="glyphicon glyphicon-eye-close" aria-hidden="true"></span>
      </a>
      <a data-toggle="tooltip" data-placement="top" title="Logout" href="login.html">
        <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
      </a>
    </div> -->
    <!-- /menu footer buttons -->
  </div>
</div>

<!-- top navigation -->
<div class="top_nav">
  <div class="nav_menu">
      <div class="nav toggle">
        <a id="menu_toggle"><i class="fa fa-bars"></i></a>
      </div>
      <nav class="nav navbar-nav">

      <ul class=" navbar-right">
        <li class="nav-item dropdown open" style="padding-left: 15px;">
          <a href="javascript:;" class="user-profile dropdown-toggle" aria-haspopup="true" id="navbarDropdown" data-toggle="dropdown" aria-expanded="false">
            <img src="../uploads/customer-images/<?= $row['profile_img'] ?>" alt=""> Welcome, <?= ucwords($row['firstname']) ?>!
          </a>
          <div class="dropdown-menu dropdown-usermenu pull-right mt-4" aria-labelledby="navbarDropdown">
              <a class="dropdown-item" href="profile.php"> <i class="fa fa-user"></i> Profile</a>
              <a class="dropdown-item" href="#" id="signOutButton"><i class="fa fa-sign-out pull-right"></i> Log Out</a>
          </div>
        </li>
      </ul>
      
    </nav>
  </div>
</div>
<!-- /top navigation -->