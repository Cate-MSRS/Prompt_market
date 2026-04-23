<?php
    include "navbar.php";
    include "connection.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>
        ระบบยืมคืนปริญญานิพนธ์ภาควิชา
    </title>    
    <title>Edit Student Profile</title>
    <style type="text/css">
        .form-control
        {
            width:250px;
            height: 38px;
        }
        .form1
        {
            margin:0 540px;
        }
        label
        {
            color: white;
        }

    </style>
</head>
<body style="background-color:rgb(255, 255, 255);">

    <h2 style="text-align: center;color: #fff;">Edit Student Information</h2>
    <?php

        $sql = "SELECT * FROM students WHERE username='$_SESSION[login_user]'";
        $result = mysqli_query($db,$sql) or die (mysqli_error($db)); // Use mysqli_error($db) for error message

        while ($row = mysqli_fetch_assoc($result))
        {
            $student_id=$row['student_id'];
            $first_name=$row['first_name'];
            $last_name=$row['last_name'];
            $enrollment_year=$row['enrollment_year'];
            $graduation_year=$row['graduation_year'];
            $phone_number=$row['phone_number'];
            $username=$row['username'];
            $password=$row['password'];
            $email=$row['email'];
        }

    ?>

    <div class="profile_info" style="text-align: center;">
        <span style="color: white;">Welcome,</span>
        <h4 style="color: white;"><?php echo $_SESSION['login_user']; ?></h4>
    </div><br><br>

    <div class="form1">
        <form action="" method="post" enctype="multipart/form-data">
            <label><h4><b>รหัสนักศึกษา</b></h4></label>
            <input class="form-control" type="text" name="student_id" value="<?php echo $student_id; ?>" readonly><br>

            <label><h4><b>ชื่อ</b></h4></label>
            <input class="form-control" type="text" name="first_name" value="<?php echo $first_name; ?>"><br>

            <label><h4><b>นามสกุล</b></h4></label>
            <input class="form-control" type="text" name="last_name" value="<?php echo $last_name; ?>"><br>

            <label><h4><b>เข้าเรียนปีศึกษา</b></h4></label>
            <input class="form-control" type="number" name="enrollment_year" value="<?php echo $enrollment_year; ?>"><br>

            <label><h4><b>จบปีการศึกษา</b></h4></label>
            <input class="form-control" type="number" name="graduation_year" value="<?php echo $graduation_year; ?>"><br>

            <label><h4><b>เบอร์โทร</b></h4></label>
            <input class="form-control" type="text" name="phone_number" value="<?php echo $phone_number; ?>"><br>

            <label><h4><b>ชื่อผู้ใช้</b></h4></label>
            <input class="form-control" type="text" name="username" value="<?php echo $username; ?>"><br>

            <label><h4><b>รหัสผ่าน</b></h4></label>
            <input class="form-control" type="text" name="password" value="<?php echo $password; ?>"><br>

            <label><h4><b>อีเมล</b></h4></label>
            <input class="form-control" type="text" name="email" value="<?php echo $email; ?>"><br>

            <br>
            <div style="padding-left: 100px;">
                <button class="btn btn-default" type="submit" name="submit">บันทึก</button>
            </div>
        </form>
    </div>
    <?php

        if(isset($_POST['submit']))
        {
            // Update student information
            $student_id_post=$_POST['student_id'];
            $first_name_post=$_POST['first_name'];
            $last_name_post=$_POST['last_name'];
            $enrollment_year_post=$_POST['enrollment_year'];
            $graduation_year_post=$_POST['graduation_year'];
            $phone_number_post=$_POST['phone_number'];
            $username_post=$_POST['username'];
            $password_post=$_POST['password'];
            $email_post=$_POST['email'];

            $sql1= "UPDATE students SET
                    first_name='$first_name_post',
                    last_name='$last_name_post',
                    enrollment_year='$enrollment_year_post',
                    graduation_year='$graduation_year_post',
                    phone_number='$phone_number_post',
                    username='$username_post',
                    password='$password_post',
                    email='$email_post'
                    WHERE username='".$_SESSION['login_user']."'";

            if(mysqli_query($db,$sql1))
            {
                ?>
                    <script type="text/javascript">
                        alert("Saved Successfully.");
                        window.location="profile.php"; // Redirect to profile page after saving
                    </script>
                <?php
            } else {
                ?>
                    <script type="text/javascript">
                        alert("Error saving data: <?php echo mysqli_error($db); ?>");
                    </script>
                <?php
            }
        }
    ?>
</body>
</html>