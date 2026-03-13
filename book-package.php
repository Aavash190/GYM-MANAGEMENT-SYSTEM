<?php session_start();
error_reporting(0);
require_once('include/config.php');

if(strlen($_SESSION["uid"]) == 0) {   
    header('location:login.php');
    exit;
}

$uid = $_SESSION['uid'];
$pid = $_GET['pid'];

if(isset($_POST['confirm_booking'])) {
    $package_id = $_POST['pid'];
    $sql = "INSERT INTO tblbooking (package_id, user_id, status) VALUES (:pid, :uid, 'Pending')";
    $query = $dbh->prepare($sql);
    $query->bindParam(':pid', $package_id, PDO::PARAM_STR);
    $query->bindParam(':uid', $uid, PDO::PARAM_STR);
    $query->execute();
    
    echo "<script>alert('Package has been booked successfully!');</script>";
    echo "<script>window.location.href='Booking-History.php'</script>";
}

// Fetch package details
$sql = "SELECT id, title_name, package_duration_months, price, description FROM tbladdpackage WHERE id = :pid";
$query = $dbh->prepare($sql);
$query->bindParam(':pid', $pid, PDO::PARAM_STR);
$query->execute();
$package = $query->fetch(PDO::FETCH_OBJ);

if(!$package) {
    header('location:index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
	<title>Confirm Booking | Gym System</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="css/bootstrap.min.css"/>
	<link rel="stylesheet" href="css/font-awesome.min.css"/>
	<link rel="stylesheet" href="css/style.css?v=2.6"/>
    <style>
        .confirm-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px;
            margin-top: 50px;
            color: #fff;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
        }
        .package-info-box {
            background: rgba(255, 140, 66, 0.1);
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
            border-left: 5px solid #ff8c42;
        }
        .price-tag {
            font-size: 32px;
            font-weight: 800;
            color: #ff8c42;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <?php include 'include/header.php';?>
    
    <section class="page-top-section"></section>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="confirm-card text-center">
                    <img src="img/icons/logo-icon.png" alt="" style="width: 80px; margin-bottom: 20px;">
                    <h2 class="mb-3">Complete Your Booking</h2>
                    <p>You're about to join Kathmandu's premier fitness community.</p>
                    
                    <div class="package-info-box text-left">
                        <h4 style="color: #ff8c42;"><?php echo htmlentities($package->title_name); ?></h4>
                        <p class="mb-1"><strong>Duration:</strong> <?php echo $package->package_duration_months; ?> Month(s)</p>
                        <p class="mb-0"><strong>Details:</strong> <?php echo nl2br(htmlentities($package->description)); ?></p>
                    </div>
                    
                    <div class="price-tag">
                        Rs. <?php echo number_format($package->price, 0); ?>
                    </div>
                    
                    <form method="post">
                        <input type="hidden" name="pid" value="<?php echo $package->id; ?>">
                        <div class="mt-4">
                            <button name="confirm_booking" type="submit" class="site-btn sb-gradient mr-2">Confirm Booking</button>
                            <a href="index.php" class="site-btn sb-line-gradient">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include 'include/footer.php'; ?>
</body>
</html>
