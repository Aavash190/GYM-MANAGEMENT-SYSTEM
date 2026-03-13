<?php 
session_start();
error_reporting(0);
include 'include/config.php';
$uid=$_SESSION['uid'];
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
	<title>Gym Management System | Coaches</title>
	<meta charset="UTF-8">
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
	<link rel="stylesheet" href="css/style.css?v=2.5"/>

</head>
<body>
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
						<h2>Our Elite Coaches</h2>
						<p>Train with the best fitness professionals in Nepal.</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Experts Section (Coaches) -->
	<section class="experts-section spad" style="background: rgba(18, 18, 18, 0.4);">
		<div class="container">
			<div class="section-title text-center text-white mb-5">
				<h2>Meet Our Expert Coaches</h2>
				<p>Train with the best fitness professionals in Nepal. Our certified coaches are here to accelerate your journey.</p>
			</div>
			<div class="row justify-content-center">
				        <?php 
					$sql ="SELECT id, name, specialization, mobile as phone, email from tbltrainer";
					$query= $dbh -> prepare($sql);
					$query->execute();
					$results = $query -> fetchAll(PDO::FETCH_OBJ);
					if($query -> rowCount() > 0)
					{
					foreach($results as $result)
					{
					// Generate initials from name
					$nameParts = explode(' ', trim($result->name));
					$initials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
					?>
			<div class="col-lg-3 col-md-6 col-sm-6 mb-4">
				<div class="coach-card">
					<div class="coach-avatar">
						<span><?php echo $initials; ?></span>
					</div>
					<div class="coach-body">
						<h4 class="coach-name"><?php echo htmlentities($result->name); ?></h4>
						<span class="coach-badge"><?php echo htmlentities($result->specialization); ?></span>
						<div class="coach-contact">
							<p><i class="fa fa-phone"></i> <?php echo htmlentities($result->phone); ?></p>
							<p><i class="fa fa-envelope"></i> <?php echo htmlentities($result->email); ?></p>
						</div>
					</div>
				</div>
			</div>
			<?php  } } ?>
			</div>
		</div>
	</section>
	
	<!-- Footer Section -->
	<?php include 'include/footer.php'; ?>
	<!-- Footer Section end -->

	<div class="back-to-top" style="display: flex; align-items: center; justify-content: center; color: white; font-size: 20px;">↑</div>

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
