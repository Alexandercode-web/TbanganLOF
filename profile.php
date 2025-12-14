<?php
session_start();
require 'db.php';

// If not logged in, go back to login
if (!isset($_SESSION['userID'])) {
    header("Location: login.php");
    exit;
}

// Fetch user data from database
$stmt = $pdo->prepare("SELECT fullName, email, phone, role FROM users WHERE userID = :id LIMIT 1");
$stmt->execute([':id' => $_SESSION['userID']]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile | Lost & Found</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;700&family=Noto+Sans:wght@400&display=swap" rel="stylesheet">
<style>
  body { font-family: 'Lexend', sans-serif; }
</style>
</head>

<body class="bg-gradient-to-br from-yellow-50 via-green-50 to-blue-50 min-h-screen">

<!-- Header -->
<header class="flex justify-between items-center px-10 py-5 bg-white/80 backdrop-blur-md shadow-md sticky top-0 z-50">
    <div class="flex items-center gap-4">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRjGUL8AV7qU4DqIeFbdsdSKI9HPFPJfOKDJw&s"
             alt="Logo"
             class="w-12 h-12 rounded-full object-cover">
        <h1 class="text-2xl font-bold bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text text-transparent">
            UCLM LOST & FOUND
        </h1>
    </div>

    <nav class="flex items-center gap-6">
        <a href="home.php" class="text-gray-700 hover:text-green-600 transition-color">Home</a>
        <a href="reportitem.php" class="text-gray-700 hover:text-green-600 transition-color">Help</a>
        <a href="history.php" class="text-gray-700 font-medium hover:text-green-600 transition-color">History</a>
        <a href="profile.php" class="text-green-600 font-semibold border-b-2 border-green-600">Profile</a>
        <a href="login.php" class="px-5 py-2 border-2 border-gray-400 rounded-full hover:bg-gray-800 hover:text-white">Sign Out</a>
    </nav>
</header>

<!-- Profile Section -->
<section class="max-w-3xl mx-auto bg-white shadow-xl rounded-2xl p-10 mt-16">
    <div class="flex flex-col items-center">
        <img src="https://cdn-icons-png.flaticon.com/512/3177/3177440.png"
             class="w-32 h-32 rounded-full shadow-md border-4 border-green-200 mb-6"
             alt="Profile Picture">

        <h2 class="text-3xl font-bold mb-2 text-gray-800">
            <?php echo htmlspecialchars($user['fullName']); ?>
        </h2>

        <p class="text-gray-500 text-sm mb-8">
            <?php echo htmlspecialchars($user['role']); ?> Account
        </p>

        <div class="w-full space-y-4">

            <!-- Email -->
            <div class="flex items-center p-4 bg-gray-100 rounded-xl shadow-sm">
                <span class="font-semibold w-32 text-gray-700">Email:</span>
                <span class="text-gray-800"><?php echo htmlspecialchars($user['email']); ?></span>
            </div>

            <!-- Phone -->
            <div class="flex items-center p-4 bg-gray-100 rounded-xl shadow-sm">
                <span class="font-semibold w-32 text-gray-700">Phone:</span>
                <span class="text-gray-800"><?php echo htmlspecialchars($user['phone']); ?></span>
            </div>

            <!-- Role -->
            <div class="flex items-center p-4 bg-gray-100 rounded-xl shadow-sm">
                <span class="font-semibold w-32 text-gray-700">Role:</span>
                <span class="text-gray-800"><?php echo htmlspecialchars($user['role']); ?></span>
            </div>

        </div>

        <button onclick="window.location.href='editprofile.php'"
            class="mt-8 px-8 py-3 bg-gradient-to-r from-green-500 to-blue-600 text-white rounded-full shadow-lg hover:scale-105 transition-all">
            Edit Profile
        </button>
    </div>
</section>

<!-- Footer -->
<footer class="text-center text-gray-500 mt-16 pb-10">
    © 2025 Lost & Found. All Rights Reserved.
</footer>

</body>
</html>
