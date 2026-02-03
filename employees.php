<?php
require_once '../config/database.php';
require_once '../config/sessions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$conn = getDBConnection();

$conversion_rate = 82.5; // USD to INR

// Handle Add Employee
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $designation = $_POST['designation'];
        $department = $_POST['department_new'] ?: $_POST['department']; // allow new or existing
        $salary = floatval($_POST['salary']) / $conversion_rate; // store in dollars
        
        $stmt = $conn->prepare("INSERT INTO employees (name, email, phone, designation, department, salary, user_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssdi", $name, $email, $phone, $designation, $department, $salary, $user_id);
        $stmt->execute();
        $stmt->close();
        header('Location: employees.php');
        exit();
    } elseif ($_POST['action'] == 'edit') {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $designation = $_POST['designation'];
        $department = $_POST['department_new'] ?: $_POST['department'];
        $salary = floatval($_POST['salary']) / $conversion_rate;
        
        $stmt = $conn->prepare("UPDATE employees SET name = ?, email = ?, phone = ?, designation = ?, department = ?, salary = ? WHERE id = ? AND user_id = ?");
        $stmt->bind_param("sssssdii", $name, $email, $phone, $designation, $department, $salary, $id, $user_id);
        $stmt->execute();
        $stmt->close();
        header('Location: employees.php');
        exit();
    } elseif ($_POST['action'] == 'delete') {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM employees WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $id, $user_id);
        $stmt->execute();
        $stmt->close();
        header('Location: employees.php');
        exit();
    }
}

// Fetch distinct departments for filter and dropdown
$departments = [];
$deptResult = $conn->query("SELECT DISTINCT department FROM employees WHERE user_id = $user_id ORDER BY department ASC");
while ($row = $deptResult->fetch_assoc()) {
    $departments[] = $row['department'];
}

// Handle search and filter input
$search = trim($_GET['search'] ?? '');
$filter_dept = $_GET['department'] ?? '';

$where = ["user_id = $user_id"];
if ($search) {
    $search = $conn->real_escape_string($search);
    $where[] = "(name LIKE '%$search%' OR email LIKE '%$search%' OR designation LIKE '%$search%')";
}
if ($filter_dept && $filter_dept !== 'all') {
    $filter_dept = $conn->real_escape_string($filter_dept);
    $where[] = "department = '$filter_dept'";
}
$whereSql = implode(' AND ', $where);

// Fetch employees with filters
$employees = [];
$sql = "SELECT * FROM employees WHERE $whereSql ORDER BY created_at DESC";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $employees[] = $row;
}

// Calculate total salary in rupees
$total_salary = 0;
foreach ($employees as $emp) {
    $total_salary += $emp['salary'] * $conversion_rate;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Employee Management - Business Management</title>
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
            <h1 class="text-3xl font-bold text-gray-800">Employee Management</h1>
            <button onclick="openAddModal()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg font-semibold shadow-lg transition">
                + Add Employee
            </button>
        </div>

        <div class="flex flex-col md:flex-row md:items-center md:space-x-4 mb-6 gap-3">
            <input type="text" placeholder="Search employees..." name="search" id="searchInput" value="<?php echo htmlspecialchars($search); ?>"
                class="w-full md:w-1/2 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:outline-none"/>
            <select id="deptFilter" name="department" class="w-full md:w-1/4 px-4 py-2 border rounded-lg" onchange="handleFilterChange()">
                <option value="all">All Departments</option>
                <?php foreach ($departments as $dept): ?>
                    <option value="<?php echo htmlspecialchars($dept); ?>" <?php if ($filter_dept === $dept) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($dept); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button onclick="applySearchFilter()" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition">Apply</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php if (empty($employees)): ?>
                <div class="col-span-full bg-white rounded-xl shadow-md p-8 text-center text-gray-500 font-semibold">
                    No employees found.
                </div>
            <?php else: ?>
                <?php foreach ($employees as $employee): ?>
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition" id="employeeCard<?php echo $employee['id']; ?>">
                    <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 p-6 text-white">
                        <div class="flex items-center justify-center w-16 h-16 bg-white bg-opacity-20 rounded-full mx-auto mb-4">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-center"><?php echo htmlspecialchars($employee['name']); ?></h3>
                        <p class="text-emerald-100 text-sm text-center mt-1"><?php echo htmlspecialchars($employee['designation']); ?></p>
                        <p class="text-emerald-100 text-sm text-center mt-0.5"><?php echo htmlspecialchars($employee['department']); ?></p>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="flex items-center text-gray-600 text-sm">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <?php echo htmlspecialchars($employee['email']); ?>
                        </div>
                        <div class="flex items-center text-gray-600 text-sm">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <?php echo htmlspecialchars($employee['phone']); ?>
                        </div>
                        <div class="pt-3 border-t border-gray-200 flex items-center justify-between">
                            <span class="text-gray-600 text-sm">Salary:</span>
                            <span class="text-lg font-bold text-emerald-600">₹<?php echo number_format($employee['salary'] * $conversion_rate, 2); ?></span>
                        </div>
                        <div class="flex justify-between mt-4">
                            <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg" onclick="openEditModal(<?php echo $employee['id']; ?>)">Edit</button>
                            <form method="POST" onsubmit="return confirm('Are you sure you want to delete this employee?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $employee['id']; ?>">
                                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Add/Edit Employee Modal -->
    <div id="employeeModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
            <h2 id="modalTitle" class="text-2xl font-bold text-gray-800 mb-6">Add New Employee</h2>
            <form id="employeeForm" method="POST">
                <input type="hidden" name="action" value="add" id="formAction" />
                <input type="hidden" name="id" id="employeeId" />
                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" name="name" id="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent" />
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" id="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent" />
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                        <input type="tel" name="phone" id="phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent" />
                    </div>
                    <div>
                        <label for="designation" class="block text-sm font-medium text-gray-700 mb-1">Designation</label>
                        <input type="text" name="designation" id="designation" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent" />
                    </div>
                    <div>
                        <label for="department" class="block text-sm font-medium text-gray-700 mb-1">Department (Select or Add New)</label>
                        <select name="department" id="departmentSelect" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                            <option value="">Select Department</option>
                            <option value="Sales">Sales</option>
                            <option value="Marketing">Marketing</option>
                            <option value="IT">IT</option>
                            <option value="HR">HR</option>
                            <option value="Finance">Finance</option>
                            <option value="Operations">Operations</option>
                        </select>
                        <input type="text" name="department_new" id="departmentNew" placeholder="Or enter new department" class="mt-2 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent" />
                    </div>
                    <div>
                        <label for="salary" class="block text-sm font-medium text-gray-700 mb-1">Salary (in ₹)</label>
                        <input type="number" step="0.01" name="salary" id="salary" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent" />
                    </div>
                </div>
                <div class="flex gap-4 mt-6">
                    <button type="button" onclick="closeEmployeeModal()" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">Save Employee</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const conversionRate = <?php echo $conversion_rate; ?>;

        function openAddModal() {
            document.getElementById('modalTitle').innerText = 'Add New Employee';
            document.getElementById('formAction').value = 'add';
            document.getElementById('employeeForm').reset();
            document.getElementById('employeeModal').classList.remove('hidden');
        }

        function openEditModal(id) {
            const employeeCard = document.getElementById('employeeCard' + id);
            const name = employeeCard.querySelector('h3').innerText.trim();
            const designation = employeeCard.querySelector('p.text-emerald-100').innerText.trim();
            const dept = employeeCard.querySelectorAll('p.text-emerald-100')[1].innerText.trim();
            const email = employeeCard.querySelector('div.flex:nth-child(2)').innerText.trim();
            const phone = employeeCard.querySelector('div.flex:nth-child(3)').innerText.trim();
            const salaryText = employeeCard.querySelector('div.pt-3 span.text-emerald-600').innerText.trim();
            const salary = parseFloat(salaryText.replace(/[^0-9.-]+/g,""));

            document.getElementById('modalTitle').innerText = 'Edit Employee';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('employeeId').value = id;
            document.getElementById('name').value = name;
            document.getElementById('designation').value = designation;
            document.getElementById('departmentSelect').value = dept;
            document.getElementById('departmentNew').value = '';
            document.getElementById('email').value = email;
            document.getElementById('phone').value = phone;
            document.getElementById('salary').value = salary;

            document.getElementById('employeeModal').classList.remove('hidden');
        }

        function closeEmployeeModal() {
            document.getElementById('employeeModal').classList.add('hidden');
        }

        function applySearchFilter() {
            const search = document.getElementById('searchInput').value.trim();
            const department = document.getElementById('deptFilter').value;
            let params = new URLSearchParams(window.location.search);
            if (search) {
                params.set('search', search);
            } else {
                params.delete('search');
            }
            if(department && department !== 'all') {
                params.set('department', department);
            } else {
                params.delete('department');
            }
            window.location.search = params.toString();
        }

        function handleFilterChange() {
            applySearchFilter();
        }
    </script>

</body>
</html>
