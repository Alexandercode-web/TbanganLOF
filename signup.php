<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = $_POST['fullName'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (fullName, email, phone, password, role) 
            VALUES (:fullName, :email, :phone, :password, 'user')";

    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([
            ':fullName' => $fullName,
            ':email' => $email,
            ':phone' => $phone,
            ':password' => $password
        ]);

        header("Location: login.php?success=1");
        exit;
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up | Lost & Found</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;700&family=Noto+Sans:wght@400&display=swap" rel="stylesheet">
<style>
    body { font-family: 'Lexend', sans-serif; }
</style>
</head>
<body class="bg-yellow-50 min-h-screen flex items-center justify-center">

<div class="flex w-full max-w-6xl shadow-2xl rounded-lg overflow-hidden">

    <!-- Left Image / Info Section -->
    <div class="hidden md:flex w-1/2 bg-cover bg-center relative" style="background-image: url('63aa06d0-4677-4dd8-ac38-2b1c2255d20a.png');">
        <div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col justify-center items-center text-center p-8 text-white">
            <h1 class="text-3xl font-bold mb-4">Join to UCLM Lost & Found Community!</h1>
            <p class="text-sm">
                Sign up to report lost items, track found items, and help reunite people with their belongings.
            </p>
        </div>
    </div>

    <!-- Right Signup Form Section -->
    <div class="w-full md:w-1/2 bg-white p-10 flex flex-col justify-center">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Create Account</h2>
        <form method="POST" action="signup.php" class="space-y-4">
            <div>
                <label for="fullName" class="block text-sm font-medium text-gray-700">Full Name</label>
                <input type="text" name="fullName" id="fullName" required placeholder="Full Name" class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm placeholder-gray-400 focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" id="email" required placeholder="you@example.com" class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm placeholder-gray-400 focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                <input type="tel" name="phone" id="phone" placeholder="+63 **********" class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm placeholder-gray-400 focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" id="password" required placeholder="••••••••" class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm placeholder-gray-400 focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>
            <div class="flex items-center">
                <input type="checkbox" id="terms" class="h-4 w-4 rounded border-gray-300">
                <label for="terms" class="ml-2 block text-sm text-gray-600">I agree to the <a href="#" class="text-blue-600 hover:underline">Terms of Service</a></label>
            </div>
            <button type="submit" class="w-full py-2 px-4 bg-black text-white rounded-md hover:bg-gray-800">Sign Up</button>
        </form>
        <p class="mt-6 text-center text-sm text-gray-600">
            Already have an account? 
            <a href="login.php" class="text-blue-600 hover:underline">Log in</a>
        </p>
    </div>

</div>

</body>
</html>
