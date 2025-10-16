<?php
// logout.php
// เริ่ม Session (จำเป็นต้องเริ่มก่อนใช้ฟังก์ชัน Session)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// ล้างตัวแปร Session ทั้งหมด
$_SESSION = array();
 
// ทำลาย Session
session_destroy();
 
// เปลี่ยนเส้นทางกลับไปหน้าล็อกอิน
header("Location: login.php");
exit;
?>