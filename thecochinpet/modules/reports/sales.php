<?php
require_once '../../includes/config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';

checkAuth(['Admin']);

$sales = $conn->query("SELECT b.*, o.name as owner_name
                      FROM billing_master b
                      JOIN owners o ON b.owner_id = o.id
                      ORDER BY b.billing_date DESC");

$stats = $conn->query("SELECT SUM(payable_amount) as total_rev, COUNT(*) as total_bills FROM billing_master")->fetch_assoc();

$pageTitle = "Sales Reports";
include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-slate-800">Sales Reports</h1>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-teal-500">
        <div class="text-slate-500 text-xs font-bold uppercase mb-1">Total Revenue</div>
        <div class="text-3xl font-bold text-slate-800"><?php echo formatCurrency($stats['total_rev'] ?? 0); ?></div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-blue-500">
        <div class="text-slate-500 text-xs font-bold uppercase mb-1">Total Invoices</div>
        <div class="text-3xl font-bold text-slate-800"><?php echo $stats['total_bills']; ?></div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                <th class="px-6 py-3">Invoice #</th>
                <th class="px-6 py-3">Customer</th>
                <th class="px-6 py-3">Date</th>
                <th class="px-6 py-3 text-right">Amount</th>
                <th class="px-6 py-3 text-right">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php while($row = $sales->fetch_assoc()): ?>
            <tr>
                <td class="px-6 py-4 font-mono text-sm">#INV-<?php echo $row['id']; ?></td>
                <td class="px-6 py-4 text-sm"><?php echo $row['owner_name']; ?></td>
                <td class="px-6 py-4 text-sm"><?php echo date('M d, Y', strtotime($row['billing_date'])); ?></td>
                <td class="px-6 py-4 text-sm text-right font-bold"><?php echo formatCurrency($row['payable_amount']); ?></td>
                <td class="px-6 py-4 text-right">
                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">Paid</span>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php if($sales->num_rows == 0): ?>
            <tr>
                <td colspan="5" class="px-6 py-8 text-center text-slate-400 italic">No sales recorded yet.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../../includes/footer.php'; ?>
