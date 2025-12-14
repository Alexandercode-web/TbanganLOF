<?php
session_start();
require 'db.php';

if (!isset($_SESSION['userID'])) {
    header("Location: login.php");
    exit;
}

$itemID = $_GET['itemID'] ?? null;
$newStatus = $_GET['status'] ?? null;
$redirect = $_GET['redirect'] ?? 'home.php';

if ($itemID && $newStatus) {
    $stmt = $pdo->prepare("UPDATE items SET status = ? WHERE itemID = ?");
    $stmt->execute([$newStatus, $itemID]);
}

header("Location: $redirect");
exit;
