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
        /* ลบคลาส Dropdown:hover ออก และกำหนดสถานะเปิด/ปิดด้วย JS */
        .dropdown-menu {
            opacity: 0;
            transform: translateY(10px);
            transition: opacity 0.3s ease, transform 0.3s ease;
        }
        .dropdown-menu.open {
            display: block;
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
                        <span class="text-sm font-medium text-text-light/70">TH</span>
                        <label for="language-switch" class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" value="" id="language-switch" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary"></div>
                        </label>
                        <span class="text-sm font-medium text-text-light/70">EN</span>
                    </div>
                    
                    <div class="relative dropdown" id="profile-dropdown-th">
                        <button id="profile-button-th-about" class="h-10 w-10 flex items-center justify-center rounded-full bg-primary/10 text-primary hover:bg-primary/20 transition-colors duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </button>
                        <div id="profile-menu-th-about" class="dropdown-menu absolute hidden bg-background-light mt-4 py-2 w-48 rounded-lg shadow-2xl border border-gray-200 origin-top-right right-0">
                            <a class="block px-5 py-2.5 text-sm text-text-light/80 hover:bg-secondary/10 hover:text-secondary transition-colors duration-200" href="Login.html">เข้าสู่ระบบ</a>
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

        <body class="bg-background-light font-display text-[#23200f]">
<div class="flex flex-col min-h-screen">
<header class="sticky top-0 z-10 bg-background-light/80 backdrop-blur-sm border-b border-background-dark/10">
<div class="w-full px-4 sm:px-6 lg:px-8">
<div class="flex items-center justify-between h-16">
<div class="flex items-center gap-4">
<div class="w-8 h-8 text-primary">
<svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
<path d="M36.7273 44C33.9891 44 31.6043 39.8386 30.3636 33.69C29.123 39.8386 26.7382 44 24 44C21.2618 44 18.877 39.8386 17.6364 33.69C16.3957 39.8386 14.0109 44 11.2727 44C7.25611 44 4 35.0457 4 24C4 12.9543 7.25611 4 11.2727 4C14.0109 4 16.3957 8.16144 17.6364 14.31C18.877 8.16144 21.2618 4 24 4C26.7382 4 29.123 8.16144 30.3636 14.31C31.6043 8.16144 33.9891 4 36.7273 4C40.7439 4 44 12.9543 44 24C44 35.0457 40.7439 44 36.7273 44Z" fill="currentColor"></path>
</svg>
</div>
<h1 class="text-xl font-bold">Tech Innovators Institute</h1>
</div>
<nav class="hidden md:flex items-center gap-8">
<a class="text-sm font-medium hover:text-primary transition-colors" href="#">Home</a>
<a class="text-sm font-medium hover:text-primary transition-colors" href="#">หลักสูตร</a>
<a class="text-sm font-medium hover:text-primary transition-colors" href="#">การวิจัย</a>
<a class="text-sm font-medium hover:text-primary transition-colors" href="#">การทำนุบำรุงสังคม</a>
<a class="text-sm font-bold text-primary transition-colors" href="#">เกี่ยวกับเรา</a>
<button class="flex items-center justify-center rounded-full h-10 w-10 bg-background-dark/5 hover:bg-background-dark/10 transition-colors">
<svg fill="currentColor" height="20px" viewBox="0 0 256 256" width="20px" xmlns="http://www.w3.org/2000/svg">
<path d="M229.66,218.34l-50.07-50.06a88.11,88.11,0,1,0-11.31,11.31l50.06,50.07a8,8,0,0,0,11.32-11.32ZM40,112a72,72,0,1,1,72,72A72.08,72.08,0,0,1,40,112Z"></path>
</svg>
</button>
</nav>
<button class="md:hidden flex items-center justify-center rounded-md h-10 w-10 bg-background-dark/5">
<svg fill="none" height="24" stroke="currentColor" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M4 6h16M4 12h16m-7 6h7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</button>
</div>
</div>
</header>
<main class="flex-grow">
<div class="relative min-h-[40vh] md:min-h-[50vh] flex items-end bg-cover bg-center" style='background-image: linear-gradient(0deg, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0) 40%), url("https://lh3.googleusercontent.com/aida-public/AB6AXuBmU_1aIj4JsU1WBD0SOs8bma_YZczfU49HuqhDl5FfkQCEUbvVgrwBORvl1j8WrBPXWHdnHOzGoOZOvBgZ1ael1l06qrw9oHLJ8Z_IAw8C1TAHhKjYJIqup9yHdk52BtigquCmnvLU7xCNDScWwhgI6mUX3T7Ch1Rc9bvpDYJwPxSdSIXHBp8rqcNaaWfKcAVX50fWsVo7dmFA4zcd7yY9FS2D1vJYEy9uFfAdhqFF4WBY4zZhIt6Zvq0OyLPQ2bxipuUV4T2z3GM");'>
<div class="w-full px-4 sm:px-6 lg:px-8 py-12 md:py-20">
<h1 class="text-4xl md:text-6xl font-bold text-white max-w-7xl mx-auto">เกี่ยวกับคณะ</h1>
</div>
</div>
<div class="w-full px-4 sm:px-6 lg:px-8 py-16">
<div class="max-w-4xl mx-auto grid gap-12">
<section>
<h2 class="text-2xl md:text-3xl font-bold mb-4 border-l-4 border-primary pl-4">ประวัติคราวๆ</h2>
<p class="text-base md:text-lg leading-relaxed text-background-dark/80">
              คณะเทคโนโลยีสารสนเทศเลซียนสู่สารสนเทศ ก่อตั้งขึ้นในปี พ.ศ. 2545 เพื่อตอบสนองความต้องการของสังคมไทยในยุคไวรัส 4.0 และเพื่อสร้างกำลังบุคลากรทางเทคโนโลยีสารสนเทศในอนาคตในอุตสาหกรรมและระดับอุตสาหกรรม
            </p>
</section>
<section>
<h2 class="text-2xl md:text-3xl font-bold mb-4 border-l-4 border-primary pl-4">วิสัยทัศน์และพันธกิจ</h2>
<p class="text-base md:text-lg leading-relaxed text-background-dark/80">
              มุ่งมุ่งสร้างบุคลากรทางเทคโนโลยีสารสนเทศและนวัตกรรมให้มีความเชี่ยวชาญในระดับชั้นนำและสร้างบุคลากรทางเทคโนโลยีสารสนเทศให้มีความสามารถในระดับสากลและมีความเข้มแข็งในระดับสากลและนานาชาติระดับ
            </p>
</section>
<section>
<h2 class="text-2xl md:text-3xl font-bold mb-4 border-l-4 border-primary pl-4">โครงสร้างองค์กร</h2>
<div class="w-full aspect-[4/3] rounded-lg overflow-hidden shadow-lg">
<div class="w-full h-full bg-center bg-no-repeat bg-cover" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDN3xJx1nwX3y9W7_RTtOzTtEZ1Z4JbF1oZhg7XlZZyH5lBLlEVMTDP_W00B3aXwvco_go-Shl2IyLgZ9j3-ivIlILk4E9Q1gMzN9F-Z34Ah4aOvHjU3xscjXvSrTWACHrlUrfFE74EFENS108Pf8ZgRq0HGEUblMN1Zzh0KL4-9WfpQCgQ0ele7KhZpH3owipCKqm3DprMGuatYPTj0t8bTnKLzm7B-GUfPcopn-fme0ji7dcaxZ1rYctmCdr2jTiPQGGq8tF4PXk");'></div>
</div>
</section>
<section>
<h2 class="text-2xl md:text-3xl font-bold mb-4 border-l-4 border-primary pl-4">สารจากคณบดี</h2>
<p class="text-base md:text-lg leading-relaxed text-background-dark/80">
              เรามุ่งมั่นคงให้คณะเราเป็นที่พัฒนาบุคลากรในสาขาเทคโนโลยีให้มีความรู้ความสามารถและมีความสามารถในระดับสากลและนานาชาติระดับ
            </p>
</section>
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
        // Language switch logic
        const languageSwitch = document.getElementById('language-switch');
        const thLabel = document.querySelector('label[for="language-switch"]').previousElementSibling;
        const enLabel = document.querySelector('label[for="language-switch"]').nextElementSibling;

        // Initial state (TH is active by default)
        thLabel.classList.add('text-primary', 'dark:text-secondary');
        enLabel.classList.remove('text-primary', 'dark:text-secondary');

        languageSwitch.addEventListener('change', function() {
            if (this.checked) {
                // Switch is ON (EN) - สลับไปหน้า EN
                enLabel.classList.add('text-primary', 'dark:text-secondary');
                thLabel.classList.remove('text-primary', 'dark:text-secondary');
                console.log('Language changed to English (EN)');
                window.location.href = 'index_EN.html'; 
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

        dropdownButtonTH.addEventListener('click', function(event) {
            event.stopPropagation(); // หยุดการแพร่กระจายของอีเวนต์ เพื่อไม่ให้โดน document click ปิดทันที
            dropdownMenuTH.classList.toggle('hidden');
            dropdownMenuTH.classList.toggle('open');
        });

        // Event listener สำหรับการคลิกนอกพื้นที่ (Outside click)
        document.addEventListener('click', function(event) {
            // ถ้าคลิกนอกพื้นที่ dropdown container และเมนูยังเปิดอยู่ ให้ปิดเมนู
            if (dropdownMenuTH.classList.contains('open') && !dropdownContainerTH.contains(event.target)) {
                dropdownMenuTH.classList.add('hidden');
                dropdownMenuTH.classList.remove('open');
            }
        });
        
        // --- NEW: Profile Dropdown Click/Outside Click Logic (ที่ถูกเพิ่มเข้ามา) ---
        const profileButtonTHAbout = document.getElementById('profile-button-th-about');
        const profileMenuTHAbout = document.getElementById('profile-menu-th-about');
        const profileContainerTHAbout = document.getElementById('profile-dropdown-th');

        if (profileButtonTHAbout) {
            profileButtonTHAbout.addEventListener('click', function(event) {
                event.stopPropagation(); 
                profileMenuTHAbout.classList.toggle('hidden');
                profileMenuTHAbout.classList.toggle('open');
            });

            document.addEventListener('click', function(event) {
                if (profileMenuTHAbout.classList.contains('open') && !profileContainerTHAbout.contains(event.target)) {
                    profileMenuTHAbout.classList.add('hidden');
                    profileMenuTHAbout.classList.remove('open');
                }
            });
        }
    });
    </script>
</body>
