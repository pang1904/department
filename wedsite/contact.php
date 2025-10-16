<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Programmer</title>
    <link rel="icon" type="image/png" href="../Photoindex/department.png">
    <link href="data:image/x-icon;base64," rel="icon" type="image/x-icon"/>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;500;700&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <style type="text/tailwindcss">
        /* กำหนดสถานะปิด/เปิดสำหรับ Dropdown Menu */
        .dropdown-menu {
            opacity: 0;
            transform: translateY(10px);
            transition: opacity 0.3s ease, transform 0.3s ease;
        }
        .dropdown-menu.open {
            display: block; /* แสดงผลเมื่อมีคลาส open */
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body class="bg-background-light font-display text-text-light">

    <div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
        
        <header class="w-full bg-background-light/90 backdrop-blur-lg z-50 fixed top-0 border-b border-gray-200 transition-transform duration-500 ease-in-out">
            <div class="w-full flex items-center justify-between whitespace-nowrap px-4 md:px-10 py-3">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 text-primary">
                        <img src="../Photoindex/department.png" alt="แผนกคอมพิวเตอร์โปรแกรมเมอร์" class="h-10 w-10 object-contain"/>
                    </div>
                    <h1 class="text-xl font-bold text-text-light">แผนกคอมพิวเตอร์โปรแกรมเมอร์</h1>
                </div>
                <nav class="hidden md:flex items-center gap-8 text-base font-medium">
                    <div class="relative dropdown" id="about-dropdown-th">
                        <button id="about-button-th" class="flex items-center gap-1.5 text-text-light/80 hover:text-secondary transition-colors duration-300">
                            เกี่ยวกับแผนก
                            <svg class="w-4 h-4 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 9l-7 7-7-7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                        </button>
                        <div id="about-menu-th" class="dropdown-menu absolute hidden bg-background-light mt-4 py-2 w-56 rounded-lg shadow-2xl border border-gray-200">
                            <a class="block px-5 py-2.5 text-sm text-text-light/80 hover:bg-secondary/10 hover:text-secondary transition-colors duration-200" href="../wedsite/Aboutdepartment.php">ประวัติ</a>
                            <a class="block px-5 py-2.5 text-sm text-text-light/80 hover:bg-secondary/10 hover:text-secondary transition-colors duration-200" href="../wedsite/">วิสัยทัศน์และพันธกิจ</a>
                            <a class="block px-5 py-2.5 text-sm text-text-light/80 hover:bg-secondary/10 hover:text-secondary transition-colors duration-200" href="../wedsite/">บุคลากร</a>
                        </div>
                    </div>
                    <a class="text-text-light/80 hover:text-secondary transition-colors duration-300" href="../wedsite/news.php">ข่าวและกิจกรรม</a>
                    <a class="text-text-light/80 hover:text-secondary transition-colors duration-300" href="../wedsite/cvm.php">CVM</a>
                    <a class="text-text-light/80 hover:text-secondary transition-colors duration-300" href="../wedsite/research.php">งานวิจัยและพัฒนา</a>
                    <a class="text-text-light/80 hover:text-secondary transition-colors duration-300" href="../wedsite/Development work.php">งานบริการการศึกษา</a>
                    <a class="text-text-light/80 hover:text-secondary transition-colors duration-300" href="../wedsite/contact.php">ติดต่อเรา</a>
                </nav>
                <div class="hidden md:flex items-center gap-4">
                    <button class="text-text-light/70 hover:text-secondary transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </button>
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-medium text-text-light/70">TH</span>
                        <label for="language-switch" class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" value="" id="language-switch" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary"></div>
                        </label>
                        <span class="text-sm font-medium text-text-light/70">EN</span>
                    </div>
                    
                    <div class="relative dropdown" id="profile-dropdown-th">
                        <button id="profile-button-th" class="h-10 w-10 flex items-center justify-center rounded-full bg-primary/10 text-primary hover:bg-primary/20 transition-colors duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </button>
                        <div id="profile-menu-th" class="dropdown-menu absolute hidden bg-background-light mt-4 py-2 w-48 rounded-lg shadow-2xl border border-gray-200 origin-top-right right-0">
                            <a class="block px-5 py-2.5 text-sm text-text-light/80 hover:bg-secondary/10 hover:text-secondary transition-colors duration-200" href="../wedsite/Login.php">เข้าสู่ระบบ</a>
                            <div class="my-1 border-t border-gray-200"></div>
                            <a class="block px-5 py-2.5 text-sm text-text-light/80 hover:bg-secondary/10 hover:text-secondary transition-colors duration-200" href="#">ศูนย์ช่วยเหลือ</a>
                        </div>
                    </div>
                    
                    <button class="md:hidden flex h-10 w-10 cursor-pointer items-center justify-center rounded-lg bg-black/5 text-text-light hover:bg-black/10">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </header>
    <main class="pt-[78px] min-h-screen">
        <div class="w-full px-4 py-8">
            <h1 class="text-3xl font-bold text-center mb-10 text-primary-light dark:text-primary-dark max-w-7xl mx-auto">ติดต่อภาควิชา</h1>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
                <div class="lg:col-span-2">
                    <div class="bg-card-light dark:bg-card-dark shadow-xl rounded-lg p-6">
                        <h2 class="text-2xl font-semibold mb-4 text-secondary-light dark:text-secondary-dark">ที่ตั้ง</h2>
                        <p class="mb-4 text-text-light dark:text-text-dark">ภาควิชา Programmer ตั้งอยู่ ณ อาคาร A ชั้น 5 คณะวิทยาการคอมพิวเตอร์และเทคโนโลยีสารสนเทศ</p>
                        
                        <div class="aspect-w-16 aspect-h-9 w-full rounded-lg overflow-hidden border-2 border-primary-light dark:border-primary-dark">
                            <iframe 
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3875.297451999818!2d100.52309851483018!3d13.74614619035172!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30e29929d2f2d9f7%3A0x8f3c7d6e6a1f1a1!2sSiam%20Paragon!5e0!3m2!1sen!2sth!4v1628770731000!5m2!1sen!2sth" 
                                width="100%" 
                                height="450" 
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy"
                            ></iframe>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-1 space-y-8">
                    <div class="bg-card-light dark:bg-card-dark shadow-xl rounded-lg p-6">
                        <h2 class="text-2xl font-semibold mb-4 text-secondary-light dark:text-secondary-dark">ข้อมูลติดต่อ</h2>
                        <ul class="space-y-3 text-text-light dark:text-text-dark">
                            <li class="flex items-center">
                                <svg class="w-5 h-5 me-3 text-primary-light dark:text-primary-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                <span>Email: <a href="mailto:contact@programmer.ac.th" class="hover:text-hover-light dark:hover:text-hover-dark">contact@programmer.ac.th</a></span>
                            </li>
                            <li class="flex items-center">
                                <svg class="w-5 h-5 me-3 text-primary-light dark:text-primary-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                <span>โทรศัพท์: (02) 123-4567</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 me-3 mt-1 text-primary-light dark:text-primary-dark flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span>ที่อยู่: อาคาร A ชั้น 5, 123 ถนนประชาสัมพันธ์, เขตบางรัก, กรุงเทพมหานคร 10500</span>
                            </li>
                        </ul>
                    </div>

                    <div class="bg-card-light dark:bg-card-dark shadow-xl rounded-lg p-6">
                        <h2 class="text-2xl font-semibold mb-4 text-secondary-light dark:text-secondary-dark">ส่งข้อความถึงเรา</h2>
                        <form action="#" method="POST" class="space-y-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-text-light dark:text-text-dark">ชื่อ-นามสกุล</label>
                                <input type="text" id="name" name="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-light focus:ring-primary-light dark:border-gray-600 dark:bg-background-dark dark:text-text-dark" required>
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-text-light dark:text-text-dark">อีเมล</label>
                                <input type="email" id="email" name="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-light focus:ring-primary-light dark:border-gray-600 dark:bg-background-dark dark:text-text-dark" required>
                            </div>
                            <div>
                                <label for="message" class="block text-sm font-medium text-text-light dark:text-text-dark">ข้อความ</label>
                                <textarea id="message" name="message" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-light focus:ring-primary-light dark:border-gray-600 dark:bg-background-dark dark:text-text-dark" required></textarea>
                            </div>
                            <button type="submit" class="w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-light hover:bg-hover-light dark:bg-primary-dark dark:hover:bg-hover-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-light transition-colors duration-200">
                                ส่งข้อความ
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <footer class="bg-secondary-light dark:bg-secondary-dark mt-10 border-t border-primary-light dark:border-primary-dark">
        <div class="w-full px-4 py-6">
            <div class="flex flex-col md:flex-row justify-between items-center text-center text-text-light dark:text-text-dark text-sm max-w-7xl mx-auto">
                <p>© 2024 Programmer Department. All Rights Reserved.</p>
                <div class="flex space-x-4 mt-3 md:mt-0">
                    <a href="#" class="hover:text-hover-light dark:hover:text-hover-dark transition-colors duration-200">นโยบายความเป็นส่วนตัว</a>
                    <a href="#" class="hover:text-hover-light dark:hover:text-hover-dark transition-colors duration-200">ข้อกำหนดการใช้งาน</a>
                </div>
            </div>
        </div>
    </footer>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- Dropdown Click/Outside Click Logic ---
            const dropdownButtonTH = document.getElementById('about-button-th');
            const dropdownMenuTH = document.getElementById('about-menu-th');
            const dropdownContainerTH = document.getElementById('about-dropdown-th');
            const dropdownArrowTH = document.getElementById('dropdown-arrow-th');

            dropdownButtonTH.addEventListener('click', function(event) {
                event.stopPropagation(); // หยุดการแพร่กระจายของอีเวนต์ 
                const isOpen = dropdownMenuTH.classList.toggle('hidden');
                dropdownMenuTH.classList.toggle('open');

                // หมุนลูกศร
                if (!isOpen) {
                    dropdownArrowTH.style.transform = 'rotate(180deg)';
                } else {
                    dropdownArrowTH.style.transform = 'rotate(0deg)';
                }
            });

            // Event listener สำหรับการคลิกนอกพื้นที่ (Outside click)
            document.addEventListener('click', function(event) {
                // ถ้าเมนูเปิดอยู่ และไม่ได้คลิกที่ปุ่มหรือภายในเมนู ให้ปิด
                if (dropdownMenuTH.classList.contains('open') && !dropdownContainerTH.contains(event.target)) {
                    dropdownMenuTH.classList.add('hidden');
                    dropdownMenuTH.classList.remove('open');
                    dropdownArrowTH.style.transform = 'rotate(0deg)';
                }
            });

            // โค้ดส่วน Slideshow ถูกลบออกไปแล้ว
            
            // --- NEW: Profile Dropdown Click/Outside Click Logic ---
            const profileButtonTHContact = document.getElementById('profile-button-th-contact');
            const profileMenuTHContact = document.getElementById('profile-menu-th-contact');
            const profileContainerTHContact = document.getElementById('profile-dropdown-th');

            if (profileButtonTHContact) {
                profileButtonTHContact.addEventListener('click', function(event) {
                    event.stopPropagation(); 
                    profileMenuTHContact.classList.toggle('hidden');
                    profileMenuTHContact.classList.toggle('open');
                });

                document.addEventListener('click', function(event) {
                    if (profileMenuTHContact.classList.contains('open') && !profileContainerTHContact.contains(event.target)) {
                        profileMenuTHContact.classList.add('hidden');
                        profileMenuTHContact.classList.remove('open');
                    }
                });
            }
        });
    </script>

</body>
</html>