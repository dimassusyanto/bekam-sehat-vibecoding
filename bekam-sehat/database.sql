-- Membuat database
CREATE DATABASE IF NOT EXISTS bekam_sehat;
USE bekam_sehat;

-- Tabel profile (hanya 1 row)
CREATE TABLE IF NOT EXISTS profile (
    id INT PRIMARY KEY DEFAULT 1,
    name VARCHAR(100) NOT NULL DEFAULT 'dr. Rizky Alamsyah, C.Ht',
    title VARCHAR(100) NOT NULL DEFAULT 'Terapis Bekam & Hipnoterapis',
    experience VARCHAR(50) NOT NULL DEFAULT '12 tahun pengalaman',
    certification VARCHAR(255) NOT NULL DEFAULT 'International Cupping Therapy (HIJAMAH)',
    practice_location VARCHAR(255) NOT NULL DEFAULT 'Jakarta, Depok, Bekasi',
    total_clients VARCHAR(50) NOT NULL DEFAULT '2.000+ pasien puas',
    practice_hours VARCHAR(100) NOT NULL DEFAULT 'Senin - Sabtu: 09.00 - 17.00',
    avatar VARCHAR(255) DEFAULT NULL,
    commitment TEXT DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CHECK (id = 1)
);

-- Tabel sertifikat
CREATE TABLE IF NOT EXISTS certificates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel booking
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    service VARCHAR(100) NOT NULL,
    booking_date DATE NOT NULL,
    booking_time VARCHAR(50) NOT NULL,
    complaint TEXT,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default profile
INSERT INTO profile (id, name, title, experience, certification, practice_location, total_clients, practice_hours, commitment) 
VALUES (1, 
    'dr. Rizky Alamsyah, C.Ht', 
    'Terapis Bekam & Hipnoterapis', 
    '12 tahun pengalaman',
    'International Cupping Therapy (HIJAMAH)',
    'Jakarta, Depok, Bekasi',
    '2.000+ pasien puas',
    'Senin - Sabtu: 09.00 - 17.00',
    'Sterilisasi alat sekali pakai, ruangan privasi, dan konseling pra & pasca bekam. Kami mengutamakan keselamatan dan kenyamanan pasien.'
) ON DUPLICATE KEY UPDATE 
    name = VALUES(name), 
    title = VALUES(title), 
    experience = VALUES(experience),
    certification = VALUES(certification),
    practice_location = VALUES(practice_location),
    total_clients = VALUES(total_clients),
    practice_hours = VALUES(practice_hours),
    commitment = VALUES(commitment);

-- Insert sample certificates
INSERT INTO certificates (name, image_path) VALUES
('Sertifikat Bekam Dasar', 'https://placehold.co/400x300/ccfbf1/0f766e?text=Sertifikat+Bekam+Dasar'),
('Sertifikat Bekam Lanjutan', 'https://placehold.co/400x300/ccfbf1/0f766e?text=Sertifikat+Bekam+Lanjutan'),
('Hijamah International', 'https://placehold.co/400x300/ccfbf1/0f766e?text=Hijamah+International');