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
						<div style="font-size: 40px; color: #FF8C42; margin-bottom: 10px;">📄</div>
						<h2>Booking Details</h2>
						<p>Detailed view of your membership and payment history in our Kathmandu fitness network.</p>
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
							<h2>Booking Details</h2>
							<p>Detailed overview of your gym package and payment status.</p>
						</div>
						
						<div class="table-responsive mb-5">
							<table class="table table-bordered">
								<?php $bookingid=$_GET['bookingid'];
								$sql="SELECT t1.id as bookingid, t1.booking_date as bookingdate, t1.expiry_date, t1.paymentType as paymentType, t1.status, t3.fname as Name, t3.email as email, 
								t2.title_name as title, t2.package_duration_months as PackageDuration, t2.price as Price, t2.description as Description, t4.category_name as category_name, t2.title_name as PackageName FROM tblbooking as t1
								join tbladdpackage as t2 on t1.package_id = t2.id
								join tbluser as t3 on t1.user_id = t3.id
								join tblcategory as t4 on t2.category_id = t4.id
								where t1.id=:bookingid";
								$query= $dbh->prepare($sql);
								$query->bindParam(':bookingid',$bookingid, PDO::PARAM_STR);
								$query-> execute();
								$results = $query -> fetchAll(PDO::FETCH_OBJ);
								if($query -> rowCount() > 0) {
									foreach($results as $result) {
								?>
								<tr>
									<th width="25%">Booking Date</th>
									<td width="25%"><?php echo $result->bookingdate; ?></td>
									<th width="25%">Member Name</th>
									<td width="25%"><?php echo $result->Name; ?></td>
								</tr>
								<tr>
									<th>Email Address</th>
									<td><?php echo $result->email; ?></td>
									<th>Category</th>
									<td><?php echo $result->category_name; ?></td>
								</tr>
								<tr>
									<th>Package Name</th>
									<td><?php echo $result->PackageName; ?></td>
									<th>Package Title</th>
									<td><?php echo $result->title; ?></td>
								</tr>
								<tr>
									<th>Package Duration</th>
									<td><?php echo $result->PackageDuration; ?> Month</td>
									<th>Expiry Date</th>
									<td><span class="text-info"><?php echo $result->expiry_date; ?></span></td>
								</tr>
								<tr>
									<th>Total Price</th>
									<td>Rs. <?php echo $result->Price; ?></td>
									<th>Booking Status</th>
									<td>
										<?php if($result->status == 'Active' || $result->status == 'Approved'): ?>
											<span class='badge badge-success' style="padding: 5px 10px;"><?php echo $result->status; ?></span>
										<?php elseif($result->status == 'Pending'): ?>
											<span class='badge badge-warning' style="padding: 5px 10px; color: #000;">Pending</span>
										<?php else: ?>
											<span class='badge badge-danger' style="padding: 5px 10px;"><?php echo $result->status ? $result->status : 'Inactive'; ?></span>
										<?php endif; ?>
									</td>
								</tr>
								<tr>
									<th>Description</th>
									<td colspan="3"><?php echo $result->Description; ?></td>
								</tr>
								<tr>
									<th>Payment Status</th>
									<td colspan="3">
										<?php  $ptype=$result->paymentType; 
										if($ptype==''):
											echo "<span class='text-warning'>Payment not made yet</span>";
										else:
											echo "<span class='text-success'>$ptype</span>";
										endif;
										?>
									</td>
								</tr>
								<?php } } ?>
							</table>
						</div>

						<?php   
						$sql="SELECT t1.*, t2.payment_type_name as paymentType from tblpayment as t1
						join tblpayment_type as t2 on t1.payment_type_id = t2.id
						where t1.booking_id=:bookingid";
						$query= $dbh->prepare($sql);
						$query->bindParam(':bookingid',$bookingid, PDO::PARAM_STR);
						$query-> execute();
						$results = $query -> fetchAll(PDO::FETCH_OBJ);
						if($query -> rowCount() > 0) { 
						?>
						<div class="section-title text-center mb-4">
							<h3 style="color: #fff;">Payment History</h3>
						</div>
						<div class="table-responsive">
							<table class="table table-bordered">
								<thead>
									<tr>
										<th>Payment Type</th>
										<th>Amount Paid</th>
										<th>Payment Date</th>
									</tr>
								</thead>
								<tbody>
									<?php 
									$gpayment = 0;
									foreach($results as $result) { 
									?>
									<tr>
										<td><?php echo $result->paymentType; ?></td>
										<td>Rs. <?php echo $tpayment=$result->amount; ?></td>
										<td><?php echo $result->payment_date; ?></td>
									</tr>
									<?php $gpayment+=$tpayment; }  ?>
									<tr class="table-active">
										<th>Total Paid</th>
										<th colspan="2">Rs. <?php echo $gpayment;?></th>
									</tr>
								</tbody>
							</table>
						</div>
						<?php } ?>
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