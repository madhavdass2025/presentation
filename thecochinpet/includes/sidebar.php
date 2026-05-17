<?php
require_once 'config.php';
require_once 'db_connect.php';
require_once 'functions.php';

checkAuth();

$user = $_SESSION['username'] ?? 'User';
$role = $_SESSION['role'] ?? 'Staff';
?>

<!-- Sidebar -->
<aside id="sidebar" class="bg-slate-900 text-white w-64 flex-shrink-0 flex flex-col transition-all duration-300">
    <div class="p-4 border-b border-slate-700 flex flex-col">
        <span class="text-lg font-bold tracking-tight uppercase text-teal-400">The Cochin Pet Clinic</span>
        <span class="text-xs text-slate-500 mt-1">Logged in as: <span class="text-red-500 font-semibold"><?php echo h(strtoupper($user)); ?></span></span>
    </div>

    <nav class="flex-1 overflow-y-auto py-4 scrollbar-thin scrollbar-thumb-slate-700">
        <!-- Main Section -->
        <div class="px-4 mb-4">
            <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 border-b border-slate-800 pb-1">Main</h3>
            <a href="<?php echo BASE_URL; ?>/index.php" class="flex items-center p-2 sidebar-item rounded transition-colors mb-1">
                <i class="fas fa-home w-5 text-slate-400"></i> <span class="ml-2">Dashboard</span>
            </a>
            <a href="<?php echo BASE_URL; ?>/modules/clinic/consultations.php" class="flex items-center p-2 sidebar-item rounded transition-colors mb-1">
                <i class="fas fa-stethoscope w-5 text-slate-400"></i> <span class="ml-2">Guest (Consultations)</span>
            </a>
        </div>

        <!-- Med Activities -->
        <div class="px-4 mb-4">
            <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 border-b border-slate-800 pb-1">Med Activities</h3>
            <div class="group">
                <button onclick="toggleSubmenu('med-sub')" class="w-full flex items-center justify-between p-2 sidebar-item rounded transition-colors mb-1">
                    <span class="flex items-center"><i class="fas fa-notes-medical w-5 text-slate-400"></i> <span class="ml-2">Case Sheet Details</span></span>
                    <i class="fas fa-chevron-down text-xs transition-transform duration-200" id="med-sub-icon"></i>
                </button>
                <div id="med-sub" class="hidden pl-8 space-y-1">
                    <a href="<?php echo BASE_URL; ?>/modules/clinic/consultations.php" class="block p-1.5 text-sm text-slate-400 hover:text-white transition-colors">Case Sheet Bill</a>
                    <a href="<?php echo BASE_URL; ?>/modules/clinic/consultations.php" class="block p-1.5 text-sm text-slate-400 hover:text-white transition-colors">Today's Case Sheet</a>
                </div>
            </div>
        </div>

        <!-- Activities Section -->
        <div class="px-4 mb-4">
            <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 border-b border-slate-800 pb-1">Activities</h3>

            <div class="group mb-1">
                <button onclick="toggleSubmenu('reg-sub')" class="w-full flex items-center justify-between p-2 sidebar-item rounded transition-colors">
                    <span class="flex items-center"><i class="fas fa-id-card w-5 text-slate-400"></i> <span class="ml-2 text-xs font-bold">Registration / Consult</span></span>
                    <i class="fas fa-chevron-down text-xs" id="reg-sub-icon"></i>
                </button>
                <div id="reg-sub" class="hidden pl-8 space-y-1 mt-1">
                    <a href="<?php echo BASE_URL; ?>/modules/owners/add_owner.php" class="block p-1.5 text-xs text-slate-400 hover:text-white">New Registration</a>
                    <a href="<?php echo BASE_URL; ?>/modules/owners/index.php" class="block p-1.5 text-xs text-slate-400 hover:text-white">Registration List</a>
                    <a href="<?php echo BASE_URL; ?>/modules/clinic/consultations.php" class="block p-1.5 text-xs text-slate-400 hover:text-white">Consultation</a>
                </div>
            </div>

            <div class="group mb-1">
                <button onclick="toggleSubmenu('bill-sub')" class="w-full flex items-center justify-between p-2 sidebar-item rounded transition-colors">
                    <span class="flex items-center"><i class="fas fa-file-invoice-dollar w-5 text-slate-400"></i> <span class="ml-2">Billing</span></span>
                    <i class="fas fa-chevron-down text-xs" id="bill-sub-icon"></i>
                </button>
                <div id="bill-sub" class="hidden pl-8 space-y-1 mt-1 text-xs">
                    <a href="<?php echo BASE_URL; ?>/modules/shop/pos.php" class="block p-1.5 text-slate-400 hover:text-white">New Bill Generation</a>
                    <a href="<?php echo BASE_URL; ?>/modules/reports/sales.php" class="block p-1.5 text-slate-400 hover:text-white">All Bills</a>
                </div>
            </div>

            <a href="<?php echo BASE_URL; ?>/modules/clinic/lab_results.php" class="flex items-center p-2 sidebar-item rounded transition-colors mb-1">
                <i class="fas fa-vials w-5 text-slate-400"></i> <span class="ml-2">Laboratory Report</span>
            </a>
        </div>

        <!-- Master Data (Admin Only) -->
        <?php if ($role === 'Admin'): ?>
        <div class="px-4 mb-4">
            <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 border-b border-slate-800 pb-1">Administration</h3>
            <div class="group">
                <button onclick="toggleSubmenu('master-sub')" class="w-full flex items-center justify-between p-2 sidebar-item rounded transition-colors mb-1">
                    <span class="flex items-center"><i class="fas fa-tools w-5 text-slate-400"></i> <span class="ml-2">Master Config</span></span>
                    <i class="fas fa-chevron-down text-xs" id="master-sub-icon"></i>
                </button>
                <div id="master-sub" class="hidden pl-8 space-y-1 text-xs">
                    <a href="<?php echo BASE_URL; ?>/modules/inventory/index.php" class="block p-1.5 text-slate-400 hover:text-white">Add Medicine</a>
                    <a href="<?php echo BASE_URL; ?>/modules/services/index.php" class="block p-1.5 text-slate-400 hover:text-white">Add Services</a>
                    <a href="<?php echo BASE_URL; ?>/modules/clinic/lab_results.php" class="block p-1.5 text-slate-400 hover:text-white">Add Laboratory</a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </nav>

    <div class="p-4 border-t border-slate-700 space-y-2">
        <a href="<?php echo BASE_URL; ?>/logout.php" class="flex items-center p-2 sidebar-item rounded transition-colors text-red-400 hover:text-red-300 text-sm">
            <i class="fas fa-power-off w-5"></i> <span class="ml-2">Logout</span>
        </a>
    </div>
</aside>

<script>
function toggleSubmenu(id) {
    const sub = document.getElementById(id);
    const icon = document.getElementById(id + '-icon');
    if (sub.classList.contains('hidden')) {
        sub.classList.remove('hidden');
        icon.classList.add('rotate-180');
    } else {
        sub.classList.add('hidden');
        icon.classList.remove('rotate-180');
    }
}
</script>

<!-- Main Content wrapper -->
<main class="flex-1 overflow-y-auto">
    <div class="p-8">
