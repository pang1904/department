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
                        <img src="Photoindex/department.png" alt="แผนกคอมพิวเตอร์โปรแกรมเมอร์" class="h-10 w-10 object-contain"/>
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
                        <button id="profile-button-th-research" class="h-10 w-10 flex items-center justify-center rounded-full bg-primary/10 text-primary hover:bg-primary/20 transition-colors duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </button>
                        <div id="profile-menu-th-research" class="dropdown-menu absolute hidden bg-background-light mt-4 py-2 w-48 rounded-lg shadow-2xl border border-gray-200 origin-top-right right-0">
                            <a class="block px-5 py-2.5 text-sm text-text-light/80 hover:bg-secondary/10 hover:text-secondary transition-colors duration-200" href="#">เข้าสู่ระบบ</a>
                            <a class="block px-5 py-2.5 text-sm text-text-light/80 hover:bg-secondary/10 hover:text-secondary transition-colors duration-200" href="#">ลงทะเบียน</a>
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

        <main class="w-full px-6 py-12 md:py-20 pt-[88px]">
<div class="max-w-4xl mx-auto">
<h1 class="text-4xl font-bold tracking-tight text-[#23200f] md:text-5xl">Research & Development</h1>
<p class="mt-4 text-lg text-[#23200f]/80">Discover the innovative projects developed by our talented students.</p>
<section class="mt-12">
<h2 class="text-2xl font-bold text-[#23200f]">Student Projects</h2>
<div class="mt-6 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
<div class="group flex cursor-pointer flex-col overflow-hidden rounded-lg bg-background-light/50 shadow-sm transition-all duration-300 hover:shadow-xl hover:bg-background-light/90">
<div class="h-48 w-full overflow-hidden bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBKySXPh4X4Q9rNQIGTjDOPPJj4IGAoxLFUeoPEQphyb96XVUPL-IvBRbFPeS9NsZlcUCjbYCOFZvZ9zhMDdozsDdSq3mtmkxzUY5h7uW7_eJ7WClgz3msFLW1Tx-1aRSNfKFf67j64D-eU337uAA-0z1KVeaKOcDvZPhHl6qQF31n77bCF-GwIzIMFJfE5C7MJOFAaGi2BT9z9bATv6xDN8iAwAvZ-rZ32wIHlRbn-a7UR2JypQK82MWPM-NrL_H1LAQ8iZePm3ZE");'></div>
<div class="flex flex-1 flex-col justify-between p-4">
<div>
<h3 class="font-bold text-[#23200f]">Smart Home Automation System</h3>
<p class="mt-2 text-sm text-[#23200f]/70">An intelligent system for controlling home appliances and energy usage.</p>
</div>
<span class="mt-4 text-sm font-semibold text-primary transition-transform group-hover:translate-x-1">Learn more →</span>
</div>
</div>
<div class="group flex cursor-pointer flex-col overflow-hidden rounded-lg bg-background-light/50 shadow-sm transition-all duration-300 hover:shadow-xl hover:bg-background-light/90">
<div class="h-48 w-full overflow-hidden bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCTRU6BovlmYr5qj97Wumix6KJld3cF3xwsihi6IjlmCQZX3znK2U8jCl0aF4AjRKR1_ys5pqiUpa78cBvslPeLmeyIZXVEjuJofcCU6YkxjTn0CL1EO8BoqnUhs1no9V_B3igZNH27zxpg7ZfQYxaaR6wanUdYdpP4rdROiJAlHEHw16NcLlGFSu-SDsC6NZHIxrF4pKRF07cZjtfu5vHOLgj25APF6ZqLLc6k4-1U2vzWHeWPL3IJ0vvFLD6IYFRE-UpqP1ogiFY");'></div>
<div class="flex flex-1 flex-col justify-between p-4">
<div>
<h3 class="font-bold text-[#23200f]">AI-Powered Personalized Learning Platform</h3>
<p class="mt-2 text-sm text-[#23200f]/70">A learning platform that adapts to individual student needs using AI.</p>
</div>
<span class="mt-4 text-sm font-semibold text-primary transition-transform group-hover:translate-x-1">Learn more →</span>
</div>
</div>
<div class="group flex cursor-pointer flex-col overflow-hidden rounded-lg bg-background-light/50 shadow-sm transition-all duration-300 hover:shadow-xl hover:bg-background-light/90">
<div class="h-48 w-full overflow-hidden bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCrjFSeBCqfei0RBhX26HFHmCwYn1UpgrxXYNeZq4tcvthbXdFGuZeRP1mpSAfPTAKaD0blh5gzSQFP4xj-a1cyCcyF0OA0-Ir-ctn5xkOadmjPLZVTPfz1jUubg09gThfu9ftHZvG8m_vwXPBtXwGzbe-97w_QmUqNHorHiu-wa5CTLoYHCdyf7NLNls9JcI888kpxoFdufqAokiR7fcBbUoYFKxzlah7F9IcjH-96xjrsWsAHPgVG5MGezGWO4VwBgZeuPhh8ctw");'></div>
<div class="flex flex-1 flex-col justify-between p-4">
<div>
<h3 class="font-bold text-[#23200f]">Blockchain-Based Supply Chain Management</h3>
<p class="mt-2 text-sm text-[#23200f]/70">A secure and transparent system for tracking products from origin to consumer.</p>
</div>
<span class="mt-4 text-sm font-semibold text-primary transition-transform group-hover:translate-x-1">Learn more →</span>
</div>
</div>
<div class="group flex cursor-pointer flex-col overflow-hidden rounded-lg bg-background-light/50 shadow-sm transition-all duration-300 hover:shadow-xl hover:bg-background-light/90">
<div class="h-48 w-full overflow-hidden bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDTpel-hedeHOAOxEZwJhfe1_8d_kIy6wLmVN0B5-sR75Tw73Aoa7RRMMtvvgZZwTDgUeqvh8QSopPFL7iy04p2HJpgroYA_T9-9oBZCbU1c7mIwuewojw6GXxVrRb7aeRiRCd91WErujn0K-VsP9xJ71DAv7Vqx93STWw0XoNzRH798g6xSa3nOlC9F6rHRxUtjGsLjjqP33MzW-DQn1nRcc0YLv7C0knFg2J7PSHSon3ga-cBKsBDAqB5ekfNiqyXoJO_bv9h8Q0");'></div>
<div class="flex flex-1 flex-col justify-between p-4">
<div>
<h3 class="font-bold text-[#23200f]">Virtual Reality Training Simulator</h3>
<p class="mt-2 text-sm text-[#23200f]/70">An immersive training environment for various industries.</p>
</div>
<span class="mt-4 text-sm font-semibold text-primary transition-transform group-hover:translate-x-1">Learn more →</span>
</div>
</div>
<div class="group flex cursor-pointer flex-col overflow-hidden rounded-lg bg-background-light/50 shadow-sm transition-all duration-300 hover:shadow-xl hover:bg-background-light/90">
<div class="h-48 w-full overflow-hidden bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBxx2-Jr7ZDJm1ab61Hex5r4ej-ecsQSgwQKlgeAjXCLAa9yy6M5R-KOxLpodtS6tZjI3ntYwBFKLQBiVhbjbT2BFGnQwBxDC-udzd9gGhTPO2KdBEaE063D_6d7mVIYvIC0u-l67ipxmJ_DAz7RUbof2NfW3ZWb0ui8BWd7rSdyl4-f-YMnXabUXiATfVb30zkXwmFno-dxsEp6WE_C8S2R5So6RKaGaLkRJLE-ej7X71kvrhEyxBchFKcYbjxt2ZX_zo_O0_uifc");'></div>
<div class="flex flex-1 flex-col justify-between p-4">
<div>
<h3 class="font-bold text-[#23200f]">Sustainable Energy Management System</h3>
<p class="mt-2 text-sm text-[#23200f]/70">A system for optimizing energy consumption and promoting sustainability.</p>
</div>
<span class="mt-4 text-sm font-semibold text-primary transition-transform group-hover:translate-x-1">Learn more →</span>
</div>
</div>
<div class="group flex cursor-pointer flex-col overflow-hidden rounded-lg bg-background-light/50 shadow-sm transition-all duration-300 hover:shadow-xl hover:bg-background-light/90">
<div class="h-48 w-full overflow-hidden bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDyg0jeD-Ft-s1qYYdxmCxaVvDjPv4yw98NOIZKQ65mYuZ3mBSzq7fBCfL3xkwrQ23TlPg8XRkXc09Z3xQNb0XjlkA89PrO-HPoSfYiBK4qJ2VkgU6yXMbRS4JYFe8CAmo6bAUMwBwhInhsNWUlpM9nKN3UC6lQkAOTx9I8Ij8IAxyMSy7GkH8ewsEeNFSZy46EYVx7h1ZC3QVlGPDv0mE2REwHSuk4qQtdVlL58YZZGG4x7a46QeXObSBQUtuN8fJmH2_Pfp-fUEA");'></div>
<div class="flex flex-1 flex-col justify-between p-4">
<div>
<h3 class="font-bold text-[#23200f]">Advanced Robotics for Manufacturing</h3>
<p class="mt-2 text-sm text-[#23200f]/70">Robots with advanced capabilities for automating manufacturing processes.</p>
</div>
<span class="mt-4 text-sm font-semibold text-primary transition-transform group-hover:translate-x-1">Learn more →</span>
</div>
</div>
</div>
</section>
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
                        <p><span class="font-semibold">เวลาทำการ:</span> จันทร์ - ศุกร์, 08:00 - 16:00 น.
                        </p>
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
            const profileButtonTHResearch = document.getElementById('profile-button-th-research');
            const profileMenuTHResearch = document.getElementById('profile-menu-th-research');
            const profileContainerTHResearch = document.getElementById('profile-dropdown-th');

            profileButtonTHResearch.addEventListener('click', function(event) {
                event.stopPropagation(); 
                profileMenuTHResearch.classList.toggle('hidden');
                profileMenuTHResearch.classList.toggle('open');
            });

            document.addEventListener('click', function(event) {
                if (profileMenuTHResearch.classList.contains('open') && !profileContainerTHResearch.contains(event.target)) {
                    profileMenuTHResearch.classList.add('hidden');
                    profileMenuTHResearch.classList.remove('open');
                }
            });
        });
    </script>

</body>
</html>