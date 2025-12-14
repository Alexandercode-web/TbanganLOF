<?php
session_start();
if (!isset($_SESSION['userID'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us | Lost & Found</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;700&family=Noto+Sans:wght@400&display=swap" rel="stylesheet">
<style>body { font-family: 'Lexend', sans-serif; }</style>
</head>

<body class="bg-gradient-to-br from-yellow-50 via-green-50 to-blue-50 min-h-screen">

<!-- Header -->
<header class="flex justify-between items-center px-10 py-5 bg-white/80 backdrop-blur-md shadow-md sticky top-0 z-50">
    <div class="flex items-center gap-4">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRjGUL8AV7qU4DqIeFbdsdSKI9HPFPJfOKDJw&s"
             alt="Logo" class="w-12 h-12 rounded-full object-cover">
        <h1 class="text-2xl font-bold bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text text-transparent">
            UCLM LOST & FOUND
        </h1>
    </div>

    <nav class="flex items-center gap-6">
        <a href="home.php" class="text-gray-700 hover:text-green-600">Home</a>
        <a href="help.php" class="text-gray-700 hover:text-green-600">Help</a>
        <a href="profile.php" class="text-gray-700 hover:text-green-600">Profile</a>
        <a href="login.php" class="px-5 py-2 border-2 border-gray-400 rounded-full hover:bg-gray-800 hover:text-white">Sign Out</a>
    </nav>
</header>

<!-- Hero / Title Section -->
<section class="max-w-5xl mx-auto px-10 py-16 text-center">
    <h2 class="text-4xl font-bold mb-4 text-gray-800">Contact Us</h2>
    <p class="text-gray-600 text-lg mb-12">Have questions or need help? Send us a message and our team will get back to you.</p>
</section>

<!-- Contact Form -->
<section class="max-w-3xl mx-auto px-10 pb-20 bg-white rounded-2xl shadow-xl p-10">
    <form method="POST" action="#" class="space-y-6">
        <div>
            <label class="block text-gray-700 font-medium mb-1">Full Name</label>
            <input type="text" name="fullName" placeholder="Full Name" required
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-1">Email</label>
            <input type="email" name="email" placeholder="you@example.com" required
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-1">Subject</label>
            <input type="text" name="subject" placeholder="Subject" required
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-1">Message</label>
            <textarea name="message" placeholder="Your message..." required
                      class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 h-36"></textarea>
        </div>

        <button type="submit"
                class="w-full py-3 bg-gradient-to-r from-green-500 to-blue-600 text-white rounded-full shadow-lg hover:scale-105 transition-all">
            Send Message
        </button>
    </form>

    <div class="mt-12 text-gray-600 space-y-2">
        <p>📧 Email: <a href="mailto:support@uclmlostfound.com" class="text-blue-600 hover:underline">support@uclmlostfound.com</a></p>
        <p>📞 Phone: <a href="tel:+639273031720" class="text-blue-600 hover:underline">+63 9273031720</a></p>
        <p>💬 Chat: <a href="#" class="text-blue-600 hover:underline">Messenger</a></p>
    </div>
</section>

<!-- Footer -->
<footer class="bg-gray-900 text-white py-12 px-10">
    <div class="max-w-7xl mx-auto text-center text-gray-400">
        © 2025 Lost & Found. All rights reserved.
    </div>
</footer>

</body>
</html>
