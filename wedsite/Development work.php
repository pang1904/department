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
                            <svg class="w-4 h-4 transition-transform duration-300" id="dropdown-arrow-th" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 9l-7 7-7-7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                        </button>
                        <div id="about-menu-th" class="dropdown-menu absolute hidden bg-background-light mt-4 py-2 w-56 rounded-lg shadow-2xl border border-gray-200 origin-top-right right-0 md:left-0">
                            <a class="block px-5 py-2.5 text-sm text-text-light/80 hover:bg-secondary/10 hover:text-secondary transition-colors duration-200" href="Aboutdepartment.html">ประวัติ</a>
                            <a class="block px-5 py-2.5 text-sm text-text-light/80 hover:bg-secondary/10 hover:text-secondary transition-colors duration-200" href="#">วิสัยทัศน์และพันธกิจ</a>
                            <a class="block px-5 py-2.5 text-sm text-text-light/80 hover:bg-secondary/10 hover:text-secondary transition-colors duration-200" href="#">บุคลากร</a>
                        </div>
                    </div>
                    <a class="text-text-light/80 hover:text-secondary transition-colors duration-300" href="news.html">ข่าวและกิจกรรม</a>
                    <a class="text-text-light/80 hover:text-secondary transition-colors duration-300" href="cvm.html">CVM</a>
                    <a class="text-text-light/80 hover:text-secondary transition-colors duration-300" href="research.html">งานวิจัยและพัฒนา</a>
                    <a class="text-text-light/80 hover:text-secondary transition-colors duration-300" href="Development work.html">งานบริการการศึกษา</a>
                    <a class="text-text-light/80 hover:text-secondary transition-colors duration-300" href="contact.html">ติดต่อเรา</a>
                </nav>
                <div class="hidden md:flex items-center gap-4">
                    <button class="text-text-light/70 hover:text-secondary transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </button>
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-medium text-primary" id="lang-th-label">TH</span>
                        <label for="language-switch" class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" value="" id="language-switch" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary"></div>
                        </label>
                        <span class="text-sm font-medium text-text-light/70" id="lang-en-label">EN</span>
                    </div>
                    
                    <div class="relative dropdown" id="profile-dropdown-th">
                        <button id="profile-button-th-dev" class="h-10 w-10 flex items-center justify-center rounded-full bg-primary/10 text-primary hover:bg-primary/20 transition-colors duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </button>
                        <div id="profile-menu-th-dev" class="dropdown-menu absolute hidden bg-background-light mt-4 py-2 w-48 rounded-lg shadow-2xl border border-gray-200 origin-top-right right-0">
                            <a class="block px-5 py-2.5 text-sm text-text-light/80 hover:bg-secondary/10 hover:text-secondary transition-colors duration-200" href="#">เข้าสู่ระบบ</a>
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

        <main class="w-full px-4 sm:px-6 lg:px-8 py-12 md:py-16 pt-[88px]">
<div class="max-w-5xl mx-auto">
<div class="space-y-12">
<div class="space-y-4 text-center">
<h1 class="text-4xl md:text-5xl font-bold tracking-tight text-primary">งานบริการการศึกษา</h1>
<p class="text-lg md:text-xl text-background-dark/70 max-w-3xl mx-auto">
              สำรวจบริการและทรัพยากรทางการศึกษาที่เรามอบให้กับนักศึกษาและบุคคลทั่วไป เพื่อสนับสนุนเส้นทางการเรียนรู้ของคุณ
            </p>
</div>
<div class="w-full h-auto overflow-hidden rounded-xl shadow-lg">
<img alt="Educational Services" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAh-yr0icfwYdH8jx_F26V9bAHtkBrnU2yyQYX-eKBtZa-mCD6-8_sSpiFBvpN2PxppaNjI8iJ182OUkxcN8iJf9TjZgUCSHUI1onPf6wU11Ea4rC8VQi1GDMxAph0WGIzGYA_7az56YnYxpcH-ak2e750LQlArnWRr4B38Bn24vv20dAZhttnle5AXOIEt0Wsj_QZOeRoDn3JubMk0LuZriE4hscaRHKYd5lA7SMGPhxMLG1LuaM0EWfEEOFE-_Ch8LGf5AFs46qI"/>
</div>
<div class="grid gap-10 md:grid-cols-2 lg:gap-16">
<div class="space-y-3 p-6 rounded-lg bg-background-dark/5 hover:bg-background-dark/10 transition-colors duration-300">
<h2 class="text-2xl font-bold text-primary">บริการห้องสมุด</h2>
<p class="text-base text-background-dark/80">
                ห้องสมุดของคณะไอทีเป็นแหล่งเรียนรู้ที่ทันสมัย มีหนังสือ วารสาร และสื่อการเรียนรู้ออนไลน์มากมาย พร้อมพื้นที่อ่านหนังสือและห้องศึกษาค้นคว้าส่วนตัว
              </p>
</div>
<div class="space-y-3 p-6 rounded-lg bg-background-dark/5 hover:bg-background-dark/10 transition-colors duration-300">
<h2 class="text-2xl font-bold text-primary">บริการให้คำปรึกษา</h2>
<p class="text-base text-background-dark/80">
                คณะมีอาจารย์ที่ปรึกษาและนักจิตวิทยาคอยให้คำแนะนำด้านการเรียน การวางแผนอาชีพ และการพัฒนาตนเอง
              </p>
</div>
<div class="space-y-3 p-6 rounded-lg bg-background-dark/5 hover:bg-background-dark/10 transition-colors duration-300">
<h2 class="text-2xl font-bold text-primary">ทุนการศึกษา</h2>
<p class="text-base text-background-dark/80">
                คณะมีทุนการศึกษาหลากหลายประเภท ทั้งทุนเรียนดี ทุนขาดแคลน และทุนสนับสนุนกิจกรรม เพื่อช่วยเหลือนักศึกษาที่มีความสามารถและต้องการความช่วยเหลือ
              </p>
</div>
<div class="space-y-3 p-6 rounded-lg bg-background-dark/5 hover:bg-background-dark/10 transition-colors duration-300">
<h2 class="text-2xl font-bold text-primary">กิจกรรมเสริมหลักสูตร</h2>
<p class="text-base text-background-dark/80">
                คณะจัดกิจกรรมหลากหลาย เช่น ชมรมไอที การแข่งขันเขียนโปรแกรม และเวิร์คช็อป เพื่อให้นักศึกษาได้พัฒนาทักษะและสร้างเครือข่าย
              </p>
</div>
</div>
</div>
</div>
</main>
        <footer class="bg-white text-text-light/80 border-t border-gray-200">
            <div class="w-full px-4 py-10">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 max-w-7xl mx-auto">
                    <div class="lg:col-span-2">
                        <h4 class="text-lg font-bold text-primary mb-4">ที่อยู่</h4>
                        <p>แผนกคอมพิวเตอร์โปรแกรมเมอร์ วิทยาลัยอาชีวศึกษาสุพรรณบุรี</p>
                        <p>854 ถนน พระพันวษา ตำบลท่าพี่เลี้ยง</p>
                        <p>อำเภอเมืองสุพรรณบุรี สุพรรณบุรี 72000</p>
                        <div class="mt-4 rounded-lg overflow-hidden border-2 border-gray-200/50">
                            <iframe class="w-full h-64" frameborder="0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d874.0139573010773!2d100.11610229501596!3d14.469326079537986!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30e2385c85d98433%3A0xdb08ffe41bf79ef5!2z4Lin4Li04LiX4Lii4Liy4Lil4Lix4Lii4Lit4Liy4LiK4Li14Lin4Lio4Li24LiB4Lip4Liy4Liq4Li44Lie4Lij4Lij4LiT4Lia4Li44Lij4Li1!5e1!3m2!1sth!2sth!4v1758618272507!5m2!1sth!2sth" style="border:0;" title="Google Map of Faculty of IT"></iframe>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-primary mb-4">ข้อมูลการติดต่อ</h4>
                        <p><span class="font-semibold">โทรศัพท์:</span> 0-3551-1355</p>
                        <p><span class="font-semibold">อีเมล:</span> saraban@spvc.ac.th</p>
                        <p><span class="font-semibold">เวลาทำการ:</span> จันทร์ - ศุกร์, 08:00 - 16:00 น.</p>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-primary mb-4">ส่วนช่วยเหลือ</h4>
                        <ul>
                            <li><a class="hover:text-primary transition-colors" href="#">คำถามที่พบบ่อย</a></li>
                            <li class="mt-2"><a class="hover:text-primary transition-colors" href="#">แผนผังเว็บไซต์</a></li>
                            <li class="mt-2"><a class="hover:text-primary transition-colors" href="#">สำหรับบุคลากร</a></li>
                            <li class="mt-2"><a class="hover:text-primary transition-colors" href="#">นักศึกษาปัจจุบัน</a></li>
                            <li class="mt-2"><a class="hover:text-primary transition-colors" href="#">ศิษย์เก่า</a></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-8 text-center text-sm text-text-light/60 border-t border-gray-200 pt-6">
                    <p>© 2568 แผนกคอมพิวเตอร์โปรแกรมเมอร์. สงวนลิขสิทธิ์.</p>
                </div>
            </div>
        </footer>

    </div>

    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#b00000", // Dark Red
                        secondary: "#FFD700", // Gold
                        "background-light": "#FFFFFF", // White
                        "background-dark": "#0D1117", // Dark Blue/almost black
                        "text-light": "#0D1117", // Dark Blue/almost black for text
                        "text-dark": "#FFFFFF", // White for text
                        "accent": "#FFD700", // Gold
                        "card-dark": "#161B22", // Lighter Blue/almost black for dark cards
                    },
                    fontFamily: {
                        display: ["Sarabun", "sans-serif"],
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px",
                    },
                },
            },
        };

        document.addEventListener('DOMContentLoaded', function() {
            // --- Language switch logic ---
            const languageSwitch = document.getElementById('language-switch');
            const thLabel = document.getElementById('lang-th-label');
            const enLabel = document.getElementById('lang-en-label');

            // Initial state: TH is active
            thLabel.classList.add('text-primary', 'dark:text-secondary');
            enLabel.classList.remove('text-primary', 'dark:text-secondary');

            languageSwitch.addEventListener('change', function() {
                if (this.checked) {
                    // Switch is ON (EN) - สลับไปหน้า EN
                    enLabel.classList.add('text-primary', 'dark:text-secondary');
                    thLabel.classList.remove('text-primary', 'dark:text-secondary');
                    console.log('Language changed to English (EN)');
                    // window.location.href = 'index_EN.html'; // Uncomment this when you have an English version
                } else {
                    // Switch is OFF (TH) - อยู่หน้า TH
                    thLabel.classList.add('text-primary', 'dark:text-secondary');
                    enLabel.classList.remove('text-primary', 'dark:text-secondary');
                    console.log('Language changed to Thai (TH)');
                }
            });

            // --- Dropdown Click/Outside Click Logic (แก้ไขแล้ว) ---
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
            
            // --- NEW: Profile Dropdown Click/Outside Click Logic ---
            const profileButtonTHDev = document.getElementById('profile-button-th-dev');
            const profileMenuTHDev = document.getElementById('profile-menu-th-dev');
            const profileContainerTHDev = document.getElementById('profile-dropdown-th');

            profileButtonTHDev.addEventListener('click', function(event) {
                event.stopPropagation(); 
                profileMenuTHDev.classList.toggle('hidden');
                profileMenuTHDev.classList.toggle('open');
            });

            document.addEventListener('click', function(event) {
                if (profileMenuTHDev.classList.contains('open') && !profileContainerTHDev.contains(event.target)) {
                    profileMenuTHDev.classList.add('hidden');
                    profileMenuTHDev.classList.remove('open');
                }
            });
        });
    </script>

</body>
</html>