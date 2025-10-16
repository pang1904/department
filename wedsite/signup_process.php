<?php
// signup_process.php

// เรียกใช้ config.php เพื่อเชื่อมต่อฐานข้อมูลและเริ่ม session
// *** สำคัญ: ตรวจสอบ path ให้ถูกต้องตามโครงสร้างไฟล์ของคุณ (ในตัวอย่างนี้สมมติว่าอยู่ระดับเดียวกันกับ auth.php และ config.php) ***
require_once 'config.php';

// ตรวจสอบว่ามีการส่งข้อมูลฟอร์มมาหรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['signup_btn'])) {
    
    // ดึงและทำความสะอาดข้อมูลจากฟอร์ม
    // *** ชื่อตัวแปรควรตรงกับ name attribute ในฟอร์มลงทะเบียนของคุณ ***
    $username = trim($_POST['username']); 
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // กำหนดสถานะเริ่มต้น
    $role = 'user'; // <--- กำหนดสถานะเริ่มต้นเป็น 'user' สำหรับผู้ใช้ใหม่

    // 1. ตรวจสอบรหัสผ่านตรงกัน
    if ($password !== $confirm_password) {
        $_SESSION['error_message'] = "รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน";
        header("Location: SignUp.php"); // สมมติว่าหน้าลงทะเบียนคือ SignUp.php
        exit();
    }

    // 2. ตรวจสอบว่า Username หรือ Email ถูกใช้ไปแล้วหรือไม่
    $sql_check = "SELECT id FROM login WHERE username = :username OR email = :email";
    
    if ($stmt_check = $pdo->prepare($sql_check)) {
        $stmt_check->bindParam(':username', $param_username, PDO::PARAM_STR);
        $stmt_check->bindParam(':email', $param_email, PDO::PARAM_STR);
        $param_username = $username;
        $param_email = $email;
        
        if ($stmt_check->execute()) {
            if ($stmt_check->rowCount() > 0) {
                // พบผู้ใช้/อีเมลซ้ำ
                $_SESSION['error_message'] = "ชื่อผู้ใช้หรืออีเมลนี้ถูกใช้ไปแล้ว กรุณาใช้อย่างอื่น";
                unset($stmt_check);
                header("Location: SignUp.php");
                exit();
            }
        } else {
            // ข้อผิดพลาดในการ Query
            $_SESSION['error_message'] = "เกิดข้อผิดพลาดในการตรวจสอบข้อมูลผู้ใช้";
            unset($stmt_check);
            header("Location: SignUp.php");
            exit();
        }
        unset($stmt_check);
    }


    // 3. ถ้าทุกอย่างถูกต้อง บันทึกข้อมูลใหม่ พร้อมกับ Role
    // ต้องเพิ่ม 'role' เข้าไปในคำสั่ง SQL
    $sql_insert = "INSERT INTO login (username, email, password, role) VALUES (:username, :email, :password, :role)";
    
    if ($stmt_insert = $pdo->prepare($sql_insert)) {
        
        // เข้ารหัสรหัสผ่านก่อนบันทึก (สำคัญมาก)
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // ผูกค่าพารามิเตอร์
        $stmt_insert->bindParam(':username', $param_username, PDO::PARAM_STR);
        $stmt_insert->bindParam(':email', $param_email, PDO::PARAM_STR);
        $stmt_insert->bindParam(':password', $param_password, PDO::PARAM_STR);
        $stmt_insert->bindParam(':role', $param_role, PDO::PARAM_STR); // ผูกค่า role
        
        $param_username = $username;
        $param_email = $email;
        $param_password = $hashed_password;
        $param_role = $role; // ใช้ค่า 'user' ที่กำหนดไว้

        // ดำเนินการ Query
        if ($stmt_insert->execute()) {
            // บันทึกสำเร็จ
            $_SESSION['success_message'] = "ลงทะเบียนสำเร็จ! คุณสามารถเข้าสู่ระบบได้ทันที";
            header("Location: Login.php"); // <--- เปลี่ยนเส้นทางไปหน้า Login.php
            exit;
        } else {
            // ข้อผิดพลาดในการบันทึก
            $_SESSION['error_message'] = "เกิดข้อผิดพลาดในการบันทึกข้อมูลผู้ใช้";
        }
        
        // ปิด Statement
        unset($stmt_insert);
    }

    // ถ้าเกิดข้อผิดพลาด ให้กลับไปหน้า SignUp.php
    header("Location: SignUp.php");
    exit();
} else {
    // ถ้าไม่มีการส่งฟอร์มมา ให้เปลี่ยนเส้นทางไปหน้า SignUp
    header("Location: SignUp.php");
    exit();
}
?>