<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../backend/config/database.php';

// Handle approve
if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $conn->query("UPDATE testimonials SET is_approved = TRUE WHERE id = $id");
    header('Location: testimonials.php');
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM testimonials WHERE id = $id");
    header('Location: testimonials.php');
    exit;
}

// Ambil data testimoni
$pending = $conn->query("SELECT * FROM testimonials WHERE is_approved = FALSE ORDER BY created_at DESC");
$approved = $conn->query("SELECT * FROM testimonials WHERE is_approved = TRUE ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Testimoni - Admin BekamSehat</title>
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
                <a href="testimonials.php" class="nav-link active"><i class="fas fa-star"></i> Kelola Testimoni</a>
                <a href="bookings.php" class="nav-link"><i class="fas fa-calendar-check"></i> Kelola Booking</a>
                <a href="logout.php" class="nav-link logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="top-bar">
                <h1><i class="fas fa-star"></i> Kelola Testimoni</h1>
                <div class="admin-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo $_SESSION['admin_username']; ?></span>
                </div>
            </header>

            <!-- Menunggu Persetujuan -->
            <div class="form-card">
                <h3><i class="fas fa-clock"></i> Menunggu Persetujuan</h3>
                <?php if ($pending && $pending->num_rows > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr><th>Nama</th><th>Rating</th><th>Ulasan</th><th>Tanggal</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            <?php while($row = $pending->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                                <td><?php echo str_repeat('⭐', $row['rating']); ?> (@<?php echo $row['rating']; ?>/5)</td>
                                <td><?php echo htmlspecialchars(substr($row['message'], 0, 80)) . (strlen($row['message']) > 80 ? '...' : ''); ?></td>
                                <td><?php echo $row['created_at']; ?></td>
                                <td>
                                    <a href="?approve=<?php echo $row['id']; ?>" class="btn-success" style="padding: 4px 12px; text-decoration: none; display: inline-block;">Approve</a>
                                    <a href="?delete=<?php echo $row['id']; ?>" class="btn-danger" style="padding: 4px 12px; text-decoration: none; display: inline-block; margin-left: 5px;" onclick="return confirm('Hapus testimoni ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="color: #64748b; text-align: center; padding: 20px;">Tidak ada testimoni yang menunggu persetujuan.</p>
                <?php endif; ?>
            </div>

            <!-- Testimoni Terpublish -->
            <div class="form-card">
                <h3><i class="fas fa-check-circle"></i> Testimoni Terpublish</h3>
                <?php if ($approved && $approved->num_rows > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr><th>Nama</th><th>Rating</th><th>Ulasan</th><th>Tanggal</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            <?php while($row = $approved->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                                <td><?php echo str_repeat('⭐', $row['rating']); ?> (@<?php echo $row['rating']; ?>/5)</td>
                                <td><?php echo htmlspecialchars(substr($row['message'], 0, 80)) . (strlen($row['message']) > 80 ? '...' : ''); ?></td>
                                <td><?php echo $row['created_at']; ?></td>
                                <td>
                                    <a href="?delete=<?php echo $row['id']; ?>" class="btn-danger" style="padding: 4px 12px; text-decoration: none;" onclick="return confirm('Hapus testimoni ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="color: #64748b; text-align: center; padding: 20px;">Belum ada testimoni yang dipublish.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
<?php $conn->close(); ?>