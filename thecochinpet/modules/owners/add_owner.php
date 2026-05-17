<?php
require_once '../../includes/config.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';

checkAuth();

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $address = sanitize($_POST['address']);

    $stmt = $conn->prepare("INSERT INTO owners (name, phone, email, address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $phone, $email, $address);

    if ($stmt->execute()) {
        $owner_id = $conn->insert_id;
        $success = "Owner added successfully! Now you can add pets for this owner.";
        redirect("manage_pets.php?owner_id=$owner_id&msg=OwnerAdded");
    } else {
        $error = "Error adding owner: " . $conn->error;
    }
}

$pageTitle = "Add Owner";
include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <a href="index.php" class="text-teal-600 hover:underline mb-2 inline-block"><i class="fas fa-arrow-left"></i> Back to List</a>
        <h1 class="text-3xl font-bold text-slate-800">Add New Owner</h1>
    </div>

    <div class="bg-white p-8 rounded-lg shadow-sm border border-slate-100">
        <form action="" method="POST">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-slate-700 text-sm font-bold mb-2">Full Name *</label>
                    <input type="text" name="name" required class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-1 focus:ring-teal-500">
                </div>
                <div>
                    <label class="block text-slate-700 text-sm font-bold mb-2">Phone Number *</label>
                    <input type="text" name="phone" required class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-1 focus:ring-teal-500">
                </div>
            </div>
            <div class="mb-6">
                <label class="block text-slate-700 text-sm font-bold mb-2">Email Address</label>
                <input type="email" name="email" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-1 focus:ring-teal-500">
            </div>
            <div class="mb-6">
                <label class="block text-slate-700 text-sm font-bold mb-2">Residential Address</label>
                <textarea name="address" rows="3" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-1 focus:ring-teal-500"></textarea>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 px-6 rounded transition-colors">
                    Save Owner & Continue
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
