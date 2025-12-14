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
<title>Home | Lost & Found</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;700&family=Noto+Sans:wght@400&display=swap" rel="stylesheet">
<style>
    body { font-family: 'Lexend', sans-serif; }
    .stat-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
</style>
</head>
<body class="bg-gradient-to-br from-yellow-50 via-green-50 to-blue-50 min-h-screen">

<!-- Header -->
<header class="flex justify-between items-center px-10 py-5 bg-white/80 backdrop-blur-md shadow-md sticky top-0 z-50">
    <div class="flex items-center gap-4">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRjGUL8AV7qU4DqIeFbdsdSKI9HPFPJfOKDJw&s" alt="Logo" class="w-12 h-12 rounded-full object-cover">
        <h1 class="text-2xl font-bold bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text text-transparent">UCLM LOST & FOUND</h1>
    </div>
    <nav class="flex items-center gap-6">
        <a href="home.php" class="text-gray-800 font-medium hover:text-green-600 transition-colors border-b-2 border-green-600">Home</a>
        <a href="help.php" class="text-gray-700 font-medium hover:text-green-600 transition-colors">Help</a>
        <a href="history.php" class="text-gray-700 font-medium hover:text-green-600 transition-colors">History</a>
        <a href="profile.php" class="text-gray-700 font-medium hover:text-green-600 transition-colors">Profile</a>
       

        <a href="login.php" class="px-5 py-2 border-2 border-gray-400 rounded-full hover:bg-gray-800 hover:text-white hover:border-gray-800 transition-all">Sign Out</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="flex flex-col md:flex-row items-center justify-between px-10 py-20 max-w-7xl mx-auto gap-12">
    <div class="md:w-1/2 text-center md:text-left">
        <div class="inline-block mb-4 px-4 py-2 bg-green-100 text-green-700 rounded-full text-sm font-medium">
            🎉 Welcome Back, <?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>!
        </div>
        <h2 class="text-5xl font-bold mb-6 leading-tight">
            Find & <br> Recover <span class="text-green-600">With Ease</span>
        </h2>
        <p class="text-gray-600 text-lg mb-8 leading-relaxed">
            Experience effortless recovery with our dedicated lost and found service. Connect with your community and reunite with your belongings.
        </p>
        <div class="flex gap-4 justify-center md:justify-start">
            <button onclick="window.location.href='lostitem.php'" class="flex items-center gap-2 bg-gradient-to-r from-red-500 to-red-600 text-white px-8 py-4 rounded-full shadow-lg hover:shadow-xl hover:scale-105 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <span class="font-semibold">Lost Items</span>
            </button>
            <button onclick="window.location.href='founditem.php'" class="flex items-center gap-2 bg-gradient-to-r from-green-500 to-green-600 text-white px-8 py-4 rounded-full shadow-lg hover:shadow-xl hover:scale-105 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span class="font-semibold">Found Items</span>
            </button>
        </div>
    </div>

    <!-- Hero Images -->
    <div class="md:w-1/2 flex justify-center items-center relative h-[400px]">
        <img src="https://media.cgtrader.com/variants/NwiubDS1iRiWzwp9rwEQeWRx/78add9c2f02fbd73a43ffb3970be38683c5f15eff6ca849dc78c644f4ff9ce1b/Preview%20Image_01.webp" 
             class="rounded-xl shadow-2xl absolute w-[280px] h-[200px] object-cover -rotate-6 left-0 top-12 z-10 border-4 border-white hover:scale-105 transition-transform" 
             alt="Item 1">
        
        <img src="https://media.sketchfab.com/models/8358c6a0fb514df79d69859bfed0dbb4/thumbnails/094870d97fa84cc6a9add9452a735945/101186b74c5f409f82b59f3d7b066196.jpeg" 
             class="rounded-xl shadow-2xl absolute w-[240px] h-[280px] object-cover rotate-3 left-1/2 -translate-x-1/2 top-8 z-20 border-4 border-white hover:scale-105 transition-transform" 
             alt="Item 2">
        
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQYtFEMED4z2DI5SLLT68lvD-w5KwxcvSGuXQ&s" 
             class="rounded-xl shadow-2xl absolute w-[260px] h-[200px] object-cover rotate-6 right-0 top-20 z-30 border-4 border-white hover:scale-105 transition-transform" 
             alt="Item 3">
    </div>
</section>

<!-- CTA Section -->
<section class="px-10 py-20 max-w-7xl mx-auto">
    <div class="bg-gradient-to-r from-green-500 to-blue-600 rounded-3xl p-12 text-center text-white shadow-2xl">
        <h2 class="text-4xl font-bold mb-4">Ready to Get Started?</h2>
        <p class="text-xl mb-8 opacity-90">Join thousands of users who have successfully reunited with their belongings</p>
        <div class="flex gap-4 justify-center">
            <button onclick="window.location.href='reportitem.php'" class="bg-white text-green-600 px-8 py-4 rounded-full font-semibold hover:bg-gray-100 transition-all shadow-lg hover:scale-105">
                Report Item
            </button>
        </div>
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