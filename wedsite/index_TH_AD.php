<?php
// index_TH_AD.php
session_start();
require_once 'config.php'; // หรือตาม path ที่ถูกต้อง

// 1. ตรวจสอบว่าผู้ใช้ล็อกอินหรือไม่
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: Login.php");
    exit;
}

// *** ลบโค้ดตรวจสอบ Role ออกไป ***
/*
if ($_SESSION["role"] !== 'admin') {
    // ถ้าไม่ใช่ admin ให้ส่งกลับไปหน้าหลักของ user หรือหน้า login
    header("Location: index_TH.php");
    exit;
}
*/

// โค้ด HTML/PHP ส่วนที่เหลือของหน้าจะอยู่ถัดไป (เนื้อหาหน้า Admin)
// ...
?>