<?php
  include "connection.php";
  include "navbar.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>คำขอและข้อมูลการยืม</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style type="text/css">
        .srch
        {
            padding-left: 850px;
        }
        .form-control
        {
            width: 300px;
            height: 45px;
            background-color: black;
            color: white;
        }

        body {
            background-image: url("images/1111.jpg");
            background-repeat: no-repeat;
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
        <div class="h"><a href="borrow.php">คำขออนุมัติยืม / ข้อมูลการยืม</a></div>
        <div class="h"><a href="return.php">การคืนปริญญานิพนธ์ / ค่าปรับ</a></div>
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
        <br><br>

        <div class="container">
            <h3 style="text-align: center;">คำขอการยืมปริญญานิพนธ์ (สำหรับผู้ดูแลระบบ)</h3><br><br>
            <?php
            // Display pending borrow requests for admin
            if(isset($_SESSION['login_user']) && $_SESSION['user_type'] == 'admin') // Assuming 'admin' user type
            {
                $q=mysqli_query($db,"SELECT borrows.*, students.first_name, students.last_name, theses.title_th
                                    FROM `borrows`
                                    JOIN `students` ON borrows.student_id = students.student_id
                                    JOIN `theses` ON borrows.thesis_id = theses.thesis_id
                                    WHERE borrows.return_id IS NULL;"); // Show only active borrows, not returned

                if(mysqli_num_rows($q)==0)
                {
                    echo "<h2><b>ไม่มีคำขอการยืมที่รออนุมัติ</b></h2>";
                }
                else
                {
                    echo "<table class='table table-bordered' >";
                    echo "<tr style='background-color: #6db6b9e6;'>";
                    echo "<th>"; echo "รหัสการยืม";  echo "</th>";
                    echo "<th>"; echo "รหัสนักศึกษา";  echo "</th>";
                    echo "<th>"; echo "ชื่อนักศึกษา";  echo "</th>";
                    echo "<th>"; echo "รหัสปริญญานิพนธ์";  echo "</th>";
                    echo "<th>"; echo "ชื่อปริญญานิพนธ์";  echo "</th>";
                    echo "<th>"; echo "วันที่ยืม";  echo "</th>";
                    echo "<th>"; echo "กำหนดวันที่คืน";  echo "</th>";
                    echo "<th>"; echo "ดำเนินการ";  echo "</th>";
                    echo "</tr>";

                    while($row=mysqli_fetch_assoc($q))
                    {
                        echo "<tr>";
                        echo "<td>"; echo $row['borrow_id']; echo "</td>";
                        echo "<td>"; echo $row['student_id']; echo "</td>";
                        echo "<td>"; echo $row['first_name']." ".$row['last_name']; echo "</td>";
                        echo "<td>"; echo $row['thesis_id']; echo "</td>";
                        echo "<td>"; echo $row['title_th']; echo "</td>";
                        echo "<td>"; echo $row['borrow_date']; echo "</td>";
                        echo "<td>"; echo $row['due_date']; echo "</td>";
                        echo "<td>";
                        ?>
                        <form method="post" action="">
                            <input type="hidden" name="borrow_id" value="<?php echo $row['borrow_id']; ?>">
                            <input type="hidden" name="thesis_id" value="<?php echo $row['thesis_id']; ?>">
                            <button type="submit" name="approve_borrow" class="btn btn-success">อนุมัติ</button>
                        </form>
                        <?php
                        echo "</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                }
            } else if (isset($_SESSION['login_user'])) { // For students, show their borrow history
                $student_id = $_SESSION['student_id']; // Make sure student_id is set in session on login
                $q=mysqli_query($db,"SELECT borrows.*, theses.title_th
                                    FROM `borrows`
                                    JOIN `theses` ON borrows.thesis_id = theses.thesis_id
                                    WHERE borrows.student_id = '$student_id' ORDER BY borrow_date DESC;");

                echo "<h3 style=\"text-align: center;\">ข้อมูลการยืมปริญญานิพนธ์ของคุณ</h3><br><br>";

                if(mysqli_num_rows($q)==0)
                {
                    echo "<h2><b>คุณยังไม่มีรายการยืมปริญญานิพนธ์</b></h2>";
                }
                else
                {
                    echo "<table class='table table-bordered' >";
                    echo "<tr style='background-color: #6db6b9e6;'>";
                    echo "<th>"; echo "รหัสการยืม";  echo "</th>";
                    echo "<th>"; echo "รหัสปริญญานิพนธ์";  echo "</th>";
                    echo "<th>"; echo "ชื่อปริญญานิพนธ์";  echo "</th>";
                    echo "<th>"; echo "วันที่ยืม";  echo "</th>";
                    echo "<th>"; echo "กำหนดวันที่คืน";  echo "</th>";
                    echo "<th>"; echo "สถานะการคืน";  echo "</th>";
                    echo "</tr>";

                    while($row=mysqli_fetch_assoc($q))
                    {
                        echo "<tr>";
                        echo "<td>"; echo $row['borrow_id']; echo "</td>";
                        echo "<td>"; echo $row['thesis_id']; echo "</td>";
                        echo "<td>"; echo $row['title_th']; echo "</td>";
                        echo "<td>"; echo $row['borrow_date']; echo "</td>";
                        echo "<td>"; echo $row['due_date']; echo "</td>";
                        echo "<td>";
                        if ($row['return_id'] != NULL) {
                            echo "คืนแล้ว";
                        } else {
                            $today = date("Y-m-d");
                            if ($today > $row['due_date']) {
                                echo "<span style='color:red;'>เกินกำหนด</span>";
                            } else {
                                echo "ยังไม่คืน";
                            }
                        }
                        echo "</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                }
            }
            ?>
        </div>

        <?php
        if(isset($_POST['approve_borrow']))
        {
            $borrow_id = $_POST['borrow_id'];
            $thesis_id = $_POST['thesis_id'];


            ?>
            <script type="text/javascript">
                alert("การยืมถูกอนุมัติแล้ว!");
                window.location.href = "borrow.php"; // Refresh page
            </script>
            <?php
        }
        ?>
    </div>
</body>
</html>