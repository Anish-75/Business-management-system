<?php
require_once '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$allowedPages = ['login.php', 'register.php'];
$currentPage = basename($_SERVER['PHP_SELF']);
if (!in_array($currentPage, $allowedPages) && !isset($_SESSION['user_id'])) {
    header('Location: ../pages/login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$conn = getDBConnection();

$error = '';
$success = '';

// Handle Add Sale
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $category_id = $_POST['category_id'];
        $quantity = $_POST['quantity'];
        $unit_price = $_POST['unit_price'];
        $total_amount = $quantity * $unit_price;
        $customer_name = $_POST['customer_name'];
        $sale_date = $_POST['sale_date'];

        $stmt = $conn->prepare("INSERT INTO sales (category_id, quantity, unit_price, total_amount, customer_name, sale_date, user_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iiddssi", $category_id, $quantity, $unit_price, $total_amount, $customer_name, $sale_date, $user_id);
        $stmt->execute();
        $stmt->close();
        header('Location: sales.php');
        exit();
    }
    if ($_POST['action'] == 'delete') {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM sales WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $id, $user_id);
        $stmt->execute();
        $stmt->close();
        header('Location: sales.php');
        exit();
    }
}

// Fetch categories from inventory categories
$categories = [];
$result = $conn->query("SELECT * FROM categories WHERE user_id = $user_id ORDER BY name ASC");
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

// Handle search input
$search = trim($_GET['search'] ?? '');
$whereClauses = ["s.user_id = $user_id"];
if ($search !== '') {
    $search = $conn->real_escape_string($search);
    $whereClauses[] = "(s.customer_name LIKE '%$search%' OR c.name LIKE '%$search%' OR s.sale_date LIKE '%$search%')";
}
$whereSql = implode(' AND ', $whereClauses);

// Fetch sales with categories and filter by search
$sales = [];
$sql = "SELECT s.*, c.name as category_name 
        FROM sales s 
        LEFT JOIN categories c ON s.category_id = c.id 
        WHERE $whereSql 
        ORDER BY s.sale_date DESC";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $sales[] = $row;
}

// Calculate total revenue for display
$total_revenue = 0;
foreach ($sales as $sale) {
    $total_revenue += $sale['total_amount'];
}

// Prepare data for category-wise sales chart
$category_sales = [];
foreach ($sales as $sale) {
    $category_name = $sale['category_name'] ?: 'Uncategorized';
    if (!isset($category_sales[$category_name])) {
        $category_sales[$category_name] = 0;
    }
    $category_sales[$category_name] += $sale['total_amount'];
}

$chartLabels = array_keys($category_sales);
$chartData = array_values($category_sales);

// Prepare monthly revenue chart data
$monthly_revenue = [];
foreach ($sales as $sale) {
    $month = date('Y-m', strtotime($sale['sale_date']));
    if (!isset($monthly_revenue[$month])) {
        $monthly_revenue[$month] = 0;
    }
    $monthly_revenue[$month] += $sale['total_amount'];
}
ksort($monthly_revenue);
$monthlyLabels = array_keys($monthly_revenue);
$monthlyData = array_values($monthly_revenue);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Sales - Business Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">
    <?php include __DIR__ . '/../components/sidebar.php'; ?>

    <div class="ml-64 p-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-2">
            <h1 class="text-3xl font-bold text-gray-800">Sales Management</h1>
            <button onclick="openAddModal()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg font-semibold shadow-lg transition">
                + Add Sale
            </button>
        </div>

       <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
                <p class="text-gray-600 text-sm font-medium">Total Revenue</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">₹<?php echo number_format($total_revenue, 2); ?></h3>
            </div>
       </div>

        <form method="GET" action="sales.php" class="max-w-md mb-6">
            <input 
                type="text" 
                name="search" 
                value="<?php echo htmlspecialchars($search); ?>" 
                placeholder="Search by customer, category, or date..." 
                class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-500 focus:border-transparent" 
            />
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-xl font-semibold mb-4 text-gray-700">Sales by Category</h3>
                <canvas id="categorySalesChart" width="400" height="300"></canvas>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-xl font-semibold mb-4 text-gray-700">Monthly Revenue</h3>
                <canvas id="monthlyRevenueChart" width="400" height="300"></canvas>
            </div>

        </div>

        <div class="bg-white rounded-xl shadow-md overflow-auto max-h-[550px]">
            <table class="w-full table-auto border-collapse border border-gray-200">
                <thead class="bg-emerald-50 border-b border-emerald-100">
                    <tr>
                        <th class="border px-4 py-3 text-left text-sm font-semibold text-gray-700">Customer</th>
                        <th class="border px-4 py-3 text-left text-sm font-semibold text-gray-700">Category</th>
                        <th class="border px-4 py-3 text-left text-sm font-semibold text-gray-700">Quantity</th>
                        <th class="border px-4 py-3 text-left text-sm font-semibold text-gray-700">Unit Price (₹)</th>
                        <th class="border px-4 py-3 text-left text-sm font-semibold text-gray-700">Total Amount (₹)</th>
                        <th class="border px-4 py-3 text-left text-sm font-semibold text-gray-700">Sale Date</th>
                        <th class="border px-4 py-3 text-left text-sm font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($sales)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                No sales found. Add your first sale to get started!
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($sales as $sale): ?>
                        <tr class="border-b border-gray-200 hover:bg-emerald-50 transition">
                            <td class="border px-4 py-2"><?php echo htmlspecialchars($sale['customer_name']); ?></td>
                            <td class="border px-4 py-2"><?php echo htmlspecialchars($sale['category_name']); ?></td>
                            <td class="border px-4 py-2"><?php echo $sale['quantity']; ?></td>
                            <td class="border px-4 py-2 font-semibold">₹<?php echo number_format($sale['unit_price'], 2); ?></td>
                            <td class="border px-4 py-2 font-semibold">₹<?php echo number_format($sale['total_amount'], 2); ?></td>
                            <td class="border px-4 py-2"><?php echo date('M d, Y', strtotime($sale['sale_date'])); ?></td>
                            <td class="border px-4 py-2 whitespace-nowrap">
                                <form method="POST" class="inline">
                                    <input type="hidden" name="action" value="delete" />
                                    <input type="hidden" name="id" value="<?php echo $sale['id']; ?>" />
                                    <button type="submit" onclick="return confirm('Are you sure you want to delete this sale?');" class="text-red-600 hover:text-red-900">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Sale Modal -->
    <div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-8 max-w-md w-full mx-4">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Add New Sale</h2>
            <form method="POST">
                <input type="hidden" name="action" value="add" />
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Customer Name</label>
                        <input type="text" name="customer_name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                        <select name="category_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                        <input type="number" name="quantity" min="1" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Unit Price (₹)</label>
                        <input type="number" name="unit_price" step="0.01" min="0" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sale Date</label>
                        <input type="date" name="sale_date" required value="<?php echo date('Y-m-d'); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent" />
                    </div>
                </div>
                <div class="flex gap-4 mt-6">
                    <button type="button" onclick="closeAddModal()" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">Add Sale</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').classList.remove('hidden');
        }
        function closeAddModal() {
            document.getElementById('addModal').classList.add('hidden');
        }

        // Chart.js script for the two enhanced charts

        const ctxCategory = document.getElementById('categorySalesChart').getContext('2d');
        const categoryColors = ['rgba(34,197,94, 0.7)', 'rgba(16,185,129, 0.7)', 'rgba(5,150,105, 0.7)', 'rgba(22,163,74, 0.7)', 'rgba(21,128,61, 0.7)'];

        const categorySalesChart = new Chart(ctxCategory, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($chartLabels); ?>,
                datasets: [{
                    label: 'Sales by Category (₹)',
                    data: <?php echo json_encode($chartData); ?>,
                    backgroundColor: categoryColors,
                    borderRadius: 5,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: { mode: 'index', intersect: false },
                },
                scales: {
                    y: { beginAtZero: true, ticks: { callback: val => `₹${val.toLocaleString()}` } },
                    x: { grid: { display: false } }
                }
            }
        });


        const ctxMonthly = document.getElementById('monthlyRevenueChart').getContext('2d');

        const monthlyRevenueChart = new Chart(ctxMonthly, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($monthlyLabels); ?>,
                datasets: [{
                    label: 'Monthly Revenue (₹)',
                    data: <?php echo json_encode($monthlyData); ?>,
                    fill: true,
                    backgroundColor: 'rgba(34,197,94, 0.3)',
                    borderColor: 'rgba(5,150,105, 1)',
                    tension: 0.4,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: true },
                    tooltip: { mode: 'index', intersect: false }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { callback: val => `₹${val.toLocaleString()}` } },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
</body>
</html>
