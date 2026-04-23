<?php
  include "connection.php";
  include "navbar.php";
?>

<!DOCTYPE html>
<html>
<head>

  <title>Student Login</title>
  <link rel="stylesheet" type="text/css" href="style.css">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">\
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
        <h1 style="text-align: center; font-size: 25px;">Student Login Form</h1><br>
      <form  name="login" action="" method="post">
        <div class="login">
          <input type="text" name="username" placeholder="Username" required="" class="form-control"><br>
          <input type="password" name="password" placeholder="Password" required="" class="form-control"><br>
          <input type="submit" name="submit" value="Login" class="btn btn-default">
        </div>

      <p style="color: white; padding-left: 15px;">
        <br><br>
        <a style="color:yellow; text-decoration: none;" href="update_password.php">ลืมรหัสผ่าน?</a> &nbsp &nbsp &nbsp &nbsp &nbsp
        ยังไม่เคยลงทะเบียน?<a style="color: yellow; text-decoration: none;" href="registration.php">&nbspลงทะเบียน</a>
      </p>
    </form>
    </div>
  </div>
</section>

  <?php

    if(isset($_POST['submit']))
    {
      $count=0;
      $res=mysqli_query($db,"SELECT * FROM `students` WHERE username='$_POST[username]' AND password='$_POST[password]';");

      $row= mysqli_fetch_assoc($res);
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
        $_SESSION['user_type'] = 'student'; // Set user type to student
        $_SESSION['student_id'] = $row['student_id']; // Store student_id in session
        $_SESSION['pic'] = isset($row['pic']) ? $row['pic'] : 'p.jpg'; // Assuming 'p.jpg' is default pic

        ?>
          <script type="text/javascript">
            window.location="index.php";
          </script>
        <?php
      }
    }

  ?>

</body>
</html>