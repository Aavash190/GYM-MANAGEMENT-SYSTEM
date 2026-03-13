<?php session_start();
error_reporting(0);
include 'include/config.php';
if (strlen($_SESSION['adminid']==0)) {
    header('location:logout.php');
} else {
    $id = intval($_GET['id']);
    if(isset($_POST['Submit'])){
        $category = $_POST['category'];
        $packageName = $_POST['packageName'];
        $sql="UPDATE tblpackage set cate_id=:category, PackageName=:packageName WHERE id=:id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':category',$category,PDO::PARAM_STR);
        $query->bindParam(':packageName',$packageName,PDO::PARAM_STR);
        $query->bindParam(':id',$id,PDO::PARAM_STR);
        $query->execute();

        echo "<script>alert('Package Type updated successfully.');</script>";
        echo "<script>window.location.href='add-package.php';</script>";
    }

    $sql = "SELECT * FROM tblpackage WHERE id=:id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':id',$id,PDO::PARAM_STR);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin | Edit Package Type</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="css/main.css">
    <link rel="stylesheet" type="text/css" href="css/premium.css">

    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body class="app sidebar-mini rtl">
    <?php include 'include/header.php'; ?>
    <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
    <?php include 'include/sidebar.php'; ?>
    <main class="app-content">
      <h3> Edit Package Type </h3>
      <hr/>
      <div class="row">
        <div class="col-md-6 m-auto">
          <div class="tile">
            <div class="tile-body">
              <form method="post">
                <div class="form-group col-md-12">
                  <label class="control-label">Category</label>
                  <select class="form-control" name="category" id="category">
                  <option value="NA">--select--</option>
                  <?php 
                  $stmt = $dbh->prepare("SELECT * FROM tblcategory ORDER BY category_name");
                  $stmt->execute();
                  $categoriesList = $stmt->fetchAll();
                  foreach($categoriesList as $cat){
                    $selected = ($cat['id'] == $result->cate_id) ? 'selected' : '';
                    echo "<option value='".$cat['id']."' $selected>".$cat['category_name']."</option>";
                  }
                  ?>
                  </select>
                </div>
                <div class="form-group col-md-12">
                  <label class="control-label">Package Name</label>
                  <input class="form-control" name="packageName" id="packageName" type="text" value="<?php echo htmlentities($result->PackageName);?>" required>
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
