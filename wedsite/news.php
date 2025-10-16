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
                        <button id="profile-button-th" class="h-10 w-10 flex items-center justify-center rounded-full bg-primary/10 text-primary hover:bg-primary/20 transition-colors duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </button>
                        <div id="profile-menu-th" class="dropdown-menu absolute hidden bg-background-light mt-4 py-2 w-48 rounded-lg shadow-2xl border border-gray-200 origin-top-right right-0">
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

       <main class="flex flex-1 justify-center py-10 sm:py-16 md:py-20">
<div class="layout-content-container flex flex-col w-full">
<div class="text-center mb-12 px-4 sm:px-6 lg:px-8">
<h1 class="text-4xl sm:text-5xl md:text-6xl font-bold text-background-dark tracking-tighter">News & Events</h1>
<p class="text-background-dark/60 mt-4 max-w-2xl mx-auto text-lg">Stay updated with the latest happenings at the Faculty of Information Technology.</p>
</div>
<div class="w-full mb-10 px-4 sm:px-6 lg:px-8">
<div class="relative max-w-2xl mx-auto">
<span class="absolute inset-y-0 left-0 flex items-center pl-4 text-background-dark/50">
<svg fill="currentColor" height="20px" viewBox="0 0 256 256" width="20px" xmlns="http://www.w3.org/2000/svg">
<path d="M229.66,218.34l-50.07-50.06a88.11,88.11,0,1,0-11.31,11.31l50.06,50.07a8,8,0,0,0,11.32-11.32ZM40,112a72,72,0,1,1,72,72A72.08,72.08,0,0,1,40,112Z"></path>
</svg>
</span>
<input class="form-input w-full rounded-full h-12 pl-12 pr-4 text-background-dark bg-background-light border border-background-dark/10 focus:ring-2 focus:ring-primary focus:border-primary transition-all placeholder:text-background-dark/50" placeholder="Search for news and events" value=""/>
</div>
</div>
<div class="border-b border-background-dark/10 mb-8 px-4 sm:px-6 lg:px-8">
<div class="flex justify-center items-center gap-4 sm:gap-8">
<a class="relative flex items-center justify-center py-3 px-2 sm:px-4 text-sm font-bold text-primary transition-colors" href="#">
                All
                <span class="absolute bottom-0 left-0 w-full h-0.5 bg-primary"></span>
</a>
<a class="relative flex items-center justify-center py-3 px-2 sm:px-4 text-sm font-medium text-background-dark/60 hover:text-primary transition-colors" href="#">Upcoming Events</a>
<a class="relative flex items-center justify-center py-3 px-2 sm:px-4 text-sm font-medium text-background-dark/60 hover:text-primary transition-colors" href="#">Past Events</a>
</div>
</div>
<div class="w-full px-4 sm:px-6 lg:px-8">
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
<div class="flex flex-col gap-4 group">
<div class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-lg overflow-hidden transform group-hover:scale-105 transition-transform duration-300" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBlbj9wqU3wdtfPUSQcSEmkTnLZWtGwYT8U9tY-zrJidQlHKMthsTNuaVKUDsH0i9t_JFnDY-NvQvDeDygoXf0lugZwL8ROr3CMIM6K_3jy8hicNS-8ptjF_k0_wBKBHedMfJChjseKZRKnMs9jLySoAMUkbxuZec3d5h7e1F89YOkjf_lpnU55BL1V4bBzcU23XNh5mioaUHDN5fe6VKnAcy3qZ2metfGxuYYXpN2bM2vKmk8tE69cFeZyQSvsSVxyyqqMMk6viAI");'></div>
<div>
<p class="text-lg font-bold text-background-dark group-hover:text-primary transition-colors">Tech Conference 2024</p>
<p class="text-sm text-background-dark/60 mt-1">Annual tech conference featuring industry leaders and innovators.</p>
</div>
</div>
<div class="flex flex-col gap-4 group">
<div class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-lg overflow-hidden transform group-hover:scale-105 transition-transform duration-300" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBFvFm0SVNXkKyIv2YO5vsMtLliMCl4RyaXCRMizGGDXTYxBv8RbXMUWRrJJPujvEKJhY5qKcQGc8dbnAOVNemYxI5kDASDL5ytuF7HtW3dJmYcj9XEmY-bXSBkL59_KGmaux-2akehZdXnwIuLpr0bpYJct5wrbeN5hFu7gG0HQcdPkq0sDwjNaIjUbxymda-VE07VqfhT7W2MO5kyMwjyfQlVWJGcCL4NEHs2y_PgEiDL3qvax1oDajbfFUa9UcVayOPrP-rAqR8");'></div>
<div>
<p class="text-lg font-bold text-background-dark group-hover:text-primary transition-colors">AI Workshop Series</p>
<p class="text-sm text-background-dark/60 mt-1">Hands-on workshop series on artificial intelligence and machine learning.</p>
</div>
</div>
<div class="flex flex-col gap-4 group">
<div class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-lg overflow-hidden transform group-hover:scale-105 transition-transform duration-300" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCEfH6TiebicZ7BR_X70flA2IKCaCphnzosgDbp7L1RP_0shoIWv840wdSrf40M3JXtEWSa8rmBlAqgzl-8lvh5Bnq5aVWmTptHYmrl6hlZ49hPGYupfv-yFAID1Wv6JToGPrsYlvQateCuHLsmhG5NdEVmv5dYJmgEHSmhqpcC0KjYo1EXSXquGFViwCdo_wj36RF_f83NHJsYZ5a5F4e979zD_iiaZMK-rHmsHV_zomhHurf3CgigD379nmkbEXR50g6s_V_twzA");'></div>
<div>
<p class="text-lg font-bold text-background-dark group-hover:text-primary transition-colors">Cybersecurity Summit</p>
<p class="text-sm text-background-dark/60 mt-1">Summit on cybersecurity trends and best practices.</p>
</div>
</div>
<div class="flex flex-col gap-4 group">
<div class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-lg overflow-hidden transform group-hover:scale-105 transition-transform duration-300" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBuYX_LDO_2kr1sO14rM4s7AdYLLnsLqre2iirkq2XqXE1Z62jqewulvIQ-FyPR-Jiif5kgHB5ABcKZNgH2YUy9Q0xTSba8Ffxf_cajsLmiNxxS6f8TvydHaWxAQHAww6VaLQQ7cecB8A_0XvAgaCD3WNqnbxnBF89AnvBt8LE2Zddz3q-6qnCsesOgXcKMjTylvcYXYYbbDK7ttimlId-w1n30L8mF8VAUUlLIpOB3rzj2J2tjvxX587rOzew0kzJo2VwhzqUC9xM");'></div>
<div>
<p class="text-lg font-bold text-background-dark group-hover:text-primary transition-colors">Data Science Symposium</p>
<p class="text-sm text-background-dark/60 mt-1">Symposium on the latest advancements in data science.</p>
</div>
</div>
<div class="flex flex-col gap-4 group">
<div class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-lg overflow-hidden transform group-hover:scale-105 transition-transform duration-300" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuC-qrkREB5IT3wG-21NcTZ5srH2Pdz3ybNGi8MOTpTIkxcnJRKfAotiqWFglLWxOf3Y4omgsfv86J7U8WaVV0pZNFdOr40lv3XQKu9ipLAxQi2jh0RcfoGlHxAdMc1JU6JPh7HWAMH6R0xJpty_Yb8ek5f1bXlWofyGa2a4XpuHcxMvvwi-kTJcZ08OxF3Xv_B1NoioHmJ4wMUjRSaHzXpVW4KEapn4M-FJ66NnOjf3gMHsAO7BvnRadhKVLMJ8Igf8vr8zVY5zhkY");'></div>
<div>
<p class="text-lg font-bold text-background-dark group-hover:text-primary transition-colors">Software Engineering Showcase</p>
<p class="text-sm text-background-dark/60 mt-1">Showcase of student projects in software engineering.</p>
</div>
</div>
<div class="flex flex-col gap-4 group">
<div class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-lg overflow-hidden transform group-hover:scale-105 transition-transform duration-300" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBEeile6n4I7KmtHqCAM9KJtyWUGPzOTvACk1hZH6H1Ga9ZZpiHScr6QYoBEFalxSDllB5br758rYlGnkT8As0JBU8r1ngMXmcrXvvc-cpV5nsCqdPMXRScm3IppEnfXAXe-0XZ-NsZfaEBp2Nl3Fp8ULhrNCkC7U6UW2hbSFupQEXk0BHgrcPwZCMP6byD_8gFyK4hhaMcvgYDUPFj0aIcTuiW4SalqzW8YSDHhMAYs7T1ShXlE8uF9Nr66gIwVQuxM5gMGz_SPZU");'></div>
<div>
<p class="text-lg font-bold text-background-dark group-hover:text-primary transition-colors">IT Career Fair</p>
<p class="text-sm text-background-dark/60 mt-1">Career fair connecting IT students with potential employers.</p>
</div>
</div>
</div>
</div>

<div class="flex items-center justify-center pt-16 px-4 sm:px-6 lg:px-8">
<nav class="flex items-center gap-2">
<a class="flex size-10 items-center justify-center rounded text-background-dark/60 hover:bg-primary/20 transition-colors" href="#">
<svg fill="currentColor" height="18px" viewBox="0 0 256 256" width="18px" xmlns="http://www.w3.org/2000/svg">
<path d="M165.66,202.34a8,8,0,0,1-11.32,11.32l-80-80a8,8,0,0,1,0-11.32l80-80a8,8,0,0,1,11.32,11.32L91.31,128Z"></path>
</svg>
</a>
<a class="text-sm font-bold flex size-10 items-center justify-center rounded-full bg-primary text-background-dark" href="#">1</a>
<a class="text-sm font-medium flex size-10 items-center justify-center rounded-full text-background-dark hover:bg-primary/20 transition-colors" href="#">2</a>
<a class="text-sm font-medium flex size-10 items-center justify-center rounded-full text-background-dark hover:bg-primary/20 transition-colors" href="#">3</a>
<span class="text-sm font-medium flex size-10 items-center justify-center text-background-dark/60">...</span>
<a class="text-sm font-medium flex size-10 items-center justify-center rounded-full text-background-dark hover:bg-primary/20 transition-colors" href="#">10</a>
<a class="flex size-10 items-center justify-center rounded text-background-dark/60 hover:bg-primary/20 transition-colors" href="#">
<svg fill="currentColor" height="18px" viewBox="0 0 256 256" width="18px" xmlns="http://www.w3.org/2000/svg">
<path d="M181.66,133.66l-80,80a8,8,0,0,1-11.32-11.32L164.69,128,90.34,53.66a8,8,0,0,1,11.32-11.32l80,80A8,8,0,0,1,181.66,133.66Z"></path>
</svg>
</a>
</nav>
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

            // --- Dropdown Click/Outside Click Logic (เกี่ยวกับแผนก) ---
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

            // --- NEW: Profile Dropdown Click/Outside Click Logic (ที่ถูกเพิ่มเข้ามา) ---
            const profileButtonTH = document.getElementById('profile-button-th');
            const profileMenuTH = document.getElementById('profile-menu-th');
            const profileContainerTH = document.getElementById('profile-dropdown-th');
            
            if (profileButtonTH) {
                profileButtonTH.addEventListener('click', function(event) {
                    event.stopPropagation(); 
                    profileMenuTH.classList.toggle('hidden');
                    profileMenuTH.classList.toggle('open');
                });

                document.addEventListener('click', function(event) {
                    if (profileMenuTH.classList.contains('open') && !profileContainerTH.contains(event.target)) {
                        profileMenuTH.classList.add('hidden');
                        profileMenuTH.classList.remove('open');
                    }
                });
            }
        });
    </script>

</body>
</html>