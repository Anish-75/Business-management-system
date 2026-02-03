<?php
session_start();

// If user is already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: pages/dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Management — Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="antialiased text-gray-800 bg-emerald-50">
    <!-- Hero Section -->
    <section class="relative flex flex-col items-center max-md:px-2 text-gray-800 text-sm pb-28 pt-8 bg-white overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(16,185,129,0.05)_0%,transparent_50%)]"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-emerald-50/30 to-transparent"></div>
        
        <!-- Navigation -->
        <nav class="relative flex items-center border mx-4 w-full max-w-4xl border-emerald-100 px-4 py-2.5 rounded-full text-gray-700 bg-white shadow-sm">
            <button onclick="openNavbar()" class="md:hidden absolute left-4">
                <svg class="size-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            
            <div id="menu" class="flex-1 max-md:absolute max-md:bg-white max-md:backdrop-blur max-md:top-0 transition-all duration-300 max-md:h-full max-md:w-full max-md:z-10 max-md:-left-full max-md:justify-center flex-col md:flex-row flex items-center justify-center gap-2">
                <a onclick="closeNavbar()" class="px-4 py-2 hover:bg-emerald-50 font-medium rounded-full transition-colors" href="#home">Home</a>
                <a onclick="closeNavbar()" class="px-4 py-2 hover:bg-emerald-50 rounded-full transition-colors" href="#features">Features</a>
                <a onclick="closeNavbar()" class="px-4 py-2 hover:bg-emerald-50 rounded-full transition-colors" href="#contact">Contact Us</a>
                
                <button onclick="closeNavbar()" class="md:hidden absolute top-4 right-4 bg-gray-800 hover:bg-black text-white p-2 rounded-md">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>
            
            <a href="pages/login.php" class="hidden md:block absolute right-4 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-full transition-all hover:-translate-y-0.5">
                Login
            </a>
        </nav>

        <h1 class="relative text-4xl md:text-6xl text-center font-semibold max-w-4xl mt-24 bg-gradient-to-r from-emerald-950 via-emerald-700 to-emerald-500 text-transparent bg-clip-text">
            Unlock Growth with Proven Business Solutions
        </h1>
        <p class="relative text-gray-600 md:text-base max-md:px-2 text-center max-w-2xl mt-3">
            Unlock potential with tailored strategies designed for success. Simplify challenges, maximize results, and stay ahead in the competitive market.
        </p>

        <div class="relative flex items-center gap-2 mt-8 text-sm">
            <a href="pages/register.php" class="px-6 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 transition rounded-full shadow-lg text-white">
                Get Started
            </a>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="bg-emerald-50 py-16">
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="text-3xl font-semibold text-center mx-auto">Powerful Features</h2>
            <p class="text-sm text-slate-500 text-center mt-2 max-w-md mx-auto">Everything you need to manage, track, and grow your finances, securely and efficiently.</p>

            <div class="flex items-center justify-center flex-wrap gap-6 mt-12 px-4 md:px-0">
                <div class="flex flex-col text-center items-center justify-center rounded-xl p-6 border border-violet-200 gap-6 max-w-sm bg-white">
                    <div class="p-6 aspect-square bg-violet-100 rounded-full">
                        <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M14 18.667V24.5m4.668-8.167V24.5m4.664-12.833V24.5m2.333-21L15.578 13.587a.584.584 0 0 1-.826 0l-3.84-3.84a.583.583 0 0 0-.825 0L2.332 17.5M4.668 21v3.5m4.664-8.167V24.5" stroke="#7F22FE" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="space-y-2">
                        <h3 class="text-base font-semibold text-slate-700">Real-Time Analytics</h3>
                        <p class="text-sm text-slate-600">Get instant insights into your finances with live dashboards.</p>
                    </div>
                </div>
                <div class="flex flex-col text-center items-center justify-center rounded-xl p-6 border border-green-200 gap-6 max-w-sm bg-white">
                    <div class="p-6 aspect-square bg-green-100 rounded-full">
                        <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M14 11.667A2.333 2.333 0 0 0 11.667 14c0 1.19-.117 2.929-.304 4.667m4.972-3.36c0 2.776 0 7.443-1.167 10.36m5.004-1.144c.14-.7.502-2.683.583-3.523M2.332 14a11.667 11.667 0 0 1 21-7m-21 11.667h.01m23.092 0c.233-2.333.152-6.246 0-7" stroke="#00A63E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5.832 22.75C6.415 21 6.999 17.5 6.999 14a7 7 0 0 1 .396-2.333m2.695 13.999c.245-.77.525-1.54.665-2.333m-.255-15.4A7 7 0 0 1 21 14v2.333" stroke="#00A63E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="space-y-2">
                        <h3 class="text-base font-semibold text-slate-700">Bank-Grade Security</h3>
                        <p class="text-sm text-slate-600">End-to-end encryption, 2FA, compliance with GDPR standards.</p>
                    </div>
                </div>
                <div class="flex flex-col text-center items-center justify-center rounded-xl p-6 border border-orange-200 gap-6 max-w-sm bg-white">
                    <div class="p-6 aspect-square bg-orange-100 rounded-full">
                        <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4.668 25.666h16.333a2.333 2.333 0 0 0 2.334-2.333V8.166L17.5 2.333H7a2.333 2.333 0 0 0-2.333 2.333v4.667" stroke="#F54900" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M16.332 2.333V7a2.334 2.334 0 0 0 2.333 2.333h4.667m-21 8.167h11.667M10.5 21l3.5-3.5-3.5-3.5" stroke="#F54900" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="space-y-2">
                        <h3 class="text-base font-semibold text-slate-700">Customizable Reports</h3>
                        <p class="text-sm text-slate-600">Export professional, audit-ready financial reports for tax or internal review.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-16">
        <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-2xl font-semibold text-center">Contact Us</h2>
            <p class="text-sm text-gray-600 text-center mt-2 max-w-lg mx-auto">Have questions or need help? Send us a message and our team will respond as soon as possible.</p>

            <div class="mt-8 bg-white rounded-xl shadow-sm border border-emerald-50 p-6">
                <form action="pages/contact.php" method="post" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm text-gray-700">Name</label>
                        <input id="name" name="name" type="text" required class="mt-1 w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-emerald-200">
                    </div>
                    <div>
                        <label for="email" class="block text-sm text-gray-700">Email</label>
                        <input id="email" name="email" type="email" required class="mt-1 w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-emerald-200">
                    </div>
                    <div class="md:col-span-2">
                        <label for="message" class="block text-sm text-gray-700">Message</label>
                        <textarea id="message" name="message" rows="5" required class="mt-1 w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-emerald-200"></textarea>
                    </div>
                    <div class="md:col-span-2 text-right">
                        <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-full hover:bg-emerald-700">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <?php require_once __DIR__ . '/components/footer.php'; ?>

    <script>
        const menu = document.getElementById('menu');
        function closeNavbar() {
            menu.classList.remove('max-md:left-0');
            menu.classList.add('max-md:-left-full');
        }
        function openNavbar() {
            menu.classList.remove('max-md:-left-full');
            menu.classList.add('max-md:left-0');
        }
    </script>
</body>
</html>
