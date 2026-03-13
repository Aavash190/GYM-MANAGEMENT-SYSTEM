<?php
session_start();
error_reporting(0);
require_once('include/config.php');
if(strlen( $_SESSION["uid"])==0)
    {   
header('location:login.php');
}
else{
// Code for change password	
if(isset($_POST['submit']))
	{
$password=md5($_POST['password']);
$newpassword=md5($_POST['newpassword']);
$email=$_SESSION['email'];
$sql ="SELECT password FROM tbluser WHERE email=:email and password=:password";
$query= $dbh -> prepare($sql);
$query-> bindParam(':email', $email, PDO::PARAM_STR);
$query-> bindParam(':password', $password, PDO::PARAM_STR);
$query-> execute();
$results = $query -> fetchAll(PDO::FETCH_OBJ);
if($query -> rowCount() > 0)
{
$con="update tbluser set password=:newpassword where email=:email";
$chngpwd1 = $dbh->prepare($con);
$chngpwd1-> bindParam(':email', $email, PDO::PARAM_STR);
$chngpwd1-> bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
$chngpwd1->execute();
$msg="Your Password succesfully changed";
}
else {
$error="Your current password is not valid.";	
}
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
	<link rel="stylesheet" href="css/style.css?v=1.2"/>
<script type="text/javascript">
function valid()
{
if(document.chngpwd.newpassword.value!= document.chngpwd.confirmpassword.value)
{
alert("New Password and Confirm Password Field do not match  !!");
document.chngpwd.confirmpassword.focus();
return false;
}
return true;
}
</script>	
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
						<div style="font-size: 40px; color: #FF8C42; margin-bottom: 10px;">🔑</div>
						<h2>Security Settings</h2>
						<p>Ensure your account remains secure with a strong, premium-protected password.</p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Page top Section end -->

	<!-- Change Password Section -->
	<section class="pricing-section spad">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 mx-auto">
					<div class="glass-card">
						<div class="section-title text-center mb-4">
							<h2>Change Password</h2>
						</div>
						  <?php if($error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
				else if($msg){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
						
						<form class="singup-form contact-form" method="post" name="chngpwd" onSubmit="return valid();">
						<div class="row">
							<div class="col-md-12">
								<input type="password" name="password" id="password" placeholder="Old Password" autocomplete="off" required>
							</div>
							<div class="col-md-12">
								<input type="password" name="newpassword" id="newpassword" placeholder="New Password" autocomplete="off" required>
							</div>
							
							<div class="col-md-12">
								<input type="password" name="confirmpassword" id="confirmpassword" placeholder="Confirm Password" autocomplete="off" required>
							</div>
							
						</div>
					
					<div class="text-center">
						<input type="submit" id="submit" name="submit" value="Change Now" class="site-btn sb-gradient">
					</div>
</form>
					</div>
				</div>
			</div>
		</div>
	</section>
				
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
<?php } ?>