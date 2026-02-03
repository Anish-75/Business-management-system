<?php
// Reusable footer included across pages
?>
<footer class="bg-white border-t border-emerald-100 mt-12">
    <div class="max-w-6xl mx-auto px-4 py-8 flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="text-sm text-gray-600">
            <strong class="text-gray-800">Business Management</strong>
            <div class="mt-1">© <?php echo date('Y'); ?> Business Management. All rights reserved.</div>
        </div>

        <nav class="flex items-center gap-3 text-sm">
            <a class="text-emerald-600 hover:underline" href="/">Home</a>
            <a class="text-gray-600 hover:underline" href="#features">Features</a>
            <a class="text-gray-600 hover:underline" href="#contact">Contact</a>
            <a class="text-gray-600 hover:underline" href="pages/login.php">Login</a>
        </nav>
    </div>
</footer>
