<?php
// Login.php

// ต้องเรียกใช้ config.php เพื่อเริ่ม session และมีการตั้งค่าฐานข้อมูล
require_once 'config.php';

// ----------------------------------------------------
// 1. ดึงและล้างข้อความแจ้งเตือน/สำเร็จจาก Session
// ----------------------------------------------------
$error_message = '';
if(isset($_SESSION['error_message'])){
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']); // ล้างข้อความหลังจากดึงมาแสดงแล้ว
}
$success_message = '';
if(isset($_SESSION['success_message'])){
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']); // ล้างข้อความหลังจากดึงมาแสดงแล้ว
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <title>Programmer Login</title>
    <link rel="icon" type="image/png" href="../Photoindex/department.png">
    
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?display=swap&family=Inter:wght@400;500;700;900&family=Noto+Sans:wght@400;500;700;900">
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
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
                        "display": ["Inter", "Noto Sans", "sans-serif"]
                    },
                    borderRadius: {"DEFAULT": "0.5rem", "lg": "0.75rem", "xl": "1rem", "full": "9999px"},
                },
            },
        }
    </script>
    <style>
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
        /* เพิ่ม style สำหรับ message */
        .error-message { color: #dc2626; font-weight: 500; }
        .success-message { color: #10b981; font-weight: 500; }
    </style>
</head>
<body class="bg-image-full font-display text-foreground-light dark:text-foreground-dark">
    <div class="flex min-h-screen items-center justify-center bg-black/40" role="main">
        <div class="w-full max-w-md space-y-8 p-8 bg-background-light/90 dark:bg-background-dark/90 rounded-xl shadow-2xl backdrop-blur-sm" role="dialog" aria-labelledby="login-heading">
            
            <div class="text-center">
                <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-primary/10 text-primary overflow-hidden">
                    <img class="h-full w-full object-cover" src="../Photoindex/department.png" alt="Programmer Logo"/>
                </div>
                <h1 id="login-heading" class="text-3xl font-bold text-foreground-light dark:text-foreground-dark">Programmer Login</h1>
                <p class="mt-2 text-subtle-light dark:text-subtle-dark">Welcome back! Please log in to your account.</p>
                
                <?php if ($error_message): ?>
                    <p class="mt-4 error-message"><?php echo $error_message; ?></p>
                <?php endif; ?>
                <?php if ($success_message): ?>
                    <p class="mt-4 success-message"><?php echo $success_message; ?></p>
                <?php endif; ?>
                
            </div>

            <form action="auth.php" class="space-y-6" method="POST">
                
                <div>
                    <label class="block text-sm font-medium" for="usernameOrEmail">Username or Email</label>
                    <div class="mt-1">
                        <input autocomplete="username" class="form-input w-full rounded-lg border-border-light bg-background-light p-4 text-foreground-light placeholder-subtle-light focus:ring-primary dark:border-border-dark dark:bg-background-dark dark:text-foreground-dark dark:placeholder-subtle-dark" id="usernameOrEmail" name="username" required="" type="text" placeholder="Enter your username or email"/>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium" for="password">Password</label>
                    <div class="mt-1">
                        <input autocomplete="current-password" class="form-input w-full rounded-lg border-border-light bg-background-light p-4 text-foreground-light placeholder-subtle-light focus:ring-primary dark:border-border-dark dark:bg-background-dark dark:text-foreground-dark dark:placeholder-subtle-dark" id="password" name="password" required="" type="password" placeholder="Enter your password"/>
                    </div>
                </div>

                <div class="flex items-center justify-end">
                    <div class="text-sm">
                        <a class="font-medium text-primary hover:text-primary/80" href="/forgot-password">
                            Forgot your password?
                        </a>
                    </div>
                </div>

                <div>
                    <button class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-primary hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary dark:focus:ring-offset-background-dark" type="submit" name="login_btn">
                        Log In
                    </button>
                </div>
            </form>

            <p class="text-center text-sm text-subtle-light dark:text-subtle-dark">
                Don't have an account?
                <a class="font-medium text-primary hover:text-primary/80" href="../wedsite/register.php">
                    Sign Up
                </a>
            </p>

        </div>
    </div>
    
<script>
    // โค้ด JavaScript สำหรับสลับพื้นหลัง (คงเดิม)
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