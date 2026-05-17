<?php
require_once '../../includes/config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';

checkAuth();

$suppliers = $conn->query("SELECT * FROM suppliers ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_supplier'])) {
    $name = sanitize($_POST['name']);
    $contact = sanitize($_POST['contact_person']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $address = sanitize($_POST['address']);

    $stmt = $conn->prepare("INSERT INTO suppliers (name, contact_person, phone, email, address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $contact, $phone, $email, $address);
    $stmt->execute();
    redirect("index.php");
}

$pageTitle = "Suppliers";
include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-slate-800">Suppliers & Vendors</h1>
    <button onclick="document.getElementById('supModal').classList.remove('hidden')" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded transition-colors">
        <i class="fas fa-plus mr-2"></i> Add Supplier
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php while($sup = $suppliers->fetch_assoc()): ?>
    <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-100">
        <h3 class="text-xl font-bold text-slate-800 mb-2"><?php echo $sup['name']; ?></h3>
        <div class="text-sm text-slate-600 mb-4">
            <div class="mb-1"><i class="fas fa-user-tie mr-2 text-slate-400"></i> <?php echo $sup['contact_person']; ?></div>
            <div class="mb-1"><i class="fas fa-phone mr-2 text-slate-400"></i> <?php echo $sup['phone']; ?></div>
            <div class="mb-1"><i class="fas fa-envelope mr-2 text-slate-400"></i> <?php echo $sup['email']; ?></div>
        </div>
        <p class="text-xs text-slate-400 bg-slate-50 p-2 rounded"><?php echo $sup['address']; ?></p>
    </div>
    <?php endwhile; ?>
</div>

<div id="supModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
        <div class="px-6 py-4 bg-slate-50 border-b flex justify-between items-center">
            <h3 class="font-bold text-slate-800">Add New Supplier</h3>
            <button onclick="document.getElementById('supModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="" method="POST" class="p-6">
            <input type="hidden" name="add_supplier" value="1">
            <div class="mb-4">
                <label class="block text-slate-700 text-xs font-bold mb-1">Company Name *</label>
                <input type="text" name="name" required class="w-full border rounded px-3 py-2 text-sm">
            </div>
            <div class="mb-4">
                <label class="block text-slate-700 text-xs font-bold mb-1">Contact Person</label>
                <input type="text" name="contact_person" class="w-full border rounded px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-slate-700 text-xs font-bold mb-1">Phone</label>
                    <input type="text" name="phone" class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-slate-700 text-xs font-bold mb-1">Email</label>
                    <input type="email" name="email" class="w-full border rounded px-3 py-2 text-sm">
                </div>
            </div>
            <div class="mb-6">
                <label class="block text-slate-700 text-xs font-bold mb-1">Address</label>
                <textarea name="address" rows="2" class="w-full border rounded px-3 py-2 text-sm"></textarea>
            </div>
            <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold py-2 rounded transition-colors">
                Save Supplier
            </button>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
