<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="Booking bekam online - Layanan bekam profesional dan terpercaya">
    <title>BekamSehat - Booking Bekam Online</title>
    <!-- Font Awesome 6 (Free) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar">
    <div class="container">
        <div class="logo">
            <div class="logo-icon"><i class="fas fa-hand-holding-heart"></i></div>
            <div class="logo-text">Bekam<span>Sehat</span></div>
        </div>
        <div class="nav-menu">
            <button class="nav-item" data-page="home"><i class="fas fa-home"></i> Home</button>
            <button class="nav-item active" data-page="profile"><i class="fas fa-user-md"></i> Profile</button>
            <button class="nav-item" data-page="booking"><i class="fas fa-calendar-check"></i> Booking</button>
            <button class="nav-item" data-page="kontak"><i class="fas fa-headset"></i> Kontak</button>
        </div>
    </div>
</header>

<main class="container">
    <!-- HOME PAGE -->
    <div id="homePage" class="page">
        <div class="hero">
            <h1>Terapi Bekam Profesional & Nyaman</h1>
            <p>Bekam Sunnah dengan standar medis, alat steril, dan terapis bersertifikat.</p>
            <button class="btn-primary" style="margin-top: 24px;" onclick="navigateTo('booking')"><i class="fas fa-calendar-alt"></i> Booking Sekarang</button>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2 style="font-size: 24px;">🌟 Layanan Kami</h2>
        </div>
        <div class="grid-2">
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-tint"></i></div>
                <h3>Bekam Basah</h3>
                <p style="color: var(--gray); margin: 8px 0;">Mengeluarkan darah statis, membantu sirkulasi & detoksifikasi.</p>
                <span style="font-weight: bold; color: var(--primary);">Rp 250.000</span>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-wind"></i></div>
                <h3>Bekam Kering</h3>
                <p style="color: var(--gray); margin: 8px 0;">Stimulasi titik energi tanpa pengeluaran darah.</p>
                <span style="font-weight: bold; color: var(--primary);">Rp 150.000</span>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-hand-sparkles"></i></div>
                <h3>Bekam Sunnah</h3>
                <p style="color: var(--gray); margin: 8px 0;">Mengikuti protokol hijamah sesuai tuntunan.</p>
                <span style="font-weight: bold; color: var(--primary);">Rp 200.000</span>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-spa"></i></div>
                <h3>Paket Wellness</h3>
                <p style="color: var(--gray); margin: 8px 0;">Kombinasi bekam + konsultasi kesehatan.</p>
                <span style="font-weight: bold; color: var(--primary);">Rp 350.000</span>
            </div>
        </div>

        <!-- TESTIMONIALS SECTION -->
        <div class="testimonials-section">
            <div class="testimonials-header">
                <h2><i class="fas fa-star" style="color: var(--secondary);"></i> Apa Kata Klien Kami?</h2>
                <div class="rating-stats">
                    <div class="avg-rating" id="avgRating">0</div>
                    <div>
                        <div class="rating-stars" id="ratingStars">
                            <i class="far fa-star"></i><i class="far fa-star"></i><i class="far fa-star"></i><i class="far fa-star"></i><i class="far fa-star"></i>
                        </div>
                        <div class="total-reviews" id="totalReviews">0 ulasan</div>
                    </div>
                </div>
            </div>
            
            <div id="testimonialList" class="testimonial-grid">
                <!-- Testimonials will be loaded here -->
            </div>
            
            <!-- Form Tambah Ulasan -->
            <div class="testimonial-form-card">
                <h3><i class="fas fa-pen-fancy"></i> Berikan Ulasan Anda</h3>
                <form id="testimonialForm">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Nama Anda</label>
                        <input type="text" id="testimonialName" placeholder="Contoh: Ahmad Fauzi" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-star"></i> Rating</label>
                        <div class="rating-input">
                            <span class="star" data-value="1"><i class="far fa-star"></i></span>
                            <span class="star" data-value="2"><i class="far fa-star"></i></span>
                            <span class="star" data-value="3"><i class="far fa-star"></i></span>
                            <span class="star" data-value="4"><i class="far fa-star"></i></span>
                            <span class="star" data-value="5"><i class="far fa-star"></i></span>
                        </div>
                        <input type="hidden" id="testimonialRating" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-comment"></i> Ulasan Anda</label>
                        <textarea id="testimonialMessage" rows="3" placeholder="Ceritakan pengalaman Anda setelah bekam..." required></textarea>
                    </div>
                    <button type="submit" class="btn-primary"><i class="fas fa-paper-plane"></i> Kirim Ulasan</button>
                </form>
                <p style="margin-top: 16px; font-size: 12px; color: gray;"><i class="fas fa-shield-alt"></i> Ulasan Anda akan ditampilkan setelah diverifikasi oleh admin.</p>
            </div>
        </div>
    </div>

    <!-- PROFILE PAGE -->
    <div id="profilePage" class="page active-page">
        <div class="loading" id="profileLoading">
            <div class="spinner"></div>
        </div>
        <div id="profileContent" style="display: none;">
            <div class="profile-wrapper">
                <div class="profile-header">
                    <div class="profile-avatar">
                        <img class="avatar-img" id="profileAvatar" src="" alt="Profile">
                    </div>
                    <h1 class="doctor-name" id="profileName"></h1>
                    <p class="doctor-title" id="profileTitle"></p>
                </div>
                
                <div style="padding: 0 32px;">
                    <div class="info-row">
                        <span><i class="fas fa-certificate" style="color: var(--primary);"></i> Sertifikasi</span>
                        <span id="profileCertification"></span>
                    </div>
                    <div class="info-row">
                        <span><i class="fas fa-map-marker-alt" style="color: var(--primary);"></i> Praktik</span>
                        <span id="profileLocation"></span>
                    </div>
                    <div class="info-row">
                        <span><i class="fas fa-users" style="color: var(--primary);"></i> Klien</span>
                        <span id="profileClients"></span>
                    </div>
                    <div class="info-row">
                        <span><i class="fas fa-clock" style="color: var(--primary);"></i> Jam Praktik</span>
                        <span id="profileHours"></span>
                    </div>
                </div>

                <hr style="margin: 24px 32px;">

                <div class="certificates-section">
                    <h3><i class="fas fa-certificate"></i> Sertifikat & Lisensi</h3>
                    <p style="color: var(--gray); margin-bottom: 20px;">Sertifikat keahlian bekam yang dimiliki</p>
                    <div id="certGallery" class="cert-grid"></div>
                </div>

                <div style="padding: 0 32px 32px 32px;">
                    <div style="background: var(--primary-soft); border-radius: var(--radius-md); padding: 20px;">
                        <h4><i class="fas fa-shield-alt"></i> Komitmen Kami</h4>
                        <p id="profileCommitment" style="margin-top: 8px; color: var(--dark);"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- BOOKING PAGE -->
<div id="bookingPage" class="page">
        <div class="form-card">
            <h2 style="margin-bottom: 24px;"><i class="fas fa-calendar-plus"></i> Form Booking Bekam</h2>
            <form id="bookingFormModern">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Nama Lengkap</label>
                    <input type="text" id="customerName" placeholder="Nama sesuai KTP" required>
                </div>
                <div class="form-group">
                    <label><i class="fab fa-whatsapp"></i> Nomor WhatsApp</label>
                    <input type="tel" id="customerPhone" placeholder="08123456789" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-hand-holding-heart"></i> Layanan</label>
                    <select id="service">
                        <option value="Bekam Basah (Rp 250k)">Bekam Basah (Rp 250k)</option>
                        <option value="Bekam Kering (Rp 150k)">Bekam Kering (Rp 150k)</option>
                        <option value="Bekam Sunnah (Rp 200k)">Bekam Sunnah (Rp 200k)</option>
                        <option value="Paket Wellness (Rp 350k)">Paket Wellness (Rp 350k)</option>
                    </select>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label><i class="fas fa-calendar-day"></i> Tanggal</label>
                        <input type="date" id="bookingDate" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-clock"></i> Jam</label>
                        <select id="bookingTime">
                            <option>09:00 - 10:00</option>
                            <option>10:00 - 11:00</option>
                            <option>13:00 - 14:00</option>
                            <option>14:00 - 15:00</option>
                            <option>15:00 - 16:00</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-notes-medical"></i> Riwayat / Keluhan</label>
                    <textarea id="complaint" rows="3" placeholder="Hipertensi, diabetes, atau keluhan utama..."></textarea>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%;"><i class="fas fa-paper-plane"></i> Kirim Booking</button>
            </form>
            <p style="margin-top: 16px; font-size: 12px; color: gray;"><i class="fas fa-lock"></i> Data Anda aman & terenkripsi.</p>
        </div>
    </div>

    <!-- KONTAK PAGE -->
    <div id="kontakPage" class="page">
        <div class="contact-grid">
            <div class="contact-info-card">
                <i class="fas fa-phone-alt" style="font-size: 40px; color: var(--primary);"></i>
                <h3>Telepon</h3>
                <p>(021) 1234 5678</p>
            </div>
            <div class="contact-info-card">
                <i class="fab fa-whatsapp" style="font-size: 40px; color: #25D366;"></i>
                <h3>WhatsApp</h3>
                <p>+62 812 3456 7890</p>
                <button class="btn-outline" style="margin-top: 12px;" onclick="window.open('https://wa.me/6281234567890','_blank')">Chat Sekarang</button>
            </div>
            <div class="contact-info-card">
                <i class="fas fa-map-marker-alt" style="font-size: 40px; color: var(--secondary);"></i>
                <h3>Alamat</h3>
                <p>Jl. Kesehatan No. 10, Jakarta Selatan</p>
            </div>
            <div class="contact-info-card">
                <i class="fas fa-clock" style="font-size: 40px;"></i>
                <h3>Jam Operasional</h3>
                <p>Senin - Sabtu: 09.00 - 17.00<br>Minggu & Libur Nasional: Tutup</p>
            </div>
        </div>
        <div class="map-placeholder">
            <i class="fas fa-map"></i> Google Maps Interaktif - Klinik Bekam Sehat
        </div>
    </div>
</main>

<div class="mobile-bottom-nav">
    <div class="mobile-nav-items">
        <button class="mobile-nav-item" data-page="home"><i class="fas fa-home"></i><span>Home</span></button>
        <button class="mobile-nav-item active" data-page="profile"><i class="fas fa-user-md"></i><span>Profile</span></button>
        <button class="mobile-nav-item" data-page="booking"><i class="fas fa-calendar-check"></i><span>Booking</span></button>
        <button class="mobile-nav-item" data-page="kontak"><i class="fas fa-headset"></i><span>Kontak</span></button>
    </div>
</div>

<!-- JavaScript dipisah ke file terpisah -->
<script src="assets/js/script.js"></script>
</body>
</html>