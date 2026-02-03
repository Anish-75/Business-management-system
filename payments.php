<?php
require_once '../config/database.php';
require_once '../config/sessions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$conn = getDBConnection();

// Define payment types and reasons
$types = ['receivable' => 'Receivable (Money In)', 'payable' => 'Payable (Money Out)'];
$reasons = [
    'Product Sale',
    'Service Fee',
    'Utility Bill',
    'Rent',
    'Salary',
    'Loan Repayment',
    'Investment',
    'Advance Payment',
    'Refund',
    'Miscellaneous'
];

// Handle Add Payment
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $payment_number = 'PMT-' . time();
    $type = $_POST['type'];
    $client = $_POST['client'];
    $amount = $_POST['amount'];
    $payment_date = $_POST['payment_date'];
    $due_date = $_POST['due_date'];
    $reason = $_POST['reason'];

    $stmt = $conn->prepare("INSERT INTO payments (payment_number, type, client, amount, payment_date, due_date, reason, user_id, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("sssdsssi", $payment_number, $type, $client, $amount, $payment_date, $due_date, $reason, $user_id);
    $stmt->execute();
    $stmt->close();

    header('Location: payments.php');
    exit();
}

// Handle Update Status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_status') {
    $id = $_POST['id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE payments SET status = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("sii", $status, $id, $user_id);
    $stmt->execute();
    $stmt->close();

    header('Location: payments.php');
    exit();
}

// Search payments
$search = trim($_GET['search'] ?? '');
$whereClauses = ["user_id = $user_id"];
if ($search !== '') {
    $searchSafe = $conn->real_escape_string($search);
    $whereClauses[] = "(payment_number LIKE '%$searchSafe%' OR client LIKE '%$searchSafe%' OR reason LIKE '%$searchSafe%')";
}

$whereSql = implode(' AND ', $whereClauses);

$payments = [];
$sql = "SELECT * FROM payments WHERE $whereSql ORDER BY payment_date DESC";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $payments[] = $row;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Payments Management - Business Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">
    <?php include __DIR__ . '/../components/sidebar.php'; ?>

    <div class="ml-64 p-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Payments Management</h1>
            <button onclick="openAddModal()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg font-semibold shadow-lg transition">
                + Add Payment
            </button>
        </div>

        <form method="GET" action="payments.php" class="max-w-md mb-6">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search payments..." class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-500 focus:border-transparent" />
        </form>

        <div class="bg-white rounded-xl shadow-md overflow-auto max-h-[600px]">
            <table class="w-full min-w-max border-collapse border border-gray-200">
                <thead class="bg-emerald-50 border-b border-emerald-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Payment #</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Type</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Client</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Amount</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Reason</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Payment Date</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Due Date</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Status</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if (empty($payments)): ?>
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                            No payments found. Add your first payment to get started!
                        </td>
                    </tr>
                    <?php else: foreach ($payments as $payment): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-800"><?php echo htmlspecialchars($payment['payment_number']); ?></td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-medium <?php echo $payment['type'] == 'receivable' ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800'; ?>">
                                <?php echo ucfirst($payment['type']); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars($payment['client']); ?></td>
                        <td class="px-6 py-4 font-semibold text-gray-800">₹<?php echo number_format($payment['amount'], 2); ?></td>
                        <td class="px-6 py-4"><?php echo htmlspecialchars($payment['reason']); ?></td>
                        <td class="px-6 py-4 text-gray-600"><?php echo date('M d, Y', strtotime($payment['payment_date'])); ?></td>
                        <td class="px-6 py-4 text-gray-600"><?php echo date('M d, Y', strtotime($payment['due_date'])); ?></td>
                        <td class="px-6 py-4">
                            <?php 
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'paid' => 'bg-green-100 text-green-800',
                                'overdue' => 'bg-red-100 text-red-800',
                                'cancelled' => 'bg-gray-100 text-gray-800'
                            ];
                            ?>
                            <span class="px-3 py-1 rounded-full text-xs font-medium <?php echo $statusColors[$payment['status']]; ?>">
                                <?php echo ucfirst($payment['status']); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <form method="POST" class="inline">
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="id" value="<?php echo $payment['id']; ?>">
                                <select name="status" onchange="this.form.submit()" class="text-sm border border-gray-300 rounded px-2 py-1">
                                    <option value="pending" <?php echo $payment['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="paid" <?php echo $payment['status'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                                    <option value="overdue" <?php echo $payment['status'] == 'overdue' ? 'selected' : ''; ?>>Overdue</option>
                                    <option value="cancelled" <?php echo $payment['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Payment Modal -->
    <div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-8 max-w-md w-full mx-4 max-h-screen overflow-y-auto">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Add New Payment</h2>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                        <select name="type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                            <option value="receivable">Receivable (Money In)</option>
                            <option value="payable">Payable (Money Out)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Client Name</label>
                        <input type="text" name="client" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Amount</label>
                        <input type="number" step="0.01" name="amount" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Payment Date</label>
                        <input type="date" name="payment_date" required value="<?php echo date('Y-m-d'); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Due Date</label>
                        <input type="date" name="due_date" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Reason</label>
                        <select name="reason" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                            <option>Product Sale</option>
                            <option>Service Fee</option>
                            <option>Utility Bill</option>
                            <option>Rent</option>
                            <option>Salary</option>
                            <option>Loan Repayment</option>
                            <option>Investment</option>
                            <option>Advance Payment</option>
                            <option>Refund</option>
                            <option>Miscellaneous</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-4 mt-6">
                    <button type="button" onclick="closeAddModal()" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">Add Payment</button>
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
