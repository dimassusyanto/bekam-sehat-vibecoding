<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../backend/config/database.php';

// Ambil statistik
$stats = [];

// Total booking
$result = $conn->query("SELECT COUNT(*) as total FROM bookings");
$stats['total_bookings'] = $result->fetch_assoc()['total'];

// Booking pending
$result = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status = 'pending'");
$stats['pending_bookings'] = $result->fetch_assoc()['total'];

// Total testimonials pending
$result = $conn->query("SELECT COUNT(*) as total FROM testimonials WHERE is_approved = FALSE");
$stats['pending_testimonials'] = $result->fetch_assoc()['total'];

// Total testimonials approved
$result = $conn->query("SELECT COUNT(*) as total FROM testimonials WHERE is_approved = TRUE");
$stats['approved_testimonials'] = $result->fetch_assoc()['total'];

// Total certificates
$result = $conn->query("SELECT COUNT(*) as total FROM certificates");
$stats['total_certificates'] = $result->fetch_assoc()['total'];

// Recent bookings
$recent_bookings = $conn->query("SELECT * FROM bookings ORDER BY created_at DESC LIMIT 5");

// Recent testimonials
$recent_testimonials = $conn->query("SELECT * FROM testimonials ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BekamSehat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <div class="admin-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo-icon">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
                <h2>Bekam<span>Sehat</span></h2>
                <p>Admin Panel</p>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-link active">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="profile.php" class="nav-link">
                    <i class="fas fa-user-md"></i> Edit Profile
                </a>
                <a href="certificates.php" class="nav-link">
                    <i class="fas fa-certificate"></i> Kelola Sertifikat
                </a>
                <a href="testimonials.php" class="nav-link">
                    <i class="fas fa-star"></i> Kelola Testimoni
                </a>
                <a href="bookings.php" class="nav-link">
                    <i class="fas fa-calendar-check"></i> Kelola Booking
                </a>
                <a href="logout.php" class="nav-link logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="top-bar">
                <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
                <div class="admin-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo $_SESSION['admin_username']; ?></span>
                </div>
            </header>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_bookings']; ?></h3>
                        <p>Total Booking</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['pending_bookings']; ?></h3>
                        <p>Pending Booking</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['approved_testimonials']; ?></h3>
                        <p>Testimoni Aktif</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon yellow">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['pending_testimonials']; ?></h3>
                        <p>Testimoni Pending</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_certificates']; ?></h3>
                        <p>Sertifikat</p>
                    </div>
                </div>
            </div>

            <div class="recent-grid">
                <div class="recent-card">
                    <h3><i class="fas fa-calendar"></i> Booking Terbaru</h3>
                    <table class="data-table">
                        <thead>
                            <tr><th>Nama</th><th>Layanan</th><th>Tanggal</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php while($row = $recent_bookings->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['service']); ?></td>
                                <td><?php echo $row['booking_date']; ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $row['status']; ?>">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <div class="recent-card">
                    <h3><i class="fas fa-star"></i> Testimoni Terbaru</h3>
                    <table class="data-table">
                        <thead>
                            <tr><th>Nama</th><th>Rating</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php while($row = $recent_testimonials->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                                <td><?php echo str_repeat('⭐', $row['rating']); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $row['is_approved'] ? 'status-approved' : 'status-pending'; ?>">
                                        <?php echo $row['is_approved'] ? 'Approved' : 'Pending'; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
<?php $conn->close(); ?>