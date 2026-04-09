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
$required_fields = ['customer_name', 'customer_phone', 'service', 'booking_date', 'booking_time'];
foreach ($required_fields as $field) {
    if (empty($input[$field])) {
        sendResponse(false, "Field $field wajib diisi");
    }
}

// Escape data untuk keamanan
$customer_name = $conn->real_escape_string($input['customer_name']);
$customer_phone = $conn->real_escape_string($input['customer_phone']);
$service = $conn->real_escape_string($input['service']);
$booking_date = $conn->real_escape_string($input['booking_date']);
$booking_time = $conn->real_escape_string($input['booking_time']);
$complaint = isset($input['complaint']) ? $conn->real_escape_string($input['complaint']) : '';

// Insert ke database
$sql = "INSERT INTO bookings (customer_name, customer_phone, service, booking_date, booking_time, complaint, status) 
        VALUES ('$customer_name', '$customer_phone', '$service', '$booking_date', '$booking_time', '$complaint', 'pending')";

if ($conn->query($sql) === TRUE) {
    sendResponse(true, '✅ Booking terkirim! Admin akan menghubungi Anda dalam 1x24 jam.', [
        'booking_id' => $conn->insert_id
    ]);
} else {
    sendResponse(false, 'Gagal menyimpan booking: ' . $conn->error);
}

$conn->close();
?>