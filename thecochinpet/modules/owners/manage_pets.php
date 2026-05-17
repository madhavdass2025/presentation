<?php
require_once '../../includes/config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';

checkAuth();

$owner_id = isset($_GET['owner_id']) ? intval($_GET['owner_id']) : 0;
if (!$owner_id) redirect('index.php');

$owner_res = $conn->query("SELECT * FROM owners WHERE id = $owner_id");
$owner = $owner_res->fetch_assoc();
if (!$owner) redirect('index.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_pet'])) {
    $name = sanitize($_POST['name']);
    $species = sanitize($_POST['species']);
    $breed = sanitize($_POST['breed']);
    $age = sanitize($_POST['age']);
    $weight = sanitize($_POST['weight']);
    $gender = sanitize($_POST['gender']);
    $history = sanitize($_POST['medical_history']);

    $stmt = $conn->prepare("INSERT INTO pets (owner_id, name, species, breed, age, weight, gender, medical_history) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssss", $owner_id, $name, $species, $breed, $age, $weight, $gender, $history);
    $stmt->execute();
}

$pets = $conn->query("SELECT * FROM pets WHERE owner_id = $owner_id");

$pageTitle = "Manage Pets for " . $owner['name'];
include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="mb-8">
    <a href="index.php" class="text-teal-600 hover:underline mb-2 inline-block"><i class="fas fa-arrow-left"></i> Back to Owners</a>
    <h1 class="text-3xl font-bold text-slate-800">Manage Pets: <?php echo $owner['name']; ?></h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- List of Pets -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-3">Pet Name</th>
                        <th class="px-6 py-3">Species/Breed</th>
                        <th class="px-6 py-3">Details</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php while($pet = $pets->fetch_assoc()): ?>
                    <tr>
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-800"><?php echo $pet['name']; ?></div>
                            <div class="text-xs text-slate-500"><?php echo $pet['gender']; ?></div>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <div><?php echo $pet['species']; ?></div>
                            <div class="text-slate-500 text-xs"><?php echo $pet['breed']; ?></div>
                        </td>
                        <td class="px-6 py-4 text-xs text-slate-500">
                            <div>Age: <?php echo $pet['age']; ?></div>
                            <div>Weight: <?php echo $pet['weight']; ?></div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button class="text-blue-600 hover:text-blue-800 mx-1"><i class="fas fa-edit"></i></button>
                            <button class="text-red-600 hover:text-red-800 mx-1"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if ($pets->num_rows == 0): ?>
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-slate-500 italic">No pets registered for this owner.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Pet Form -->
    <div>
        <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-100">
            <h2 class="font-bold text-slate-800 mb-4">Add New Pet</h2>
            <form action="" method="POST">
                <input type="hidden" name="add_pet" value="1">
                <div class="mb-4">
                    <label class="block text-slate-700 text-xs font-bold mb-1">Pet Name *</label>
                    <input type="text" name="name" required class="w-full border rounded px-3 py-1.5 text-sm focus:outline-none focus:ring-1 focus:ring-teal-500">
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-slate-700 text-xs font-bold mb-1">Species</label>
                        <select name="species" class="w-full border rounded px-3 py-1.5 text-sm focus:outline-none focus:ring-1 focus:ring-teal-500">
                            <option value="Dog">Dog</option>
                            <option value="Cat">Cat</option>
                            <option value="Bird">Bird</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-700 text-xs font-bold mb-1">Gender</label>
                        <select name="gender" class="w-full border rounded px-3 py-1.5 text-sm focus:outline-none focus:ring-1 focus:ring-teal-500">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Unknown">Unknown</option>
                        </select>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-slate-700 text-xs font-bold mb-1">Breed</label>
                    <input type="text" name="breed" class="w-full border rounded px-3 py-1.5 text-sm focus:outline-none focus:ring-1 focus:ring-teal-500">
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-slate-700 text-xs font-bold mb-1">Age</label>
                        <input type="text" name="age" placeholder="e.g. 2 yrs" class="w-full border rounded px-3 py-1.5 text-sm focus:outline-none focus:ring-1 focus:ring-teal-500">
                    </div>
                    <div>
                        <label class="block text-slate-700 text-xs font-bold mb-1">Weight</label>
                        <input type="text" name="weight" placeholder="e.g. 5kg" class="w-full border rounded px-3 py-1.5 text-sm focus:outline-none focus:ring-1 focus:ring-teal-500">
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-slate-700 text-xs font-bold mb-1">Medical History</label>
                    <textarea name="medical_history" rows="2" class="w-full border rounded px-3 py-1.5 text-sm focus:outline-none focus:ring-1 focus:ring-teal-500"></textarea>
                </div>
                <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold py-2 rounded text-sm transition-colors">
                    Add Pet
                </button>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
