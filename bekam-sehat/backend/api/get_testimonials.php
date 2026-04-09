<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

require_once '../config/database.php';

// Ambil parameter limit (opsional)
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;

// Ambil testimoni yang sudah approved
$sql = "SELECT id, customer_name, rating, message, DATE_FORMAT(created_at, '%d %M %Y') as date 
        FROM testimonials 
        WHERE is_approved = TRUE 
        ORDER BY created_at DESC 
        LIMIT $limit";

$result = $conn->query($sql);
$testimonials = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $testimonials[] = $row;
    }
}

// Hitung rata-rata rating
$avg_sql = "SELECT AVG(rating) as avg_rating, COUNT(*) as total FROM testimonials WHERE is_approved = TRUE";
$avg_result = $conn->query($avg_sql);
$stats = $avg_result->fetch_assoc();

sendResponse(true, 'Data testimoni berhasil diambil', [
    'testimonials' => $testimonials,
    'avg_rating' => round($stats['avg_rating'] ?? 0, 1),
    'total_reviews' => $stats['total'] ?? 0
]);

$conn->close();
?>