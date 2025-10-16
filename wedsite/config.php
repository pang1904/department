<?php
// config.php

// ----------------------------------------------------
// 1. เริ่มต้น Session สำหรับเก็บสถานะการล็อกอินและการแจ้งเตือน
// ----------------------------------------------------
// ตรวจสอบว่า Session ยังไม่ได้เริ่มหรือไม่ ก่อนเรียก session_start()
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// ----------------------------------------------------
// 2. ตั้งค่าการเชื่อมต่อฐานข้อมูล (กรุณาแก้ไขให้ตรงกับฐานข้อมูลของคุณ)
// ----------------------------------------------------
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');   // ชื่อผู้ใช้เริ่มต้นของ XAMPP/WAMP
define('DB_PASSWORD', '');       // รหัสผ่านเริ่มต้นมักเป็นค่าว่าง
define('DB_NAME', 'programmer_db'); // *** ชื่อฐานข้อมูลของคุณ ***

/* สร้างการเชื่อมต่อ PDO */
try {
    $pdo = new PDO("mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME . ";charset=utf8", DB_USERNAME, DB_PASSWORD);
    // ตั้งค่าโหมดการแสดงข้อผิดพลาด PDO เป็น Exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // ตั้งค่าให้ดึงผลลัพธ์เป็น Associative Array โดยดีฟอลต์
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // ถ้าเชื่อมต่อผิดพลาด ให้หยุดทำงานและแสดงข้อความ
    die("ERROR: Could not connect to the database. " . $e->getMessage());
}
?>