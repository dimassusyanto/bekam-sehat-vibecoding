<?php
session_start();
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

require_once '../config/database.php';

// Cek apakah admin yang upload
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    sendResponse(false, 'Unauthorized');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Method not allowed');
}

if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
    sendResponse(false, 'File tidak ditemukan atau error upload');
}

$file = $_FILES['avatar'];
$allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
$max_size = 2 * 1024 * 1024; // 2MB

if (!in_array($file['type'], $allowed_types)) {
    sendResponse(false, 'Hanya file JPG, PNG, WEBP yang diperbolehkan');
}

if ($file['size'] > $max_size) {
    sendResponse(false, 'Ukuran file maksimal 2MB');
}

// Buat folder uploads jika belum ada
$upload_dir = '../uploads/profile/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Generate unique filename
$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = 'profile_' . time() . '.' . $extension;
$filepath = $upload_dir . $filename;
$db_path = '/bekam-sehat/backend/uploads/profile/' . $filename;

if (move_uploaded_file($file['tmp_name'], $filepath)) {
    // Update database
    $sql = "UPDATE profile SET avatar = '$db_path' WHERE id = 1";
    if ($conn->query($sql)) {
        sendResponse(true, 'Foto profile berhasil diupload', ['avatar_url' => $db_path]);
    } else {
        sendResponse(false, 'Gagal update database: ' . $conn->error);
    }
} else {
    sendResponse(false, 'Gagal menyimpan file');
}

$conn->close();
?>