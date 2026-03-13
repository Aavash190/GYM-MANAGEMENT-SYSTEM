
<?php
session_start();
error_reporting(0);
require_once('include/config.php');
$msg = ""; 
if(isset($_POST['submit'])) {
  $email = trim($_POST['email']);
  $password = md5(($_POST['password']));
  if($email != "" && $password != "") {
    try {
      $query = "select id, name, email, mobile, password, create_date from tbladmin where email=:email and password=:password";
      $stmt = $dbh->prepare($query);
      $stmt->bindParam('email', $email, PDO::PARAM_STR);
      $stmt->bindValue('password', $password, PDO::PARAM_STR);
      $stmt->execute();
      $count = $stmt->rowCount();
      $row   = $stmt->fetch(PDO::FETCH_ASSOC);
      if($count == 1 && !empty($row)) {
        /******************** Your code ***********************/
        $_SESSION['adminid']   = $row['id'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['name'] = $row['name'];
       header("location: index.php");
      } else {
        $msg = "Invalid username and password!";
      }
    } catch (PDOException $e) {
      echo "Error : ".$e->getMessage();
    }
  } else {
    $msg = "Both fields are required!";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Stylesheets -->
    <link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="../css/style.css?v=1.3">
    <title>ADMIN | Login</title>
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #0f0c29, #1a1a2e, #16213e) fixed;
        }
        .login-content {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }
        .login-box {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }
        .login-box::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(246, 93, 93, 0.05) 0%, transparent 70%);
            z-index: -1;
        }
        .logo-title {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo-title h2 {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #fff;
            text-transform: uppercase;
        }
        .logo-title span {
            color: #f65d5d;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            border-radius: 10px;
            height: 50px;
            padding: 0 20px;
            transition: all 0.3s;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: #f65d5d;
            box-shadow: none;
            color: #fff;
        }
        .control-label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            margin-bottom: 8px;
            display: block;
            font-weight: 500;
        }
        .btn-primary {
            background: linear-gradient(135deg, #f65d5d, #ff8c42);
            border: none;
            border-radius: 50px;
            height: 50px;
            font-weight: 600;
            letter-spacing: 1px;
            transition: all 0.3s;
            margin-top: 10px;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(246, 93, 93, 0.3);
            background: linear-gradient(135deg, #ff8c42, #f65d5d);
        }
        .back-link {
            text-align: center;
            margin-top: 25px;
        }
        .back-link a {
            color: rgba(255, 255, 255, 0.5);
            font-size: 14px;
            transition: color 0.3s;
        }
        .back-link a:hover {
            color: #f65d5d;
        }
        .alert-error {
            background: rgba(246, 93, 93, 0.1);
            border: 1px solid rgba(246, 93, 93, 0.2);
            color: #f65d5d;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
        }
    </style>
  </head>
  <body>

    <section class="login-content">
      <div class="logo-title">
        <h2>Admin <span>Panel</span></h2>
      </div>
      
      <div class="login-box">
        <form class="login-form" method="post">
          <h3 class="login-head text-center mb-4" style="font-family: 'Poppins', sans-serif; font-weight: 600;">Sign In</h3>
          
          <?php if($msg): ?>
            <div class="alert-error">
                <i class="fa fa-exclamation-circle mr-2"></i> <?php echo htmlentities($msg); ?>
            </div>
          <?php endif; ?>

          <div class="form-group mb-4">
            <label class="control-label">EMAIL ADDRESS</label>
            <input class="form-control" name="email" id="email" type="email" placeholder="Enter your email" required autofocus>
          </div>
          
          <div class="form-group mb-4">
            <label class="control-label">PASSWORD</label>
            <input class="form-control" name="password" id="password" type="password" placeholder="Enter password" required>
          </div>

          <div class="form-group btn-container mb-0">
            <input type="submit" name="submit" id="submit" value="LOGIN TO DASHBOARD" class="btn btn-primary btn-block">
          </div>
        </form>
      </div>
      
      <div class="back-link">
          <a href="../index.php"><i class="fa fa-long-arrow-left mr-2"></i> Back to Home Page</a>
      </div>
    </section>

    <!-- Essential javascripts for application to work-->
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>