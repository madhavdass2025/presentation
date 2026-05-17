<?php
require_once '../../includes/config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';

checkAuth();

$pageTitle = "Owners Management";
include '../../includes/header.php';
include '../../includes/sidebar.php';

$owners = $conn->query("SELECT * FROM owners ORDER BY created_at DESC");
?>

<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-slate-800">Owners & Pets</h1>
    <a href="add_owner.php" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded transition-colors">
        <i class="fas fa-plus mr-2"></i> Add New Owner
    </a>
</div>

<div class="bg-white rounded-lg shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                <th class="px-6 py-3">Name</th>
                <th class="px-6 py-3">Contact</th>
                <th class="px-6 py-3">Pets</th>
                <th class="px-6 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php while($owner = $owners->fetch_assoc()):
                $pet_count_res = $conn->query("SELECT COUNT(*) as count FROM pets WHERE owner_id = " . $owner['id']);
                $pet_count = $pet_count_res->fetch_assoc()['count'];
            ?>
            <tr>
                <td class="px-6 py-4 font-semibold text-slate-800"><?php echo $owner['name']; ?></td>
                <td class="px-6 py-4 text-sm">
                    <div><i class="fas fa-phone mr-1 text-slate-400"></i> <?php echo $owner['phone']; ?></div>
                    <div class="text-slate-500 text-xs"><i class="fas fa-envelope mr-1 text-slate-400"></i> <?php echo $owner['email']; ?></div>
                </td>
                <td class="px-6 py-4 text-sm">
                    <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold"><?php echo $pet_count; ?> Pets</span>
                </td>
                <td class="px-6 py-4 text-right">
                    <a href="view_owner.php?id=<?php echo $owner['id']; ?>" class="text-teal-600 hover:text-teal-800 mx-2"><i class="fas fa-eye"></i></a>
                    <a href="edit_owner.php?id=<?php echo $owner['id']; ?>" class="text-blue-600 hover:text-blue-800 mx-2"><i class="fas fa-edit"></i></a>
                    <a href="manage_pets.php?owner_id=<?php echo $owner['id']; ?>" class="text-orange-600 hover:text-orange-800 mx-2" title="Manage Pets"><i class="fas fa-paw"></i></a>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php if ($owners->num_rows == 0): ?>
            <tr>
                <td colspan="4" class="px-6 py-8 text-center text-slate-500 italic">No owners found. Add your first customer!</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../../includes/footer.php'; ?>
