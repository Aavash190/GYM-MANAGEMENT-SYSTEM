<?php session_start();
error_reporting(0);
include 'include/config.php';
if (strlen($_SESSION['adminid']==0)) {
    header('location:logout.php');
} else {
    $id = intval($_GET['id']);
    if(isset($_POST['Submit'])){
        $name = $_POST['name'];
        $specialization = $_POST['specialization'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];

        $sql="UPDATE tbltrainer set name=:name, specialization=:specialization, mobile=:phone, email=:email WHERE id=:id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':name',$name,PDO::PARAM_STR);
        $query->bindParam(':specialization',$specialization,PDO::PARAM_STR);
        $query->bindParam(':phone',$phone,PDO::PARAM_STR);
        $query->bindParam(':email',$email,PDO::PARAM_STR);
        $query->bindParam(':id',$id,PDO::PARAM_STR);
        $query->execute();

        echo "<script>alert('Coach details updated successfully.');</script>";
        echo "<script>window.location.href='manage-coach.php';</script>";
    }

    $sql = "SELECT * FROM tbltrainer WHERE id=:id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':id',$id,PDO::PARAM_STR);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin | Edit Coach</title>
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="css/main.css">
    <link rel="stylesheet" type="text/css" href="css/premium.css">

    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body class="app sidebar-mini rtl">
    <?php include 'include/header.php'; ?>
    <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
    <?php include 'include/sidebar.php'; ?>
    <main class="app-content">
      <h3> Edit Coach </h3>
      <hr/>
      <div class="row">
        <div class="col-md-12">
          <div class="tile">
            <div class="tile-body">
              <form class="row" method="post">
                <div class="form-group col-md-6">
                  <label class="control-label">Coach Name</label>
                  <input class="form-control" name="name" id="name" type="text" value="<?php echo htmlentities($result->name);?>" required>
                </div>
                 <div class="form-group col-md-6">
                  <label class="control-label">Specialization</label>
                  <input class="form-control" name="specialization" id="specialization" type="text" value="<?php echo htmlentities($result->specialization);?>" required>
                </div>
                <div class="form-group col-md-6">
                  <label class="control-label">Phone</label>
                  <input class="form-control" name="phone" id="phone" type="text" value="<?php echo htmlentities($result->mobile);?>">
                </div>
                 <div class="form-group col-md-6">
                  <label class="control-label">Email</label>
                  <input class="form-control" type="email" name="email" id="email" value="<?php echo htmlentities($result->email);?>">
                </div>
                <div class="form-group col-md-4 align-self-end">
                  <input type="Submit" name="Submit" id="Submit" class="btn btn-primary" value="Update">
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </main>
    <?php include_once 'include/footer.php' ?>
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
<?php } ?>
