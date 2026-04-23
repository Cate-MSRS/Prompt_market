<?php
  include "connection.php";
  include "navbar.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>การคืนปริญญานิพนธ์ / ค่าปรับ</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style type="text/css">
        .srch
        {
            padding-left: 850px;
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
            color: #f1f1f1;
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
        <div class="container">
            <h2 style="text-align: center;">จัดการการคืนปริญญานิพนธ์และค่าปรับ</h2>
            <br>
            <div class="srch">
                <form class="navbar-form" method="post" name="form1">
                    <input class="form-control" type="text" name="search_borrow_id" placeholder="ค้นหาด้วยรหัสการยืม" required="">
                    <button style="background-color: #6db6b9e6;" type="submit" name="search_return" class="btn btn-default">
                        <span class="glyphicon glyphicon-search"></span>
                    </button>
                </form>
            </div>
            <?php
            if (isset($_POST['search_return'])) {
                $borrow_id_search = mysqli_real_escape_string($db, $_POST['search_borrow_id']);
                $q = mysqli_query($db, "SELECT b.borrow_id, b.student_id, s.first_name, s.last_name, t.thesis_id, t.title_th, b.borrow_date, b.due_date
                                        FROM borrows b
                                        JOIN students s ON b.student_id = s.student_id
                                        JOIN theses t ON b.thesis_id = t.thesis_id
                                        WHERE b.borrow_id = '$borrow_id_search' AND b.return_id IS NULL;"); // Only show active borrows

                if (mysqli_num_rows($q) == 0) {
                    echo "<h3>ไม่พบรายการยืมที่ยังไม่คืนด้วยรหัสการยืมนี้</h3>";
                } else {
                    echo "<table class='table table-bordered table-hover'>";
                    echo "<tr style='background-color: #6db6b9e6;'>";
                    echo "<th>รหัสการยืม</th>";
                    echo "<th>รหัสนักศึกษา</th>";
                    echo "<th>ชื่อนักศึกษา</th>";
                    echo "<th>รหัสปริญญานิพนธ์</th>";
                    echo "<th>ชื่อปริญญานิพนธ์</th>";
                    echo "<th>วันที่ยืม</th>";
                    echo "<th>กำหนดวันที่คืน</th>";
                    echo "<th>ดำเนินการคืน</th>";
                    echo "</tr>";
                    while ($row = mysqli_fetch_assoc($q)) {
                        echo "<tr>";
                        echo "<td>" . $row['borrow_id'] . "</td>";
                        echo "<td>" . $row['student_id'] . "</td>";
                        echo "<td>" . $row['first_name'] . " " . $row['last_name'] . "</td>";
                        echo "<td>" . $row['thesis_id'] . "</td>";
                        echo "<td>" . $row['title_th'] . "</td>";
                        echo "<td>" . $row['borrow_date'] . "</td>";
                        echo "<td>" . $row['due_date'] . "</td>";
                        echo "<td>";
                        ?>
                        <form method="post" action="">
                            <input type="hidden" name="borrow_id_to_return" value="<?php echo $row['borrow_id']; ?>">
                            <input type="hidden" name="thesis_id_to_return" value="<?php echo $row['thesis_id']; ?>">
                            <input type="hidden" name="due_date_to_return" value="<?php echo $row['due_date']; ?>">
                            <button type="submit" name="process_return" class="btn btn-primary">คืนปริญญานิพนธ์</button>
                        </form>
                        <?php
                        echo "</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                }
            } else {
                // Display all actively borrowed theses
                $res = mysqli_query($db, "SELECT b.borrow_id, b.student_id, s.first_name, s.last_name, t.thesis_id, t.title_th, b.borrow_date, b.due_date
                FROM borrows b
                JOIN students s ON b.student_id = s.student_id
                JOIN theses t ON b.thesis_id = t.thesis_id
                WHERE b.return_id IS NULL ORDER BY b.borrow_date DESC;");

                echo "<table class='table table-bordered table-hover'>";
                echo "<tr style='background-color: #6db6b9e6;'>";
                echo "<th>รหัสการยืม</th>";
                echo "<th>รหัสนักศึกษา</th>";
                echo "<th>ชื่อนักศึกษา</th>";
                echo "<th>รหัสปริญญานิพนธ์</th>";
                echo "<th>ชื่อปริญญานิพนธ์</th>";
                echo "<th>วันที่ยืม</th>";
                echo "<th>กำหนดวันที่คืน</th>";
                echo "<th>สถานะ</th>";
                echo "<th>ดำเนินการคืน</th>";
                echo "</tr>";

                while ($row = mysqli_fetch_assoc($res)) {
                    $current_date = new DateTime();
                    $due_date_obj = new DateTime($row['due_date']);
                    $interval = $current_date->diff($due_date_obj);
                    $days_overdue = 0;
                    $fine = 0;
                    $status_text = "";

                    if ($current_date > $due_date_obj) {
                        $days_overdue = $interval->days;
                        $fine = $days_overdue * 5; // 5 บาทต่อวัน
                        $status_text = "<span style='color:red;'>เกินกำหนด $days_overdue วัน (ค่าปรับ: $fine บาท)</span>";
                    } else {
                        $status_text = "ยังไม่คืน";
                    }

                    echo "<tr>";
                    echo "<td>" . $row['borrow_id'] . "</td>";
                    echo "<td>" . $row['student_id'] . "</td>";
                    echo "<td>" . $row['first_name'] . " " . $row['last_name'] . "</td>";
                    echo "<td>" . $row['thesis_id'] . "</td>";
                    echo "<td>" . $row['title_th'] . "</td>";
                    echo "<td>" . $row['borrow_date'] . "</td>";
                    echo "<td>" . $row['due_date'] . "</td>";
                    echo "<td>" . $status_text . "</td>";
                    echo "<td>";
                    ?>
                    <form method="post" action="">
                        <input type="hidden" name="borrow_id_to_return" value="<?php echo $row['borrow_id']; ?>">
                        <input type="hidden" name="thesis_id_to_return" value="<?php echo $row['thesis_id']; ?>">
                        <input type="hidden" name="due_date_to_return" value="<?php echo $row['due_date']; ?>">
                        <button type="submit" name="process_return" class="btn btn-primary">คืนปริญญานิพนธ์</button>
                    </form>
                    <?php
                    echo "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            }
            ?>
        </div>

        <?php
        if (isset($_POST['process_return'])) {
            $borrow_id = mysqli_real_escape_string($db, $_POST['borrow_id_to_return']);
            $thesis_id = mysqli_real_escape_string($db, $_POST['thesis_id_to_return']);
            $due_date_str = mysqli_real_escape_string($db, $_POST['due_date_to_return']);
            $return_date = date("Y-m-d");

            $current_date = new DateTime($return_date);
            $due_date_obj = new DateTime($due_date_str);
            $fine_amount = 0;

            if ($current_date > $due_date_obj) {
                $interval = $current_date->diff($due_date_obj);
                $days_overdue = $interval->days;
                $fine_amount = $days_overdue * 5; // 5 บาทต่อเล่มต่อวัน
            }

            // Insert into returns table
            $insert_return_query = "INSERT INTO `returns` (`borrow_id`, `return_date`, `fine_amount`) VALUES ('$borrow_id', '$return_date', '$fine_amount');";
            if (mysqli_query($db, $insert_return_query)) {
                $return_id = mysqli_insert_id($db);

                // Update borrows table with return_id
                mysqli_query($db, "UPDATE `borrows` SET `return_id` = '$return_id' WHERE `borrow_id` = '$borrow_id';");

                // Update thesis status to 'available'
                mysqli_query($db, "UPDATE `theses` SET `status` = 'available' WHERE `thesis_id` = '$thesis_id';");

                ?>
                <script type="text/javascript">
                    alert("บันทึกการคืนเรียบร้อยแล้ว ค่าปรับ: <?php echo $fine_amount; ?> บาท");
                    window.location.href = "return.php"; // Refresh page
                </script>
                <?php
            } else {
                ?>
                <script type="text/javascript">
                    alert("เกิดข้อผิดพลาดในการบันทึกการคืน: <?php echo mysqli_error($db); ?>");
                </script>
                <?php
            }
        }
        ?>
    </div>
</body>
</html>