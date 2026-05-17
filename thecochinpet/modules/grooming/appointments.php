<?php
require_once '../../includes/config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';

checkAuth();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book'])) {
    $pet_id = intval($_POST['pet_id']);
    $service_id = intval($_POST['service_id']);
    $date = sanitize($_POST['date']);
    $notes = sanitize($_POST['notes']);

    $stmt = $conn->prepare("INSERT INTO appointments (pet_id, service_id, appointment_date, notes) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $pet_id, $service_id, $date, $notes);
    $stmt->execute();
}

if (isset($_GET['complete'])) {
    $id = intval($_GET['complete']);
    $conn->query("UPDATE appointments SET status = 'Completed' WHERE id = $id");
}

$appointments = $conn->query("SELECT a.*, p.name as pet_name, o.name as owner_name, s.name as service_name
                            FROM appointments a
                            JOIN pets p ON a.pet_id = p.id
                            JOIN owners o ON p.owner_id = o.id
                            JOIN services s ON a.service_id = s.id
                            ORDER BY a.appointment_date ASC");

$pets = $conn->query("SELECT p.id, p.name, o.name as owner_name FROM pets p JOIN owners o ON p.owner_id = o.id ORDER BY p.name");
$services = $conn->query("SELECT id, name FROM services WHERE category = 'Grooming' ORDER BY name");

$pageTitle = "Grooming Appointments";
include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-slate-800">Grooming Salon Queue</h1>
    <button onclick="document.getElementById('bookModal').classList.remove('hidden')" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded transition-colors">
        <i class="fas fa-calendar-plus mr-2"></i> Book Appointment
    </button>
</div>

<div class="bg-white rounded-lg shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                <th class="px-6 py-3">Pet & Owner</th>
                <th class="px-6 py-3">Service</th>
                <th class="px-6 py-3">Date & Time</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php while($app = $appointments->fetch_assoc()): ?>
            <tr class="<?php echo $app['status'] == 'Completed' ? 'opacity-50' : ''; ?>">
                <td class="px-6 py-4">
                    <div class="font-bold text-slate-800"><?php echo $app['pet_name']; ?></div>
                    <div class="text-xs text-slate-500"><?php echo $app['owner_name']; ?></div>
                </td>
                <td class="px-6 py-4 text-sm"><?php echo $app['service_name']; ?></td>
                <td class="px-6 py-4 text-sm text-slate-600"><?php echo date('M d, Y h:i A', strtotime($app['appointment_date'])); ?></td>
                <td class="px-6 py-4">
                    <?php
                        $statusClass = [
                            'Pending' => 'bg-yellow-100 text-yellow-700',
                            'In-Progress' => 'bg-blue-100 text-blue-700',
                            'Completed' => 'bg-green-100 text-green-700',
                            'Cancelled' => 'bg-red-100 text-red-700'
                        ];
                    ?>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full <?php echo $statusClass[$app['status']]; ?>">
                        <?php echo $app['status']; ?>
                    </span>
                </td>
                <td class="px-6 py-4 text-right">
                    <?php if($app['status'] != 'Completed'): ?>
                        <a href="?complete=<?php echo $app['id']; ?>" class="text-green-600 hover:text-green-800 text-sm font-bold">Mark Done</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Booking Modal -->
<div id="bookModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
        <div class="px-6 py-4 bg-slate-50 border-b flex justify-between items-center">
            <h3 class="font-bold text-slate-800">New Appointment</h3>
            <button onclick="document.getElementById('bookModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="" method="POST" class="p-6">
            <input type="hidden" name="book" value="1">
            <div class="mb-4">
                <label class="block text-slate-700 text-xs font-bold mb-1">Select Pet</label>
                <select name="pet_id" required class="w-full border rounded px-3 py-2 text-sm">
                    <option value="">Select Pet</option>
                    <?php while($pet = $pets->fetch_assoc()): ?>
                        <option value="<?php echo $pet['id']; ?>"><?php echo $pet['name']; ?> (<?php echo $pet['owner_name']; ?>)</option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-slate-700 text-xs font-bold mb-1">Select Service</label>
                <select name="service_id" required class="w-full border rounded px-3 py-2 text-sm">
                    <option value="">Select Service</option>
                    <?php while($ser = $services->fetch_assoc()): ?>
                        <option value="<?php echo $ser['id']; ?>"><?php echo $ser['name']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-slate-700 text-xs font-bold mb-1">Date & Time</label>
                <input type="datetime-local" name="date" required class="w-full border rounded px-3 py-2 text-sm">
            </div>
            <div class="mb-6">
                <label class="block text-slate-700 text-xs font-bold mb-1">Notes</label>
                <textarea name="notes" rows="2" class="w-full border rounded px-3 py-2 text-sm"></textarea>
            </div>
            <button type="submit" class="w-full bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 rounded transition-colors shadow">
                Confirm Booking
            </button>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
