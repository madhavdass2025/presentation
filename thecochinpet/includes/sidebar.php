<!-- Sidebar -->
<aside id="sidebar" class="bg-slate-900 text-white w-64 flex-shrink-0 flex flex-col transition-all duration-300">
    <div class="p-4 border-b border-slate-700 flex justify-between items-center">
        <span class="text-xl font-bold tracking-wider uppercase"><?php echo APP_NAME; ?></span>
    </div>
    <nav class="flex-1 overflow-y-auto py-4">
        <!-- General -->
        <div class="px-4 mb-4">
            <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">General</h3>
            <a href="<?php echo BASE_URL; ?>/index.php" class="flex items-center p-2 sidebar-item rounded transition-colors mb-1">
                <i class="fas fa-home w-6"></i> <span>Dashboard</span>
            </a>
        </div>

        <!-- Masters -->
        <div class="px-4 mb-4">
            <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Masters</h3>
            <a href="<?php echo BASE_URL; ?>/modules/owners/index.php" class="flex items-center p-2 sidebar-item rounded transition-colors mb-1">
                <i class="fas fa-users w-6"></i> <span>Owners & Pets</span>
            </a>
            <a href="<?php echo BASE_URL; ?>/modules/services/index.php" class="flex items-center p-2 sidebar-item rounded transition-colors mb-1">
                <i class="fas fa-concierge-bell w-6"></i> <span>Services</span>
            </a>
            <a href="<?php echo BASE_URL; ?>/modules/suppliers/index.php" class="flex items-center p-2 sidebar-item rounded transition-colors mb-1">
                <i class="fas fa-truck w-6"></i> <span>Suppliers</span>
            </a>
        </div>

        <!-- Shop -->
        <div class="px-4 mb-4">
            <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Shop</h3>
            <a href="<?php echo BASE_URL; ?>/modules/shop/pos.php" class="flex items-center p-2 sidebar-item rounded transition-colors mb-1">
                <i class="fas fa-cash-register w-6"></i> <span>POS Checkout</span>
            </a>
            <a href="<?php echo BASE_URL; ?>/modules/inventory/index.php?type=shop" class="flex items-center p-2 sidebar-item rounded transition-colors mb-1">
                <i class="fas fa-boxes w-6"></i> <span>Retail Inventory</span>
            </a>
        </div>

        <!-- Grooming -->
        <div class="px-4 mb-4">
            <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Grooming</h3>
            <a href="<?php echo BASE_URL; ?>/modules/grooming/appointments.php" class="flex items-center p-2 sidebar-item rounded transition-colors mb-1">
                <i class="fas fa-cut w-6"></i> <span>Salon Queue</span>
            </a>
        </div>

        <!-- Clinic -->
        <div class="px-4 mb-4">
            <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Clinic</h3>
            <a href="<?php echo BASE_URL; ?>/modules/clinic/consultations.php" class="flex items-center p-2 sidebar-item rounded transition-colors mb-1">
                <i class="fas fa-stethoscope w-6"></i> <span>Consultations</span>
            </a>
            <a href="<?php echo BASE_URL; ?>/modules/clinic/vaccinations.php" class="flex items-center p-2 sidebar-item rounded transition-colors mb-1">
                <i class="fas fa-syringe w-6"></i> <span>Vaccinations</span>
            </a>
            <a href="<?php echo BASE_URL; ?>/modules/clinic/surgeries.php" class="flex items-center p-2 sidebar-item rounded transition-colors mb-1">
                <i class="fas fa-microscope w-6"></i> <span>Surgeries</span>
            </a>
            <a href="<?php echo BASE_URL; ?>/modules/clinic/lab_results.php" class="flex items-center p-2 sidebar-item rounded transition-colors mb-1">
                <i class="fas fa-vial w-6"></i> <span>Laboratory</span>
            </a>
            <a href="<?php echo BASE_URL; ?>/modules/inventory/index.php?type=clinic" class="flex items-center p-2 sidebar-item rounded transition-colors mb-1">
                <i class="fas fa-pills w-6"></i> <span>Pharmacy</span>
            </a>
        </div>

        <!-- Inventory -->
        <div class="px-4 mb-4">
            <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Inventory</h3>
            <a href="<?php echo BASE_URL; ?>/modules/inventory/stock_alerts.php" class="flex items-center p-2 sidebar-item rounded transition-colors mb-1 text-red-400">
                <i class="fas fa-exclamation-triangle w-6"></i> <span>Low Stock</span>
            </a>
        </div>

        <!-- Reports -->
        <div class="px-4 mb-4">
            <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Reports</h3>
            <a href="<?php echo BASE_URL; ?>/modules/reports/sales.php" class="flex items-center p-2 sidebar-item rounded transition-colors mb-1">
                <i class="fas fa-chart-line w-6"></i> <span>Sales Reports</span>
            </a>
        </div>
    </nav>
    <div class="p-4 border-t border-slate-700">
        <a href="<?php echo BASE_URL; ?>/logout.php" class="flex items-center p-2 sidebar-item rounded transition-colors text-slate-400 hover:text-white">
            <i class="fas fa-sign-out-alt w-6"></i> <span>Logout</span>
        </a>
    </div>
</aside>

<!-- Main Content wrapper -->
<main class="flex-1 overflow-y-auto">
    <div class="p-8">
