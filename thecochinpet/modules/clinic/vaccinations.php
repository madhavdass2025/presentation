<?php
require_once '../../includes/config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';

checkAuth();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_log'])) {
    $pet_id = intval($_POST['pet_id']);
    $vaccine = sanitize($_POST['vaccine_name']);
    $given = sanitize($_POST['given_date']);
    $due = sanitize($_POST['due_date']);
    $batch = sanitize($_POST['batch_number']);

    $stmt = $conn->prepare("INSERT INTO vaccination_log (pet_id, vaccine_name, given_date, due_date, batch_number) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $pet_id, $vaccine, $given, $due, $batch);
    $stmt->execute();
}

$logs = $conn->query("SELECT v.*, p.name as pet_name FROM vaccination_log v JOIN pets p ON v.pet_id = p.id ORDER BY v.due_date ASC");
$pets = $conn->query("SELECT p.id, p.name, o.name as owner_name FROM pets p JOIN owners o ON p.owner_id = o.id ORDER BY p.name");

$pageTitle = "Vaccination Tracker";
include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-slate-800">Immunization Tracking</h1>
    <button onclick="document.getElementById('vacModal').classList.remove('hidden')" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded transition-colors">
        <i class="fas fa-syringe mr-2"></i> Log Vaccination
    </button>
</div>

<div class="bg-white rounded-lg shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                <th class="px-6 py-3">Pet Name</th>
                <th class="px-6 py-3">Vaccine</th>
                <th class="px-6 py-3">Date Given</th>
                <th class="px-6 py-3">Next Due</th>
                <th class="px-6 py-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php while($log = $logs->fetch_assoc()):
                $is_overdue = (strtotime($log['due_date']) < time() && $log['due_date'] != '');
            ?>
            <tr>
                <td class="px-6 py-4 font-bold text-slate-800"><?php echo $log['pet_name']; ?></td>
                <td class="px-6 py-4 text-sm"><?php echo $log['vaccine_name']; ?></td>
                <td class="px-6 py-4 text-sm"><?php echo date('M d, Y', strtotime($log['given_date'])); ?></td>
                <td class="px-6 py-4 text-sm font-semibold <?php echo $is_overdue ? 'text-red-600' : 'text-teal-600'; ?>">
                    <?php echo date('M d, Y', strtotime($log['due_date'])); ?>
                </td>
                <td class="px-6 py-4">
                    <?php if($is_overdue): ?>
                        <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-bold italic">Overdue</span>
                    <?php else: ?>
                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">Scheduled</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Log Modal -->
<div id="vacModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
        <div class="px-6 py-4 bg-slate-50 border-b flex justify-between items-center">
            <h3 class="font-bold text-slate-800">Log New Vaccination</h3>
            <button onclick="document.getElementById('vacModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="" method="POST" class="p-6">
            <input type="hidden" name="add_log" value="1">
            <div class="mb-4">
                <label class="block text-slate-700 text-xs font-bold mb-1">Select Pet</label>
                <select name="pet_id" required class="w-full border rounded px-3 py-2 text-sm">
                    <?php while($pet = $pets->fetch_assoc()): ?>
                        <option value="<?php echo $pet['id']; ?>"><?php echo $pet['name']; ?> (<?php echo $pet['owner_name']; ?>)</option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-slate-700 text-xs font-bold mb-1">Vaccine Name</label>
                <input type="text" name="vaccine_name" required class="w-full border rounded px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-slate-700 text-xs font-bold mb-1">Date Given</label>
                    <input type="date" name="given_date" required class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-slate-700 text-xs font-bold mb-1">Next Due Date</label>
                    <input type="date" name="due_date" required class="w-full border rounded px-3 py-2 text-sm">
                </div>
            </div>
            <div class="mb-6">
                <label class="block text-slate-700 text-xs font-bold mb-1">Batch Number</label>
                <input type="text" name="batch_number" class="w-full border rounded px-3 py-2 text-sm">
            </div>
            <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold py-2 rounded transition-colors">
                Save Vaccination Log
            </button>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
