<?php
session_start();

// ทำลาย session ทั้งหมด
session_unset();
session_destroy();

// ส่งกลับไปหน้า login
header('Location: login.php');
exit();
?>
