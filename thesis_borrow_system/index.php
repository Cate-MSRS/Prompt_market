<?php
    session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>
        ระบบยืมคืนปริญญานิพนธ์ภาควิชา
    </title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

<style type="text/css">
    nav
    {
        float: right;
        word-spacing: 30px;
        padding: 20px;
    }
    nav li
    {
        display: inline-block;
        line-height: 80px;
    }
</style>
</head>


<body>
    <div class="wrapper">
        <header>
        <div class="logo">
            <img src="images/9.png">
            <h1 style="color: black;">ระบบยืมคืนปริญญานิพนธ์ภาควิชาวิทยาการคอมพิวเตอร์</h1>
        </div>

        <?php
        if(isset($_SESSION['login_user']))
        {
            ?>
                <nav>
                    <ul>
                        <li><a href="index.php">หน้าแรก</a></li>
                        <li><a href="theses.php">ปริญญานิพนธ์</a></li>
                        <li><a href="logout.php">ออกจากระบบ</a></li>
                    </ul>
                </nav>
            <?php
        }
        else
        {
            ?>
                        <nav>
                            <ul>
                                <li><a href="index.php">หน้าแรก</a></li>
                                <li><a href="theses.php">ปริญญานิพนธ์</a></li>
                                <li><a href="student_login.php">เข้าสู่ระบบ</a></li>
                                <li><a href="registration.php">ลงทะเบียน</a></li>
                            </ul>
                        </nav>
            <?php
        }

        ?>

        </header>
        <section>
            <div class="sec_img">
                <br><br><br>
                <div class="box">
                    <br><br><br><br>
                    <h1 style="text-align: center; font-size: 35px;">ยินดีต้อนรับ</h1><br><br>
                    <h1 style="text-align: center;font-size: 25px;">สู่ระบบยืมคืนปริญญานิพนธ์ภาควิชาวิทยาการคอมพิวเตอร์</h1><br>
                </div>
            </div>
        </section>
        <?php
        ?>
    </div>
</body>
</html>