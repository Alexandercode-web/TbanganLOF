<?php
session_start();
require 'db.php';

// Check login
if (!isset($_SESSION['userID'])) {
    header("Location: login.php");
    exit;
}

$title = trim($_POST['title']);
$description = trim($_POST['description']);
$locationName = trim($_POST['location']); // Location entered by user
$status = trim($_POST['status']);
$dateLostOrFound = trim($_POST['dateLostOrFound']);
$reportedBy = $_SESSION['userID'];
$dateReported = date('Y-m-d H:i:s');

// --- Insert category automatically using Title ---
$categoryName = $title;
$stmt = $pdo->prepare("SELECT categoryID FROM categories WHERE categoryName = ?");
$stmt->execute([$categoryName]);
$cat = $stmt->fetch(PDO::FETCH_ASSOC);

if ($cat) {
    $categoryId = $cat['categoryID'];
} else {
    $stmt = $pdo->prepare("INSERT INTO categories (categoryName) VALUES (?)");
    $stmt->execute([$categoryName]);
    $categoryId = $pdo->lastInsertId();
}

// --- Insert location safely ---
$stmt = $pdo->prepare("SELECT locationID FROM locations WHERE locationName = ?");
$stmt->execute([$locationName]);
$loc = $stmt->fetch(PDO::FETCH_ASSOC);

if ($loc) {
    $locationId = $loc['locationID'];
} else {
    $stmt = $pdo->prepare("INSERT INTO locations (locationName) VALUES (?)");
    $stmt->execute([$locationName]);
    $locationId = $pdo->lastInsertId();
}

// --- Handle Image Upload ---
$imagePath = null;

if (isset($_FILES['itemImage']) && $_FILES['itemImage']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = "uploads/";

    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileExtension = strtolower(pathinfo($_FILES["itemImage"]["name"], PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($fileExtension, $allowedExtensions)) {
        $fileName = uniqid() . "_" . time() . "." . $fileExtension;
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES["itemImage"]["tmp_name"], $targetPath)) {
            $imagePath = $targetPath;
        } else {
            die("Failed to upload image.");
        }
    } else {
        die("Invalid image file type.");
    }
}

// --- Insert item safely ---
$stmt = $pdo->prepare("
    INSERT INTO items 
    (title, description, status, dateReported, dateLostOrFound, reportedBy, locationId, categoryId, imagePath)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");

try {
    $stmt->execute([
        $title,
        $description,
        $status,
        $dateReported,
        $dateLostOrFound,
        $reportedBy,
        $locationId,
        $categoryId,
        $imagePath
    ]);
} catch (PDOException $e) {
    die("Error inserting item: " . $e->getMessage());
}

// Redirect to appropriate page
if ($status === "Found") {
    header("Location: founditem.php");
} else {
    header("Location: lostitem.php");
}
exit;
?>
