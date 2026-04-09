<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

require_once '../config/database.php';

// Ambil data profile
$sql = "SELECT id, name, title, experience, certification, practice_location, total_clients, practice_hours, avatar, commitment FROM profile WHERE id = 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $profile = $result->fetch_assoc();
    
    // Ambil sertifikat
    $cert_sql = "SELECT id, name, image_path FROM certificates ORDER BY uploaded_at DESC";
    $cert_result = $conn->query($cert_sql);
    $certificates = [];
    
    if ($cert_result && $cert_result->num_rows > 0) {
        while ($row = $cert_result->fetch_assoc()) {
            $certificates[] = $row;
        }
    }
    
    sendResponse(true, 'Data profile berhasil diambil', [
        'profile' => $profile,
        'certificates' => $certificates
    ]);
} else {
    sendResponse(false, 'Data profile tidak ditemukan');
}

$conn->close();
?>