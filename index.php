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
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>

        @media (max-width: 767px) {
            #menu {
                transform: translateX(-100%);
            }
        }

        @media (min-width: 768px) {
            #menu {
                position: static !important;
                inset: auto !important;
                transform: none !important;
                width: auto !important;
                max-width: 100% !important;
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                background: transparent !important;
                padding: 0 !important;
                box-shadow: none !important;
                overflow: visible !important;
            }

            #menu > div {
                display: flex !important;
                flex-direction: row !important;
                align-items: center !important;
                justify-content: center !important;
                width: 100% !important;
                gap: 0.5rem !important;
            }

            #menu > a.hidden.md\:inline-flex {
                display: inline-flex !important;
            }
        }
    </style>
</head>
<body class="antialiased text-gray-800 bg-emerald-50">
    <!-- Hero Section -->
    <section id="home" class="relative overflow-hidden bg-slate-50 text-gray-900 pb-28 pt-8">
        <div class="absolute -top-20 -left-20 h-72 w-72 rounded-full bg-emerald-400/30 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 h-96 w-96 rounded-full bg-cyan-400/20 blur-3xl"></div>

        <div class="relative z-10 mx-auto w-full max-w-7xl px-4">
            <!-- Navigation -->
            <nav class="relative flex items-center border border-emerald-200 bg-white/95 px-4 py-3 rounded-full shadow-lg backdrop-blur-sm md:px-6">
                <button onclick="openNavbar()" class="md:hidden text-emerald-700 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div id="mobileMenuOverlay" class="hidden fixed inset-0 bg-black/20 z-30 md:hidden" onclick="closeNavbar()"></div>

                <div id="menu" class="fixed inset-y-0 left-0 z-40 w-64 max-w-xs overflow-y-auto bg-white p-6 shadow-2xl transition-transform duration-300 md:static md:inset-auto md:transform-none md:w-auto md:max-w-full md:bg-transparent md:p-0 md:shadow-none md:flex md:flex-1 md:items-center md:justify-between">
                    <button onclick="closeNavbar()" class="md:hidden absolute top-4 right-4 text-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>

                    <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-center w-full">
                        <a onclick="closeNavbar()" class="px-4 py-2 rounded-full text-center transition-colors hover:bg-emerald-50 md:text-left" href="#home">Home</a>
                        <a onclick="closeNavbar()" class="px-4 py-2 rounded-full text-center transition-colors hover:bg-emerald-50 md:text-left" href="#features">Features</a>
                        <a onclick="closeNavbar()" class="px-4 py-2 rounded-full text-center transition-colors hover:bg-emerald-50 md:text-left" href="#contact">Contact Us</a>
                        <a href="pages/login.php" class="md:hidden px-4 py-2 rounded-full bg-emerald-600 text-white hover:bg-emerald-700 transition">Login</a>
                    </div>

                    <a href="pages/login.php" class="hidden md:inline-flex items-center justify-center rounded-full bg-gradient-to-r from-emerald-600 to-cyan-600 px-5 py-2 text-white shadow-lg transition hover:from-emerald-700 hover:to-cyan-700">Login</a>
                </div>
            </nav>

            <div class="relative mt-12 overflow-hidden rounded-[2rem] border border-emerald-200 bg-gradient-to-br from-white via-emerald-100 to-cyan-100 p-8 shadow-[0_40px_120px_rgba(16,185,129,0.12)] sm:p-12">
                <div class="absolute -right-16 top-0 h-40 w-40 rounded-full bg-emerald-300/40 blur-3xl"></div>
                <div class="relative grid gap-10 lg:grid-cols-[1.2fr_0.8fr] items-center">
                    <div class="max-w-3xl">
                        <h1 class="relative text-4xl md:text-6xl text-center font-semibold max-w-4xl mx-auto text-slate-900">
                            Unlock growth with proven business solutions.
                        </h1>
                        <p class="relative text-gray-700 md:text-lg max-md:px-2 text-center max-w-2xl mx-auto mt-5 leading-8">
                            Unlock potential with tailored strategies designed for success. Simplify challenges, maximize results, and stay ahead in the competitive market.
                        </p>

                        <div class="relative flex flex-col sm:flex-row items-center justify-center gap-4 mt-8 text-sm">
                            <a href="pages/register.php" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-emerald-600 to-cyan-600 px-7 py-3 text-white shadow-xl hover:from-emerald-700 hover:to-cyan-700 transition">
                                Get Started
                            </a>
                            <a href="#features" class="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-7 py-3 text-slate-900 hover:border-emerald-300 hover:text-emerald-700 transition">
                                Explore Features
                            </a>
                        </div>

                        <div class="mt-10 grid gap-4 sm:grid-cols-3">
                            <div class="rounded-3xl bg-white/90 p-5 shadow-lg ring-1 ring-emerald-100">
                                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-emerald-600">Trusted by</p>
                                <p class="mt-4 text-3xl font-bold text-slate-900">150+</p>
                                <p class="mt-2 text-sm text-slate-600">businesses already managing their growth in one place.</p>
                            </div>
                            <div class="rounded-3xl bg-white/90 p-5 shadow-lg ring-1 ring-cyan-100">
                                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-cyan-600">Satisfaction</p>
                                <p class="mt-4 text-3xl font-bold text-slate-900">4.9/5</p>
                                <p class="mt-2 text-sm text-slate-600">users rate the platform highly for ease and reliability.</p>
                            </div>
                            <div class="rounded-3xl bg-white/90 p-5 shadow-lg ring-1 ring-amber-100">
                                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-amber-600">Insights</p>
                                <p class="mt-4 text-3xl font-bold text-slate-900">30%</p>
                                <p class="mt-2 text-sm text-slate-600">faster decisions with smarter dashboards and reports.</p>
                            </div>
                        </div>
                    </div>

                    <div class="relative rounded-[2rem] bg-slate-950/95 p-8 shadow-2xl text-white ring-1 ring-white/20">
                        <div class="mb-6 inline-flex rounded-full bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.3em] text-slate-100 ring-1 ring-white/10">
                            Fast, modern, secure
                        </div>
                        <div class="grid gap-4">
                            <div class="rounded-3xl bg-slate-900/90 p-5 ring-1 ring-white/10">
                                <p class="text-sm uppercase tracking-[0.3em] text-cyan-300">Inventory</p>
                                <p class="mt-3 text-lg font-semibold">Auto-stock updates</p>
                                <p class="mt-2 text-sm text-slate-300">Track stock levels, reorder alerts, and supplier details instantly.</p>
                            </div>
                            <div class="rounded-3xl bg-slate-900/90 p-5 ring-1 ring-white/10">
                                <p class="text-sm uppercase tracking-[0.3em] text-emerald-300">Sales</p>
                                <p class="mt-3 text-lg font-semibold">Smooth checkout flow</p>
                                <p class="mt-2 text-sm text-slate-300">Manage invoices, payments, and receipts from one fast interface.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-slate-100">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center">
                <p class="text-sm font-semibold uppercase tracking-[0.35em] text-emerald-600">Built for growing teams</p>
                <h2 class="mt-4 text-3xl sm:text-4xl font-semibold text-slate-900">Powerful Features</h2>
                <p class="mx-auto mt-4 max-w-2xl text-sm text-slate-600">Everything you need to manage, track, and grow your finances, securely and efficiently.</p>
            </div>

            <div class="mt-12 grid gap-6 lg:grid-cols-3">
                <article class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-[0_30px_90px_rgba(15,23,42,0.08)] transition hover:-translate-y-1">
                    <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-3xl bg-gradient-to-br from-emerald-500 to-cyan-500 text-white shadow-lg">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 12h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M12 4v16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900">Real-Time Analytics</h3>
                    <p class="mt-3 text-sm text-slate-600">Get instant insights into your finances with live dashboards and trend cards.</p>
                </article>
                <article class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-[0_30px_90px_rgba(15,23,42,0.08)] transition hover:-translate-y-1">
                    <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-3xl bg-gradient-to-br from-cyan-500 to-emerald-500 text-white shadow-lg">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2a10 10 0 1 0 10 10A10.011 10.011 0 0 0 12 2Z" stroke="currentColor" stroke-width="2"/>
                            <path d="M7 15l2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900">Bank-Grade Security</h3>
                    <p class="mt-3 text-sm text-slate-600">End-to-end encryption, two-factor authentication, and secure access controls.</p>
                </article>
                <article class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-[0_30px_90px_rgba(15,23,42,0.08)] transition hover:-translate-y-1">
                    <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-3xl bg-gradient-to-br from-amber-400 to-orange-500 text-white shadow-lg">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 19h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M7 15l5-5 5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900">Customizable Reports</h3>
                    <p class="mt-3 text-sm text-slate-600">Export professional, audit-ready financial reports for tax or internal review.</p>
                </article>
            </div>

            <div class="mt-12 grid gap-5 sm:grid-cols-3">
                <div class="rounded-[1.75rem] bg-white p-6 shadow-sm ring-1 ring-emerald-100">
                    <p class="text-xs uppercase tracking-[0.3em] text-emerald-600">Fast onboarding</p>
                    <p class="mt-4 text-2xl font-bold text-slate-900">24h</p>
                    <p class="mt-2 text-sm text-slate-600">Set up and start managing your business in under a day.</p>
                </div>
                <div class="rounded-[1.75rem] bg-white p-6 shadow-sm ring-1 ring-cyan-100">
                    <p class="text-xs uppercase tracking-[0.3em] text-cyan-600">Automation</p>
                    <p class="mt-4 text-2xl font-bold text-slate-900">70%</p>
                    <p class="mt-2 text-sm text-slate-600">More time saved with smarter alerts, workflows, and insights.</p>
                </div>
                <div class="rounded-[1.75rem] bg-white p-6 shadow-sm ring-1 ring-amber-100">
                    <p class="text-xs uppercase tracking-[0.3em] text-amber-600">Value</p>
                    <p class="mt-4 text-2xl font-bold text-slate-900">One plan</p>
                    <p class="mt-2 text-sm text-slate-600">All core business tools included in a clean, centralized app.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white py-16">
        <div class="max-w-6xl mx-auto px-4">
            <div class="rounded-[2rem] border border-emerald-100 bg-gradient-to-r from-emerald-50 via-white to-emerald-100 p-8 shadow-xl">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                    <div>
                        <p class="text-sm text-emerald-600 uppercase tracking-[0.3em]">Modern workflow</p>
                        <h2 class="mt-4 text-4xl font-bold text-slate-900">Manage every part of your business from one beautiful dashboard.</h2>
                        <p class="mt-4 text-gray-600 max-w-xl">Use the latest tools for inventory, sales, employees and payments with a unified system designed for growing teams.</p>
                        <div class="mt-6 flex flex-col sm:flex-row gap-3">
                            <a href="pages/register.php" class="inline-flex items-center justify-center rounded-full bg-emerald-600 px-6 py-3 text-white shadow-lg hover:bg-emerald-700 transition">Start Free</a>
                            <a href="pages/login.php" class="inline-flex items-center justify-center rounded-full border border-emerald-300 px-6 py-3 text-emerald-700 hover:bg-emerald-50 transition">Login</a>
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-3xl border border-emerald-100 bg-white p-5 shadow-sm">
                            <p class="text-sm text-slate-500">Automate tasks</p>
                            <h3 class="mt-3 text-xl font-semibold text-slate-900">Smart automations</h3>
                            <p class="mt-2 text-sm text-slate-600">Save time with auto-reminders, quick reports and action-ready alerts.</p>
                        </div>
                        <div class="rounded-3xl border border-emerald-100 bg-white p-5 shadow-sm">
                            <p class="text-sm text-slate-500">Insightful data</p>
                            <h3 class="mt-3 text-xl font-semibold text-slate-900">Live analytics</h3>
                            <p class="mt-2 text-sm text-slate-600">Make faster decisions with charts, trends, and summary cards that are easy to scan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-16 bg-emerald-50">
        <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-2xl font-semibold text-center text-slate-900">Contact Us</h2>
            <p class="text-sm text-gray-600 text-center mt-2 max-w-lg mx-auto">Have questions or need help? Send us a message and our team will respond as soon as possible.</p>

            <div class="mt-8 bg-white rounded-3xl shadow-lg border border-emerald-100 p-6">
                <form action="pages/contact.php" method="post" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm text-gray-700">Name</label>
                        <input id="name" name="name" type="text" required class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-emerald-200 focus:border-transparent">
                    </div>
                    <div>
                        <label for="email" class="block text-sm text-gray-700">Email</label>
                        <input id="email" name="email" type="email" required class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-emerald-200 focus:border-transparent">
                    </div>
                    <div class="md:col-span-2">
                        <label for="message" class="block text-sm text-gray-700">Message</label>
                        <textarea id="message" name="message" rows="5" required class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-emerald-200 focus:border-transparent"></textarea>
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
        const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');

        function closeNavbar() {
            if (window.innerWidth >= 768) {
                menu.classList.remove('-translate-x-full');
                mobileMenuOverlay.classList.add('hidden');
                return;
            }
            menu.classList.add('-translate-x-full');
            mobileMenuOverlay.classList.add('hidden');
        }

        function openNavbar() {
            if (window.innerWidth >= 768) {
                menu.classList.remove('-translate-x-full');
                mobileMenuOverlay.classList.add('hidden');
                return;
            }
            menu.classList.remove('-translate-x-full');
            mobileMenuOverlay.classList.remove('hidden');
        }

        function syncNavbar() {
            if (window.innerWidth >= 768) {
                menu.classList.remove('-translate-x-full');
                mobileMenuOverlay.classList.add('hidden');
            } else {
                closeNavbar();
            }
        }

        window.addEventListener('load', syncNavbar);
        window.addEventListener('resize', syncNavbar);
    </script>
</body>
</html>
