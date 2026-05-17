<?php
require_once '../../includes/config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';

checkAuth();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['checkout'])) {
    $owner_id = intval($_POST['owner_id']);
    $items = $_POST['items']; // Array of item_id => quantity
    $total = 0;

    // Start transaction
    $conn->begin_transaction();
    try {
        // Create billing master
        $stmt = $conn->prepare("INSERT INTO billing_master (owner_id, total_amount, payable_amount, payment_method) VALUES (?, 0, 0, 'Cash')");
        $stmt->bind_param("i", $owner_id);
        $stmt->execute();
        $billing_id = $conn->insert_id;

        foreach ($items as $item_id => $qty) {
            if ($qty <= 0) continue;

            $res = $conn->query("SELECT price, name, stock_quantity FROM inventory_items WHERE id = " . intval($item_id));
            $item_data = $res->fetch_assoc();

            $subtotal = $item_data['price'] * $qty;
            $total += $subtotal;

            // Add billing detail
            $stmt = $conn->prepare("INSERT INTO billing_details (billing_id, item_type, item_id, quantity, unit_price, subtotal) VALUES (?, 'Product', ?, ?, ?, ?)");
            $stmt->bind_param("iiidd", $billing_id, $item_id, $qty, $item_data['price'], $subtotal);
            $stmt->execute();

            // Reduce stock
            $conn->query("UPDATE inventory_items SET stock_quantity = stock_quantity - $qty WHERE id = " . intval($item_id));
        }

        // Update total in master
        $conn->query("UPDATE billing_master SET total_amount = $total, payable_amount = $total WHERE id = $billing_id");

        $conn->commit();
        $success = "Sale completed successfully! Bill ID: #INV-$billing_id";
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Error during checkout: " . $e->getMessage();
    }
}

$shop_items = $conn->query("SELECT * FROM inventory_items WHERE category = 'Shop Product' AND stock_quantity > 0");
$owners = $conn->query("SELECT id, name FROM owners ORDER BY name");

$pageTitle = "POS Checkout";
include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-slate-800">Point of Sale (POS)</h1>
</div>

<?php if (isset($success)): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6"><?php echo $success; ?></div>
<?php endif; ?>

<form action="" method="POST">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Product Selection -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-sm border border-slate-100 overflow-hidden">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                            <th class="px-6 py-3">Product</th>
                            <th class="px-6 py-3">Price</th>
                            <th class="px-6 py-3">Stock</th>
                            <th class="px-6 py-3 w-32">Quantity</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php while($item = $shop_items->fetch_assoc()): ?>
                        <tr>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-800"><?php echo $item['name']; ?></div>
                                <div class="text-xs text-slate-500"><?php echo $item['sku']; ?></div>
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold"><?php echo formatCurrency($item['price']); ?></td>
                            <td class="px-6 py-4 text-sm text-slate-500"><?php echo $item['stock_quantity']; ?></td>
                            <td class="px-6 py-4">
                                <input type="number" name="items[<?php echo $item['id']; ?>]" min="0" max="<?php echo $item['stock_quantity']; ?>" value="0" class="w-20 border rounded px-2 py-1 text-sm focus:outline-none focus:ring-1 focus:ring-teal-500">
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Checkout Sidebar -->
        <div class="space-y-6">
            <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-100">
                <h2 class="font-bold text-slate-800 mb-4">Customer Details</h2>
                <div class="mb-4">
                    <label class="block text-slate-700 text-xs font-bold mb-1">Select Owner</label>
                    <select name="owner_id" required class="w-full border rounded px-3 py-2 text-sm">
                        <option value="">Select Customer</option>
                        <?php while($owner = $owners->fetch_assoc()): ?>
                            <option value="<?php echo $owner['id']; ?>"><?php echo $owner['name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <div class="bg-slate-900 text-white p-6 rounded-lg shadow-md">
                <h2 class="font-bold text-lg mb-4">Order Summary</h2>
                <div class="flex justify-between mb-2 text-slate-400">
                    <span>Subtotal</span>
                    <span id="subtotal">₹0.00</span>
                </div>
                <div class="flex justify-between mb-4 text-slate-400">
                    <span>Tax (0%)</span>
                    <span>₹0.00</span>
                </div>
                <div class="border-t border-slate-700 pt-4 flex justify-between items-center mb-6">
                    <span class="font-bold text-xl">Total</span>
                    <span id="grand_total" class="font-bold text-2xl text-teal-400">₹0.00</span>
                </div>
                <button type="submit" name="checkout" class="w-full bg-teal-600 hover:bg-teal-700 text-white font-bold py-3 rounded-lg transition-colors shadow-lg">
                    COMPLETE CHECKOUT
                </button>
            </div>
        </div>
    </div>
</form>

<script>
// Logic to update totals dynamically can be added here
</script>

<?php include '../../includes/footer.php'; ?>
