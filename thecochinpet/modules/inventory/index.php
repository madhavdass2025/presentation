<?php
require_once '../../includes/config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';

checkAuth();

$type = isset($_GET['type']) ? sanitize($_GET['type']) : 'all';
$query = "SELECT * FROM inventory_items";
if ($type == 'shop') $query .= " WHERE category = 'Shop Product'";
if ($type == 'clinic') $query .= " WHERE category != 'Shop Product'";
$query .= " ORDER BY name";

$items = $conn->query($query);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_item'])) {
    $name = sanitize($_POST['name']);
    $category = sanitize($_POST['category']);
    $sku = sanitize($_POST['sku']);
    $price = sanitize($_POST['price']);
    $cost_price = sanitize($_POST['cost_price']);
    $stock = sanitize($_POST['stock_quantity']);
    $threshold = sanitize($_POST['low_stock_threshold']);
    $unit = sanitize($_POST['unit']);

    $stmt = $conn->prepare("INSERT INTO inventory_items (name, category, sku, price, cost_price, stock_quantity, low_stock_threshold, unit) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssddiis", $name, $category, $sku, $price, $cost_price, $stock, $threshold, $unit);
    $stmt->execute();
    redirect("index.php?type=$type");
}

$pageTitle = "Inventory Master";
include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-slate-800">
        <?php
            if($type == 'shop') echo "Shop Products";
            elseif($type == 'clinic') echo "Clinic Pharmacy & Consumables";
            else echo "All Inventory";
        ?>
    </h1>
    <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded transition-colors">
        <i class="fas fa-plus mr-2"></i> Add Item
    </button>
</div>

<div class="bg-white rounded-lg shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                <th class="px-6 py-3">Item Name</th>
                <th class="px-6 py-3">Category</th>
                <th class="px-6 py-3">SKU</th>
                <th class="px-6 py-3">Stock</th>
                <th class="px-6 py-3">Price</th>
                <th class="px-6 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php while($item = $items->fetch_assoc()): ?>
            <tr class="<?php echo ($item['stock_quantity'] <= $item['low_stock_threshold']) ? 'bg-red-50' : ''; ?>">
                <td class="px-6 py-4">
                    <div class="font-semibold text-slate-800"><?php echo $item['name']; ?></div>
                    <div class="text-xs text-slate-500"><?php echo $item['unit']; ?></div>
                </td>
                <td class="px-6 py-4 text-sm text-slate-500"><?php echo $item['category']; ?></td>
                <td class="px-6 py-4 text-sm font-mono"><?php echo $item['sku']; ?></td>
                <td class="px-6 py-4 text-sm">
                    <span class="font-bold <?php echo ($item['stock_quantity'] <= $item['low_stock_threshold']) ? 'text-red-600' : 'text-slate-800'; ?>">
                        <?php echo $item['stock_quantity']; ?>
                    </span>
                </td>
                <td class="px-6 py-4 text-sm font-semibold"><?php echo formatCurrency($item['price']); ?></td>
                <td class="px-6 py-4 text-right">
                    <button class="text-blue-600 hover:text-blue-800 mx-1"><i class="fas fa-edit"></i></button>
                    <button class="text-green-600 hover:text-green-800 mx-1" title="Add Batch"><i class="fas fa-layer-group"></i></button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Simple Modal -->
<div id="addModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl overflow-hidden">
        <div class="px-6 py-4 bg-slate-50 border-b flex justify-between items-center">
            <h3 class="font-bold text-slate-800">Add New Inventory Item</h3>
            <button onclick="document.getElementById('addModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="" method="POST" class="p-6">
            <input type="hidden" name="add_item" value="1">
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div class="col-span-2">
                    <label class="block text-slate-700 text-xs font-bold mb-1">Item Name *</label>
                    <input type="text" name="name" required class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-slate-700 text-xs font-bold mb-1">Category</label>
                    <select name="category" class="w-full border rounded px-3 py-2 text-sm">
                        <option value="Shop Product">Shop Product</option>
                        <option value="Clinic Pharmacy">Clinic Pharmacy</option>
                        <option value="Consumable">Consumable</option>
                    </select>
                </div>
                <div>
                    <label class="block text-slate-700 text-xs font-bold mb-1">SKU / Barcode</label>
                    <input type="text" name="sku" class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-slate-700 text-xs font-bold mb-1">Selling Price *</label>
                    <input type="number" step="0.01" name="price" required class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-slate-700 text-xs font-bold mb-1">Cost Price</label>
                    <input type="number" step="0.01" name="cost_price" class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-slate-700 text-xs font-bold mb-1">Initial Stock</label>
                    <input type="number" name="stock_quantity" value="0" class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-slate-700 text-xs font-bold mb-1">Low Stock Alert Level</label>
                    <input type="number" name="low_stock_threshold" value="5" class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-slate-700 text-xs font-bold mb-1">Unit (e.g. Bottle, Pkt, Tab)</label>
                    <input type="text" name="unit" class="w-full border rounded px-3 py-2 text-sm">
                </div>
            </div>
            <div class="flex justify-end mt-6">
                <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')" class="mr-4 text-slate-500 hover:text-slate-700 text-sm font-semibold">Cancel</button>
                <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 px-6 rounded transition-colors text-sm">
                    Save Item
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
