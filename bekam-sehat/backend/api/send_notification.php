<?php
session_start();
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

require_once '../config/database.php';

// Cek authorization (admin only)
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    sendResponse(false, 'Unauthorized');
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['booking_id'])) {
    sendResponse(false, 'Booking ID diperlukan');
}

$booking_id = (int)$input['booking_id'];
$status = isset($input['status']) ? $conn->real_escape_string($input['status']) : 'confirmed';

// Ambil data booking
$sql = "SELECT * FROM bookings WHERE id = $booking_id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    sendResponse(false, 'Booking tidak ditemukan');
}

$booking = $result->fetch_assoc();

// Update status jika perlu
if ($booking['status'] !== $status) {
    $conn->query("UPDATE bookings SET status = '$status' WHERE id = $booking_id");
    $booking['status'] = $status;
}

// Format pesan WhatsApp (tanpa icon bermasalah)
$status_text = [
    'confirmed' => 'DIKONFIRMASI',
    'completed' => 'SELESAI',
    'cancelled' => 'DIBATALKAN'
];

$message = "Halo " . $booking['customer_name'] . ",\n\n";
$message .= "Booking bekam Anda telah *" . ($status_text[$status] ?? strtoupper($status)) . "*.\n\n";
$message .= "*Detail Booking:*\n";
$message .= "----------------------------------------\n";
$message .= "Tanggal : " . $booking['booking_date'] . "\n";
$message .= "Jam     : " . $booking['booking_time'] . "\n";
$message .= "Layanan : " . $booking['service'] . "\n";
$message .= "----------------------------------------\n\n";

if ($status === 'confirmed') {
    $message .= "*Alamat Praktik:*\n";
    $message .= "Jl. Kesehatan No. 10, Jakarta Selatan\n\n";
}

$message .= "Terima kasih 🙏\n";
$message .= "*BekamSehat* - Sehat Bersama Bekam";

// Encode untuk WhatsApp
$phone = preg_replace('/[^0-9]/', '', $booking['customer_phone']);
if (substr($phone, 0, 1) === '0') {
    $phone = '62' . substr($phone, 1);
}

$wa_link = "https://wa.me/" . $phone . "?text=" . urlencode($message);

sendResponse(true, 'Notifikasi siap dikirim', [
    'wa_link' => $wa_link,
    'message' => $message,
    'phone' => $phone
]);

$conn->close();
?>