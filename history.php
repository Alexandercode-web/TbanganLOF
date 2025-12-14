<?php
session_start();
require 'db.php';

if (!isset($_SESSION['userID'])) {
    header("Location: login.php");
    exit;
}

// Fetch Lost Items
$stmtLost = $pdo->prepare("
    SELECT i.*, l.locationName
    FROM items i
    LEFT JOIN locations l ON i.locationId = l.locationID
    WHERE i.status = 'received'
    ORDER BY i.dateReported DESC
");
$stmtLost->execute();
$lostItems = $stmtLost->fetchAll(PDO::FETCH_ASSOC);

// Fetch Found Items
$stmtFound = $pdo->prepare("
    SELECT i.*, l.locationName
    FROM items i
    LEFT JOIN locations l ON i.locationId = l.locationID
    WHERE i.status = 'claimed'
    ORDER BY i.dateReported DESC
");
$stmtFound->execute();
$foundItems = $stmtFound->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>History | UCLM Lost & Found</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Lexend', sans-serif; }
.item-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.item-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
</style>
</head>

<body class="bg-gradient-to-br from-yellow-50 via-green-50 to-blue-50 min-h-screen">

<!-- NAVBAR -->
<header class="flex justify-between items-center px-10 py-5 bg-white/80 backdrop-blur-md shadow-md sticky top-0 z-50">
    <div class="flex items-center gap-4">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRjGUL8AV7qU4DqIeFbdsdSKI9HPFPJfOKDJw&s" alt="Logo" class="w-12 h-12 rounded-full object-cover">
        <h1 class="text-2xl font-bold bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text text-transparent">UCLM LOST & FOUND</h1>
    </div>
    <nav class="flex items-center gap-6">
        <a href="home.php" class="text-gray-800 font-medium hover:text-green-600">Home</a>
        <a href="help.php" class="text-gray-700 font-medium hover:text-green-600 transition-colors">Help</a>
        <a href="history.php" class="text-gray-700 font-medium hover:text-green-600  transition-colors border-b-2 border-green-600">History</a>
        <a href="profile.php" class="text-gray-700 font-medium hover:text-green-600 transition-colors">Profile</a>
        <a href="login.php" class="px-5 py-2 border-2 border-gray-400 rounded-full hover:bg-gray-800 hover:text-white hover:border-gray-800 transition-all">Sign Out</a>
    </nav>
</header>

<!-- TITLE -->
<section class="text-center mt-14">
    <h2 class="text-5xl font-extrabold">
        <span class="text-black">Item</span>
        <span class="text-green-600">History</span>
    </h2>
</section>

<!-- SEARCH -->
<div class="flex justify-center mt-10">
    <div class="relative w-full max-w-xl">
        <svg xmlns="http://www.w3.org/2000/svg" 
             class="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" 
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <input
            type="text"
            id="searchInput"
            placeholder="Search items"
            class="w-full pl-12 pr-4 py-4 border-2 border-gray-300 rounded-full focus:outline-none focus:border-green-500 transition-colors text-gray-700"
        >
    </div>
</div>

<div class="max-w-7xl mx-auto px-10 mt-16 space-y-16">

    <!-- LOST ITEMS -->
    <section>
        <h3 class="text-3xl font-bold text-red-600 mb-6">Lost Items</h3>
        <?php if ($lostItems): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
                <?php foreach ($lostItems as $item): ?>
                    <div class="item-card bg-white rounded-2xl shadow-lg overflow-hidden">
                        <div class="flex items-center gap-3 p-4 bg-gradient-to-r from-purple-50 to-pink-50">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-bold">U</div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800 text-sm"><?php echo htmlspecialchars($item['title']); ?></p>
                                <p class="text-xs text-gray-500">
                                    Reported: <?php echo date('M d, Y', strtotime($item['dateReported'])); ?><br>
                                    Lost on: <?php echo date('M d, Y', strtotime($item['dateLostOrFound'])); ?>
                                </p>
                            </div>
                        </div>
                        <div class="relative bg-gray-200 h-48 flex items-center justify-center overflow-hidden">
                            <?php if (!empty($item['imagePath']) && file_exists($item['imagePath'])): ?>
                                <img src="<?php echo htmlspecialchars($item['imagePath']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="absolute">
                                    <svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M60 20L90 70H30L60 20Z" fill="#9CA3AF"/>
                                        <rect x="35" y="80" width="25" height="25" fill="#9CA3AF"/>
                                        <circle cx="75" cy="92.5" r="12.5" fill="#9CA3AF"/>
                                    </svg>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="p-4 space-y-2">
                            <h3 class="font-bold text-lg"><?php echo htmlspecialchars($item['title']); ?></h3>
                            <p class="text-sm text-gray-600 line-clamp-2"><?php echo htmlspecialchars($item['description']); ?></p>
                            <p class="text-xs text-gray-500">📍 <?php echo htmlspecialchars($item['locationName'] ?? 'Unknown'); ?></p>
                        </div>
                        <div class="p-4">
                            <span class="inline-block px-4 py-2 rounded-full text-sm font-semibold bg-green-100 text-green-700"><?php echo ucfirst($item['status']); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-gray-500">No lost items found.</p>
        <?php endif; ?>
    </section>

    <!-- FOUND ITEMS -->
    <section>
        <h3 class="text-3xl font-bold text-green-600 mb-6">Found Items</h3>
        <?php if ($foundItems): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
                <?php foreach ($foundItems as $item): ?>
                    <div class="item-card bg-white rounded-2xl shadow-lg overflow-hidden">
                        <div class="flex items-center gap-3 p-4 bg-gradient-to-r from-purple-50 to-pink-50">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-bold">U</div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800 text-sm"><?php echo htmlspecialchars($item['title']); ?></p>
                                <p class="text-xs text-gray-500">
                                    Reported: <?php echo date('M d, Y', strtotime($item['dateReported'])); ?><br>
                                    Found on: <?php echo date('M d, Y', strtotime($item['dateLostOrFound'])); ?>
                                </p>
                            </div>
                        </div>
                        <div class="relative bg-gray-200 h-48 flex items-center justify-center overflow-hidden">
                            <?php if (!empty($item['imagePath']) && file_exists($item['imagePath'])): ?>
                                <img src="<?php echo htmlspecialchars($item['imagePath']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="absolute">
                                    <svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M60 20L90 70H30L60 20Z" fill="#9CA3AF"/>
                                        <rect x="35" y="80" width="25" height="25" fill="#9CA3AF"/>
                                        <circle cx="75" cy="92.5" r="12.5" fill="#9CA3AF"/>
                                    </svg>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="p-4 space-y-2">
                            <h3 class="font-bold text-lg"><?php echo htmlspecialchars($item['title']); ?></h3>
                            <p class="text-sm text-gray-600 line-clamp-2"><?php echo htmlspecialchars($item['description']); ?></p>
                            <p class="text-xs text-gray-500">📍 <?php echo htmlspecialchars($item['locationName'] ?? 'Unknown'); ?></p>
                        </div>
                        <div class="p-4">
                            <span class="inline-block px-4 py-2 rounded-full text-sm font-semibold bg-blue-100 text-blue-700"><?php echo ucfirst($item['status']); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-gray-500">No found items found.</p>
        <?php endif; ?>
    </section>

</div>

<!-- SEARCH SCRIPT -->
<script>
const searchInput = document.getElementById('searchInput');
const itemCards = document.querySelectorAll('.item-card');

searchInput.addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    itemCards.forEach(card => {
        const title = card.querySelector("h3").innerText.toLowerCase();
        const description = card.querySelector("p.text-gray-600")?.innerText.toLowerCase() || '';
        card.style.display = (title.includes(searchTerm) || description.includes(searchTerm)) ? 'block' : 'none';
    });
});
</script>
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
