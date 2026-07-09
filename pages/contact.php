<?php
// Simple contact handler / thank-you page
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? strip_tags(trim($_POST['name'])) : '';
    $email = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
    $message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';

    // TODO: Replace with real mail or storage logic.
    // For now, show a simple thank-you page.
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Contact — Business Management</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-emerald-50 flex items-center justify-center p-6">
    <div class="max-w-xl w-full bg-white rounded-xl shadow p-8 text-center">
        <h1 class="text-2xl font-semibold">Thank you</h1>
        <p class="mt-4 text-gray-600">We received your message and will get back to you shortly.</p>
        <div class="mt-6">
            <a href="/" class="px-4 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700">Return home</a>
        </div>
    </div>
</body>
</html>
