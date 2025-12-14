<?php
require 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    // ✅ PASSWORD VERIFICATION (THIS IS THE IMPORTANT PART)
    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['userID'] = $user['userID'];
        $_SESSION['fullName'] = $user['fullName'];
        $_SESSION['role'] = $user['role'];

        header("Location: home.php");
        exit;

    } else {
        header("Location: login.php?error=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Lost & Found</title>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;700&family=Noto+Sans:wght@400&display=swap" rel="stylesheet">

<style>
  body { font-family: 'Lexend', sans-serif; }
</style>
</head>

<body class="bg-yellow-50 min-h-screen flex items-center justify-center">

<div class="flex w-full max-w-6xl shadow-2xl rounded-lg overflow-hidden">

    <!-- LEFT IMAGE -->
    <div class="hidden md:flex w-1/2 bg-cover bg-center relative"
         style="background-image: url('63aa06d0-4677-4dd8-ac38-2b1c2255d20a.png');">
        <div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col justify-center items-center text-center p-8 text-white">
            <h1 class="text-3xl font-bold mb-4">Welcome to UCLM Lost and Found!</h1>
            <p class="text-sm">
                Easily report lost items, search for found items.
                Our platform aims to reunite you with your lost possessions quickly and efficiently.
            </p>
        </div>
    </div>

    <!-- LOGIN FORM -->
    <div class="w-full md:w-1/2 bg-white p-10 flex flex-col justify-center">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Login</h2>

        <?php if (isset($_GET['error'])): ?>
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded text-sm">
                Invalid email or password.
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php" class="space-y-4">

            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" required
                       class="mt-1 block w-full px-3 py-2 border rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" required
                       class="mt-1 block w-full px-3 py-2 border rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="flex items-center justify-between">
                <a href="#" class="text-sm text-blue-600 hover:underline">Forgot Password?</a>
            </div>

            <div class="flex space-x-2">
                <button type="submit"
                        class="w-1/2 py-2 px-4 bg-black text-white rounded-md hover:bg-gray-800">
                    Sign In
                </button>

                <a href="signup.php"
                   class="w-1/2 py-2 px-4 border border-gray-300 rounded-md text-center hover:bg-gray-100">
                    Sign Up
                </a>
            </div>

        </form>
    </div>

</div>

</body>
</html>
