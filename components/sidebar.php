<div id="sidebarOverlay" onclick="closeSidebar()" class="hidden md:hidden fixed inset-0 bg-black bg-opacity-40 z-40"></div>
<button onclick="openSidebar()" class="md:hidden fixed top-4 left-4 z-50 bg-emerald-600 text-white p-3 rounded-full shadow-lg hover:bg-emerald-500 transition">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
    </svg>
</button>
<aside id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-gradient-to-b from-emerald-800 to-emerald-900 text-white z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300">
    <div class="flex items-center justify-between p-6">
        <div>
            <h2 class="text-2xl font-bold">Business Management</h2>
            <p class="text-emerald-200 text-sm mt-1"><?php echo htmlspecialchars($_SESSION['company_name'] ?: 'Dashboard'); ?></p>
        </div>
        <button onclick="closeSidebar()" class="md:hidden text-emerald-200 hover:text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
    <nav class="mt-6">
        <a href="dashboard.php" class="flex items-center px-6 py-3 hover:bg-emerald-700 transition <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'bg-emerald-700 border-l-4 border-white' : ''; ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Dashboard
        </a>
        <a href="inventory.php" class="flex items-center px-6 py-3 hover:bg-emerald-700 transition <?php echo basename($_SERVER['PHP_SELF']) == 'inventory.php' ? 'bg-emerald-700 border-l-4 border-white' : ''; ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            Inventory
        </a>
        <a href="sales.php" class="flex items-center px-6 py-3 hover:bg-emerald-700 transition <?php echo basename($_SERVER['PHP_SELF']) == 'sales.php' ? 'bg-emerald-700 border-l-4 border-white' : ''; ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
            Sales
        </a>
        <a href="accounts.php" class="flex items-center px-6 py-3 hover:bg-emerald-700 transition <?php echo basename($_SERVER['PHP_SELF']) == 'accounts.php' ? 'bg-emerald-700 border-l-4 border-white' : ''; ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Accounts
        </a>
        <a href="payments.php" class="flex items-center px-6 py-3 hover:bg-emerald-700 transition <?php echo basename($_SERVER['PHP_SELF']) == 'payments.php' ? 'bg-emerald-700 border-l-4 border-white' : ''; ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Payments
        </a>
        <a href="employees.php" class="flex items-center px-6 py-3 hover:bg-emerald-700 transition <?php echo basename($_SERVER['PHP_SELF']) == 'employees.php' ? 'bg-emerald-700 border-l-4 border-white' : ''; ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            Employees
        </a>
    </nav>

    <div class="absolute bottom-0 w-full p-6">
        <a href="logout.php" class="flex items-center text-emerald-200 hover:text-white transition">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            Logout
        </a>
    </div>
</aside>
<script>
    function openSidebar() {
        document.getElementById('sidebar').classList.remove('-translate-x-full');
        document.getElementById('sidebarOverlay').classList.remove('hidden');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.add('-translate-x-full');
        document.getElementById('sidebarOverlay').classList.add('hidden');
    }
</script>
