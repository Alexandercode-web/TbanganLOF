<?php
require 'db.php';

// Fetch found items from database with image path
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$sql = "
    SELECT i.itemID, i.title, i.description, i.status, i.dateReported, i.dateLostOrFound, 
           i.imagePath, u.fullName as reportedBy, l.locationName as location
    FROM items i
    LEFT JOIN users u ON i.reportedBy = u.userID
    LEFT JOIN locations l ON i.locationId = l.locationID
    WHERE i.status = 'Found'
";

$params = [];

if ($search !== '') {
    $sql .= " AND (i.title LIKE :search 
                OR i.description LIKE :search 
                OR l.locationName LIKE :search)";
    $params[':search'] = "%$search%";
}

$sql .= " ORDER BY i.dateReported DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$foundItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Found Items | I Found</title>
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
<body class="bg-gradient-to-br from-pink-50 via-yellow-50 to-green-50 min-h-screen">

<header class="flex justify-between items-center px-10 py-5 bg-white/80 backdrop-blur-md shadow-md sticky top-0 z-50">
    <div class="flex items-center gap-4">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRjGUL8AV7qU4DqIeFbdsdSKI9HPFPJfOKDJw&s" alt="Logo" class="w-12 h-12 rounded-full object-cover">
        <h1 class="text-2xl font-bold bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text text-transparent">UCLM LOST & FOUND</h1>
    </div>
    <nav class="flex items-center gap-6">
        <a href="home.php" class="text-gray-800 font-medium hover:text-green-600 transition-colors border-b-2 border-green-600">Home</a>
        <a href="help.php" class="text-gray-700 font-medium hover:text-green-600 transition-colors">Help</a>
        <a href="history.php" class="text-gray-700 font-medium hover:text-green-600 transition-color">History</a>
        <a href="profile.php" class="text-gray-700 font-medium hover:text-green-600 transition-colors">Profile</a>
        <a href="login.php" class="px-5 py-2 border-2 border-gray-400 rounded-full hover:bg-gray-800 hover:text-white hover:border-gray-800 transition-all">Sign Out</a>
    </nav>
</header>

<div class="max-w-7xl mx-auto px-10 py-12">
    <div class="text-center mb-12">
        <h1 class="text-6xl font-bold mb-4">
            Found <span class="text-green-600">Items</span>
        </h1>
    </div>

    <div class="flex justify-between items-center gap-4 mb-12">
        <div class="flex-1 max-w-2xl mx-auto">
            <div class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input 
                    type="text" 
                    id="searchInput"
                    placeholder="Item Name" 
                    class="w-full pl-12 pr-4 py-4 border-2 border-gray-300 rounded-full focus:outline-none focus:border-green-500 transition-colors text-gray-700"
                />
            </div>
        </div>
        <button onclick="window.location.href='reportitem.php'" class="flex items-center gap-3 bg-gradient-to-r from-red-500 to-orange-500 text-white px-8 py-4 rounded-2xl font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition-all whitespace-nowrap">
            <span class="text-xl">Report</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
        </button>
    </div>

    <?php if (!empty($foundItems)): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" id="itemsGrid">
            <?php foreach ($foundItems as $item): ?>
                <div class="item-card bg-white rounded-2xl shadow-lg overflow-hidden" data-title="<?php echo htmlspecialchars($item['title']); ?>" data-description="<?php echo htmlspecialchars($item['description']); ?>">
                    
                    <!-- User Info Header -->
                    <div class="flex items-center gap-3 p-4 bg-gradient-to-r from-purple-50 to-pink-50">
                        <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-bold">
                            <?php echo strtoupper(substr($item['reportedBy'], 0, 1)); ?>
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800 text-sm"><?php echo htmlspecialchars($item['title']); ?></p>
                            <p class="text-xs text-gray-500">
                                Reported: <?php echo date('M d, Y', strtotime($item['dateReported'])); ?><br>
                                Found on: <?php echo date('M d, Y', strtotime($item['dateLostOrFound'])); ?>
                            </p>
                        </div>
                    </div>

                    <!-- Image Display -->
                    <div class="relative bg-gray-200 h-48 flex items-center justify-center overflow-hidden">
                        <?php if (!empty($item['imagePath']) && file_exists($item['imagePath'])): ?>
                            <img src="<?php echo htmlspecialchars($item['imagePath']); ?>" 
                                 alt="<?php echo htmlspecialchars($item['title']); ?>" 
                                 class="w-full h-full object-cover">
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

                    <!-- Item Details -->
                    <div class="p-4">
                        <h3 class="font-bold text-gray-800 mb-1"><?php echo htmlspecialchars($item['title']); ?></h3>
                        <p class="text-sm text-gray-500 mb-3"><?php echo htmlspecialchars($item['location']); ?></p>
                        <p class="text-sm text-gray-600 line-clamp-2"><?php echo htmlspecialchars($item['description']); ?></p>
                    </div>

                    <div class="p-4 pt-0 flex justify-between gap-2">
                        <a href="update_item_status.php?itemID=<?php echo $item['itemID']; ?>&status=received&redirect=founditem.php"
                           onclick="return confirm('Mark this item as RECEIVED?');"
                           class="bg-green-500 text-white px-4 py-2 rounded-full hover:bg-green-600 text-sm font-semibold">
                           Received
                        </a>
                        <a href="delete_item.php?itemID=<?php echo $item['itemID']; ?>&redirect=founditem.php"
                           onclick="return confirm('Are you sure you want to delete this item?');"
                           class="bg-red-500 text-white px-4 py-2 rounded-full hover:bg-red-600 text-sm font-semibold">
                           Delete
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-20">
            <h3 class="text-2xl font-bold text-gray-700 mb-2">No Found Items Reported</h3>
            <p class="text-gray-500 mb-6">Be the first to report a found item</p>
            <button onclick="window.location.href='reportitem.php'" class="bg-gradient-to-r from-red-500 to-orange-500 text-white px-8 py-3 rounded-full font-semibold hover:shadow-lg transition-all">
                Report Found Item
            </button>
        </div>
    <?php endif; ?>
</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const itemCards = document.querySelectorAll('.item-card');
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        itemCards.forEach(card => {
            const title = card.dataset.title.toLowerCase();
            const description = card.dataset.description.toLowerCase();
            card.style.display = (title.includes(searchTerm) || description.includes(searchTerm)) ? 'block' : 'none';
        });
    });
</script>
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
