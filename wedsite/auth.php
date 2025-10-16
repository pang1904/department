<?php
// auth.php

// เรียกใช้ไฟล์ config.php เพื่อเชื่อมต่อฐานข้อมูลและเริ่ม session
require_once 'config.php';

// ตรวจสอบว่ามีการส่งข้อมูลฟอร์มมาหรือไม่ และมีการกดปุ่ม login_btn
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login_btn'])) {
    
    $username = trim($_POST['username']); 
    $password = $_POST['password'];

    // 1. ตรวจสอบข้อมูลว่างเปล่า
    if (empty($username) || empty($password)) {
        $_SESSION['error_message'] = "กรุณากรอกชื่อผู้ใช้/อีเมล และรหัสผ่าน";
        header("Location: Login.php");
        exit();
    }

    // 2. เตรียมคำสั่ง SQL: ยังคงเลือกคอลัมน์ role มา แต่จะไม่ใช้ในการตัดสินใจเปลี่ยนเส้นทาง
    $sql = "SELECT id, username, password, role FROM login WHERE username = :username OR email = :username";

    if ($stmt = $pdo->prepare($sql)) {
        // ผูกค่าพารามิเตอร์
        $stmt->bindParam(':username', $param_username, PDO::PARAM_STR);
        $param_username = $username;
        
        // 3. ดำเนินการ Query
        if ($stmt->execute()) {
            
            if ($stmt->rowCount() == 1) {
                if ($row = $stmt->fetch()) {
                    $hashed_password = $row['password'];
                    
                    // 4. ตรวจสอบรหัสผ่าน
                    if (password_verify($password, $hashed_password)) {
                        
                        // รหัสผ่านถูกต้อง -> สร้าง Session และเก็บข้อมูล
                        $_SESSION["loggedin"] = true;
                        $_SESSION["user_id"] = $row['id'];
                        $_SESSION["username"] = $row['username'];
                        // ไม่ต้องใช้ $_SESSION["role"] ในการตัดสินใจเปลี่ยนเส้นทางอีกต่อไป
                        
                        // 5. *** เปลี่ยนเส้นทางไปยังหน้า Admin เสมอเมื่อล็อกอินสำเร็จ ***
                        header("Location: index_TH_AD.php"); 
                        exit; // หยุดการทำงานของสคริปต์
                    } else {
                        // รหัสผ่านไม่ถูกต้อง
                        $_SESSION['error_message'] = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
                    }
                }
            } else {
                // ไม่พบผู้ใช้
                $_SESSION['error_message'] = "ไม่พบผู้ใช้! กรุณาสมัครสมาชิกก่อนเข้าสู่ระบบ";
            }
        } else {
            $_SESSION['error_message'] = "เกิดข้อผิดพลาดในการประมวลผลฐานข้อมูล";
        }

        // ปิด Statement
        unset($stmt);
    }
    
    // 6. ถ้ามีข้อผิดพลาด (การล็อกอินไม่สำเร็จ) ให้กลับไปหน้า Login.php
    header("Location: Login.php");
    exit();
} else {
    // ถ้าไม่มีการส่งฟอร์มมาตรงๆ ให้ Redirect ไปหน้า Login.php
    header("Location: Login.php");
    exit();
}
?>