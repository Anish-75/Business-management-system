<?php
require_once '../config/database.php';
require_once '../config/sessions.php';


if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$conn = getDBConnection();

// Handle Add Expense
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_expense') {
    $category = $_POST['category'];
    $amount = $_POST['amount'];
    $description = $_POST['description'];
    $expense_date = $_POST['expense_date'];
    
    $stmt = $conn->prepare("INSERT INTO expenses (category, amount, description, expense_date, user_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sdssi", $category, $amount, $description, $expense_date, $user_id);
    $stmt->execute();
    $stmt->close();
    
    header('Location: accounts.php');
    exit();
}

// Fetch expenses
$expenses = [];
$result = $conn->query("SELECT * FROM expenses WHERE user_id = $user_id ORDER BY expense_date DESC");
while ($row = $result->fetch_assoc()) {
    $expenses[] = $row;
}

// Calculate totals
$total_expenses = 0;
foreach ($expenses as $expense) {
    $total_expenses += $expense['amount'];
}

// Get revenue
$result = $conn->query("SELECT SUM(total_amount) as revenue FROM sales WHERE user_id = $user_id");
$total_revenue = $result->fetch_assoc()['revenue'] ?? 0;

$net_profit = $total_revenue - $total_expenses;

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accounts - Business Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">
    <?php include __DIR__ . '/../components/sidebar.php'; ?>

    <div class="ml-64 p-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Accounts & Finance</h1>
                <p class="text-gray-600 mt-1">Manage your expenses and financial overview</p>
            </div>
            <button onclick="openAddModal()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg font-semibold shadow-lg transition">
                + Add Expense
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
                <p class="text-gray-600 text-sm font-medium">Total Revenue</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">₹<?php echo number_format($total_revenue, 2); ?></h3>
            </div>
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-red-500">
                <p class="text-gray-600 text-sm font-medium">Total Expenses</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">₹<?php echo number_format($total_expenses, 2); ?></h3>
            </div>
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
                <p class="text-gray-600 text-sm font-medium">Net Profit</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">₹<?php echo number_format($net_profit, 2); ?></h3>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-800">Recent Expenses</h2>
            </div>
            <table class="w-full">
                <thead class="bg-emerald-50 border-b border-emerald-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Category</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Description</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Amount</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($expenses as $expense): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-800"><?php echo htmlspecialchars($expense['category']); ?></td>
                        <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars($expense['description']); ?></td>
                        <td class="px-6 py-4 font-semibold text-red-600">₹<?php echo number_format($expense['amount'], 2); ?></td>
                        <td class="px-6 py-4 text-gray-600"><?php echo date('M d, Y', strtotime($expense['expense_date'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($expenses)): ?>
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                            No expenses recorded yet. Add your first expense to track your spending!
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Expense Modal -->
    <div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-8 max-w-md w-full mx-4">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Add New Expense</h2>
            <form method="POST">
                <input type="hidden" name="action" value="add_expense">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                        <select name="category" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                            <option value="Rent">Rent</option>
                            <option value="Utilities">Utilities</option>
                            <option value="Salaries">Salaries</option>
                            <option value="Marketing">Marketing</option>
                            <option value="Supplies">Supplies</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Amount</label>
                        <input type="number" step="0.01" name="amount" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Expense Date</label>
                        <input type="date" name="expense_date" required value="<?php echo date('Y-m-d'); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                    </div>
                </div>
                <div class="flex gap-4 mt-6">
                    <button type="button" onclick="closeAddModal()" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">Add Expense</button>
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
    </script>
</body>
</html>
