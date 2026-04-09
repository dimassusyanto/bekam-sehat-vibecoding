<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

require_once '../config/database.php';

// Ambil data dari request
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    sendResponse(false, 'Data tidak valid');
}

// Validasi required fields
$required_fields = ['customer_name', 'rating', 'message'];
foreach ($required_fields as $field) {
    if (empty($input[$field])) {
        sendResponse(false, "Field $field wajib diisi");
    }
}

// Validasi rating (1-5)
if ($input['rating'] < 1 || $input['rating'] > 5) {
    sendResponse(false, 'Rating harus antara 1-5');
}

// Escape data untuk keamanan
$customer_name = $conn->real_escape_string($input['customer_name']);
$rating = (int)$input['rating'];
$message = $conn->real_escape_string($input['message']);

// Insert ke database (pending approval)
$sql = "INSERT INTO testimonials (customer_name, rating, message, is_approved) 
        VALUES ('$customer_name', $rating, '$message', FALSE)";

if ($conn->query($sql) === TRUE) {
    sendResponse(true, 'Terima kasih atas ulasannya! Ulasan Anda akan ditampilkan setelah diverifikasi admin.', [
        'testimonial_id' => $conn->insert_id
    ]);
} else {
    sendResponse(false, 'Gagal menyimpan ulasan: ' . $conn->error);
}

$conn->close();
?>