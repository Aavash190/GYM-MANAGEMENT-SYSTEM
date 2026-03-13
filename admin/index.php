<?php  session_start();
error_reporting(0);
include  'include/config.php'; 
if (strlen($_SESSION['adminid']==0)) {
  header('location:logout.php');
  } else{
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    
    <title>Admin | Dashboard</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Main CSS-->
    <link rel="stylesheet" type="text/css" href="css/main.css">
    <link rel="stylesheet" type="text/css" href="css/premium.css">

    <!-- Font-icon css-->
    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  </head>
  <body class="app sidebar-mini rtl">
    <!-- Navbar-->
    <?php include 'include/header.php'; ?>
    <!-- Sidebar menu-->
    <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
    <?php include 'include/sidebar.php'; ?>
    <main class="app-content">
      <div class="app-title">
        <div>
          <h1><i class="fa fa-dashboard"></i> Dashboard</h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
          <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
          <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
        </ul>
      </div>


      <div class="row">
        <!-- Listed Packages -->
        <div class="col-md-6 col-lg-4">
          <?php
                  $sql="SELECT count(id) as totalpost FROM tbladdpackage;";
                  $query= $dbh->prepare($sql);
                  $query-> execute();
                  $results = $query -> fetchAll(PDO::FETCH_OBJ);
                  foreach($results as $result) { ?>
            <div class="widget-small primary coloured-icon">
              <i class="icon fa fa-briefcase fa-3x" style="background: linear-gradient(45deg, #FF8C42, #FFB347);"></i>
              <div class="info">
                <h4>Packages</h4>
                <p><b><a href="manage-post.php" style="color: inherit; text-decoration: none;"><?php echo $result->totalpost;?> Items</a></b></p>
              </div>
            </div>
          <?php } ?>
        </div>

        <!-- Total Bookings -->
        <div class="col-md-6 col-lg-4">
          <?php
                  $sql="SELECT count(id) as totalbookings FROM tblbooking;";
                  $query= $dbh->prepare($sql);
                  $query-> execute();
                  $results = $query -> fetchAll(PDO::FETCH_OBJ);
                  foreach($results as $result) { ?>
            <div class="widget-small info coloured-icon">
              <i class="icon fa fa-calendar-check-o fa-3x" style="background: linear-gradient(45deg, #17a2b8, #2575fc);"></i>
              <div class="info">
                <h4>Reservations</h4>
                <p><b><a href="booking-history.php" style="color: inherit; text-decoration: none;"><?php echo $result->totalbookings;?> Total</a></b></p>
              </div>
            </div>
          <?php } ?>
        </div>

        <!-- New Bookings -->
        <div class="col-md-6 col-lg-4">
          <?php
                  $sql="SELECT count(id) as totalbookings FROM tblbooking where paymentType='Pending'";
                  $query= $dbh->prepare($sql);
                  $query-> execute();
                  $results = $query -> fetchAll(PDO::FETCH_OBJ);
                  foreach($results as $result) { ?>
            <div class="widget-small danger coloured-icon">
              <i class="icon fa fa-clock-o fa-3x" style="background: linear-gradient(45deg, #dc3545, #f85032);"></i>
              <div class="info">
                <h4>Pending</h4>
                <p><b><a href="new-bookings.php" style="color: inherit; text-decoration: none;"><?php echo $result->totalbookings;?> New</a></b></p>
              </div>
            </div>
          <?php } ?>
        </div>
      </div>

      <div class="row mt-4">
        <!-- Partial Payment -->
        <div class="col-md-6 col-lg-4">
          <?php
                  $sql="SELECT count(id) as totalbookings FROM tblbooking where paymentType='Partial'";
                  $query= $dbh->prepare($sql);
                  $query-> execute();
                  $results = $query -> fetchAll(PDO::FETCH_OBJ);
                  foreach($results as $result) { ?>
            <div class="widget-small warning coloured-icon">
              <i class="icon fa fa-pie-chart fa-3x" style="background: linear-gradient(45deg, #ffc107, #ff9800);"></i>
              <div class="info">
                <h4>Partial</h4>
                <p><b><a href="partial-payment-bookings.php" style="color: inherit; text-decoration: none;"><?php echo $result->totalbookings;?> Orders</a></b></p>
              </div>
            </div>
          <?php } ?>
        </div>

        <!-- Full Payment -->
        <div class="col-md-6 col-lg-4">
          <?php
                  $sql="SELECT count(id) as totalbookings FROM tblbooking where paymentType='Full'";
                  $query= $dbh->prepare($sql);
                  $query-> execute();
                  $results = $query -> fetchAll(PDO::FETCH_OBJ);
                  foreach($results as $result) { ?>
            <div class="widget-small success coloured-icon">
              <i class="icon fa fa-check-circle fa-3x" style="background: linear-gradient(45deg, #28a745, #11998e);"></i>
              <div class="info">
                <h4>Completed</h4>
                <p><b><a href="full-payment-bookings.php" style="color: inherit; text-decoration: none;"><?php echo $result->totalbookings;?> Paid</a></b></p>
              </div>
            </div>
          <?php } ?>
        </div>
      </div>
     
    </main>

    <?php include_once 'include/footer.php' ?>
    <!-- Essential javascripts for application to work-->
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
    <!-- The javascript plugin to display page loading on top-->
    <script src="js/plugins/pace.min.js"></script>
    <!-- Page specific javascripts-->
      </body>
</html>
<?php } ?>