<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../backend/config/database.php';

// Ambil data profile saat ini
$profile = $conn->query("SELECT * FROM profile WHERE id = 1")->fetch_assoc();

$message = '';
$error = '';

// Handle update profile text
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_FILES['avatar'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $title = $conn->real_escape_string($_POST['title']);
    $experience = $conn->real_escape_string($_POST['experience']);
    $certification = $conn->real_escape_string($_POST['certification']);
    $practice_location = $conn->real_escape_string($_POST['practice_location']);
    $total_clients = $conn->real_escape_string($_POST['total_clients']);
    $practice_hours = $conn->real_escape_string($_POST['practice_hours']);
    $commitment = $conn->real_escape_string($_POST['commitment']);
    
    $sql = "UPDATE profile SET 
            name = '$name',
            title = '$title',
            experience = '$experience',
            certification = '$certification',
            practice_location = '$practice_location',
            total_clients = '$total_clients',
            practice_hours = '$practice_hours',
            commitment = '$commitment'
            WHERE id = 1";
    
    if ($conn->query($sql)) {
        $message = 'Profile berhasil diupdate!';
        $profile = $conn->query("SELECT * FROM profile WHERE id = 1")->fetch_assoc();
    } else {
        $error = 'Gagal mengupdate profile: ' . $conn->error;
    }
}

// Handle upload avatar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
    $file = $_FILES['avatar'];
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
    $max_size = 2 * 1024 * 1024;
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Error upload file';
    } elseif (!in_array($file['type'], $allowed_types)) {
        $error = 'Hanya file JPG, PNG, WEBP yang diperbolehkan';
    } elseif ($file['size'] > $max_size) {
        $error = 'Ukuran file maksimal 2MB';
    } else {
        $upload_dir = '../backend/uploads/profile/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'profile_' . time() . '.' . $extension;
        $filepath = $upload_dir . $filename;
        $db_path = '/bekam-sehat/backend/uploads/profile/' . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            $sql = "UPDATE profile SET avatar = '$db_path' WHERE id = 1";
            if ($conn->query($sql)) {
                $message = 'Foto profile berhasil diupload!';
                $profile = $conn->query("SELECT * FROM profile WHERE id = 1")->fetch_assoc();
            } else {
                $error = 'Gagal update database';
            }
        } else {
            $error = 'Gagal menyimpan file';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Admin BekamSehat</title>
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
                <a href="profile.php" class="nav-link active"><i class="fas fa-user-md"></i> Edit Profile</a>
                <a href="certificates.php" class="nav-link"><i class="fas fa-certificate"></i> Kelola Sertifikat</a>
                <a href="testimonials.php" class="nav-link"><i class="fas fa-star"></i> Kelola Testimoni</a>
                <a href="bookings.php" class="nav-link"><i class="fas fa-calendar-check"></i> Kelola Booking</a>
                <a href="logout.php" class="nav-link logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="top-bar">
                <h1><i class="fas fa-user-md"></i> Edit Profile</h1>
                <div class="admin-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo $_SESSION['admin_username']; ?></span>
                </div>
            </header>

            <?php if ($message): ?>
                <div style="background: #dcfce7; color: #10b981; padding: 12px; border-radius: 12px; margin-bottom: 20px;">
                    <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                </div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div style="background: #fee2e2; color: #ef4444; padding: 12px; border-radius: 12px; margin-bottom: 20px;">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <!-- Avatar Upload Section -->
            <div class="form-card">
                <div class="avatar-section">
                    <h3><i class="fas fa-camera"></i> Foto Profile</h3>
                    <img src="<?php echo $profile['avatar'] ?? 'https://ui-avatars.com/api/?background=0f766e&color=fff&size=150&name=' . urlencode($profile['name']); ?>" 
                         class="avatar-preview" id="avatarPreview" alt="Profile Avatar">
                    <form method="POST" enctype="multipart/form-data" class="upload-form">
                        <label class="upload-label" for="avatarInput">
                            <i class="fas fa-upload"></i> Upload Foto Baru
                        </label>
                        <input type="file" name="avatar" id="avatarInput" accept="image/*" onchange="this.form.submit()">
                    </form>
                    <p style="font-size: 12px; color: #64748b; margin-top: 12px;">Format: JPG, PNG, WEBP | Maks: 2MB</p>
                </div>
            </div>

            <!-- Profile Text Edit -->
            <form method="POST" class="form-card">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($profile['name']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Title / Gelar</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($profile['title']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Pengalaman</label>
                    <input type="text" name="experience" value="<?php echo htmlspecialchars($profile['experience']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Sertifikasi</label>
                    <input type="text" name="certification" value="<?php echo htmlspecialchars($profile['certification']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Lokasi Praktik</label>
                    <input type="text" name="practice_location" value="<?php echo htmlspecialchars($profile['practice_location']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Total Klien</label>
                    <input type="text" name="total_clients" value="<?php echo htmlspecialchars($profile['total_clients']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Jam Praktik</label>
                    <input type="text" name="practice_hours" value="<?php echo htmlspecialchars($profile['practice_hours']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Komitmen</label>
                    <textarea name="commitment" rows="4" required><?php echo htmlspecialchars($profile['commitment']); ?></textarea>
                </div>
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
            </form>
        </main>
    </div>
    <script>
        document.getElementById('avatarInput')?.addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    document.getElementById('avatarPreview').src = ev.target.result;
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>