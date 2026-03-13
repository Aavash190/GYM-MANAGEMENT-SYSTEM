<?php session_start();
error_reporting(0);
include  'include/config.php'; 
if (strlen($_SESSION['adminid']==0)) {
  header('location:logout.php');
  } else{
    if(isset($_REQUEST['del']))
    {
      $delid=intval($_GET['del']);
      $sql = "DELETE FROM tbltrainer WHERE id=:delid";
      $query = $dbh->prepare($sql);
      $query -> bindParam(':delid',$delid, PDO::PARAM_STR);
      $query -> execute();
      echo "<script>alert('Coach Record Deleted successfully');</script>";
      echo "<script>window.location.href='manage-coach.php'</script>";
    }
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="description" content="Vali is a responsive">
  
    <title>Admin | Manage Coaches </title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Main CSS-->
    <link rel="stylesheet" type="text/css" href="css/main.css">
    <link rel="stylesheet" type="text/css" href="css/premium.css">

    <!-- Font-icon css-->
    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  </head>
  <body class="app sidebar-mini rtl">
    <!-- Navbar-->
 <?php include 'include/header.php'; ?>
    <!-- Sidebar menu-->
    <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
     <?php include 'include/sidebar.php'; ?>
      
    <main class="app-content">
      	
      <div class="row">
        <div class="col-md-12">
          <div class="tile">
            <div class="tile-body">
               <h3>Manage Coaches</h3>
              <hr />
              <table class="table table-hover table-bordered" id="sampleTable">
                <thead>
                  <tr>
                    <th>Sr.No</th>
                    <th>Name</th>
                    <th>Specialization</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Action</th>
                  </tr>
                </thead>
              
                <tbody>
                   <?php
                   include  'include/config.php';
                  $sql="SELECT id, name, specialization, mobile as phone, email FROM tbltrainer";
                  $query= $dbh->prepare($sql);
  
                  $query-> execute();
                  $results = $query -> fetchAll(PDO::FETCH_OBJ);
                  $cnt=1;
                  if($query -> rowCount() > 0)
                  {
                  foreach($results as $result)
                  {
                  ?>
                  <tr>
                    <td><?php echo($cnt);?></td>
                    <td><?php echo htmlentities($result->name);?></td>
                  <td><?php echo htmlentities($result->specialization);?></td>
                  <td><?php echo htmlentities($result->phone);?></td>
                  <td><?php echo htmlentities($result->email);?></td>
                  <td>
                    <a href="edit-coach.php?id=<?php echo htmlentities($result->id);?>" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> Edit</a>
                    <a href="manage-coach.php?del=<?php echo htmlentities($result->id);?>" class="btn btn-link btn-sm text-danger" onclick="return confirm('Do you really want to delete?');"><i class="fa fa-trash"></i> Delete</a>
                  </td>
                  </tr>
                  <?php  $cnt=$cnt+1; } } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </main>
    <?php include_once 'include/footer.php' ?>
    <!-- Essential javascripts for application to work-->
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
    <!-- The javascript plugin to display page loading on top-->
    <script src="js/plugins/pace.min.js"></script>
    <!-- Page specific javascripts-->
    <!-- Data table plugin-->
    <script type="text/javascript" src="js/plugins/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="js/plugins/dataTables.bootstrap.min.js"></script>
    <script type="text/javascript">$('#sampleTable').DataTable();</script>
   	
  </body>
</html>
<?php } ?>
