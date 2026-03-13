<?php 
session_start();
error_reporting(0);
include 'include/config.php';
$uid=$_SESSION['uid'];

if(isset($_POST['submit']))
{ 
$pid=$_POST['pid'];


$sql="INSERT INTO tblbooking (package_id,userid) Values(:pid,:uid)";

$query = $dbh -> prepare($sql);
$query->bindParam(':pid',$pid,PDO::PARAM_STR);
$query->bindParam(':uid',$uid,PDO::PARAM_STR);
$query -> execute();
echo "<script>alert('Package has been booked.');</script>";
echo "<script>window.location.href='booking-history.php'</script>";

}

?>
<!DOCTYPE html>
<html lang="zxx">
<head>
	<title>Gym Management System</title>
	<meta charset="UTF-8">
	<meta name="description" content="Gym Management System">
	<meta name="keywords" content="gym, fitness, management">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<!-- Stylesheets -->
	<link rel="stylesheet" href="css/bootstrap.min.css"/>
	<link rel="stylesheet" href="css/font-awesome.min.css"/>
	<link rel="stylesheet" href="css/owl.carousel.min.css"/>
	<link rel="stylesheet" href="css/nice-select.css"/>
	<link rel="stylesheet" href="css/magnific-popup.css"/>
	<link rel="stylesheet" href="css/slicknav.min.css"/>
	<link rel="stylesheet" href="css/animate.css"/>

	<!-- Main Stylesheets -->
	<link rel="stylesheet" href="css/style.css"/>

</head>
<body>
	<!-- Page Preloder -->
	

	<!-- Header Section -->
	<?php include 'include/header.php';?>
	<!-- Header Section end -->



	                                                                              
	<!-- Page top Section -->
	<section class="page-top-section">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 m-auto text-white">
					<div class="section-title">
						<h1 style="color: #FF8C42; font-family: 'Outfit', sans-serif; font-weight: 900; letter-spacing: 5px; margin-bottom: 20px;">ELITE GYM NEPAL</h1>
						<h2>About Us</h2>
						<p>Your journey to elite performance starts here. Founded in Kathmandu with a vision for excellence.</p>
					</div>
				</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Page top Section end -->

	<!-- About Section -->
	<section class="about-section spad">
		<div class="container">
			<div class="row">
				<div class="col-lg-6">
					<div class="about-img">
						<div style="height: 300px; background: linear-gradient(135deg, rgba(255,140,66,0.1), rgba(37,117,252,0.1)); border-radius: 20px; display: flex; align-items: center; justify-content: center;">
							<h2 style="opacity: 0.3;">ELITE GYM</h2>
						</div>
					</div>
				</div>
				<div class="col-lg-6">
					<div class="about-text glass-card">
						<h2>Our Story</h2>
						<p>We are dedicated to providing the best gym management experience. Our platform connects fitness enthusiasts with top-tier coaches and facilities, all within a sleek, modern, and dark premium interface designed for the ultimate user experience.</p>
						<p>Whether you're a beginner or a professional athlete, we have the tools and the community to help you reach your goals in the local context of Kathmandu and beyond.</p>
						<div class="mt-4">
							<a href="contact.php" class="site-btn sb-gradient">Get in Touch</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	

	<!-- Footer Section -->
	<?php include 'include/footer.php'; ?>
	<!-- Footer Section end -->

	<div class="back-to-top"><img src="img/icons/up-arrow.png" alt=""></div>

	<!-- Search model end -->

	<!--====== Javascripts & Jquery ======-->
	<script src="js/vendor/jquery-3.2.1.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/jquery.slicknav.min.js"></script>
	<script src="js/owl.carousel.min.js"></script>
	<script src="js/jquery.nice-select.min.js"></script>
	<script src="js/jquery-ui.min.js"></script>
	<script src="js/jquery.magnific-popup.min.js"></script>
	<script src="js/main.js"></script>

	</body>
</html>
