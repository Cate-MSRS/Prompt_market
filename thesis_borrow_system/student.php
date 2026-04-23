<?php
  include "connection.php";
  session_start(); // Start the session
?>

<!DOCTYPE html>
<html>
<head>
  <title>ระบบยืมคืนปริญญานิพนธ์ภาควิชา</title>
  <link rel="stylesheet" type="text/css" href="style.css">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

  <style type="text/css">
    section
    {
      margin-top: -20px;
    }
  </style>
</head>
<body>
<section>
  <div class="log_img">
   <br>
    <div class="box1">
        <h1 style="text-align: center; font-size: 35px;font-family: Lucida Console;">Thesis Borrowing System</h1>
        <h1 style="text-align: center; font-size: 25px;">Admin Login Form</h1><br>
      <form  name="login" action="" method="post">
        <div class="login">
          <input type="text" name="username" placeholder="Username" required="" class="form-control"><br>
          <input type="password" name="password" placeholder="Password" required="" class="form-control"><br>
          <input type="submit" name="submit" value="Login" class="btn btn-default">
        </div>
      </form>
    </div>
  </div>
</section>

<?php

    if(isset($_POST['submit']))
    {
      $count=0;
      // Assuming you have an 'admin' table for admin users, or distinguish by a field in 'students'
      // For simplicity, let's assume a hardcoded admin for now, or a dedicated 'admins' table
      // Example with a dedicated 'admins' table:
      $res=mysqli_query($db,"SELECT * FROM `admins` WHERE username='$_POST[username]' AND password='$_POST[password]';");
      $count=mysqli_num_rows($res);

      if($count==0)
      {
        ?>
          <div class="alert alert-danger" style="width: 600px; margin-left: 370px; background-color: #de1313; color: white">
            <strong>ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง</strong>
          </div>
        <?php
      }
      else
      {
        $_SESSION['login_user'] = $_POST['username'];
        $_SESSION['user_type'] = 'admin'; // Set user type to admin
        // Fetch admin pic if available from an admin table
        $row_admin = mysqli_fetch_assoc($res);
        $_SESSION['pic'] = isset($row_admin['pic']) ? $row_admin['pic'] : 'default_admin.jpg'; // Assuming an admin pic column

        ?>
          <script type="text/javascript">
            window.location="index.php"; // Redirect to index or admin dashboard
          </script>
        <?php
      }
    }

?>
</body>
</html>