CREATE DATABASE IF NOT EXISTS katalog_umkm;
USE katalog_umkm;

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(150) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga INT NOT NULL,
    deskripsi TEXT NOT NULL,
    gambar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- username: admin
-- password: admin123
INSERT INTO admin (username, password)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llCj4J7gGxQkq0r0J9O6');

INSERT INTO produk (nama_produk, kategori, harga, deskripsi) VALUES
('Keripik Pisang Original', 'Makanan', 15000, 'Keripik pisang renyah dengan rasa original.'),
('Kopi Robusta Lokal', 'Minuman', 25000, 'Kopi robusta pilihan dari petani lokal.'),
('Tas Anyaman Handmade', 'Kerajinan', 85000, 'Tas anyaman handmade dengan desain sederhana dan unik.');
