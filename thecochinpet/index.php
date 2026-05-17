<?php
require_once 'includes/config.php';
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

checkAuth();

$pageTitle = "Dashboard";
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-slate-800">Welcome, <?php echo $_SESSION['full_name']; ?></h1>
    <p class="text-slate-500">Here's what's happening at The Cochin Pets today.</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-100">
        <div class="text-slate-500 text-sm font-medium mb-1">Today's Appointments</div>
        <div class="text-2xl font-bold text-slate-800">12</div>
        <div class="text-teal-500 text-xs mt-2"><i class="fas fa-arrow-up"></i> 4 since yesterday</div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-100">
        <div class="text-slate-500 text-sm font-medium mb-1">Sales Today</div>
        <div class="text-2xl font-bold text-slate-800"><?php echo formatCurrency(12500); ?></div>
        <div class="text-teal-500 text-xs mt-2"><i class="fas fa-arrow-up"></i> 12% increase</div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-100">
        <div class="text-slate-500 text-sm font-medium mb-1">New Pets</div>
        <div class="text-2xl font-bold text-slate-800">5</div>
        <div class="text-slate-400 text-xs mt-2">Target: 10 per week</div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-100">
        <div class="text-slate-500 text-sm font-medium mb-1">Low Stock Items</div>
        <div class="text-2xl font-bold text-red-500">8</div>
        <a href="modules/inventory/stock_alerts.php" class="text-blue-500 text-xs mt-2 hover:underline">View items</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Appointments -->
    <div class="bg-white rounded-lg shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
            <h2 class="font-bold text-slate-800">Today's Appointments</h2>
            <a href="modules/clinic/consultations.php" class="text-sm text-teal-600 font-semibold hover:underline">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-3">Pet & Owner</th>
                        <th class="px-6 py-3">Service</th>
                        <th class="px-6 py-3">Time</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <!-- Placeholder data -->
                    <tr>
                        <td class="px-6 py-4">
                            <div class="font-semibold text-slate-800">Buddy</div>
                            <div class="text-xs text-slate-500">Rahul Sharma</div>
                        </td>
                        <td class="px-6 py-4 text-sm">Grooming (Full)</td>
                        <td class="px-6 py-4 text-sm">10:30 AM</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">Pending</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Sales -->
    <div class="bg-white rounded-lg shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
            <h2 class="font-bold text-slate-800">Recent Sales</h2>
            <a href="modules/shop/pos.php" class="text-sm text-teal-600 font-semibold hover:underline">New Sale</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-3">Bill ID</th>
                        <th class="px-6 py-3">Customer</th>
                        <th class="px-6 py-3">Amount</th>
                        <th class="px-6 py-3">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <!-- Placeholder data -->
                    <tr>
                        <td class="px-6 py-4 text-sm">#INV-1001</td>
                        <td class="px-6 py-4 text-sm">Anjali Nair</td>
                        <td class="px-6 py-4 text-sm font-semibold text-slate-800">₹2,450.00</td>
                        <td class="px-6 py-4">
                            <button class="text-slate-400 hover:text-teal-600"><i class="fas fa-eye"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
