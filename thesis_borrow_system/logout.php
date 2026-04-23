<?php
session_start(); // ต้องเรียกใช้ session_start() ก่อนที่จะเข้าถึงหรือจัดการ session

// ล้างตัวแปรทั้งหมดใน session
$_SESSION = array();

// ทำลาย session
session_destroy();

// เปลี่ยนเส้นทางผู้ใช้ไปยังหน้าหลัก
header("Location: index.php");
exit(); // ต้องใส่ exit() หลัง header() เพื่อให้แน่ใจว่าโค้ดที่เหลือจะไม่ถูกประมวลผล
?>