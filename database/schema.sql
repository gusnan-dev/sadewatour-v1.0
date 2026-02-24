-- =============================================
-- SADEWA TOUR - Database Schema
-- =============================================

CREATE DATABASE IF NOT EXISTS sadewatour CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sadewatour;

-- ---------------------------------------------
-- Admin Users
-- ---------------------------------------------
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------
-- Categories
-- ---------------------------------------------
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- ---------------------------------------------
-- Tour Packages
-- ---------------------------------------------
CREATE TABLE packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    location VARCHAR(200),
    duration VARCHAR(100),
    price DECIMAL(12,0) NOT NULL DEFAULT 0,
    discount_price DECIMAL(12,0) DEFAULT NULL,
    short_desc TEXT,
    long_desc TEXT,
    itinerary TEXT,
    include_items TEXT,
    exclude_items TEXT,
    meeting_point VARCHAR(255),
    is_featured TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------
-- Package Images
-- ---------------------------------------------
CREATE TABLE package_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    package_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------
-- Customers
-- ---------------------------------------------
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    no_wa VARCHAR(20),
    catatan TEXT,
    status ENUM('NEW','RETURNING','VIP','BLACKLIST') DEFAULT 'NEW',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------
-- Leads / Orders
-- ---------------------------------------------
CREATE TABLE leads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT DEFAULT NULL,
    package_title VARCHAR(200),
    tanggal VARCHAR(50),
    jumlah_orang VARCHAR(20),
    nama VARCHAR(150),
    no_wa VARCHAR(20),
    lokasi_jemput VARCHAR(255),
    catatan TEXT,
    source_page VARCHAR(255),
    status ENUM('NEW','CONTACTED','BOOKED','DONE','CANCELED') DEFAULT 'NEW',
    admin_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------
-- Promos
-- ---------------------------------------------
CREATE TABLE promos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255),
    cta_text VARCHAR(100),
    cta_link VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    start_date DATE,
    end_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------
-- Settings (key-value)
-- ---------------------------------------------
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT
) ENGINE=InnoDB;

-- ---------------------------------------------
-- Audit Logs
-- ---------------------------------------------
CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT,
    action VARCHAR(100) NOT NULL,
    detail TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB;


-- =============================================
-- SEED DATA
-- =============================================

-- Admin: username=admin, password=admin123
INSERT INTO admins (username, email, password) VALUES
('admin', 'admin@sadewatour.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Categories
INSERT INTO categories (name, slug) VALUES
('Tour Harian', 'tour-harian'),
('Tour Paket', 'tour-paket'),
('Adventure', 'adventure');

-- Packages
INSERT INTO packages (category_id, title, slug, location, duration, price, discount_price, short_desc, long_desc, itinerary, include_items, exclude_items, meeting_point, is_featured, is_active) VALUES
(1, 'Bali Full Day Tour - Ubud & Kintamani', 'bali-full-day-tour-ubud-kintamani', 'Ubud, Kintamani', '10-12 Jam', 450000, 375000,
 'Jelajahi keindahan Ubud dan panorama Gunung Batur di Kintamani dalam satu hari penuh petualangan.',
 'Nikmati perjalanan seru mengunjungi destinasi terbaik di Bali. Mulai dari sawah terasering Tegallalang yang ikonik, Tirta Empul yang sakral, hingga panorama menakjubkan Gunung Batur di Kintamani. Perjalanan dilanjutkan ke Monkey Forest Ubud dan pasar seni tradisional.',
 '08.00 - Jemput di hotel\n09.00 - Tegallalang Rice Terrace\n10.30 - Tirta Empul\n12.00 - Kintamani (makan siang)\n14.00 - Monkey Forest Ubud\n15.30 - Pasar Seni Ubud\n17.00 - Kembali ke hotel',
 'Mobil AC private\nDriver ramah & berpengalaman\nBBM & parkir\nMakan siang 1x\nAir mineral\nTiket masuk semua objek wisata',
 'Tiket pesawat\nAsuransi perjalanan\nPengeluaran pribadi\nTips driver (sukarela)',
 'Jemput di area Kuta, Seminyak, Nusa Dua, Sanur, Ubud', 1, 1),

(2, 'Nusa Penida Day Trip', 'nusa-penida-day-trip', 'Nusa Penida', '12-14 Jam', 650000, NULL,
 'Kunjungi surga tersembunyi di Nusa Penida - Angel Billabong, Broken Beach, dan Kelingking Beach.',
 'Petualangan seru ke Pulau Nusa Penida! Nikmati pemandangan tebing spektakuler Kelingking Beach yang terkenal di dunia, keindahan alami Angel Billabong, dan lengkungan pantai unik Broken Beach. Perjalanan menggunakan speed boat dari Sanur.',
 '06.30 - Jemput di hotel\n07.30 - Speed boat dari Sanur\n08.30 - Tiba di Nusa Penida\n09.00 - Kelingking Beach\n11.00 - Angel Billabong & Broken Beach\n13.00 - Makan siang\n14.00 - Crystal Bay\n16.00 - Kembali ke Sanur\n17.30 - Antar ke hotel',
 'Speed boat PP\nTransport di Nusa Penida\nMakan siang\nAir mineral\nTiket masuk',
 'Tiket pesawat\nSnorkeling equipment\nPengeluaran pribadi\nTips (sukarela)',
 'Jemput di area Kuta, Seminyak, Nusa Dua, Sanur', 1, 1),

(3, 'Bali Rafting Adventure - Sungai Ayung', 'bali-rafting-adventure-sungai-ayung', 'Ubud', '5-6 Jam', 350000, 299000,
 'Arung jeram seru di Sungai Ayung Ubud sepanjang 12km melewati lembah dan air terjun.',
 'Rasakan sensasi arung jeram di Sungai Ayung yang mengalir melewati lembah hijau nan asri di Ubud. Track sepanjang 12km dengan rapids level II-III cocok untuk pemula maupun yang berpengalaman. Nikmati keindahan tebing batu, air terjun kecil, dan hutan tropis di sepanjang perjalanan.',
 '08.00 - Jemput di hotel\n09.30 - Tiba di start point, briefing & persiapan\n10.00 - Mulai rafting (±2 jam)\n12.00 - Selesai, mandi & ganti baju\n12.30 - Makan siang di restoran tepi sungai\n14.00 - Kembali ke hotel',
 'Transport PP\nAlat rafting lengkap\nGuide profesional\nMakan siang\nHanduk & locker\nAsuransi',
 'Tiket pesawat\nPengeluaran pribadi\nTips guide (sukarela)\nWaterproof camera',
 'Jemput di area Kuta, Seminyak, Nusa Dua, Sanur, Ubud', 1, 1);

-- Promo
INSERT INTO promos (judul, deskripsi, gambar, cta_text, cta_link, is_active, start_date, end_date) VALUES
('Promo Spesial Nyepi 2026!', 'Diskon hingga 25% untuk semua paket tour! Booking sebelum 20 Maret 2026 dan nikmati liburan Bali impianmu.', NULL, 'Lihat Paket Promo', '/paket-tour', 1, '2026-02-15', '2026-03-20');

-- Settings
INSERT INTO settings (setting_key, setting_value) VALUES
('whatsapp_number', '6285137781891'),
('email', 'info@sadewatour.com'),
('address', 'Jl. Raya Kuta No. 123, Badung, Bali 80361'),
('instagram', '@sadewatour'),
('company_name', 'SADEWA TOUR'),
('company_tagline', 'Your Trusted Bali Tour Partner');
