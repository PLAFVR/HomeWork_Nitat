<!DOCTYPE html>
<html lang="th" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyWeb</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'Kanit', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0f7ff',
                            100: '#e0effe',
                            500: '#0284c7',
                            600: '#0284c7',
                            700: '#0369a1',
                            900: '#0c4a6e',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .nav-active {
            color: #0284c7;
            border-bottom: 2px solid #0284c7;
            font-weight: 600;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="h-full text-slate-800 flex flex-col font-sans">

    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-3 cursor-pointer" onclick="switchTab('home')">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-sky-500 to-indigo-600 flex items-center justify-center text-white font-bold text-xl shadow-md shadow-sky-500/20">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div>
                        <span class="text-lg font-bold text-slate-900 tracking-tight">MyWeb</span>
                        <span class="hidden sm:inline-block text-xs bg-sky-100 text-sky-800 px-2 py-0.5 rounded-full font-medium ml-2">Pannawat</span>
                    </div>
                </div>

                <!-- Desktop Navigation Tabs -->
                <nav class="hidden md:flex space-x-8 h-full">
                    <button onclick="switchTab('home')" id="nav-home" class="nav-link nav-active inline-flex items-center px-1 pt-1 text-sm font-medium transition-colors hover:text-sky-600">
                        <i class="fa-solid fa-house mr-2 text-xs"></i> หน้าหลัก (Home)
                    </button>
                    <button onclick="switchTab('bio')" id="nav-bio" class="nav-link inline-flex items-center px-1 pt-1 text-sm font-medium text-slate-500 transition-colors hover:text-sky-600">
                        <i class="fa-solid fa-user mr-2 text-xs"></i> ประวัติส่วนตัว (Bio)
                    </button>
                    <button onclick="switchTab('assignment')" id="nav-assignment" class="nav-link inline-flex items-center px-1 pt-1 text-sm font-medium text-slate-500 transition-colors hover:text-sky-600">
                        <i class="fa-solid fa-book-bookmark mr-2 text-xs"></i> ส่งงาน & การบ้าน (Assignment)
                    </button>
                </nav>

                <nav class="hidden md:flex space-x-8 h-full">
                    <button class="nav-link inline-flex items-center px-1 pt-1 text-sm font-medium text-slate-500 transition-colors hover:text-sky-600">
                        <i class="fa-solid fa-book mr-2 text-xs"></i><a href="https://github.com/PLAFVR/WebPro_Ass2">GIT HUB</a>
                    </button>
                </nav>

                <!-- Mobile menu button -->
                <div class="flex items-center md:hidden">
                    <button id="mobile-menu-btn" onclick="toggleMobileMenu()" class="p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 pt-2 pb-4 space-y-1">
            <button onclick="switchTab('home')" class="w-full text-left block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:bg-slate-100 hover:text-sky-600">
                <i class="fa-solid fa-house mr-2"></i> หน้าหลัก (Home)
            </button>
            <button onclick="switchTab('bio')" class="w-full text-left block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:bg-slate-100 hover:text-sky-600">
                <i class="fa-solid fa-user mr-2"></i> ประวัติส่วนตัว (Bio)
            </button>
            <button onclick="switchTab('assignment')" class="w-full text-left block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:bg-slate-100 hover:text-sky-600">
                <i class="fa-solid fa-book-bookmark mr-2"></i> ส่งงาน & การบ้าน (Assignment)
            </button>
        </div>
    </header>

    <!-- Main Container -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- ================= SECTION 1: HOME ================= -->
        <section id="section-home" class="tab-content active space-y-10">
            <!-- Hero Banner -->
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-sky-950 to-slate-900 text-white p-8 sm:p-12 shadow-xl">
                <div class="absolute -top-24 -right-24 w-96 h-96 bg-sky-500/20 rounded-full blur-3xl"></div>
                <div class="relative z-10 max-w-2xl space-y-4">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-sky-300 text-xs font-semibold tracking-wide backdrop-blur-sm border border-white/10">
                        <i class="fa-solid fa-rocket"></i> พอร์ตโฟลิโอ & แหล่งรวบรวมงานส่ง
                    </div>
                    <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                        ยินดีต้อนรับสู่เว็บส่วนตัว
                    </h1>
                    <p class="text-slate-300 text-base sm:text-lg leading-relaxed">
                        ประวัติการศึกษา ทักษะความสามารถ และรายการชิ้นงานการบ้านที่ส่งในรายวิชา เทคโนโลยีสารสนเทศและการพัฒนาเว็บ
                    </p>
                    <div class="pt-4 flex flex-wrap gap-4">
                        <button onclick="switchTab('assignment')" class="px-6 py-3 rounded-xl bg-sky-500 hover:bg-sky-400 text-white font-semibold transition-all shadow-lg shadow-sky-500/30 flex items-center gap-2">
                            <i class="fa-solid fa-folder-open"></i> ดูงานที่ส่งทั้งหมด
                        </button>
                        <button onclick="switchTab('bio')" class="px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/20 font-semibold backdrop-blur-sm transition-all flex items-center gap-2">
                            <i class="fa-solid fa-id-card"></i> อ่านประวัติผู้จัดทำ
                        </button>
                    </div>
                </div>
            </div>

            <!-- Features Cards Grid (Penguin UI Component Design) -->
            <div>
                <h2 class="text-xl font-bold text-slate-900 mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-cubes text-sky-500"></i> ภาพรวมระบบและองค์ประกอบ
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Card 1 -->
                    <div class="p-6 bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all group">
                        <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-user-gear"></i>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800 mb-2">ประวัติและทักษะ (Bio)</h3>
                    </div>

                    <!-- Card 2 -->
                    <div class="p-6 bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all group">
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-list-check"></i>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800 mb-2">งานและแบบฝึกหัด (Assignments)</h3>
                    </div>

                    <!-- Card 3 -->
                    <div class="p-6 bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all group">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800 mb-2">สรุปผลการเรียน (Grade Summary)</h3>
                    </div>
                </div>
            </div>

        </section>

        <!-- ================= SECTION 2: BIO ================= -->
        <section id="section-bio" class="tab-content space-y-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column: Profile Card -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm sticky top-24">
                        <div class="text-center">
                            <div class="relative inline-block mb-4">
                                <img src="image/Profile.jpg" 
                                     alt="Profile Picture" 
                                     class="w-32 h-32 rounded-full object-cover border-4 border-slate-100 shadow-md mx-auto"
                                     onerror="this.src='https://placehold.co/200x200/0284c7/ffffff?text=Student'">
                                <span class="absolute bottom-1 right-1 w-5 h-5 bg-emerald-500 border-2 border-white rounded-full"></span>
                            </div>
                            <h2 class="text-xl font-bold text-slate-900">นายปัณณวัฒน์ อัญชลิสังกาศ</h2>
                            <p class="text-sm text-slate-500 mb-4">นักศึกษาสาขาเทคโนโลยีสารสนเทศ</p>
                            <div class="inline-flex items-center px-3 py-1 bg-sky-50 text-sky-700 text-xs font-semibold rounded-full border border-sky-200">
                                รหัสนักศึกษา: 6814421013
                            </div>
                        </div>

                        <hr class="my-6 border-slate-100">

                        <div class="space-y-3 text-sm">
                            <div class="flex items-center gap-3 text-slate-600">
                                <i class="fa-solid fa-envelope w-5 text-sky-500 text-center"></i>
                                <span>pan.kub.pan@gmail.com</span>
                            </div>
                            <div class="flex items-center gap-3 text-slate-600">
                                <i class="fa-solid fa-phone w-5 text-sky-500 text-center"></i>
                                <span>0656845475</span>
                            </div>
                            <div class="flex items-center gap-3 text-slate-600">
                                <i class="fa-solid fa-location-dot w-5 text-sky-500 text-center"></i>
                                <span>จันทบุรี ,ประเทศไทย</span>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Right Column: Info, Skills & Education -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- About Me -->
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-slate-900 mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-user-astronaut text-sky-500"></i> เกี่ยวกับฉัน (About Me)
                        </h3>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            สวัสดีครับ ผมเป็นนักศึกษาสาขาเทคโนโลยีสารสนเทศที่มีความสนใจอย่างแรงกล้าในการพัฒนา Web Application และ UI/UX Design ชอบเรียนรู้เทคโนโลยีใหม่ๆ มีประสิทธิภาพ และใช้งานง่ายด้วยดีไซน์ทันสมัย
                        </p>
                    </div>

                    <!-- Education Background Timeline -->
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                            <i class="fa-solid fa-graduation-cap text-sky-500"></i> ประวัติการศึกษา (Education)
                        </h3>
                        <div class="relative border-l-2 border-slate-200 ml-3 space-y-6">
                            <!-- item 1 -->
                            <div class="ml-6 relative">
                                <span class="absolute -left-[31px] top-1 w-4 h-4 rounded-full bg-sky-500 border-4 border-white shadow"></span>
                                <span class="text-xs font-semibold text-sky-600 bg-sky-50 px-2 py-0.5 rounded">2023 - ปัจจุบัน</span>
                                <h4 class="text-base font-bold text-slate-800 mt-1">ปริญญาตรี วิทยาศาสตรบัณฑิต (เทคโนโลยีสารสนเทศ)</h4>
                                <p class="text-sm text-slate-500">มหาวิทยาลัยราชภัฎรำไพพรรณี • เกรดเฉลี่ยสะสม 3.97</p>
                            </div>
                            <!-- item 2 -->
                            <div class="ml-6 relative">
                                <span class="absolute -left-[31px] top-1 w-4 h-4 rounded-full bg-slate-300 border-4 border-white"></span>
                                <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">2017 - 2022</span>
                                <h4 class="text-base font-bold text-slate-800 mt-1">อาชีวะศึกษา</h4>
                                <p class="text-sm text-slate-500">วิทยาลัยเทคนิคจันทบุรี</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 3: ASSIGNMENT ================= -->
        <section id="section-assignment" class="tab-content space-y-8">
            
            <!-- Assignment Cards List (Penguin UI list/card layout) -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">รายการงานและภารกิจประจำวิชา</h2>
                        <p class="text-xs text-slate-500">รายวิชา INT201 Web Technology Architecture</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-slate-500">ตัวกรอง:</span>
                        <select class="text-xs border border-slate-200 rounded-lg px-3 py-1.5 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-sky-500">
                            <option>ทั้งหมด</option>
                            <option>เสร็จสิ้นแล้ว</option>
                            <option>กำลังดำเนินการ</option>
                        </select>
                    </div>
                </div>

                <!-- Assignment Items Container -->
                <div class="divide-y divide-slate-100">
                    
                    <!-- Item 1 -->
                    <div class="p-6 hover:bg-slate-50/80 transition flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center font-bold text-sm flex-shrink-0">
                                HW1
                            </div>
                            <div class="space-y-1">
                                <div class="flex items-center gap-3 flex-wrap">
                                    <h3 class="font-bold text-slate-800 text-base">Assignment 1: HTML5 Semantics & Basic Styling</h3>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                        ตรวจแล้ว (10/10)
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500">กำหนดส่ง: 15 มกราคม 2026 • ส่งเมื่อ: 14 มกราคม 2026</p>
                                <p class="text-sm text-slate-600">การสร้างโครงสร้างเว็บไซต์ด้วย HTML5 และการจัดสไตล์พื้นฐานด้วย CSS Flexbox</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 self-end md:self-center">
                            <button onclick="viewDetail('Assignment 1')" class="px-3 py-1.5 text-xs font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition flex items-center gap-1">
                                <i class="fa-regular fa-eye"></i> ดูงาน
                            </button>
                            <button onclick="downloadFile('Assignment_1_Code.zip')" class="px-3 py-1.5 text-xs font-medium text-sky-700 bg-sky-50 hover:bg-sky-100 rounded-lg transition flex items-center gap-1">
                                <i class="fa-solid fa-download"></i> ดาวน์โหลด
                            </button>
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div class="p-6 hover:bg-slate-50/80 transition flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm flex-shrink-0">
                                HW2
                            </div>
                            <div class="space-y-1">
                                <div class="flex items-center gap-3 flex-wrap">
                                    <h3 class="font-bold text-slate-800 text-base">Assignment 2: JavaScript DOM Manipulation & Dynamic Form</h3>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                        ตรวจแล้ว (20/20)
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500">กำหนดส่ง: 30 มกราคม 2026 • ส่งเมื่อ: 29 มกราคม 2026</p>
                                <p class="text-sm text-slate-600">การเขียน JavaScript ควบคุมการทำงานของหน้าเว็บ และการตรวจสอบข้อมูลในแบบฟอร์ม</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 self-end md:self-center">
                            <button onclick="viewDetail('Assignment 2')" class="px-3 py-1.5 text-xs font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition flex items-center gap-1">
                                <i class="fa-regular fa-eye"></i> ดูงาน
                            </button>
                            <button onclick="downloadFile('Assignment_2_JS.zip')" class="px-3 py-1.5 text-xs font-medium text-sky-700 bg-sky-50 hover:bg-sky-100 rounded-lg transition flex items-center gap-1">
                                <i class="fa-solid fa-download"></i> ดาวน์โหลด
                            </button>
                        </div>
                    </div>

                    <!-- Item 3 -->
                    <div class="p-6 hover:bg-slate-50/80 transition flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-sm flex-shrink-0">
                                HW3
                            </div>
                            <div class="space-y-1">
                                <div class="flex items-center gap-3 flex-wrap">
                                    <h3 class="font-bold text-slate-800 text-base">Assignment 3: Responsive Multi-Page Web with Penguin UI & Tailwind</h3>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                        รอตรวจผลงาน
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500">กำหนดส่ง: 18 กุมภาพันธ์ 2026 • ส่งเมื่อ: 18 กุมภาพันธ์ 2026</p>
                                <p class="text-sm text-slate-600">ออกแบบและสร้างเว็บไซต์ประกอบด้วย Home, Bio, Assignment โดยใช้ PenguinUI และ Tailwind CSS</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 self-end md:self-center">
                            <button onclick="viewDetail('Assignment 3')" class="px-3 py-1.5 text-xs font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition flex items-center gap-1">
                                <i class="fa-regular fa-eye"></i> ดูงาน
                            </button>
                            <button onclick="downloadFile('Assignment_3_PenguinUI.zip')" class="px-3 py-1.5 text-xs font-medium text-sky-700 bg-sky-50 hover:bg-sky-100 rounded-lg transition flex items-center gap-1">
                                <i class="fa-solid fa-download"></i> ดาวน์โหลด
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-xs text-slate-500 text-center sm:text-left">
                    © 2026 Student Portfolio & Assignment Hub. Powered by Tailwind CSS & Penguin UI Aesthetics.
                </p>
                <div class="flex gap-6 text-xs text-slate-400">
                    <button onclick="switchTab('home')" class="hover:text-slate-600">Home</button>
                    <button onclick="switchTab('bio')" class="hover:text-slate-600">Bio</button>
                    <button onclick="switchTab('assignment')" class="hover:text-slate-600">Assignment</button>
                </div>
            </div>
        </div>
    </footer>

    <!-- Notification Toast / Modal Box (Alternative to alert) -->
    <div id="toast-modal" class="fixed bottom-5 right-5 hidden z-50 bg-slate-900 text-white px-5 py-3 rounded-xl shadow-2xl border border-slate-700 flex items-center gap-3 transition-all duration-300">
        <i class="fa-solid fa-circle-info text-sky-400 text-lg"></i>
        <span id="toast-message" class="text-sm font-medium">ข้อความแจ้งเตือน</span>
    </div>

    <!-- JavaScript Logic for Navigation and Interactions -->
    <script>
        // Function to switch main view tabs
        function switchTab(tabName) {
            // Hide all tab content
            const contents = document.querySelectorAll('.tab-content');
            contents.forEach(content => content.classList.remove('active'));

            // Reset navigation active state
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.classList.remove('nav-active');
                link.classList.add('text-slate-500');
            });

            // Show selected tab content
            const selectedContent = document.getElementById('section-' + tabName);
            if (selectedContent) {
                selectedContent.classList.add('active');
            }

            // Set active state on tab button
            const selectedNav = document.getElementById('nav-' + tabName);
            if (selectedNav) {
                selectedNav.classList.add('nav-active');
                selectedNav.classList.remove('text-slate-500');
            }

            // Close mobile menu if open
            document.getElementById('mobile-menu').classList.add('hidden');

            // Scroll to top smoothly
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Mobile menu toggle logic
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }

        // Custom Notification Toast instead of browser alert()
        function showNotification(msg) {
            const toast = document.getElementById('toast-modal');
            const toastMsg = document.getElementById('toast-message');
            toastMsg.innerText = msg;
            
            toast.classList.remove('hidden');
            setTimeout(() => {
                toast.classList.add('hidden');
            }, 3000);
        }

        function downloadFile(filename) {
            showNotification('กำลังเตรียมการดาวน์โหลดไฟล์: ' + filename);
        }

        function viewDetail(title) {
            showNotification('กำลังเปิดรายละเอียดของ ' + title);
        }
    </script>
</body>
</html>