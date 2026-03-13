<?php
error_reporting(0);
require_once('include/config.php');

if(isset($_POST['submit']))
{ 
$fname=$_POST['fname'];
$lname=$_POST['lname'];
$mobile=$_POST['mobile'];
$email=$_POST['email'];
$state=$_POST['state'];
$city=$_POST['city'];
$Password=$_POST['password'];
$pass=md5($Password);
$RepeatPassword = $_POST['RepeatPassword'];

// Email id Already Exit

$usermatch=$dbh->prepare("SELECT mobile,email FROM tbluser WHERE (email=:usreml || mobile=:mblenmbr)");
$usermatch->execute(array(':usreml'=>$email,':mblenmbr'=>$mobile)); 
while($row=$usermatch->fetch(PDO::FETCH_ASSOC))
{
$usrdbeml= $row['email'];
$usrdbmble=$row['mobile'];
}


if(empty($fname))
{
  $nameerror="Please Enter First Name";
}

 else if(empty($mobile))
 {
 $mobileerror="Please Enter Mobile No";
 }

 else if(empty($email))
 {
 $emailerror="Please Enter Email";
 }

else if($email==$usrdbeml || $mobile==$usrdbmble)
 {
  $error="Email Id or Mobile Number Already Exists!";
 }
  else if($Password=="" || $RepeatPassword=="")
 {
    
   $error="Password And Confirm Password Not Empty!";
 
 }
 else if($_POST['password'] != $_POST['RepeatPassword'])
 {
  
   $error="Password And Confirm Password Not Matched";
 }

 
else{
$sql="INSERT INTO tbluser (fname,lname,email,mobile,state,city,password) Values(:fname,:lname,:email,:mobile,:state,:city,:Password)";

$query = $dbh -> prepare($sql);
$query->bindParam(':fname',$fname,PDO::PARAM_STR);
$query->bindParam(':lname',$lname,PDO::PARAM_STR);
$query->bindParam(':email',$email,PDO::PARAM_STR);
$query->bindParam(':mobile',$mobile,PDO::PARAM_STR);
$query->bindParam(':state',$state,PDO::PARAM_STR);
$query->bindParam(':city',$city,PDO::PARAM_STR);
$query->bindParam(':Password',$pass,PDO::PARAM_STR);

$query -> execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId>0)
{
echo "<script>alert('Registration successfull. Please login');</script>";
echo "<script> window.location.href='login.php';</script>";
}
else 
{
$error ="Registration Not successfully";
 }
}
 }
 
 ?>
<!DOCTYPE html>
<html lang="zxx">
<head>
	<title>Gym Management System</title>
	<meta charset="UTF-8">
	<!-- Stylesheets -->
	<link rel="stylesheet" href="css/bootstrap.min.css"/>
	<link rel="stylesheet" href="css/font-awesome.min.css"/>
	<link rel="stylesheet" href="css/owl.carousel.min.css"/>
	<link rel="stylesheet" href="css/nice-select.css"/>
	<link rel="stylesheet" href="css/slicknav.min.css"/>
	
	<!-- Main Stylesheets -->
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
				<div class="col-lg-12 m-auto text-white">
					<div class="section-title">
						<h1 style="color: #FF8C42; font-family: 'Outfit', sans-serif; font-weight: 900; letter-spacing: 5px; margin-bottom: 20px;">ELITE GYM NEPAL</h1>
						<h2>Join Our Elite Gym</h2>
						<p>Begin your transformation with our premium membership plans. Precision-engineered for result.</p>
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
				<div class="col-lg-2">
				</div>
				<div class="col-lg-8 m-auto">
					<div class="glass-auth-portal">
						<div class="section-title text-center mb-5">
						<h2 style="color: #FF8C42; font-family: 'Outfit', sans-serif; font-weight: 900; margin-bottom: 20px;">ELITE GYM</h2>
							<h2>Create Account</h2>
							<p>Start your elite transformation today.</p>
						</div>
						<?php if($error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                else if($succmsg){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($succmsg); ?> </div><?php }?>
						
						<form class="auth-form" method="post">
							<div class="row">
								<div class="col-md-6">
									<input type="text" name="fname" id="fname" placeholder="First Name" autocomplete="off" value="<?php echo $fname;?>" required>
								</div>
								<div class="col-md-6">
									<input type="text" name="lname" id="lname" placeholder="Last Name" autocomplete="off" value="<?php echo $lname;?>" required>
								</div>
								<div class="col-md-6">
									<input type="text" name="email" id="email" placeholder="Email Address" autocomplete="off" value="<?php echo $email;?>" required>
								</div>
								<div class="col-md-6">
									<input type="text" name="mobile" id="mobile" maxlength="10" placeholder="Contact Number" autocomplete="off" value="<?php echo $mobile;?>" required>
								</div>
								<div class="col-md-6">
									<input type="text" name="state" id="state" placeholder="State/Region" autocomplete="off" value="<?php echo $state;?>" required>
								</div>
								<div class="col-md-6">
									<input type="text" name="city" id="city" placeholder="City" autocomplete="off" value="<?php echo $city;?>" required>
								</div>
								<div class="col-md-6">
									<input type="password" name="password" id="password" placeholder="Secure Password" autocomplete="off" required>
								</div>
								<div class="col-md-6">
									<input type="password" name="RepeatPassword" id="RepeatPassword" placeholder="Confirm Password" autocomplete="off" required>
								</div>
								<div class="col-md-12 text-center mt-4">
									<button type="submit" id="submit" name="submit" class="site-btn sb-gradient">Register Portfolio</button>
									<div class="mt-4">
										<p style="color: rgba(255,255,255,0.6)">Already a member? <a href="login.php" style="color: #ff8c42; font-weight: 600;">Login Here</a></p>
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
				<div class="col-lg-2">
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
 <style>
.errorWrap {
    padding: 10px;
    margin: 0 0 20px 0;
    background: #dd3d36;
    color:#fff;
    -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
    box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
}
.succWrap{
    padding: 10px;
    margin: 0 0 20px 0;
    background: #5cb85c;
    color:#fff;
    -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
    box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
}
        </style>	