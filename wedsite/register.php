<?php
// register.php
// ต้องมีไฟล์ config.php เพื่อเริ่มต้น Session และเชื่อมต่อฐานข้อมูล
// *** สำคัญ: ต้องใช้เส้นทางที่ถูกต้องตามโครงสร้างไฟล์ของคุณ ***
require_once '../wedsite/config.php';

$success_message = '';
$error_message = '';

// ดึงข้อความแจ้งเตือนจาก Session (ถ้ามี)
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']); 
}
if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']); 
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Programmer Sign Up</title>
<link rel="icon" type="image/png" href="../Photoindex/department.png">
<script src="https://cdn.tailwindcss.com?plugins=forms"></script>
<script>
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "primary": "#1173d4",
            "background-light": "#f6f7f8",
            "background-dark": "#101922",
            "foreground-light": "#111418", 
            "foreground-dark": "#f6f7f8",
            "subtle-light": "#617589",
            "subtle-dark": "#a0b3c4",
            "border-light": "#dbe0e6",
            "border-dark": "#303e4c",
          },
          fontFamily: {
            "display": ["Inter", "sans-serif"]
          },
          borderRadius: {"DEFAULT": "0.5rem", "lg": "0.75rem", "xl": "1rem", "full": "9999px"},
        },
      },
    }
</script>
<style>
    /* Custom style for form inputs to ensure consistency */
    .form-input {
        background-color: transparent;
        border: 1px solid;
        transition: all 0.2s ease-in-out;
    }
    .form-input:focus {
        outline: 2px solid transparent;
        outline-offset: 2px;
        --tw-ring-offset-shadow: var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);
        --tw-ring-shadow: var(--tw-ring-inset) 0 0 0 calc(2px + var(--tw-ring-offset-width)) var(--tw-ring-color);
        box-shadow: var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000);
        border-color: var(--tw-ring-color);
    }
    /* พื้นหลังจะถูกกำหนดโดย JavaScript */
    .bg-image-full {
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }
    /* เพิ่ม style เพื่อรองรับ Noto Sans/Sarabun */
    body {
        font-family: 'Sarabun', 'Noto Sans', 'Inter', sans-serif;
    }
</style>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link crossorigin="" rel="preconnect" href="https://fonts.gstatic.com"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&amp;display=swap" rel="stylesheet"/>
</head>
<body class="bg-image-full font-display text-foreground-light dark:text-foreground-dark">
<div class="flex items-center justify-center min-h-screen bg-black/40" role="main">
<div class="w-full max-w-md p-8 space-y-8 bg-background-light/90 dark:bg-background-dark/90 shadow-2xl rounded-xl m-4 backdrop-blur-sm" role="dialog" aria-labelledby="signup-heading">
<div class="flex flex-col items-center space-y-2">
    <div class="mx-auto mb-2 flex h-20 w-20 items-center justify-center rounded-full bg-primary/10 text-primary overflow-hidden">
        <img class="h-full w-full object-cover" src="../Photoindex/department.png" alt="Programmer Logo"/>
    </div>
    <h1 id="signup-heading" class="text-3xl font-bold text-foreground-light dark:text-foreground-dark">ลงทะเบียนผู้ใช้ใหม่</h1>
    <p class="mt-2 text-subtle-light dark:text-subtle-dark">เข้าร่วมโลกแห่งเทคโนโลยีไปพร้อมกัน</p>
</div>

<?php if (!empty($success_message)): ?>
    <div class="rounded-lg bg-green-100 p-3 text-sm font-medium text-green-700 dark:bg-green-900 dark:text-green-300" role="alert">
        <?php echo htmlspecialchars($success_message); ?>
    </div>
<?php endif; ?>

<?php if (!empty($error_message)): ?>
    <div class="rounded-lg bg-red-100 p-3 text-sm font-medium text-red-700 dark:bg-red-900 dark:text-red-300" role="alert">
        <?php echo htmlspecialchars($error_message); ?>
    </div>
<?php endif; ?>
<form action="signup_process.php" class="space-y-6" method="POST">
<div class="space-y-4">
    
    <div>
        <label class="text-sm font-medium text-subtle-light dark:text-subtle-dark" for="username">
            ชื่อผู้ใช้ (Username)
        </label>
        <input class="form-input mt-1 block w-full px-4 py-3 bg-background-light dark:bg-background-dark border-border-light dark:border-border-dark rounded-lg shadow-sm focus:ring-primary sm:text-sm" 
               id="username" name="username" placeholder="ตั้งชื่อผู้ใช้ของคุณ" required="" type="text" />
    </div>
    
    <div>
        <label class="text-sm font-medium text-subtle-light dark:text-subtle-dark" for="email">
            อีเมล (Email)
        </label>
        <input autocomplete="email" class="form-input mt-1 block w-full px-4 py-3 bg-background-light dark:bg-background-dark border-border-light dark:border-border-dark rounded-lg shadow-sm focus:ring-primary sm:text-sm" 
               id="email" name="email" placeholder="you@example.com" required="" type="email"/>
    </div>
    
    <div>
        <label class="text-sm font-medium text-subtle-light dark:text-subtle-dark" for="password">
            รหัสผ่าน
        </label>
        <input autocomplete="new-password" class="form-input mt-1 block w-full px-4 py-3 bg-background-light dark:bg-background-dark border-border-light dark:border-border-dark rounded-lg shadow-sm focus:ring-primary sm:text-sm" 
               id="password" name="password" placeholder="••••••••" required="" type="password"/>
    </div>
    
    <div>
        <label class="text-sm font-medium text-subtle-light dark:text-subtle-dark" for="confirm_password">
            ยืนยันรหัสผ่าน
        </label>
        <input autocomplete="new-password" class="form-input mt-1 block w-full px-4 py-3 bg-background-light dark:bg-background-dark border-border-light dark:border-border-dark rounded-lg shadow-sm focus:ring-primary sm:text-sm" 
               id="confirm_password" name="confirm_password" placeholder="••••••••" required="" type="password"/>
    </div>
</div>
<div>
    <button class="w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-lg text-white bg-primary hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary focus:ring-offset-background-light dark:focus:ring-offset-background-dark transition-colors" 
            type="submit" 
            name="signup_btn">
        ลงทะเบียน
    </button>
</div>
</form>

<p class="text-center text-sm text-subtle-light dark:text-subtle-dark">
    มีบัญชีอยู่แล้ว?
    <a class="font-medium text-primary hover:text-primary/90" href="../wedsite/login.php">
        เข้าสู่ระบบ
    </a>
</p>
</div>
</div>

<script>
    // โค้ด JavaScript สำหรับการสุ่มภาพพื้นหลังจาก SignUp.html
    const backgroundImages = [
        'https://ap-southeast-2-seek-apac.graphassets.com/AEzBCRO50TYyqbV6XzRDQz/cOMO3RgQXO0n7SPfY6V1', 
        'https://cms-techup-storage.s3.ap-southeast-1.amazonaws.com/road_to_programmer_1_58eefd7172.png', 
        'https://www.southeast.ac.th/wp-content/uploads/2025/05/Young-AI-programmers-and-IT-software-developers-team-1024x683.jpg', 
        'https://media.istockphoto.com/id/1194430803/th/%E0%B8%A3%E0%B8%B9%E0%B8%9B%E0%B8%96%E0%B9%88%E0%B8%B2%E0%B8%A2/%E0%B9%82%E0%B8%9B%E0%B8%A3%E0%B9%81%E0%B8%81%E0%B8%A3%E0%B8%A1%E0%B9%80%E0%B8%A1%E0%B8%AD%E0%B8%A3%E0%B9%8C%E0%B8%AB%E0%B8%8D%E0%B8%B4%E0%B8%87%E0%B8%AD%E0%B8%B1%E0%B8%88%E0%B8%89%E0%B8%A3%E0%B8%B4%E0%B8%A2%E0%B8%B0%E0%B8%97%E0%B8%B5%E0%B9%88%E0%B8%97%E0%B9%8D%E0%B8%B2%E0%B8%87%E0%B8%B2%E0%B8%99%E0%B8%9A%E0%B8%99%E0%B8%84%E0%B8%AD%E0%B8%A1%E0%B8%9E%E0%B8%B4%E0%B8%A7%E0%B9%80%E0%B8%95%E0%B8%AD%E0%B8%A3%E0%B9%8C%E0%B9%80%E0%B8%94%E0%B8%AA%E0%B8%81%E0%B9%8C%E0%B8%97%E0%B9%87%E0%B8%AD%E0%B8%9B%E0%B9%83%E0%B8%99%E0%B8%AB%E0%B9%89%E0%B8%AD%E0%B8%87%E0%B8%84%E0%B8%A7%E0%B8%9A%E0%B8%84%E0%B8%B8%E0%B8%A1%E0%B8%A3%E0%B8%B0%E0%B8%9A%E0%B8%9A%E0%B8%A8%E0%B8%B9%E0%B8%99%E0%B8%A2%E0%B9%8C%E0%B8%82%E0%B9%89%E0%B8%AD%E0%B8%A1%E0%B8%B9%E0%B8%A5-%E0%B8%97%E0%B8%B5%E0%B8%A1.jpg?s=612x612&w=0&k=20&c=w5hVyDC5QKSXNRGhrx1zKE6x7cUuOP5XHfDKorsRBSk='
    ];

    function getRandomImage() {
        const randomIndex = Math.floor(Math.random() * backgroundImages.length);
        return backgroundImages[randomIndex];
    }

    document.addEventListener('DOMContentLoaded', () => {
        const randomUrl = getRandomImage();
        const bodyElement = document.body;
        bodyElement.style.backgroundImage = `url('${randomUrl}')`;
    });
</script>
</body>
</html>