<?php
require_once '../../includes/config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';

checkAuth(['Admin', 'Vet/Staff']);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_consultation'])) {
    $pet_id = intval($_POST['pet_id']);
    $vet_id = $_SESSION['user_id'];
    $symptoms = sanitize($_POST['symptoms']);
    $vitals = sanitize($_POST['vitals']);
    $diagnosis = sanitize($_POST['diagnosis']);
    $treatment = sanitize($_POST['treatment_plan']);

    $stmt = $conn->prepare("INSERT INTO clinical_cases (pet_id, vet_id, symptoms, vitals, diagnosis, treatment_plan) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissss", $pet_id, $vet_id, $symptoms, $vitals, $diagnosis, $treatment);
    $stmt->execute();
    $case_id = $conn->insert_id;

    $success = "Consultation recorded successfully.";
}

$cases = $conn->query("SELECT c.*, p.name as pet_name, u.full_name as vet_name
                      FROM clinical_cases c
                      JOIN pets p ON c.pet_id = p.id
                      JOIN users u ON c.vet_id = u.id
                      ORDER BY c.case_date DESC");

$pets = $conn->query("SELECT p.id, p.name, o.name as owner_name FROM pets p JOIN owners o ON p.owner_id = o.id ORDER BY p.name");

$pageTitle = "Clinical Consultations";
include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-slate-800">Veterinary Consultations</h1>
    <button onclick="document.getElementById('consultModal').classList.remove('hidden')" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded transition-colors">
        <i class="fas fa-file-medical mr-2"></i> New Consultation
    </button>
</div>

<div class="grid grid-cols-1 gap-6">
    <?php while($case = $cases->fetch_assoc()): ?>
    <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-100">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h3 class="text-xl font-bold text-slate-800"><?php echo $case['pet_name']; ?></h3>
                <p class="text-slate-500 text-sm">Consulted by Dr. <?php echo $case['vet_name']; ?> on <?php echo date('M d, Y', strtotime($case['case_date'])); ?></p>
            </div>
            <span class="text-xs bg-slate-100 px-2 py-1 rounded font-mono">CASE-ID: #<?php echo $case['id']; ?></span>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div>
                <strong class="text-slate-600">Vitals:</strong> <?php echo $case['vitals']; ?>
            </div>
            <div>
                <strong class="text-slate-600">Diagnosis:</strong> <?php echo $case['diagnosis']; ?>
            </div>
            <div class="md:col-span-2">
                <strong class="text-slate-600">Symptoms:</strong>
                <p class="mt-1 p-2 bg-slate-50 rounded italic text-slate-700"><?php echo $case['symptoms']; ?></p>
            </div>
            <div class="md:col-span-2">
                <strong class="text-slate-600">Treatment Plan:</strong>
                <p class="mt-1 p-2 bg-teal-50 rounded text-slate-700 font-medium"><?php echo $case['treatment_plan']; ?></p>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<!-- Consultation Modal -->
<div id="consultModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl overflow-hidden">
        <div class="px-6 py-4 bg-slate-50 border-b flex justify-between items-center">
            <h3 class="font-bold text-slate-800">New Clinical Case</h3>
            <button onclick="document.getElementById('consultModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="" method="POST" class="p-6">
            <input type="hidden" name="save_consultation" value="1">
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-slate-700 text-xs font-bold mb-1">Select Pet</label>
                    <select name="pet_id" required class="w-full border rounded px-3 py-2 text-sm">
                        <?php while($pet = $pets->fetch_assoc()): ?>
                            <option value="<?php echo $pet['id']; ?>"><?php echo $pet['name']; ?> (<?php echo $pet['owner_name']; ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-slate-700 text-xs font-bold mb-1">Vitals (Temp, HR, RR)</label>
                    <input type="text" name="vitals" placeholder="e.g. 101.5F, 80bpm" class="w-full border rounded px-3 py-2 text-sm">
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-slate-700 text-xs font-bold mb-1">Symptoms</label>
                <textarea name="symptoms" rows="2" class="w-full border rounded px-3 py-2 text-sm"></textarea>
            </div>
            <div class="mb-4">
                <label class="block text-slate-700 text-xs font-bold mb-1">Diagnosis</label>
                <input type="text" name="diagnosis" class="w-full border rounded px-3 py-2 text-sm">
            </div>
            <div class="mb-6">
                <label class="block text-slate-700 text-xs font-bold mb-1">Treatment Plan & Prescription</label>
                <textarea name="treatment_plan" rows="4" class="w-full border rounded px-3 py-2 text-sm" placeholder="List medications and dosage..."></textarea>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 px-8 rounded transition-colors shadow">
                    SAVE CASE SHEET
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
