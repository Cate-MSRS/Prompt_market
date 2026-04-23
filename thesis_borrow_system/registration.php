<?php
  include "connection.php";
  include "navbar.php";
?>

<!DOCTYPE html>
<html>
<head>

  <title>Student Registration</title>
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
  <div class="reg_img">

    <div class="box2">
        <h1 style="text-align: center; font-size: 35px;font-family: Lucida Console;">Thesis Borrowing System</h1>
        <h1 style="text-align: center; font-size: 25px;">Student Registration Form</h1>

      <form name="Registration" action="" method="post">
        <div class="login">
          <input class="form-control" type="text" name="student_id" placeholder="รหัสนักศึกษา" required=""><br>
          <input class="form-control" type="text" name="first_name" placeholder="ชื่อ" required=""><br>
          <input class="form-control" type="text" name="last_name" placeholder="นามสกุล" required=""><br>
          <input class="form-control" type="number" name="enrollment_year" placeholder="เข้าเรียนปีศึกษา" required=""><br>
          <input class="form-control" type="number" name="graduation_year" placeholder="จบปีการศึกษา (ถ้ามี)"><br>
          <input class="form-control" type="text" name="phone_number" placeholder="เบอร์โทร" required=""><br>
          <input class="form-control" type="text" name="username" placeholder="ชื่อผู้ใช้" required=""><br>
          <input class="form-control" type="password" name="password" placeholder="รหัสผ่าน" required=""><br>
          <input class="form-control" type="email" name="email" placeholder="อีเมล" required=""><br>

          <input class="btn btn-default" type="submit" name="submit" value="ลงทะเบียน" style="color: black; width: 100px; height: 35px"> </div>
      </form>

    </div>
  </div>
</section>

    <?php

      if(isset($_POST['submit']))
      {
        $count=0;

        $sql="SELECT username from `students`";
        $res=mysqli_query($db,$sql);

        while($row=mysqli_fetch_assoc($res))
        {
          if($row['username']==$_POST['username'])
          {
            $count=$count+1;
          }
        }
        if($count==0)
        {
          mysqli_query($db,"INSERT INTO `students` VALUES('$_POST[student_id]', '$_POST[first_name]', '$_POST[last_name]', '$_POST[enrollment_year]', '$_POST[graduation_year]', '$_POST[phone_number]', '$_POST[username]', '$_POST[password]', '$_POST[email]');");
        ?>
          <script type="text/javascript">
           alert("Registration successful");
          </script>
        <?php
        }
        else
        {

          ?>
            <script type="text/javascript">
              alert("The username already exist.");
            </script>
          <?php 

        }

      }

    ?>

</body>
</html>