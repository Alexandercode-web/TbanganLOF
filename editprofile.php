<?php
session_start();
require 'db.php';

/* ================================
   AUTH CHECK
================================ */
if (!isset($_SESSION['userID'])) {
    header("Location: login.php");
    exit;
}

/* ================================
   FETCH USER DATA (WITH PASSWORD)
================================ */
$stmt = $pdo->prepare("
    SELECT fullName, email, phone, password
    FROM users
    WHERE userID = :id
    LIMIT 1
");
$stmt->execute([':id' => $_SESSION['userID']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit;
}

/* ================================
   HANDLE FORM SUBMISSION
================================ */
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullName = trim($_POST['fullName']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    $currentPassword = trim($_POST['currentPassword']);
    $newPassword = trim($_POST['newPassword']);
    $confirmPassword = trim($_POST['confirmPassword']);

    if ($fullName === '' || $email === '') {
        $error = "Full Name and Email are required.";
    }

    // If user wants to change password
    elseif ($newPassword !== '') {

        if ($newPassword !== $confirmPassword) {
            $error = "New password and confirmation do not match.";
        }

        elseif (!password_verify($currentPassword, $user['password'])) {
            $error = "Current password is incorrect.";
        }
    }

    if ($error === '') {
        try {
            $params = [
                ':fullName' => $fullName,
                ':email' => $email,
                ':phone' => $phone,
                ':id' => $_SESSION['userID']
            ];

            $sql = "UPDATE users
                    SET fullName = :fullName,
                        email = :email,
                        phone = :phone";

            if ($newPassword !== '') {
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $sql .= ", password = :password";
                $params[':password'] = $hashedPassword;
            }

            $sql .= " WHERE userID = :id";

            $update = $pdo->prepare($sql);
            $update->execute($params);

            $_SESSION['fullName'] = $fullName;

            header("Location: profile.php?success=1");
            exit;

        } catch (PDOException $e) {
            $error = "Failed to update profile.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile | Lost & Found</title>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;700&family=Noto+Sans:wght@400&display=swap" rel="stylesheet">

<style>
    body { font-family: 'Lexend', sans-serif; }
</style>
</head>

<body class="bg-gradient-to-br from-yellow-50 via-green-50 to-blue-50 min-h-screen">

<!-- HEADER -->
<header class="flex justify-between items-center px-10 py-5 bg-white/80 backdrop-blur-md shadow-md sticky top-0 z-50">
    <div class="flex items-center gap-4">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRjGUL8AV7qU4DqIeFbdsdSKI9HPFPJfOKDJw&s"
             class="w-12 h-12 rounded-full object-cover" alt="Logo">
        <h1 class="text-2xl font-bold bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text text-transparent">
            UCLM LOST & FOUND
        </h1>
    </div>

    <nav class="flex items-center gap-6">
        <a href="home.php" class="text-gray-700 hover:text-green-600">Home</a>
        <a href="reportitem.php" class="text-gray-700 hover:text-green-600">Help</a>
        <a href="profile.php" class="text-gray-700 hover:text-green-600">Profile</a>
        <a href="logout.php"
           class="px-5 py-2 border-2 border-gray-400 rounded-full hover:bg-gray-800 hover:text-white">
           Sign Out
        </a>
    </nav>
</header>

<!-- FORM -->
<section class="max-w-3xl mx-auto bg-white shadow-xl rounded-2xl p-10 mt-16">

    <h2 class="text-3xl font-bold mb-6 text-center text-gray-800">Edit Profile</h2>

    <?php if ($error): ?>
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg text-center">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">

        <!-- FULL NAME -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">Full Name</label>
            <input type="text" name="fullName" required
                   value="<?= htmlspecialchars($user['fullName']) ?>"
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
        </div>

        <!-- EMAIL -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">Email</label>
            <input type="email" name="email" required
                   value="<?= htmlspecialchars($user['email']) ?>"
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
        </div>

        <!-- PHONE -->
        <div>
            <label class="block text-gray-700 font-medium mb-1">Phone</label>
            <input type="tel" name="phone"
                   value="<?= htmlspecialchars($user['phone']) ?>"
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
        </div>

        <!-- PASSWORD SECTION -->
        <div class="mt-6 pt-4 border-t">
            <h3 class="text-xl font-semibold mb-4 text-gray-700">Change Password</h3>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Current Password</label>
                <input type="password" name="currentPassword"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">New Password</label>
                <input type="password" name="newPassword"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Confirm New Password</label>
                <input type="password" name="confirmPassword"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
            </div>

            <p class="text-sm text-gray-500 mt-2">
                Leave password fields empty if you don’t want to change it.
            </p>
        </div>

        <!-- BUTTONS -->
        <div class="flex justify-between mt-6">
            <button type="submit"
                class="px-6 py-3 bg-gradient-to-r from-green-500 to-blue-600 text-white rounded-full shadow-lg hover:scale-105 transition">
                Save Changes
            </button>

            <a href="profile.php"
               class="px-6 py-3 border rounded-full text-gray-700 hover:bg-gray-100">
               Cancel
            </a>
        </div>
    </form>
</section>

<footer class="text-center text-gray-500 mt-16 pb-10">
    © 2025 Lost & Found. All Rights Reserved.
</footer>

</body>
</html>
