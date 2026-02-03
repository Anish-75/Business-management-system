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

// Handle Add Category
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add_category') {
        $new_category = trim($_POST['category_name']);
        if ($new_category != '') {
            $stmt = $conn->prepare("SELECT id FROM categories WHERE name = ? AND user_id = ?");
            $stmt->bind_param("si", $new_category, $user_id);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows == 0) {
                $stmt->close();
                $stmt = $conn->prepare("INSERT INTO categories (name, user_id) VALUES (?, ?)");
                $stmt->bind_param("si", $new_category, $user_id);
                $stmt->execute();
            }
            $stmt->close();
        }
        header('Location: inventory.php');
        exit();
    }

    // Handle Add Product
    if ($_POST['action'] == 'add') {
        $name = $_POST['name'];
        $category_id = $_POST['category_id'];
        $price = $_POST['price'];
        $quantity = $_POST['quantity'];
        $status = $quantity > 0 ? 'in-stock' : ($quantity > 0 ? 'low-stock' : 'out-of-stock');
        
        $stmt = $conn->prepare("INSERT INTO products (name, category_id, price, quantity, status, user_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sidisi", $name, $category_id, $price, $quantity, $status, $user_id);
        $stmt->execute();
        $stmt->close();
        header('Location: inventory.php');
        exit();
    }

    // Handle Update Product
    if ($_POST['action'] == 'update') {
        $product_id = intval($_POST['product_id']);
        $name = trim($_POST['name']);
        $category_id = intval($_POST['category_id']);
        $price = floatval($_POST['price']);
        $quantity = intval($_POST['quantity']);
        $status = ($quantity > 50) ? 'in-stock' : (($quantity > 0) ? 'low-stock' : 'out-of-stock');
        
        $stmt = $conn->prepare("UPDATE products SET name = ?, category_id = ?, price = ?, quantity = ?, status = ? WHERE id = ? AND user_id = ?");
        $stmt->bind_param("sidisii", $name, $category_id, $price, $quantity, $status, $product_id, $user_id);
        $stmt->execute();
        $stmt->close();
        header('Location: inventory.php');
        exit();
    }

    // Handle Delete Product
    if ($_POST['action'] == 'delete') {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $id, $user_id);
        $stmt->execute();
        $stmt->close();
        header('Location: inventory.php');
        exit();
    }
}

// Handle search
$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $search_param = "%$search%";
    $stmt = $conn->prepare("
        SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.user_id = ? AND (p.name LIKE ? OR c.name LIKE ?)
        ORDER BY p.created_at DESC
    ");
    $stmt->bind_param("iss", $user_id, $search_param, $search_param);
    $stmt->execute();
    $result = $stmt->get_result();
    $products = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $result = $conn->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.user_id = $user_id ORDER BY p.created_at DESC");
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

$categories = [];
$result = $conn->query("SELECT * FROM categories WHERE user_id = $user_id ORDER BY name ASC");
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Inventory - Business Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">
    <?php include __DIR__ . '/../components/sidebar.php'; ?>
    <div class="ml-64 p-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-2">
            <h1 class="text-3xl font-bold text-gray-800">Inventory Management</h1>
            <div class="flex gap-2">
                <button onclick="openAddModal()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg font-semibold shadow-lg transition">
                    + Add Product
                </button>
                <button onclick="openAddCategoryModal()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-3 rounded-lg font-semibold shadow-lg transition">
                    + Add Category
                </button>
            </div>
        </div>

        <form method="GET" action="inventory.php" class="max-w-md mb-6">
            <input
                type="text"
                name="search"
                placeholder="Search products or categories..."
                value="<?php echo htmlspecialchars($search); ?>"
                class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
            />
        </form>

        <div class="bg-white rounded-xl shadow-md overflow-auto max-h-[550px]">
            <table class="w-full table-auto border-collapse border border-gray-200">
                <thead class="bg-emerald-50 border-b border-emerald-100">
                    <tr>
                        <th class="border px-4 py-3 text-left text-sm font-semibold text-gray-700">Product Name</th>
                        <th class="border px-4 py-3 text-left text-sm font-semibold text-gray-700">Category</th>
                        <th class="border px-4 py-3 text-left text-sm font-semibold text-gray-700">Price (₹)</th>
                        <th class="border px-4 py-3 text-left text-sm font-semibold text-gray-700">Quantity</th>
                        <th class="border px-4 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                        <th class="border px-4 py-3 text-left text-sm font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">No products found. Add your first product to get started!</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <tr class="border-b border-gray-200 hover:bg-emerald-50 transition">
                                <td class="border px-4 py-2"><?php echo htmlspecialchars($product['name']); ?></td>
                                <td class="border px-4 py-2"><?php echo htmlspecialchars($product['category_name']); ?></td>
                                <td class="border px-4 py-2">₹<?php echo number_format($product['price'], 2); ?></td>
                                <td class="border px-4 py-2"><?php echo $product['quantity']; ?></td>
                                <td class="border px-4 py-2 text-center">
                                    <?php 
                                    $statusClass = $product['status'] === 'in-stock' ? 'bg-green-100 text-green-800' : ($product['status'] === 'low-stock' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800');
                                    ?>
                                    <span class="px-3 py-1 rounded-full text-xs font-medium inline-block <?php echo $statusClass; ?>">
                                        <?php echo ucfirst($product['status']); ?>
                                    </span>
                                </td>
                                <td class="border px-4 py-2 whitespace-nowrap">
                                    <button 
                                        class="text-blue-600 hover:text-blue-900 mr-3 openUpdateModalBtn"
                                        data-id="<?php echo $product['id']; ?>"
                                        data-name="<?php echo htmlspecialchars($product['name']); ?>"
                                        data-category_id="<?php echo $product['category_id']; ?>"
                                        data-price="<?php echo $product['price']; ?>"
                                        data-quantity="<?php echo $product['quantity']; ?>"
                                    >Edit</button>
                                    <form method="POST" class="inline">
                                        <input type="hidden" name="action" value="delete" />
                                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>" />
                                        <button type="submit" onclick="return confirm('Are you sure to delete this product?');" class="text-red-600 hover:text-red-900">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Product Modal -->
    <div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-8 max-w-md w-full mx-4">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Add New Product</h2>
            <form method="POST">
                <input type="hidden" name="action" value="add" />
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Product Name</label>
                        <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                        <select name="category_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>">
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Price (₹)</label>
                        <input type="number" step="0.01" name="price" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                        <input type="number" name="quantity" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent" />
                    </div>
                </div>
                <div class="flex gap-4 mt-6">
                    <button type="button" onclick="closeAddModal()" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">Add Product</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Category Modal -->
    <div id="addCategoryModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-8 max-w-md w-full mx-4">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Add New Category</h2>
            <form method="POST">
                <input type="hidden" name="action" value="add_category" />
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category Name</label>
                        <input type="text" name="category_name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent" placeholder="Enter category" />
                    </div>
                </div>
                <div class="flex gap-4 mt-6">
                    <button type="button" onclick="closeAddCategoryModal()" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">Add Category</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Update Product Modal -->
    <div id="updateModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-8 max-w-md w-full mx-4">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Update Product</h2>
            <form method="POST" id="updateForm">
                <input type="hidden" name="action" value="update" />
                <input type="hidden" name="product_id" id="updateProductId"/>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Product Name</label>
                        <input type="text" name="name" id="updateName" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                        <select name="category_id" id="updateCategory" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                            <?php endforeach; ?>    
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Price (₹)</label>
                        <input type="number" step="0.01" name="price" id="updatePrice" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                        <input type="number" name="quantity" id="updateQuantity" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent" />
                    </div>
                </div>
                <div class="flex gap-4 mt-6">
                    <button type="button" onclick="closeUpdateModal()" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">Update Product</button>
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
        function openAddCategoryModal() {
            document.getElementById('addCategoryModal').classList.remove('hidden');
        }
        function closeAddCategoryModal() {
            document.getElementById('addCategoryModal').classList.add('hidden');
        }
        document.querySelectorAll('.openUpdateModalBtn').forEach(button => {
            button.addEventListener('click', () => {
                document.getElementById('updateProductId').value = button.getAttribute('data-id');
                document.getElementById('updateName').value = button.getAttribute('data-name');
                document.getElementById('updateCategory').value = button.getAttribute('data-category_id');
                document.getElementById('updatePrice').value = button.getAttribute('data-price');
                document.getElementById('updateQuantity').value = button.getAttribute('data-quantity');
                document.getElementById('updateModal').classList.remove('hidden');
            });
        });
        function closeUpdateModal() {
            document.getElementById('updateModal').classList.add('hidden');
        }
    </script>
</body>
</html>
