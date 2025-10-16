<?php
// index_TH.php (หน้าแรกสาธารณะ)
session_start();
require_once 'config.php'; // ถ้ามี config.php (หรือตาม path ที่ถูกต้อง)

// *** ตรวจสอบว่าผู้ใช้ล็อกอินอยู่แล้วหรือไม่ ***
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    // ถ้าล็อกอินแล้ว ให้ส่งไปหน้า Admin ทันที
    header("Location: index_TH_AD.php");
    exit;
}

// ถ้ายังไม่ได้ล็อกอิน ให้แสดงเนื้อหา HTML สาธารณะต่อไป
?>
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

        <main class="flex-1 pt-[64px]">
            <section class="relative h-[710px] w-full overflow-hidden">
                <div id="hero-slider" class="flex h-full w-full transition-transform duration-1000 ease-in-out">
                    <div class="w-full flex-shrink-0 bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuC7kAo95-HFvZi1QRmBqH00P-vHXW8TDTIl2FYtg9kEOkYqjUu5aOBJqa2JqWFLtzxa59KatsRaPNbEH_ABV-rHmttx4IgBimSsO0waaBGSAG1_CQk9ar7UY-pbnSx11iXzD4jB88Za6wv5pfJfPOebFMBOjcikUbpJo5eWAp8W85GIWO6gjTHxy8d6_eCZPY3_zo4cUEUi57giuDs2d0RpPlwIO3wOEAzaXa43rEObq-IL9RRKahyG5Uk-ZyQi8mPrw-QGUahIYao");'></div>
                    <div class="w-full flex-shrink-0 bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCnwetd68akx0fnXKRVhy6T26w85sTihGYZcegIgQFc6vrapHxetWrmwhkIHLy5QWANp0YeqgoTsJa10N0CTInqPv6bXVmy8bUnA91G1dspX0VTEwp5oZopAvnnJQFmkz5pABK4jJBOf4mZzbAPhN3UTLUiyDUXB9Lb9B7YhIMZS2kFn8Gbg9un_m9U7p_uIbXHpqWOkmsu0IOtMU-KyLgV2elygDuXW723WQFAfyLyALI7J3AC_lRBvU0yl-vV4LbMYlkJUhgEURw");'></div>
                    <div class="w-full flex-shrink-0 bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuB9599y2vMewFH6DtCnSf2bP7yJGe3G8yA4QjYM-_KzW0tOYNzsYtxyJdjKlwmQDoEC-ERJYbwVAGz0bK3xmwygVw66S3FRlwhrbHJs8BxE8lwx5F0F7Cvm34TI_Gxx7y0ESeKlcfMsF_nqLD4khieDeq_p5FIlk0UGLNUMW9aorqkN4LVtNke7Y-yu0UxNzG_vTZOdz1O4rkhX0xsszhHGKA9yI6lPM_NqfbXJPDY8YZisGucEwqzN-aARTj_M6X5min0yzVOw3QM");'></div>
                    <div class="w-full flex-shrink-0 bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuD9w0p0N_g_r52e_0o_2Lg_z3_8d1g9g1f3B9f4N_j2H_k8k_j1L_m_5_w2g_y4I_s_u2j0N_q_u4o_s_p3D_s_w8y_f_s_m_g_j_i_n_l_k_f_e_d_c_b_a_y_x_w_v_u_t_s_r_q_p_o_n_m_l_k_j_i_h_g_f_e_d_c_b_a_y_x_w_v_u_t_s_r_q_p_o_n_m_l_k_j_i_h_g_f_e_d_c_b_a_y_x_w_v_u_t_s_r_q_p_o_n_m_l_k_j_i_h_g_f_e_d_c_b_a");'></div>
                    <div class="w-full flex-shrink-0 bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBlbj9wqU3wdtfPUSQcSEmkTnLZWtGwYT8U9tY-zrJidQlHKMthsTNuaVKUDsH0i9t_JFnDY-NvQvDeDygoXf0lugZwL8ROr3CMIM6K_3jy8hicNS-8ptjF_k0_wBKBHedMfJChjseKZRKnMs9jLySoAMUkbxuZec3d5h7e1F89YOkjf_lpnU55BL1V4bBzcU23XNh5mioaUHDN5fe6VKnAcy3qZ2metfGxuYYXpN2bM2vKmk8tE69cFeZyQSvsSVxyyqqMMk6viAI");'></div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-background-dark/90 to-background-dark/40"></div>
                <div id="slider-indicators" class="absolute bottom-8 left-1/2 -translate-x-1/2 z-20 flex items-center space-x-3">
                </div>
            </section>

            <section class="py-12 md:py-20 px-4 bg-background-light">
                <div class="w-full">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center max-w-7xl mx-auto">
                        <div class="p-6">
                            <h4 class="text-xl font-bold text-text-light">สร้างสรรค์นวัตกรรม</h4>
                            <p class="mt-2 text-text-light/80">มุ่งมั่นสร้างสรรค์นวัตกรรมและเทคโนโลยีที่ตอบโจทย์อนาคต</p>
                            <div class="mx-auto mt-4 w-24 h-1 bg-secondary rounded-full"></div>
                        </div>
                        <div class="p-6">
                            <h4 class="text-xl font-bold text-text-light">พัฒนาอย่างยั่งยืน</h4>
                            <p class="mt-2 text-text-light/80">พัฒนาบุคลากรและองค์ความรู้เพื่อการเติบโตอย่างยั่งยืน</p>
                            <div class="mx-auto mt-4 w-24 h-1 bg-primary rounded-full"></div>
                        </div>
                        <div class="p-6">
                            <h4 class="text-xl font-bold text-text-light">รับใช้สังคม</h4>
                            <p class="mt-2 text-text-light/80">นำความรู้และเทคโนโลยีไปประยุกต์ใช้เพื่อพัฒนาสังคม</p>
                            <div class="mx-auto mt-4 w-24 h-1 bg-secondary/50 rounded-full"></div>
                        </div>
                    </div>
                </div>
            </section>
            
            <section class="py-12 md:py-20 px-4 bg-background-light">
                <div class="w-full">
                    <h3 class="text-3xl font-bold text-center text-primary mb-10">ค้นหาหลักสูตร</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-5xl mx-auto">
                        <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-shadow duration-300 flex flex-col border border-gray-200">
                            <img alt="ระดับประกาศนียบัตรวิชาชีพ (ปวช.)" class="w-full h-60 object-cover rounded-t-xl" src="../Photoindex/ดีไซน์ที่ยังไม่ได้ตั้งชื่อ (1).png"/>
                            <div class="p-6 flex flex-col flex-grow">
                                <h4 class="text-lg font-bold text-text-light mb-2">ระดับประกาศนียบัตรวิชาชีพ (ปวช.)</h4>
                                <p class="text-sm text-text-light/80 mb-4 flex-grow">หลักสูตรสำหรับผู้สำเร็จการศึกษาระดับมัธยมต้น</p>
                                <a class="text-primary font-semibold hover:underline mt-auto" href="#">ดูหลักสูตร</a>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-shadow duration-300 flex flex-col border border-gray-200">
                            <img alt="ระดับประกาศนียบัตรวิชาชีพชั้นสูง (ปวส.)" class="w-full h-60 object-cover rounded-t-xl" src="../Photoindex/ดีไซน์ที่ยังไม่ได้ตั้งชื่อ (2).png"/>
                            <div class="p-6 flex flex-col flex-grow">
                                <h4 class="text-lg font-bold text-text-light mb-2">ระดับประกาศนียบัตรวิชาชีพชั้นสูง (ปวส.)</h4>
                                <p class="text-sm text-text-light/80 mb-4 flex-grow">หลักสูตรสำหรับผู้สำเร็จการศึกษาระดับมัธยมปลาย</p>
                                <a class="text-primary font-semibold hover:underline mt-auto" href="#">ดูหลักสูตร</a>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-shadow duration-300 flex flex-col border border-gray-200">
                            <img alt="ระดับปริญญาตรีสายเทคโนโลยีหรือสายปฏิบัติการ (ทลบ)" class="w-full h-60 object-cover rounded-t-xl" src="../Photoindex/ดีไซน์ที่ยังไม่ได้ตั้งชื่อ (3).png"/>
                            <div class="p-6 flex flex-col flex-grow">
                                <h4 class="text-lg font-bold text-text-light mb-2">ระดับปริญญาตรีสายเทคโนโลยีหรือสายปฏิบัติการ (ทลบ)</h4>
                                <p class="text-sm text-text-light/80 mb-4 flex-grow">หลักสูตรสำหรับผู้สำเร็จการศึกษาระดับประกาศนียบัตรวิชาชีพชั้นสูง (ปวส.)</p>
                                <a class="text-primary font-semibold hover:underline mt-auto" href="#">ดูหลักสูตร</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="py-12 md:py-20 px-4 bg-background-light">
                <div class="w-full">
                    <h3 class="text-3xl font-bold text-center text-primary mb-10">ข่าวสารและกิจกรรม</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                            <img alt="ข่าวที่ 1" class="w-full h-48 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCnwetd68akx0fnXKRVhy6T26w85sTihGYZcegIgQFc6vrapHxetWrmwhkIHLy5QWANp0YeqgoTsJa10N0CTInqPv6bXVmy8bUnA91G1dspX0VTEwp5oZopAvnnJQFmkz5pABK4jJBOf4mZzbAPhN3UTLUiyDUXB9Lb9B7YhIMZS2kFn8Gbg9un_m9U7p_uIbXHpqWOkmsu0IOtMU-KyLgV2elygDuXW723WQFAfyLyALI7J3AC_lRBvU0yl-vV4LbMYlkJUhgEURw"/>
                            <div class="p-6">
                                <p class="text-sm text-primary font-semibold">ข่าวสาร</p>
                                <h4 class="mt-2 text-lg font-bold text-text-light">เปิดตัวศูนย์วิจัย AI แห่งใหม่</h4>
                                <p class="mt-2 text-sm text-text-light/80">คณะฯ ประกาศเปิดตัวศูนย์วิจัยปัญญาประดิษฐ์ เพื่อขับเคลื่อนนวัตกรรมและเทคโนโลยี AI</p>
                                <a class="inline-block mt-4 text-primary font-semibold hover:underline" href="#">อ่านเพิ่มเติม</a>
                            </div>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                            <img alt="กิจกรรมที่ 1" class="w-full h-48 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB9599y2vMewFH6DtCnSf2bP7yJGe3G8yA4QjYM-_KzW0tOYNzsYtxyJdjKlwmQDoEC-ERJYbwVAGz0bK3xmwygVw66S3FRlwhrbHJs8BxE8lwx5F0F7Cvm34TI_Gxx7y0ESeKlcfMsF_nqLD4khieDeq_p5FIlk0UGLNUMW9aorqkN4LVtNke7Y-yu0UxNzG_vTZOdz1O4rkhX0xsszhHGKA9yI6lPM_NqfbXJPDY8YZisGucEwqzN-aARTj_M6X5min0yzVOw3QM"/>
                            <div class="p-6">
                                <p class="text-sm text-primary font-semibold">กิจกรรม</p>
                                <h4 class="mt-2 text-lg font-bold text-text-light">งานประชุมสุดยอดนวัตกรรมเทคโนโลยี 2567</h4>
                                <p class="mt-2 text-sm text-text-light/80">ขอเชิญร่วมงานประชุมประจำปี พร้อมฟังบรรยายจากผู้เชี่ยวชาญและกิจกรรมมากมาย</p>
                                <a class="inline-block mt-4 text-primary font-semibold hover:underline" href="#">อ่านเพิ่มเติม</a>
                            </div>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                            <img alt="ข่าวที่ 2" class="w-full h-48 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD9w0p0N_g_r52e_0o_2Lg_z3_8d1g9g1f3B9f4N_j2H_k8k_j1L_m_5_w2g_y4I_s_u2j0N_q_u4o_s_p3D_s_w8y_f_s_m_g_j_i_n_l_k_f_e_d_c_b_a_y_x_w_v_u_t_s_r_q_p_o_n_m_l_k_j_i_h_g_f_e_d_c_b_a_y_x_w_v_u_t_s_r_q_p_o_n_m_l_k_j_i_h_g_f_e_d_c_b_a_y_x_w_v_u_t_s_r_q_p_o_n_m_l_k_j_i_h_g_f_e_d_c_b_a"/>
                            <div class="p-6">
                                <p class="text-sm text-primary font-semibold">ข่าวสาร</p>
                                <h4 class="mt-2 text-lg font-bold text-text-light">นักศึกษาคว้ารางวัลการแข่งขันเขียนโปรแกรมระดับชาติ</h4>
                                <p class="mt-2 text-sm text-text-light/80">ทีมนักศึกษาจากคณะฯ ได้รับรางวัลชนะเลิศจากการแข่งขันพัฒนาซอฟต์แวร์ระดับประเทศ</p>
                                <a class="inline-block mt-4 text-primary font-semibold hover:underline" href="#">อ่านเพิ่มเติม</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="py-12 md:py-20 px-4 bg-primary/10">
                <div class="w-full text-center">
                    <h3 class="text-3xl font-bold text-primary mb-4">นักเรียนนักศึกษาของเราประสบความสำเร็จในการทำงาน</h3>
                    <p class="text-xl text-text-light/80 max-w-3xl mx-auto mb-10">
                        ข้อมูลบ่งชี้ว่านักเรียนนักศึกษาที่จบไปมีงานทำสูงถึง 95% และส่วนใหญ่อยู่ในสายงานที่เกี่ยวข้องกับโปรแกรมเมอร์และพัฒนาซอฟต์แวร์
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                        <div class="p-6 bg-white rounded-xl shadow-lg border-t-4 border-primary">
                            <p class="text-5xl font-extrabold text-primary">95%</p>
                            <p class="mt-3 text-lg font-semibold">มีงานทำภายใน 6 เดือน</p>
                        </div>
                        <div class="p-6 bg-white rounded-xl shadow-lg border-t-4 border-primary">
                            <p class="text-5xl font-extrabold text-primary">80%</p>
                            <p class="mt-3 text-lg font-semibold">ทำงานตรงสาย/เกี่ยวข้อง</p>
                        </div>
                        <div class="p-6 bg-white rounded-xl shadow-lg border-t-4 border-primary">
                            <p class="text-5xl font-extrabold text-primary">40K+</p>
                            <p class="mt-3 text-lg font-semibold">รายได้เฉลี่ย (เริ่มต้น)</p>
                        </div>
                    </div>
                </div>
            </section>
            
            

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

        // Slideshow logic
        const slider = document.getElementById('hero-slider');
        const slides = slider.children;
        const totalSlides = slides.length;
        const indicatorsContainer = document.getElementById('slider-indicators');
        let currentIndex = 0;
        const slideInterval = 6000; // 6 seconds

        // Create indicator dots dynamically
        for (let i = 0; i < totalSlides; i++) {
            const button = document.createElement('button');
            button.className = `h-2.5 w-2.5 rounded-full transition-colors duration-300 ${i === 0 ? 'bg-secondary' : 'bg-white/40 hover:bg-secondary/75'}`;
            button.dataset.index = i;
            indicatorsContainer.appendChild(button);
        }

        const indicators = indicatorsContainer.children;

        // Function to move to the next slide
        function nextSlide() {
            currentIndex = (currentIndex + 1) % totalSlides;
            updateSlider();
        }

        // Function to update the slider and indicators
        function updateSlider() {
            const offset = -currentIndex * 100;
            slider.style.transform = `translateX(${offset}%)`;

            // Update indicator dots
            for (let i = 0; i < totalSlides; i++) {
                if (i === currentIndex) {
                    indicators[i].classList.add('bg-secondary');
                    indicators[i].classList.remove('bg-white/40', 'hover:bg-secondary/75');
                } else {
                    indicators[i].classList.add('bg-white/40', 'hover:bg-secondary/75');
                    indicators[i].classList.remove('bg-secondary');
                }
            }
        }

        // Event listeners for indicator dots
        for (let i = 0; i < indicators.length; i++) {
            indicators[i].addEventListener('click', function() {
                currentIndex = parseInt(this.dataset.index);
                updateSlider();
                // Reset the auto-scroll timer when a dot is clicked
                resetInterval();
            });
        }

        // Auto-scroll functionality
        let intervalId = setInterval(nextSlide, slideInterval);

        function resetInterval() {
            clearInterval(intervalId);
            intervalId = setInterval(nextSlide, slideInterval);
        }

        // --- Dropdown Click/Outside Click Logic (New) ---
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
        
        // --- NEW: Profile Dropdown Click/Outside Click Logic ---
        const profileButtonTH = document.getElementById('profile-button-th');
        const profileMenuTH = document.getElementById('profile-menu-th');
        const profileContainerTH = document.getElementById('profile-dropdown-th');

        profileButtonTH.addEventListener('click', function(event) {
            event.stopPropagation(); 
            profileMenuTH.classList.toggle('hidden');
            profileMenuTH.classList.toggle('open');
        });

        document.addEventListener('click', function(event) {
            if (profileMenuTH.classList.contains('open') && !profileContainerTH.contains(event.target)) {
                profileMenuTH.classList.add('hidden');
                profileMenuTH.classList.remove('open');
    
        });
    });
    </script>

</body>
</html>