<?php session_start();
error_reporting(0);
require_once('include/config.php');
if(strlen( $_SESSION["uid"])==0)
    {   
header('location:login.php');
}
else{
$uid=$_SESSION['uid'];
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
	<title>User | Booking History</title>
	<meta charset="UTF-8">
	<meta name="description" content="Gym Management System">
	<meta name="keywords" content="gym, fitness, management">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<!-- Stylesheets -->
	<link rel="stylesheet" href="css/bootstrap.min.css"/>
	<link rel="stylesheet" href="css/font-awesome.min.css"/>
	<link rel="stylesheet" href="css/owl.carousel.min.css"/>
	<link rel="stylesheet" href="css/nice-select.css"/>
	<link rel="stylesheet" href="css/slicknav.min.css"/>

	<!-- Main Stylesheets -->
	<link rel="stylesheet" href="css/style.css?v=1.2"/>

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
				<div class="col-lg-7 m-auto text-white">
					<div class="section-title">
						<div style="font-size: 40px; color: #FF8C42; margin-bottom: 10px;">📋</div>
						<h2>Booking History</h2>
						<p>Track your fitness journey and upcoming sessions in Kathmandu's premier gym network.</p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Page top Section end -->

	<!-- Contact Section -->
	<section class="contact-page-section spad overflow-hidden">
		<div class="container">
			
			<div class="row">
				
				<div class="col-lg-12">
					<div class="glass-card">
						<div class="section-title text-center mb-4">
							<h2>My Booking History</h2>
							<p>View and manage all your gym package bookings.</p>
						</div>
						<div class="table-responsive">
							<table class="table table-bordered">
								<thead>
									<tr>
										<th>Sr.No</th>
										<th>Booking Date</th>
										<th>Package</th>
										<th>Duration</th>
										<th>Price</th>
										<th>Status/Category</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$uid=$_SESSION['uid'];
									$sql="SELECT t1.id as bookingid,t1.booking_date as bookingdate,t2.title_name as title,t2.package_duration_months as PackageDuration,
									t2.price as Price,t2.description as Description,t4.category_name as category_name,t2.title_name as PackageName FROM tblbooking as t1
									join tbladdpackage as t2 on t1.package_id =t2.id
									join tbluser as t3 on t1.user_id=t3.id
									join tblcategory as t4 on t2.category_id=t4.id
									where t1.user_id=:uid";
									$query= $dbh->prepare($sql);
									$query->bindParam(':uid',$uid, PDO::PARAM_STR);
									$query-> execute();
									$results = $query -> fetchAll(PDO::FETCH_OBJ);
									$cnt=1;
									if($query -> rowCount() > 0) {
										foreach($results as $result) {
									?>
									<tr>
										<td><?php echo($cnt);?></td>
										<td><?php echo htmlentities($result->bookingdate);?></td>
										<td>
											<strong><?php echo htmlentities($result->PackageName);?></strong><br>
											<small><?php echo htmlentities($result->title);?></small>
										</td>
										<td><?php echo htmlentities($result->PackageDuration);?></td>
										<td>Rs. <?php echo $result->Price;?></td>
										<td>
											<?php 
											$status = $result->status ? $result->status : 'Pending';
											if($status == 'Active' || $status == 'Approved') {
												echo '<span class="badge-active">'.htmlentities($status).'</span>';
											} else {
												echo '<span class="badge-pending">'.htmlentities($status).'</span>';
											}
											?>
											<br><small><?php echo htmlentities($result->category_name);?></small>
										</td>
										<td>
											<a href="booking-details.php?bookingid=<?php echo htmlentities($result->bookingid);?>" class="site-btn sb-gradient sb-sm" style="padding: 10px 20px; font-size: 12px;">View Details</a>
										</td>
									</tr>
									<?php  $cnt=$cnt+1; } } ?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			
			</div>
		</div>
	</section>
	<!-- Trainers Section end -->



	<!-- Footer Section -->
<?php include 'include/footer.php'; ?>
	<!-- Footer Section end -->
	
	<div class="back-to-top"><img src="img/icons/up-arrow.png" alt=""></div>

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
        <?php } ?>