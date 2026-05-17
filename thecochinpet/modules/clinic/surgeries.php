<?php
require_once '../../includes/config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';

checkAuth(['Admin', 'Vet/Staff']);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['schedule'])) {
    $pet_id = intval($_POST['pet_id']);
    $vet_id = $_SESSION['user_id'];
    $name = sanitize($_POST['surgery_name']);
    $date = sanitize($_POST['surgery_date']);
    $pre_op = sanitize($_POST['pre_op_checklist']);

    $stmt = $conn->prepare("INSERT INTO surgeries (pet_id, vet_id, surgery_name, surgery_date, pre_op_checklist) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iisss", $pet_id, $vet_id, $name, $date, $pre_op);
    $stmt->execute();
}

$surgeries = $conn->query("SELECT s.*, p.name as pet_name, u.full_name as vet_name
                         FROM surgeries s
                         JOIN pets p ON s.pet_id = p.id
                         JOIN users u ON s.vet_id = u.id
                         ORDER BY s.surgery_date DESC");

$pets = $conn->query("SELECT p.id, p.name, o.name as owner_name FROM pets p JOIN owners o ON p.owner_id = o.id ORDER BY p.name");

$pageTitle = "Surgery Scheduling";
include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-slate-800">Surgery & OT Management</h1>
    <button onclick="document.getElementById('surModal').classList.remove('hidden')" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded transition-colors">
        <i class="fas fa-plus mr-2"></i> Schedule Surgery
    </button>
</div>

<div class="bg-white rounded-lg shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                <th class="px-6 py-3">Pet Name</th>
                <th class="px-6 py-3">Surgery Type</th>
                <th class="px-6 py-3">Surgeon</th>
                <th class="px-6 py-3">Date</th>
                <th class="px-6 py-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php while($s = $surgeries->fetch_assoc()): ?>
            <tr>
                <td class="px-6 py-4 font-bold text-slate-800"><?php echo $s['pet_name']; ?></td>
                <td class="px-6 py-4 text-sm font-semibold"><?php echo $s['surgery_name']; ?></td>
                <td class="px-6 py-4 text-sm text-slate-500">Dr. <?php echo $s['vet_name']; ?></td>
                <td class="px-6 py-4 text-sm"><?php echo date('M d, Y H:i', strtotime($s['surgery_date'])); ?></td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold"><?php echo $s['status']; ?></span>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div id="surModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-lg">
        <div class="px-6 py-4 bg-slate-50 border-b flex justify-between items-center">
            <h3 class="font-bold text-slate-800">Schedule New Surgery</h3>
            <button onclick="document.getElementById('surModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="" method="POST" class="p-6">
            <input type="hidden" name="schedule" value="1">
            <div class="mb-4">
                <label class="block text-slate-700 text-xs font-bold mb-1">Select Pet</label>
                <select name="pet_id" required class="w-full border rounded px-3 py-2 text-sm">
                    <?php while($pet = $pets->fetch_assoc()): ?>
                        <option value="<?php echo $pet['id']; ?>"><?php echo $pet['name']; ?> (<?php echo $pet['owner_name']; ?>)</option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-slate-700 text-xs font-bold mb-1">Surgery Name</label>
                <input type="text" name="surgery_name" required class="w-full border rounded px-3 py-2 text-sm" placeholder="e.g. Spaying, Dental Cleaning">
            </div>
            <div class="mb-4">
                <label class="block text-slate-700 text-xs font-bold mb-1">Schedule Date & Time</label>
                <input type="datetime-local" name="surgery_date" required class="w-full border rounded px-3 py-2 text-sm">
            </div>
            <div class="mb-6">
                <label class="block text-slate-700 text-xs font-bold mb-1">Pre-Op Checklist / Notes</label>
                <textarea name="pre_op_checklist" rows="3" class="w-full border rounded px-3 py-2 text-sm" placeholder="Fasting instructions, etc."></textarea>
            </div>
            <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold py-2 rounded transition-colors shadow">
                SCHEDULE SURGERY
            </button>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
