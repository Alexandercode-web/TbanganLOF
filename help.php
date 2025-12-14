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
<title>Help | Lost & Found</title>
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
        <a href="home.php" class="text-gray-700 hover:text-green-600 transition-color">Home</a>
        <a href="help.php" class="text-green-600 font-semibold border-b-2 border-green-600 transition-color">Help</a>
        <a href="history.php" class="text-gray-700 font-medium hover:text-green-600 transition-colors">History</a>
        <a href="profile.php" class="text-gray-700 hover:text-green-600">Profile</a>
        <a href="login.php" class="px-5 py-2 border-2 border-gray-400 rounded-full hover:bg-gray-800 hover:text-white">Sign Out</a>
    </nav>
</header>

<!-- Hero / Title Section -->
<section class="max-w-5xl mx-auto px-10 py-16 text-center">
    <h2 class="text-4xl font-bold mb-4 text-gray-800">How Can We Help You?</h2>
    <p class="text-gray-600 text-lg mb-12">Find answers to common questions, submit reports, or contact our support team for assistance.</p>
</section>

<!-- Help Sections -->
<section class="max-w-5xl mx-auto px-10 pb-20 grid grid-cols-1 md:grid-cols-2 gap-12">

    <!-- FAQ / Instructions -->
    <div class="bg-white rounded-2xl shadow-lg p-8">
        <h3 class="text-2xl font-semibold mb-6 text-gray-800">Quick Guide</h3>
        <ul class="space-y-4 text-gray-600">
            <li>🔹 To report a lost item, go to <strong>Report Item</strong> and fill out the form.</li>
            <li>🔹 To browse lost items, visit <strong>Lost Items</strong>.</li>
            <li>🔹 To browse found items, visit <strong>Found Items</strong>.</li>
            <li>🔹 Once you find your item, contact the person who reported it.</li>
            <li>🔹 Keep your profile updated so other users can reach you easily.</li>
        </ul>
    </div>

    <!-- Contact / Support -->
    <div class="bg-white rounded-2xl shadow-lg p-8">
        <h3 class="text-2xl font-semibold mb-6 text-gray-800">Contact Support</h3>
        <p class="text-gray-600 mb-4">If you have questions or issues, reach out to us:</p>

        <ul class="space-y-3 text-gray-600">
            <li>📧 Email: <a href="mailto:support@uclmlostfound.com" class="text-blue-600 hover:underline">support@uclmlostfound.com</a></li>
            <li>📞 Phone: <a href="tel:+639123456789" class="text-blue-600 hover:underline">+63 912 345 6789</a></li>
            <li>💬 Chat with us on <a href="#" class="text-blue-600 hover:underline">Messenger</a></li>
        </ul>

        <h4 class="text-xl font-semibold mt-6 mb-2 text-gray-700">Submit a Question</h4>
        <form method="POST" action="#" class="space-y-4">
            <input type="text" name="subject" placeholder="Subject"
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
            <textarea name="message" placeholder="Your message..."
                      class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 h-32"></textarea>
            <button type="submit"
                class="px-6 py-3 bg-gradient-to-r from-green-500 to-blue-600 text-white rounded-full shadow-lg hover:scale-105 transition-all">
                Send Message
            </button>
        </form>
    </div>

</section>

<!-- Footer -->
<footer class="bg-gray-900 text-white py-12 px-10">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8">
        <div>
            <h3 class="text-2xl font-bold mb-4">UCLM LOST & FOUND</h3>
            <p class="text-gray-400">Reuniting people with their belongings, one item at a time.</p>
        </div>
        <div>
            <h4 class="font-semibold mb-4">Quick Links</h4>
            <ul class="space-y-2 text-gray-400">
                <li><a href="home.php" class="hover:text-white transition-colors">Home</a></li>
                <li><a href="lostitem.php" class="hover:text-white transition-colors">Lost Items</a></li>
                <li><a href="founditem.php" class="hover:text-white transition-colors">Found Items</a></li>
            </ul>
        </div>
        <div>
            <h4 class="font-semibold mb-4">Support</h4>
            <ul class="space-y-2 text-gray-400">
                <li><a href="help.php" class="hover:text-white transition-colors">Help Center</a></li>
                <li><a href="contact.php" class="hover:text-white transition-colors">Contact Us</a></li>
                <li><a href="#" class="hover:text-white transition-colors">FAQs</a></li>
            </ul>
        </div>
        <div>
            <h4 class="font-semibold mb-4">Connect</h4>
            <ul class="space-y-2 text-gray-400">
                <li><a href="#" class="hover:text-white transition-colors">Facebook</a></li>
                <li><a href="#" class="hover:text-white transition-colors">Twitter</a></li>
                <li><a href="#" class="hover:text-white transition-colors">Instagram</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
        <p>&copy; 2025 Lost & Found. All rights reserved.</p>
    </div>
</footer>

</body>
</html>
