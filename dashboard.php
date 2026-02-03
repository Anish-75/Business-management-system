<?php
require_once '../config/database.php';
require_once '../config/sessions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$company_name = $_SESSION['company_name'];

$conn = getDBConnection();

// Get dashboard statistics
$stats = [
    'total_products' => 0,
    'total_sales' => 0,
    'total_employees' => 0,
    'pending_invoices' => 0,
    'low_stock_products' => 0,
    'total_revenue' => 0
];

// Count products
$result = $conn->query("SELECT COUNT(*) as count FROM products WHERE user_id = $user_id");
$stats['total_products'] = $result->fetch_assoc()['count'];

// Count sales
$result = $conn->query("SELECT COUNT(*) as count, SUM(total_amount) as revenue FROM sales WHERE user_id = $user_id");
$row = $result->fetch_assoc();
$stats['total_sales'] = $row['count'];
$stats['total_revenue'] = $row['revenue'] ?? 0;

// Count employees
$result = $conn->query("SELECT COUNT(*) as count FROM employees WHERE user_id = $user_id");
$stats['total_employees'] = $result->fetch_assoc()['count'];

// Count pending invoices
$result = $conn->query("SELECT COUNT(*) as count FROM payments WHERE user_id = $user_id AND status = 'pending'");
$stats['pending_payments'] = $result->fetch_assoc()['count'];

// Count low stock products
$result = $conn->query("SELECT COUNT(*) as count FROM products WHERE user_id = $user_id AND quantity < 10");
$stats['low_stock_products'] = $result->fetch_assoc()['count'];

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Business Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">
    <?php include __DIR__ . '/../components/sidebar.php'; ?>

    <div class="ml-64 p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Welcome back, <?php echo htmlspecialchars($user_name); ?>!</h1>
            <p class="text-gray-600 mt-1">Here's what's happening with your business today.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-emerald-500">
                <p class="text-gray-600 text-sm font-medium">Total Products</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $stats['total_products']; ?></h3>
            </div>
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
                <p class="text-gray-600 text-sm font-medium">Total Sales</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $stats['total_sales']; ?></h3>
            </div>
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-500">
                <p class="text-gray-600 text-sm font-medium">Total Revenue</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">₹<?php echo number_format($stats['total_revenue'], 2); ?></h3>
            </div>
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500">
                <p class="text-gray-600 text-sm font-medium">Total Employees</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $stats['total_employees']; ?></h3>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-orange-50 border border-orange-200 rounded-xl p-6">
                <div class="flex items-start">
                    <div class="bg-orange-500 p-2 rounded-full">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-lg font-semibold text-orange-800">Pending Payments</h4>
                        <p class="text-orange-700 mt-1">You have <?php echo $stats['pending_payments']; ?> pending invoice(s) that need attention.</p>
                        <a href="payments.php" class="text-orange-600 hover:text-orange-800 font-medium mt-2 inline-block">View Invoices →</a>
                    </div>
                </div>
            </div>

            <div class="bg-red-50 border border-red-200 rounded-xl p-6">
                <div class="flex items-start">
                    <div class="bg-red-500 p-2 rounded-full">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-lg font-semibold text-red-800">Low Stock Alert</h4>
                        <p class="text-red-700 mt-1"><?php echo $stats['low_stock_products']; ?> product(s) are running low on stock.</p>
                        <a href="inventory.php" class="text-red-600 hover:text-red-800 font-medium mt-2 inline-block">Check Inventory →</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Quick Actions</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="inventory.php" class="flex flex-col items-center p-4 bg-emerald-50 rounded-lg hover:bg-emerald-100 transition">
                    <svg class="w-8 h-8 text-emerald-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <span class="text-sm font-medium text-gray-700">Add Product</span>
                </a>
                <a href="sales.php" class="flex flex-col items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                    <svg class="w-8 h-8 text-blue-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <span class="text-sm font-medium text-gray-700">New Sale</span>
                </a>
                <a href="invoices.php" class="flex flex-col items-center p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition">
                    <svg class="w-8 h-8 text-yellow-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <span class="text-sm font-medium text-gray-700">Create Invoice</span>
                </a>
                <a href="employees.php" class="flex flex-col items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition">
                    <svg class="w-8 h-8 text-purple-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <span class="text-sm font-medium text-gray-700">Add Employee</span>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
