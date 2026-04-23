<?php
  session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>
    </title>

      <link rel="stylesheet" type="text/css" href="style.css">
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">

</head>
<body>

        <nav class="navbar navbar-inverse">
      <div class="container-fluid">
          <div class="navbar-header">
            <a class="navbar-brand active">ระบบยืมคืนปริญญานิพนธ์</a>
          </div>
          <ul class="nav navbar-nav">
            <li><a href="index.php">หน้าแรก</a></li>
            <li><a href="theses.php">ปริญญานิพนธ์</a></li>
          </ul>
          <?php
            if(isset($_SESSION['login_user']))
            {?>
                <ul class="nav navbar-nav">

                  <li><a href="edit.php">โปรไฟล์</a></li>

                  <?php
                  if($_SESSION['user_type'] == 'admin') // Check if logged in user is admin
                  {
                    ?>
                    <li><a href="student.php">ข้อมูลนักศึกษา</a></li>
                    <li><a href="borrow.php">จัดการการยืม</a></li>
                    <li><a href="return.php">จัดการการคืนและค่าปรับ</a></li>
                    <li><a href="add_thesis.php">เพิ่มปริญญานิพนธ์</a></li>
                    <?php
                  } else { // Student
                    ?>
                    <li><a href="borrow.php">ประวัติการยืม</a></li>
                    <?php
                  }
                  ?>
                </ul>

                <ul class="nav navbar-nav navbar-right">
                  <li><a href="edit.php">
                    <div style="color: white">

                      <?php
                        echo "<img class='img-circle profile_img' height=30 width=30 src='images/".$_SESSION['pic']."'>";

                        echo " ".$_SESSION['login_user'];
                      ?>
                    </div>
                  </a></li>
                  <li><a href="logout.php"><span class="glyphicon glyphicon-log-out"> ออกจากระบบ</span></a></li>

                </ul>
              <?php
            }
            else
            {   ?>
              <ul class="nav navbar-nav navbar-right">

                <li><a href="student_login.php"><span class="glyphicon glyphicon-log-in"> เข้าสู่ระบบ</span></a></li>

                <li><a href="registration.php"><span class="glyphicon glyphicon-user"> ลงทะเบียน</span></a></li>
              </ul>
                <?php
            }

          ?>

      </div>
    </nav>



</body>
</html>