<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../backend/config/database.php';

// Handle status update
if (isset($_GET['status']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = $conn->real_escape_string($_GET['status']);
    $conn->query("UPDATE bookings SET status = '$status' WHERE id = $id");
    header('Location: bookings.php');
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM bookings WHERE id = $id");
    header('Location: bookings.php');
    exit;
}

$bookings = $conn->query("SELECT * FROM bookings ORDER BY booking_date DESC, created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Booking - Admin BekamSehat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <div class="admin-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo-icon"><i class="fas fa-hand-holding-heart"></i></div>
                <h2>Bekam<span>Sehat</span></h2>
                <p>Admin Panel</p>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="profile.php" class="nav-link"><i class="fas fa-user-md"></i> Edit Profile</a>
                <a href="certificates.php" class="nav-link"><i class="fas fa-certificate"></i> Kelola Sertifikat</a>
                <a href="testimonials.php" class="nav-link"><i class="fas fa-star"></i> Kelola Testimoni</a>
                <a href="bookings.php" class="nav-link active"><i class="fas fa-calendar-check"></i> Kelola Booking</a>
                <a href="logout.php" class="nav-link logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="top-bar">
                <h1><i class="fas fa-calendar-check"></i> Kelola Booking</h1>
                <div class="admin-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo $_SESSION['admin_username']; ?></span>
                </div>
            </header>

            <div class="form-card">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>WhatsApp</th>
                            <th>Layanan</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Keluhan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $bookings->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['customer_phone']); ?></td>
                            <td><?php echo htmlspecialchars($row['service']); ?></td>
                            <td><?php echo $row['booking_date']; ?></td>
                            <td><?php echo $row['booking_time']; ?></td>
                            <td><?php echo htmlspecialchars(substr($row['complaint'] ?? '-', 0, 30)); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $row['status']; ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td style="white-space: nowrap;">
                                <select onchange="updateStatus(<?php echo $row['id']; ?>, this.value)">
                                    <option value="pending" <?php echo $row['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="confirmed" <?php echo $row['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                    <option value="completed" <?php echo $row['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    <option value="cancelled" <?php echo $row['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                                <button class="btn-success" style="padding: 4px 8px; margin-left: 8px;" onclick="sendNotification(<?php echo $row['id']; ?>, '<?php echo $row['status']; ?>')">
                                    <i class="fab fa-whatsapp"></i> Notif
                                </button>
                                <a href="?delete=<?php echo $row['id']; ?>" class="btn-danger" style="padding: 4px 8px; text-decoration: none; margin-left: 4px;" onclick="return confirm('Hapus booking ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
        function updateStatus(id, status) {
    if (confirm('Ubah status booking ini?')) {
        window.location.href = '?status=' + status + '&id=' + id;
    }
}
        
        async function sendNotification(id, currentStatus) {
            let statusToSend = currentStatus;
            if (currentStatus === 'pending') {
                if (confirm('Booking masih PENDING. Set ke CONFIRMED dan kirim notifikasi?')) {
                    statusToSend = 'confirmed';
                    await fetch('?status=confirmed&id=' + id);
                    window.location.href = '?status=confirmed&id=' + id;
                } else {
                    return;
                }
            }
            
            const response = await fetch('../backend/api/send_notification.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ booking_id: id, status: statusToSend })
            });
            const result = await response.json();
            
            if (result.success && result.data.wa_link) {
                if (confirm('Notifikasi siap dikirim. Buka WhatsApp sekarang?')) {
                    window.open(result.data.wa_link, '_blank');
                }
            } else {
                alert('Gagal mengirim notifikasi: ' + result.message);
            }
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>