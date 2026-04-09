<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

require_once '../config/database.php';

$phone = isset($_GET['phone']) ? $conn->real_escape_string($_GET['phone']) : '';

if (empty($phone)) {
    sendResponse(false, 'Nomor WhatsApp diperlukan');
}

// Bersihkan nomor telepon untuk pencarian
$phone_clean = preg_replace('/[^0-9]/', '', $phone);
$phone_search = '%' . $conn->real_escape_string($phone_clean) . '%';

$sql = "SELECT id, customer_name, service, booking_date, booking_time, status, created_at 
        FROM bookings 
        WHERE REPLACE(customer_phone, ' ', '') LIKE '$phone_search'
        ORDER BY booking_date DESC, created_at DESC";

$result = $conn->query($sql);
$bookings = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
    sendResponse(true, 'Data booking ditemukan', $bookings);
} else {
    sendResponse(false, 'Tidak ada booking ditemukan untuk nomor tersebut');
}

$conn->close();
?>