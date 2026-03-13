<?php 
session_start();
error_reporting(0);
include 'include/config.php';
$uid = isset($_SESSION['uid']) ? $_SESSION['uid'] : null;

// Direct booking logic removed to allow for confirmation page in book-package.php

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
	<link rel="stylesheet" href="css/style.css?v=2.5"/>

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
						<h2>Pricing Plans</h2>
						<p>Experience unmatched quality with Kathmandu's most exclusive training tiers. Precision-engineered for your fitness journey.</p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Page top Section end -->

	<!-- Pricing Section -->
	<section class="pricing-section spad">
		<div class="container">
			<div class="row justify-content-center">
				<?php 
                        try {
						    $sql ="SELECT id, category_id, title_name, package_duration_months, price, upload_photo, description, create_date from tbladdpackage";
						    $query= $dbh -> prepare($sql);
						    $query-> execute();
						    $results = $query -> fetchAll(PDO::FETCH_OBJ);
						
						    $tier_classes = ['starter', 'elite', 'cardio', 'pro'];
						    $tier_idx = 0;
						
						    if($results && count($results) > 0)
						    {
						    foreach($results as $result)
						    {
							    $current_tier = $tier_classes[$tier_idx % 4];
							    $tier_idx++;
						?>
				<div class="col-lg-3 col-sm-6">
					<div class="pricing-item <?php echo $current_tier; ?>">
						<div class="pi-top">
							<h4><?php echo strtoupper($result->title_name);?></h4>
						</div>
						<div class="pi-price">
							<h3><span>Rs.</span><?php echo number_format($result->price, 0);?></h3>
							<p><?php echo $result->package_duration_months;?> <?php echo ($result->package_duration_months == 1) ? 'Month' : 'Months'; ?></p>
						</div>
						<div class="pi-content">
							<p><?php echo htmlentities($result->description);?></p>
						</div>
						<?php if(!isset($_SESSION['uid']) || empty($_SESSION['uid'])): ?>
						<a href="login.php" class="site-btn sb-gradient">Booking Now</a>
						<?php else :?>
						<a href="book-package.php?pid=<?php echo htmlentities($result->id);?>" class="site-btn sb-gradient">Booking Now</a>
							 <?php endif;?>
					</div>
				</div>
				<?php  } } else { ?>
                    <div class="col-12 text-center">
						<p style="color: #fff; font-size: 18px;">No pricing plans available at the moment.</p>
					</div>
                <?php }
                        } catch (Exception $e) {
                            echo "<div class='col-12 text-center'><p style='color:#fff'>Error loading packages. Please try again later.</p></div>";
                        }
                ?>
			</div>
		</div>
	</section>
	
	
	<!-- Experts Section (Coaches) -->
	<section class="experts-section spad" style="background: rgba(18, 18, 18, 0.4);">
		<div class="container">
			<div class="section-title text-center text-white mb-5">
				<h2>Meet Our Experts</h2>
				<p>Train with the best fitness professionals in Nepal. Our certified coaches are here to accelerate your journey.</p>
			</div>
			<div class="row justify-content-center">
				<?php 
					$sql ="SELECT id, name, specialization, mobile as phone, email from tbltrainer LIMIT 4";
					$query= $dbh -> prepare($sql);
					$query->execute();
					$results = $query -> fetchAll(PDO::FETCH_OBJ);
					if($query -> rowCount() > 0)
					{
						foreach($results as $result)
						{
							$nameParts = explode(' ', trim($result->name));
							$initials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
				?>
				<div class="col-lg-3 col-sm-6 mb-4">
					<div class="coach-card">
						<div class="coach-avatar">
							<span><?php echo $initials; ?></span>
						</div>
						<div class="coach-body">
							<h4 class="coach-name"><?php echo htmlentities($result->name); ?></h4>
							<span class="coach-badge"><?php echo htmlentities($result->specialization); ?></span>
							<div class="coach-contact">
								<p><i class="fa fa-phone"></i> <?php echo htmlentities($result->phone); ?></p>
								<p style="font-size: 12px; word-break: break-all;"><i class="fa fa-envelope"></i> <?php echo htmlentities($result->email); ?></p>
							</div>
						</div>
					</div>
				</div>
				<?php } } ?>
			</div>
			<div class="text-center mt-5">
				<a href="coaches.php" class="site-btn sb-gradient">View All Coaches</a>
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
