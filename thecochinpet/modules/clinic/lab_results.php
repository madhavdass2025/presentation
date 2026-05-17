<?php
require_once '../../includes/config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';

checkAuth(['Admin', 'Vet/Staff']);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_lab'])) {
    $pet_id = intval($_POST['pet_id']);
    $test = sanitize($_POST['test_name']);
    $result = sanitize($_POST['result_details']);
    $date = sanitize($_POST['test_date']);

    $stmt = $conn->prepare("INSERT INTO lab_results (pet_id, test_name, result_details, test_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $pet_id, $test, $result, $date);
    $stmt->execute();
}

$labs = $conn->query("SELECT l.*, p.name as pet_name FROM lab_results l JOIN pets p ON l.pet_id = p.id ORDER BY l.test_date DESC");
$pets = $conn->query("SELECT p.id, p.name, o.name as owner_name FROM pets p JOIN owners o ON p.owner_id = o.id ORDER BY p.name");

$pageTitle = "Laboratory Results";
include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-slate-800">Laboratory & Diagnostics</h1>
    <button onclick="document.getElementById('labModal').classList.remove('hidden')" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded transition-colors">
        <i class="fas fa-microscope mr-2"></i> Record Lab Result
    </button>
</div>

<div class="bg-white rounded-lg shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                <th class="px-6 py-3">Pet Name</th>
                <th class="px-6 py-3">Test Name</th>
                <th class="px-6 py-3">Date</th>
                <th class="px-6 py-3">Result Summary</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php while($l = $labs->fetch_assoc()): ?>
            <tr>
                <td class="px-6 py-4 font-bold text-slate-800"><?php echo $l['pet_name']; ?></td>
                <td class="px-6 py-4 text-sm font-semibold"><?php echo $l['test_name']; ?></td>
                <td class="px-6 py-4 text-sm"><?php echo date('M d, Y', strtotime($l['test_date'])); ?></td>
                <td class="px-6 py-4 text-sm text-slate-600 italic"><?php echo substr($l['result_details'], 0, 100); ?>...</td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div id="labModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-lg">
        <div class="px-6 py-4 bg-slate-50 border-b flex justify-between items-center">
            <h3 class="font-bold text-slate-800">New Lab Entry</h3>
            <button onclick="document.getElementById('labModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="" method="POST" class="p-6">
            <input type="hidden" name="save_lab" value="1">
            <div class="mb-4">
                <label class="block text-slate-700 text-xs font-bold mb-1">Select Pet</label>
                <select name="pet_id" required class="w-full border rounded px-3 py-2 text-sm">
                    <?php while($pet = $pets->fetch_assoc()): ?>
                        <option value="<?php echo $pet['id']; ?>"><?php echo $pet['name']; ?> (<?php echo $pet['owner_name']; ?>)</option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-slate-700 text-xs font-bold mb-1">Test Name</label>
                <input type="text" name="test_name" required class="w-full border rounded px-3 py-2 text-sm" placeholder="e.g. CBC, X-Ray Chest">
            </div>
            <div class="mb-4">
                <label class="block text-slate-700 text-xs font-bold mb-1">Test Date</label>
                <input type="date" name="test_date" required class="w-full border rounded px-3 py-2 text-sm">
            </div>
            <div class="mb-6">
                <label class="block text-slate-700 text-xs font-bold mb-1">Result Details</label>
                <textarea name="result_details" rows="4" class="w-full border rounded px-3 py-2 text-sm" placeholder="Findings and interpretations..."></textarea>
            </div>
            <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold py-2 rounded transition-colors shadow">
                SAVE LAB RESULT
            </button>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
