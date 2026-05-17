<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . " | " . APP_NAME : APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .accent-color { color: #008080; }
        .bg-accent { background-color: #008080; }
        .sidebar-item:hover { background-color: #2D3748; }
    </style>
</head>
<body class="bg-gray-50 text-slate-800">
    <div class="flex h-screen overflow-hidden">
