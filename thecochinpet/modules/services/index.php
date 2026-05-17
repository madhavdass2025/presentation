<?php
require_once '../../includes/config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';

checkAuth();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_service'])) {
    $name = sanitize($_POST['name']);
    $category = sanitize($_POST['category']);
    $price = sanitize($_POST['price']);
    $description = sanitize($_POST['description']);

    $stmt = $conn->prepare("INSERT INTO services (name, category, price, description) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $name, $category, $price, $description);
    $stmt->execute();
}

$services = $conn->query("SELECT * FROM services ORDER BY category, name");

$pageTitle = "Service Master";
include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-slate-800">Services & Pricing</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-3">Service Name</th>
                        <th class="px-6 py-3">Category</th>
                        <th class="px-6 py-3">Price</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php while($service = $services->fetch_assoc()): ?>
                    <tr>
                        <td class="px-6 py-4 font-semibold text-slate-800"><?php echo $service['name']; ?></td>
                        <td class="px-6 py-4 text-sm text-slate-500"><?php echo $service['category']; ?></td>
                        <td class="px-6 py-4 font-bold text-slate-800"><?php echo formatCurrency($service['price']); ?></td>
                        <td class="px-6 py-4 text-right">
                            <button class="text-blue-600 hover:text-blue-800 mx-1"><i class="fas fa-edit"></i></button>
                            <button class="text-red-600 hover:text-red-800 mx-1"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-100">
            <h2 class="font-bold text-slate-800 mb-4">Add New Service</h2>
            <form action="" method="POST">
                <input type="hidden" name="add_service" value="1">
                <div class="mb-4">
                    <label class="block text-slate-700 text-xs font-bold mb-1">Service Name *</label>
                    <input type="text" name="name" required class="w-full border rounded px-3 py-1.5 text-sm focus:outline-none focus:ring-1 focus:ring-teal-500">
                </div>
                <div class="mb-4">
                    <label class="block text-slate-700 text-xs font-bold mb-1">Category</label>
                    <select name="category" class="w-full border rounded px-3 py-1.5 text-sm focus:outline-none focus:ring-1 focus:ring-teal-500">
                        <option value="Grooming">Grooming</option>
                        <option value="Consultation">Consultation</option>
                        <option value="Surgery">Surgery</option>
                        <option value="Lab">Lab</option>
                        <option value="Vaccination">Vaccination</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-slate-700 text-xs font-bold mb-1">Price (₹) *</label>
                    <input type="number" step="0.01" name="price" required class="w-full border rounded px-3 py-1.5 text-sm focus:outline-none focus:ring-1 focus:ring-teal-500">
                </div>
                <div class="mb-6">
                    <label class="block text-slate-700 text-xs font-bold mb-1">Description</label>
                    <textarea name="description" rows="2" class="w-full border rounded px-3 py-1.5 text-sm focus:outline-none focus:ring-1 focus:ring-teal-500"></textarea>
                </div>
                <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold py-2 rounded text-sm transition-colors">
                    Save Service
                </button>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
