<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../backend/config/database.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM certificates WHERE id = $id");
    header('Location: certificates.php');
    exit;
}

// Handle add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['cert_image'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $target_dir = "../backend/uploads/certificates/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    
    $file_name = time() . '_' . basename($_FILES["cert_image"]["name"]);
    $target_file = $target_dir . $file_name;
    $image_path = "/bekam-sehat/backend/uploads/certificates/" . $file_name;
    
    if (move_uploaded_file($_FILES["cert_image"]["tmp_name"], $target_file)) {
        $conn->query("INSERT INTO certificates (name, image_path) VALUES ('$name', '$image_path')");
        header('Location: certificates.php');
        exit;
    }
}

$certificates = $conn->query("SELECT * FROM certificates ORDER BY uploaded_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Sertifikat - Admin BekamSehat</title>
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
                <a href="certificates.php" class="nav-link active"><i class="fas fa-certificate"></i> Kelola Sertifikat</a>
                <a href="testimonials.php" class="nav-link"><i class="fas fa-star"></i> Kelola Testimoni</a>
                <a href="bookings.php" class="nav-link"><i class="fas fa-calendar-check"></i> Kelola Booking</a>
                <a href="logout.php" class="nav-link logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="top-bar">
                <h1><i class="fas fa-certificate"></i> Kelola Sertifikat</h1>
                <div class="admin-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo $_SESSION['admin_username']; ?></span>
                </div>
            </header>

            <div class="form-card">
                <h3><i class="fas fa-plus"></i> Tambah Sertifikat Baru</h3>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Nama Sertifikat</label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Gambar Sertifikat</label>
                        <input type="file" name="cert_image" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn-primary"><i class="fas fa-upload"></i> Upload</button>
                </form>
            </div>

            <div class="form-card">
                <h3><i class="fas fa-list"></i> Daftar Sertifikat</h3>
                <div class="cert-grid-admin">
                    <?php while($cert = $certificates->fetch_assoc()): ?>
                    <div class="cert-card-admin">
                        <img src="<?php echo $cert['image_path']; ?>" alt="<?php echo htmlspecialchars($cert['name']); ?>">
                        <div class="cert-info">
                            <span><?php echo htmlspecialchars($cert['name']); ?></span>
                            <a href="?delete=<?php echo $cert['id']; ?>" class="btn-danger" style="padding: 4px 8px; text-decoration: none;" onclick="return confirm('Hapus sertifikat ini?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
<?php $conn->close(); ?>