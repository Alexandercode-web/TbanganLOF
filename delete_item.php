<?php
session_start();
require 'db.php';

// Ensure user is logged in
if (!isset($_SESSION['userID'])) {
    header("Location: login.php");
    exit;
}

// Validate itemID
if (isset($_GET['itemID']) && is_numeric($_GET['itemID'])) {
    $itemID = $_GET['itemID'];

    // Delete the item
    $stmt = $pdo->prepare("DELETE FROM items WHERE itemID = ?");
    $stmt->execute([$itemID]);

    // Redirect back to previous page
    $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'home.php';
    header("Location: $redirect");
    exit;
} else {
    echo "Invalid item ID.";
}
?>
