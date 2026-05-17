<?php
require_once '../../includes/config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';

checkAuth();

$alerts = $conn->query("SELECT * FROM inventory_items WHERE stock_quantity <= low_stock_threshold ORDER BY stock_quantity ASC");

$pageTitle = "Low Stock Alerts";
include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-slate-800">Inventory Alerts</h1>
    <p class="text-slate-500 text-sm mt-1">Items that have reached or dropped below their low-stock threshold.</p>
</div>

<div class="bg-white rounded-lg shadow-sm border border-red-100 overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-red-50 text-red-600 text-xs uppercase tracking-wider">
                <th class="px-6 py-3">Item Name</th>
                <th class="px-6 py-3">Current Stock</th>
                <th class="px-6 py-3">Threshold</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php while($item = $alerts->fetch_assoc()): ?>
            <tr>
                <td class="px-6 py-4">
                    <div class="font-bold text-slate-800"><?php echo $item['name']; ?></div>
                    <div class="text-xs text-slate-500"><?php echo $item['category']; ?></div>
                </td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 bg-red-100 text-red-700 font-bold rounded"><?php echo $item['stock_quantity']; ?> <?php echo $item['unit']; ?></span>
                </td>
                <td class="px-6 py-4 text-sm text-slate-500"><?php echo $item['low_stock_threshold']; ?></td>
                <td class="px-6 py-4">
                    <?php if($item['stock_quantity'] <= 0): ?>
                        <span class="text-xs font-bold text-red-600 uppercase tracking-tighter">Out of Stock</span>
                    <?php else: ?>
                        <span class="text-xs font-bold text-orange-600 uppercase tracking-tighter">Low Stock</span>
                    <?php endif; ?>
                </td>
                <td class="px-6 py-4 text-right">
                    <button class="bg-slate-800 text-white text-xs px-3 py-1.5 rounded hover:bg-slate-900 transition-colors">Order Now</button>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php if($alerts->num_rows == 0): ?>
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-slate-400 italic">No low stock items detected. Inventory is healthy!</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../../includes/footer.php'; ?>
