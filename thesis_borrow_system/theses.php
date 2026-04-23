<?php
  include "connection.php";
  include "navbar.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Theses</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style type="text/css">
        .srch
        {
            padding-left: 1000px;
        }

        body {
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
        .img-circle
        {
            margin-left: 20px;
        }
        .h:hover
        {
            color:white;
            width: 300px;
            height: 50px;
            background-color: #00544c;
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
        <div class="srch">
            <form class="navbar-form" method="post" name="form1">
                <input class="form-control" type="text" name="search" placeholder="ค้นหาปริญญานิพนธ์" required="">
                <button style="background-color:rgba(194, 212, 212, 0.9); width: 50px; height: 20px; font-size: 16px;padding: 1; " type="submit" name="submit" class="btn btn-default">
                    <span class="glyphicon glyphicon-search"></span>
                </button>
            </form>
        </div>

        <h2>รายการปริญญานิพนธ์</h2>
        <?php

        if(isset($_POST['submit']))
        {
            $q=mysqli_query($db,"SELECT * FROM `theses` WHERE title_th LIKE '%$_POST[search]%' OR title_en LIKE '%$_POST[search]%' OR thesis_id LIKE '%$_POST[search]%';");

            if(mysqli_num_rows($q)==0)
            {
                echo "ไม่พบปริญญานิพนธ์ที่ค้นหา";
            }
            else
            {
                echo "<table class='table table-bordered table-hover' >";
                echo "<tr style='background-color: #6db6b9e6;'>";
                echo "<th>"; echo "รหัสปริญญานิพนธ์";    echo "</th>";
                echo "<th>"; echo "ชื่อโปรเจ็ค (ไทย)";  echo "</th>";
                echo "<th>"; echo "ชื่อโปรเจ็ค (อังกฤษ)";  echo "</th>";
                echo "<th>"; echo "ปีการศึกษา";  echo "</th>";
                echo "<th>"; echo "ผู้จัดทำ";  echo "</th>";
                echo "<th>"; echo "บทคัดย่อ";  echo "</th>";
                echo "<th>"; echo "คำสำคัญ";  echo "</th>";
                echo "<th>"; echo "สถานะ";  echo "</th>";
                echo "</tr>";

                while($row=mysqli_fetch_assoc($q))
                {
                    echo "<tr>";
                    echo "<td>"; echo $row['thesis_id']; echo "</td>";
                    echo "<td>"; echo $row['title_th']; echo "</td>";
                    echo "<td>"; echo $row['title_en']; echo "</td>";
                    echo "<td>"; echo $row['academic_year']; echo "</td>";
                    echo "<td>"; echo $row['authors']; echo "</td>";
                    echo "<td>"; echo $row['abstract']; echo "</td>";
                    echo "<td>"; echo $row['keywords']; echo "</td>";
                    echo "<td>"; echo $row['status']; echo "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            }
        }
        else
        {
            $res=mysqli_query($db,"SELECT * FROM `theses` ORDER BY `theses`.`title_th` ASC;");

            echo "<table class='table table-bordered table-hover' >";
            echo "<tr style='background-color: #6db6b9e6;'>";
            echo "<th>"; echo "รหัสปริญญานิพนธ์";    echo "</th>";
            echo "<th>"; echo "ชื่อโปรเจ็ค (ไทย)";  echo "</th>";
            echo "<th>"; echo "ชื่อโปรเจ็ค (อังกฤษ)";  echo "</th>";
            echo "<th>"; echo "ปีการศึกษา";  echo "</th>";
            echo "<th>"; echo "ผู้จัดทำ";  echo "</th>";
            echo "<th>"; echo "บทคัดย่อ";  echo "</th>";
            echo "<th>"; echo "คำสำคัญ";  echo "</th>";
            echo "<th>"; echo "สถานะ";  echo "</th>";
            echo "</tr>";

            while($row=mysqli_fetch_assoc($res))
            {
                echo "<tr>";
                echo "<td>"; echo $row['thesis_id']; echo "</td>";
                echo "<td>"; echo $row['title_th']; echo "</td>";
                echo "<td>"; echo $row['title_en']; echo "</td>";
                echo "<td>"; echo $row['academic_year']; echo "</td>";
                echo "<td>"; echo $row['authors']; echo "</td>";
                echo "<td>"; echo $row['abstract']; echo "</td>";
                echo "<td>"; echo $row['keywords']; echo "</td>";
                echo "<td>"; echo $row['status']; echo "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        if(isset($_SESSION['login_user']))
        {
            ?>
            <div class="srch">
                <form class="form-inline" action="" method="post">
                    <input type="text" name="thesis_id" class="form-control" placeholder="รหัสปริญญานิพนธ์ที่จะยืม" required="">
                    <button class="btn btn-default" type="submit" name="request">ยืม</button>
                </form>
            </div>
            <?php
        }
        ?>
    </div>
    <?php
    if(isset($_POST['request']))
    {
        if(isset($_SESSION['login_user']))
        {
            $thesis_id = $_POST['thesis_id'];
            $student_id = $_SESSION['student_id']; 

            $check_status_query = mysqli_query($db, "SELECT status FROM `theses` WHERE thesis_id = '$thesis_id'");
            $thesis_data = mysqli_fetch_assoc($check_status_query);

            if($thesis_data && $thesis_data['status'] == 'available') {
                $borrow_date = date("Y-m-d");
                $due_date = date("Y-m-d", strtotime($borrow_date . ' + 7 days'));

                mysqli_query($db, "INSERT INTO `borrows` VALUES('', '$student_id', '$thesis_id', '$borrow_date', '$due_date', NULL);");
                mysqli_query($db, "UPDATE `theses` SET status = 'borrowed' WHERE thesis_id = '$thesis_id';");

                ?>
                <script type="text/javascript">
                    alert("ยืมปริญญานิพนธ์เรียบร้อยแล้ว! กำหนดส่ง: <?php echo $due_date; ?>");
                            window.location.href = "borrow.php"; 
                </script>
                <?php
            } else {
                ?>
                <script type="text/javascript">
                    alert("ปริญญานิพนธ์นี้ไม่ว่างหรือไม่ถูกต้อง");
                </script>
                <?php
            }
        }
        else
        {
            ?>
            <script type="text/javascript">
                alert("คุณต้องเข้าสู่ระบบก่อนที่จะทำการยืมปริญญานิพนธ์");
            </script>
            <?php
        }
    }
    ?>
</body>
</html>