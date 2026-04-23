<?php
  include "connection.php";
  include "navbar.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>เพิ่มปริญญานิพนธ์</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style type="text/css">
        .srch
        {
            padding-left: 1000px;
        }

        body {
            background-color:rgba(74, 75, 74, 0.76);
            font-family: "Lato", sans-serif;
            transition: background-color .5s;
        }

        .sidenav {
            height: 100%;
            margin-top: 50px;
            width: 0;
            position: fixed;
            z-index: 1;
            top: 0;
            left: 0;
            background-color: #222;
            overflow-x: hidden;
            transition: 0.5s;
            padding-top: 60px;
        }

        .sidenav a {
            padding: 8px 8px 8px 32px;
            text-decoration: none;
            font-size: 25px;
            color: #818181;
            display: block;
            transition: 0.3s;
        }

        .sidenav a:hover {
            color: white;
        }

        .sidenav .closebtn {
            position: absolute;
            top: 0;
            right: 25px;
            font-size: 36px;
            margin-left: 50px;
        }

        #main {
            transition: margin-left .5s;
            padding: 16px;
        }

        @media screen and (max-height: 450px) {
            .sidenav {padding-top: 15px;}
            .sidenav a {font-size: 18px;}
        }
        .container{
            height: 600px;
            background-color: black;
            opacity: .8;
            color: white;
            padding: 20px;
        }
        .form-control{
            width: 300px;
            height: 40px;
        }
    </style>
</head>
<body>
    <div id="mySidenav" class="sidenav">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>

        <div style="color: white; margin-left: 60px; font-size: 20px;">
            <?php
            if(isset($_SESSION['login_user']))
            {
                echo "<img class='img-circle profile_img' height=120 width=120 src='images/".$_SESSION['pic']."'>";
                echo "</br></br>";
                echo "Welcome ".$_SESSION['login_user'];
            }
            ?>
        </div><br><br>

        <div class="h"><a href="add_thesis.php">เพิ่มปริญญานิพนธ์</a></div>
        <div class="h"><a href="request.php">คำขออนุมัติยืม</a></div>
        <div class="h"><a href="issue_info.php">ข้อมูลการยืม</a></div>
        <div class="h"><a href="expired.php">ปริญญานิพนธ์ที่เกินกำหนดคืน</a></div>
    </div>

    <div id="main">
        <span style="font-size:30px;cursor:pointer" onclick="openNav()">&#9776; open</span>

        <script>
            function openNav() {
                document.getElementById("mySidenav").style.width = "300px";
                document.getElementById("main").style.marginLeft = "300px";
                document.body.style.backgroundColor = "rgba(0,0,0,0.4)";
            }

            function closeNav() {
                document.getElementById("mySidenav").style.width = "0";
                document.getElementById("main").style.marginLeft= "0";
                document.body.style.backgroundColor = "white";
            }
        </script>
        <div class="container">
            <h1 style="text-align: center;">เพิ่มปริญญานิพนธ์</h1>
            <form class="col-lg-6 col-lg-offset-3" action="" method="post">
                <input type="text" name="thesis_id" class="form-control" placeholder="รหัสปริญญานิพนธ์" required=""><br>
                <input type="text" name="title_th" class="form-control" placeholder="ชื่อโปรเจ็ค (ไทย)" required=""><br>
                <input type="text" name="title_en" class="form-control" placeholder="ชื่อโปรเจ็ค (อังกฤษ)" required=""><br>
                <input type="number" name="academic_year" class="form-control" placeholder="ปีการศึกษา" required=""><br>
                <input type="text" name="authors" class="form-control" placeholder="รายชื่อนักศึกษาที่ทำโปรเจ็ค" required=""><br>
                <textarea name="abstract" class="form-control" placeholder="บทคัดย่อ" required="" style="height: 100px;"></textarea><br>
                <input type="text" name="keywords" class="form-control" placeholder="คำสำคัญ (คั่นด้วย comma)"><br>
                <select name="status" class="form-control">
                    <option value="available">ว่าง</option>
                    <option value="borrowed">ไม่ว่าง</option>
                </select><br>

                <button style="text-align: center;" class="btn btn-default" type="submit" name="submit">เพิ่ม</button>
            </form>
        </div>
        <?php
            if(isset($_POST['submit']))
            {
                if(isset($_SESSION['login_user'])) // Assume admin login for adding theses
                {
                    mysqli_query($db,"INSERT INTO theses VALUES ('$_POST[thesis_id]', '$_POST[title_th]', '$_POST[title_en]', '$_POST[academic_year]', '$_POST[authors]', '$_POST[abstract]', '$_POST[keywords]', '$_POST[status]') ;");
                    ?>
                        <script type="text/javascript">
                            alert("เพิ่มปริญญานิพนธ์เรียบร้อยแล้ว");
                        </script>
                    <?php
                }
                else
                {
                    ?>
                        <script type="text/javascript">
                            alert("คุณต้องเข้าสู่ระบบก่อน");
                        </script>
                    <?php
                }
            }
        ?>
    </div>
</body>
</html>